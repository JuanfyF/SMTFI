@extends('layouts.app')
@section('title', 'Nueva Factura')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-file-invoice-dollar"></i> Nueva Factura</h2>
    <a href="{{ route('facturacion.index') }}" class="btn btn-outline-secondary">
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

<form action="{{ route('facturacion.store') }}" method="POST" id="formFactura">
    @csrf
    <div class="card mb-3">
        <div class="card-header"><h5 class="mb-0">Datos Generales</h5></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Cliente <span class="text-danger">*</span></label>
                    <input type="hidden" name="IdCliente" id="IdCliente" value="{{ old('IdCliente') }}">
                    <input type="hidden" name="IdEmpresa" id="IdEmpresa" value="{{ old('IdEmpresa', 0) }}">
                    <div class="input-group">
                        <input type="text" class="form-control" id="clienteBusqueda" placeholder="Buscar por cédula o nombre..."
                               autocomplete="off" required>
                        <button type="button" class="btn btn-outline-secondary" id="btnBuscarCliente">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <small class="text-muted" id="clienteSeleccionado">{{ old('clienteNombre', '') }}</small>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Fecha</label>
                    <input type="text" class="form-control" value="{{ now()->format('d/m/Y') }}" readonly>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">SRI Secuencial</label>
                    <input type="text" class="form-control" value="Generado automáticamente" readonly>
                </div>
            </div>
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
            <table class="table table-hover mb-0" id="tblItems">
                <thead>
                    <tr>
                        <th style="width:35%">Producto</th>
                        <th style="width:10%">Cantidad</th>
                        <th style="width:15%">Precio Unit.</th>
                        <th style="width:10%">Descuento</th>
                        <th style="width:10%">Subtotal</th>
                        <th style="width:10%">IVA</th>
                        <th style="width:10%">Total</th>
                        <th style="width:5%"></th>
                    </tr>
                </thead>
                <tbody id="itemsBody">
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-end"><strong>Subtotal:</strong></td>
                        <td colspan="2"><strong>$<span id="subtotalGeneral">0.00</span></strong></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-end"><strong>IVA (12%):</strong></td>
                        <td colspan="2"><strong>$<span id="ivaGeneral">0.00</span></strong></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-end"><strong>Descuento:</strong></td>
                        <td colspan="2"><strong>$<span id="descuentoGeneral">0.00</span></strong></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr class="table-success">
                        <td colspan="4" class="text-end"><strong>TOTAL:</strong></td>
                        <td colspan="2"><strong>$<span id="totalGeneral">0.00</span></strong></td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Formas de Pago</h5>
            <button type="button" class="btn btn-sm btn-success" id="btnAgregarFormaPago">
                <i class="fas fa-plus"></i> Agregar Forma de Pago
            </button>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0" id="tblFormasPago">
                <thead>
                    <tr>
                        <th style="width:60%">Forma de Pago</th>
                        <th style="width:30%">Valor</th>
                        <th style="width:10%"></th>
                    </tr>
                </thead>
                <tbody id="formasPagoBody">
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            <div class="row">
                <div class="col-md-6">
                    <strong>Total Factura: $<span id="totalFacturaFP">0.00</span></strong>
                </div>
                <div class="col-md-6 text-end">
                    <strong>Total Pagado: $<span id="totalPagado">0.00</span></strong>
                </div>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Guardar Factura
    </button>
</form>

<div class="modal fade" id="modalBuscarCliente" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Buscar Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" class="form-control mb-3" id="buscarClienteInput" placeholder="Cédula, nombre o apellido...">
                <div id="resultadosCliente"></div>
            </div>
        </div>
    </div>
</div>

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
let fpIndex = 0;
let clienteSeleccionado = false;

function escapeHtml(str) {
    if (!str) return '';
    const div = document.createElement('div');
    div.appendChild(document.createTextNode(str));
    return div.innerHTML;
}

// --- Cliente ---
document.getElementById('btnBuscarCliente').addEventListener('click', function() {
    const modal = new bootstrap.Modal(document.getElementById('modalBuscarCliente'));
    modal.show();
});

document.getElementById('clienteBusqueda').addEventListener('input', function() {
    const buscar = this.value;
    if (buscar.length < 2) {
        document.getElementById('resultadosCliente').innerHTML = '';
        return;
    }
    fetch(`{{ route('facturacion.buscar.cliente') }}?q=${encodeURIComponent(buscar)}`)
        .then(r => r.json())
        .then(clientes => {
            let html = '<table class="table table-sm table-hover">';
            html += '<thead><tr><th>Cédula</th><th>Nombre</th><th></th></tr></thead><tbody>';
            clientes.forEach(c => {
                const cedula = escapeHtml(c.CedulaRUC || '');
                const nombre = escapeHtml(`${c.Apellidos || ''} ${c.Nombres || ''}`);
                html += `<tr>
                    <td>${cedula}</td>
                    <td>${nombre}</td>
                    <td><button type="button" class="btn btn-sm btn-primary" onclick="seleccionarCliente(${c.IdCliente}, '${nombre.replace(/'/g, "\\'")}')">Seleccionar</button></td>
                </tr>`;
            });
            html += '</tbody></table>';
            document.getElementById('resultadosCliente').innerHTML = html;
        });
});

function seleccionarCliente(id, nombre) {
    document.getElementById('IdCliente').value = id;
    document.getElementById('clienteSeleccionado').textContent = nombre;
    document.getElementById('clienteBusqueda').value = nombre;
    clienteSeleccionado = true;
    bootstrap.Modal.getInstance(document.getElementById('modalBuscarCliente')).hide();
}

// --- Productos ---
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
    fetch(`{{ route('facturacion.buscar.producto') }}?q=${encodeURIComponent(buscar)}`)
        .then(r => r.json())
        .then(productos => {
            let html = '<table class="table table-sm table-hover">';
            html += '<thead><tr><th>Nombre</th><th>Código</th><th>Precio</th><th></th></tr></thead><tbody>';
            productos.forEach(p => {
                const desc = escapeHtml(p.DescripcionReferencia);
                const codigo = escapeHtml(p.CodigoBarra || '');
                html += `<tr>
                    <td>${desc}</td>
                    <td>${codigo}</td>
                    <td>$${parseFloat(p.Pvp || 0).toFixed(2)}</td>
                    <td><button type="button" class="btn btn-sm btn-primary" onclick="seleccionarProducto(${p.IdReferencia}, '${desc.replace(/'/g, "\\'")}', ${parseFloat(p.Pvp || 0)}, '${p.CargaIva || 'N'}')">Seleccionar</button></td>
                </tr>`;
            });
            html += '</tbody></table>';
            document.getElementById('resultadosBusqueda').innerHTML = html;
        });
});

function seleccionarProducto(id, nombre, precio, cargaIva) {
    const tbody = document.getElementById('itemsBody');
    const idx = itemIndex++;
    const tr = document.createElement('tr');
    tr.id = `row_${idx}`;
    tr.innerHTML = `
        <td>
            <input type="hidden" name="items[${idx}][IdReferencia]" value="${id}">
            <input type="hidden" name="items[${idx}][CargaIva]" value="${cargaIva}">
            <span>${nombre}</span>
        </td>
        <td><input type="number" class="form-control form-control-sm" name="items[${idx}][Cantidad]" value="1" min="0.01" step="0.01" required onchange="calcularItem(${idx})" oninput="calcularItem(${idx})"></td>
        <td><input type="number" class="form-control form-control-sm" name="items[${idx}][Precio]" value="${precio}" min="0" step="0.01" required onchange="calcularItem(${idx})" oninput="calcularItem(${idx})"></td>
        <td><input type="number" class="form-control form-control-sm" name="items[${idx}][Descuento]" value="0" min="0" step="0.01" onchange="calcularItem(${idx})" oninput="calcularItem(${idx})"></td>
        <td><span id="subtotal_${idx}">${precio.toFixed(2)}</span></td>
        <td><span id="iva_${idx}">${cargaIva === 'S' ? (precio * 0.12).toFixed(2) : '0.00'}</span></td>
        <td><span id="total_${idx}">${(cargaIva === 'S' ? precio * 1.12 : precio).toFixed(2)}</span></td>
        <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(${idx})"><i class="fas fa-times"></i></button></td>
    `;
    tbody.appendChild(tr);

    bootstrap.Modal.getInstance(document.getElementById('modalBuscarProducto')).hide();
    document.getElementById('buscarProductoInput').value = '';
    document.getElementById('resultadosBusqueda').innerHTML = '';
    calcularTotales();
}

function removeRow(idx) {
    const row = document.getElementById(`row_${idx}`);
    if (row) row.remove();
    calcularTotales();
}

function calcularItem(idx) {
    const cant = parseFloat(document.querySelector(`[name="items[${idx}][Cantidad]"]`)?.value) || 0;
    const precio = parseFloat(document.querySelector(`[name="items[${idx}][Precio]"]`)?.value) || 0;
    const desc = parseFloat(document.querySelector(`[name="items[${idx}][Descuento]"]`)?.value) || 0;
    const cargaIva = document.querySelector(`[name="items[${idx}][CargaIva]"]`)?.value || 'N';
    const subtotalLinea = (cant * precio) - desc;
    const ivaLinea = cargaIva === 'S' ? subtotalLinea * 0.12 : 0;
    const totalLinea = subtotalLinea + ivaLinea;

    document.getElementById(`subtotal_${idx}`).textContent = subtotalLinea.toFixed(2);
    document.getElementById(`iva_${idx}`).textContent = ivaLinea.toFixed(2);
    document.getElementById(`total_${idx}`).textContent = totalLinea.toFixed(2);
    calcularTotales();
}

function calcularTotales() {
    let subtotal = 0, iva = 0, descuento = 0, total = 0;
    document.querySelectorAll('#itemsBody tr').forEach(tr => {
        const idx = tr.id.split('_')[1];
        const cant = parseFloat(document.querySelector(`[name="items[${idx}][Cantidad]"]`)?.value) || 0;
        const precio = parseFloat(document.querySelector(`[name="items[${idx}][Precio]"]`)?.value) || 0;
        const desc = parseFloat(document.querySelector(`[name="items[${idx}][Descuento]"]`)?.value) || 0;
        const cargaIva = document.querySelector(`[name="items[${idx}][CargaIva]"]`)?.value || 'N';
        const subLinea = (cant * precio) - desc;
        const ivaLinea = cargaIva === 'S' ? subLinea * 0.12 : 0;
        subtotal += subLinea;
        iva += ivaLinea;
        descuento += desc;
        total += subLinea + ivaLinea;
    });
    document.getElementById('subtotalGeneral').textContent = subtotal.toFixed(2);
    document.getElementById('ivaGeneral').textContent = iva.toFixed(2);
    document.getElementById('descuentoGeneral').textContent = descuento.toFixed(2);
    document.getElementById('totalGeneral').textContent = total.toFixed(2);
    document.getElementById('totalFacturaFP').textContent = total.toFixed(2);
    calcularTotalPagado();
}

// --- Formas de Pago ---
document.getElementById('btnAgregarFormaPago').addEventListener('click', function() {
    const tbody = document.getElementById('formasPagoBody');
    const idx = fpIndex++;
    const totalFactura = parseFloat(document.getElementById('totalGeneral').textContent) || 0;
    const pagado = calcularTotalPagado();
    const restante = Math.max(0, totalFactura - pagado);
    const tr = document.createElement('tr');
    tr.id = `fp_${idx}`;
    tr.innerHTML = `
        <td>
            <select class="form-select form-select-sm" name="formas_pago[${idx}][IdFormaPago]" required>
                <option value="">Seleccionar forma de pago</option>
                <option value="1">Efectivo</option>
                <option value="2">Tarjeta de Crédito</option>
                <option value="3">Tarjeta de Débito</option>
                <option value="4">Transferencia</option>
                <option value="5">Cheque</option>
                <option value="6">Crédito</option>
            </select>
        </td>
        <td><input type="number" class="form-control form-control-sm" name="formas_pago[${idx}][Valor]" value="${restante.toFixed(2)}" min="0.01" step="0.01" required oninput="calcularTotalPagado()"></td>
        <td><button type="button" class="btn btn-sm btn-danger" onclick="removeFP(${idx})"><i class="fas fa-times"></i></button></td>
    `;
    tbody.appendChild(tr);
    calcularTotalPagado();
});

function removeFP(idx) {
    const row = document.getElementById(`fp_${idx}`);
    if (row) row.remove();
    calcularTotalPagado();
}

function calcularTotalPagado() {
    let total = 0;
    document.querySelectorAll('#formasPagoBody tr').forEach(tr => {
        const idx = tr.id.split('_')[1];
        const valor = parseFloat(document.querySelector(`[name="formas_pago[${idx}][Valor]"]`)?.value) || 0;
        total += valor;
    });
    document.getElementById('totalPagado').textContent = total.toFixed(2);
    return total;
}

document.getElementById('formFactura').addEventListener('submit', function(e) {
    if (!clienteSeleccionado) {
        e.preventDefault();
        alert('Debe seleccionar un cliente.');
        return;
    }
    if (document.querySelectorAll('#itemsBody tr').length === 0) {
        e.preventDefault();
        alert('Debe agregar al menos un producto.');
        return;
    }
    const totalFactura = parseFloat(document.getElementById('totalGeneral').textContent) || 0;
    const totalPagado = calcularTotalPagado();
    if (Math.abs(totalPagado - totalFactura) > 0.01) {
        e.preventDefault();
        alert('El total de las formas de pago debe ser igual al total de la factura.');
    }
});
</script>
@endpush
@endsection
