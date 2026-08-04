@extends('layouts.app')
@section('title', 'Transferencia de Inventario')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="fas fa-exchange-alt"></i> Transferencia de Inventario</h2>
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

<form action="{{ route('inventario.storeTransferencia') }}" method="POST" id="formTransferencia">
    @csrf
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Almacén Origen <span class="text-danger">*</span></label>
            <select class="form-select" name="IdAlmacenOrigen" id="IdAlmacenOrigen" required>
                <option value="">Seleccionar almacén origen</option>
                @foreach($almacenes as $alm)
                    <option value="{{ $alm->IdAlmacen }}">{{ $alm->DescripcionAlmacen }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Almacén Destino <span class="text-danger">*</span></label>
            <select class="form-select" name="IdAlmacenDestino" id="IdAlmacenDestino" required>
                <option value="">Seleccionar almacén destino</option>
                @foreach($almacenes as $alm)
                    <option value="{{ $alm->IdAlmacen }}">{{ $alm->DescripcionAlmacen }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Productos a Transferir</h5>
            <button type="button" class="btn btn-sm btn-success" id="btnAgregarItem">
                <i class="fas fa-plus"></i> Agregar Producto
            </button>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered mb-0" id="tblItems">
                <thead class="table-light">
                    <tr>
                        <th style="width:50%">Producto</th>
                        <th style="width:30%">Cantidad</th>
                        <th style="width:20%"></th>
                    </tr>
                </thead>
                <tbody id="itemsBody">
                </tbody>
            </table>
        </div>
    </div>

    <button type="submit" class="btn btn-warning">
        <i class="fas fa-exchange-alt"></i> Realizar Transferencia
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

document.getElementById('btnAgregarItem').addEventListener('click', function() {
    const almacen = document.getElementById('IdAlmacenOrigen').value;
    if (!almacen) {
        alert('Primero seleccione el almacén origen.');
        return;
    }
    const modal = new bootstrap.Modal(document.getElementById('modalBuscarProducto'));
    modal.show();
});

document.getElementById('buscarProductoInput').addEventListener('input', function() {
    const buscar = this.value;
    if (buscar.length < 2) {
        document.getElementById('resultadosBusqueda').innerHTML = '';
        return;
    }

    const almacen = document.getElementById('IdAlmacenOrigen').value;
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
                    <td><button type="button" class="btn btn-sm btn-primary" onclick="seleccionarProducto(${p.IdReferencia}, '${p.DescripcionReferencia.replace(/'/g, "\\'")}')">Seleccionar</button></td>
                </tr>`;
            });
            html += '</tbody></table>';
            document.getElementById('resultadosBusqueda').innerHTML = html;
        });
});

function seleccionarProducto(id, nombre) {
    const tbody = document.getElementById('itemsBody');
    const idx = itemIndex++;
    const tr = document.createElement('tr');
    tr.id = `row_${idx}`;
    tr.innerHTML = `
        <td>
            <input type="hidden" name="items[${idx}][IdReferencia]" value="${id}">
            <span>${nombre}</span>
        </td>
        <td><input type="number" class="form-control form-control-sm" name="items[${idx}][Cantidad]" value="1" min="0.01" step="0.01" required></td>
        <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(${idx})"><i class="fas fa-times"></i></button></td>
    `;
    tbody.appendChild(tr);

    bootstrap.Modal.getInstance(document.getElementById('modalBuscarProducto')).hide();
    document.getElementById('buscarProductoInput').value = '';
    document.getElementById('resultadosBusqueda').innerHTML = '';
}

function removeRow(idx) {
    const row = document.getElementById(`row_${idx}`);
    if (row) row.remove();
}

document.getElementById('formTransferencia').addEventListener('submit', function(e) {
    if (document.getElementById('IdAlmacenOrigen').value === document.getElementById('IdAlmacenDestino').value) {
        e.preventDefault();
        alert('El almacén origen y destino deben ser diferentes.');
        return;
    }
    if (document.querySelectorAll('#itemsBody tr').length === 0) {
        e.preventDefault();
        alert('Debe agregar al menos un producto.');
    }
});
</script>
@endpush
@endsection
