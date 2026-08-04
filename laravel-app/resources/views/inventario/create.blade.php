@extends('layouts.app')
@section('title', 'Nuevo Movimiento de Inventario')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="fas fa-plus"></i> Nuevo Movimiento de Inventario</h2>
    <a href="{{ route('inventario.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('inventario.store') }}" method="POST" id="formMovimiento">
    @csrf
    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label">Almacén <span class="text-danger">*</span></label>
            <select class="form-select" name="IdAlmacen" id="IdAlmacen" required>
                <option value="">Seleccionar almacén</option>
                @foreach($almacenes as $alm)
                    <option value="{{ $alm->IdAlmacen }}">{{ $alm->DescripcionAlmacen }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Tipo de Movimiento <span class="text-danger">*</span></label>
            <select class="form-select" name="IdTipoMovimiento" required>
                <option value="">Seleccionar tipo</option>
                <option value="1">Entrada</option>
                <option value="2">Salida</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Descripción <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="Descripcion" value="{{ old('Descripcion') }}" required>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Productos</h5>
            <button type="button" class="btn btn-sm btn-success" id="btnAgregarItem">
                <i class="fas fa-plus"></i> Agregar Producto
            </button>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered mb-0" id="tblItems">
                <thead class="table-light">
                    <tr>
                        <th style="width:40%">Producto</th>
                        <th style="width:15%">Cantidad</th>
                        <th style="width:20%">Costo Unitario</th>
                        <th style="width:20%">Costo Total</th>
                        <th style="width:5%"></th>
                    </tr>
                </thead>
                <tbody id="itemsBody">
                </tbody>
            </table>
        </div>
        <div class="card-footer text-end">
            <strong>Total: $<span id="totalGeneral">0.00</span></strong>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Guardar Movimiento
    </button>
</form>

<div class="modal fade" id="modalBuscarProducto" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Buscar Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" class="form-control mb-3" id="buscarProductoInput" placeholder="Buscar por nombre, código, ISBN...">
                <div id="resultadosBusqueda"></div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let itemIndex = 0;
let productoSeleccionado = null;

document.getElementById('btnAgregarItem').addEventListener('click', function() {
    const modal = new bootstrap.Modal(document.getElementById('modalBuscarProducto'));
    modal.show();
});

document.getElementById('buscarProductoInput').addEventListener('input', function() {
    const buscar = this.value;
    if (buscar.length < 2) {
        document.getElementById('resultadosBusqueda').innerHTML = '';
        return;
    }

    const almacen = document.getElementById('IdAlmacen').value;
    fetch(`{{ route('inventario.buscarProducto') }}?q=${encodeURIComponent(buscar)}&almacen=${almacen}`)
        .then(r => r.json())
        .then(productos => {
            let html = '<table class="table table-sm table-hover">';
            html += '<thead><tr><th>Nombre</th><th>Código</th><th>Stock</th><th></th></tr></thead><tbody>';
            productos.forEach(p => {
                const stockAlmacen = p.stock && p.stock.length > 0 ? p.stock[0].Cantidad : 0;
                html += `<tr>
                    <td>${p.DescripcionReferencia}</td>
                    <td>${p.CodigoBarra || ''}</td>
                    <td>${stockAlmacen}</td>
                    <td><button type="button" class="btn btn-sm btn-primary" onclick="seleccionarProducto(${p.IdReferencia}, '${p.DescripcionReferencia.replace(/'/g, "\\'")}', ${p.Costo1 || 0})">Seleccionar</button></td>
                </tr>`;
            });
            html += '</tbody></table>';
            document.getElementById('resultadosBusqueda').innerHTML = html;
        });
});

function seleccionarProducto(id, nombre, costo) {
    const almacen = document.getElementById('IdAlmacen').value;
    fetch(`{{ route('inventario.buscarProducto') }}?q=&almacen=${almacen}`)
        .then(() => addRow(id, nombre, costo));

    bootstrap.Modal.getInstance(document.getElementById('modalBuscarProducto')).hide();
    document.getElementById('buscarProductoInput').value = '';
    document.getElementById('resultadosBusqueda').innerHTML = '';
}

function addRow(idReferencia, nombre, costo) {
    const tbody = document.getElementById('itemsBody');
    const idx = itemIndex++;
    const tr = document.createElement('tr');
    tr.id = `row_${idx}`;
    tr.innerHTML = `
        <td>
            <input type="hidden" name="items[${idx}][IdReferencia]" value="${idReferencia}">
            <span>${nombre}</span>
        </td>
        <td><input type="number" class="form-control form-control-sm" name="items[${idx}][Cantidad]" value="1" min="0.01" step="0.01" required onchange="calcularTotal(${idx})" oninput="calcularTotal(${idx})"></td>
        <td><input type="number" class="form-control form-control-sm" name="items[${idx}][CostoUnitario]" value="${costo}" min="0" step="0.01" required onchange="calcularTotal(${idx})" oninput="calcularTotal(${idx})"></td>
        <td><span id="costoTotal_${idx}">${costo.toFixed(2)}</span></td>
        <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(${idx})"><i class="fas fa-times"></i></button></td>
    `;
    tbody.appendChild(tr);
    calcularTotalGeneral();
}

function removeRow(idx) {
    const row = document.getElementById(`row_${idx}`);
    if (row) row.remove();
    calcularTotalGeneral();
}

function calcularTotal(idx) {
    const cant = parseFloat(document.querySelector(`[name="items[${idx}][Cantidad]"]`).value) || 0;
    const costo = parseFloat(document.querySelector(`[name="items[${idx}][CostoUnitario]"]`).value) || 0;
    document.getElementById(`costoTotal_${idx}`).textContent = (cant * costo).toFixed(2);
    calcularTotalGeneral();
}

function calcularTotalGeneral() {
    let total = 0;
    document.querySelectorAll('#itemsBody tr').forEach(tr => {
        const idx = tr.id.split('_')[1];
        const cant = parseFloat(document.querySelector(`[name="items[${idx}][Cantidad]"]`)?.value) || 0;
        const costo = parseFloat(document.querySelector(`[name="items[${idx}][CostoUnitario]"]`)?.value) || 0;
        total += cant * costo;
    });
    document.getElementById('totalGeneral').textContent = total.toFixed(2);
}

document.getElementById('formMovimiento').addEventListener('submit', function(e) {
    if (document.querySelectorAll('#itemsBody tr').length === 0) {
        e.preventDefault();
        alert('Debe agregar al menos un producto.');
    }
});
</script>
@endpush
@endsection
