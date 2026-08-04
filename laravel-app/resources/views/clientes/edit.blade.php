@extends('layouts.app')
@section('title', 'Editar Cliente')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-user-edit"></i> Editar Cliente</h2>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('clientes.update', $cliente) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Cédula/RUC</label>
                    <input type="text" class="form-control" value="{{ $cliente->CedulaRUC }}" readonly style="background:var(--paper)">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nombres *</label>
                    <input type="text" class="form-control" name="Nombres" value="{{ old('Nombres', $cliente->Nombres) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Apellidos *</label>
                    <input type="text" class="form-control" name="Apellidos" value="{{ old('Apellidos', $cliente->Apellidos) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Teléfono</label>
                    <input type="text" class="form-control" name="Telefonos" value="{{ old('Telefonos', $cliente->Telefonos) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="Email" value="{{ old('Email', $cliente->Email) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ciudad</label>
                    <input type="text" class="form-control" name="Ciudad" value="{{ old('Ciudad', $cliente->Ciudad) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Dirección</label>
                    <input type="text" class="form-control" name="Direccion" value="{{ old('Direccion', $cliente->Direccion) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nombre Comercial</label>
                    <input type="text" class="form-control" value="{{ $cliente->NombreComercial ?? '' }}" readonly style="background:var(--paper)">
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Actualizar
                </button>
                <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
