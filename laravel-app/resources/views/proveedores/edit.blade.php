@extends('layouts.app')
@section('title', 'Editar Proveedor')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-truck"></i> Editar Proveedor</h2>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('proveedores.update', $proveedore) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">RUC</label>
                    <input type="text" class="form-control" name="RUC" value="{{ old('RUC', $proveedore->RUC) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Razón Social *</label>
                    <input type="text" class="form-control" name="DescripcionProveedor" value="{{ old('DescripcionProveedor', $proveedore->DescripcionProveedor) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Dirección</label>
                    <input type="text" class="form-control" name="Direccion" value="{{ old('Direccion', $proveedore->Direccion) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" class="form-control" name="Telefonos" value="{{ old('Telefonos', $proveedore->Telefonos) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="Email" value="{{ old('Email', $proveedore->Email) }}">
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Actualizar
                </button>
                <a href="{{ route('proveedores.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
