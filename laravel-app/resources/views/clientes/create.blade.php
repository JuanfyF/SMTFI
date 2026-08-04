@extends('layouts.app')
@section('title', 'Nuevo Cliente')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-user-plus"></i> Nuevo Cliente</h2>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('clientes.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Tipo Documento *</label>
                    <select class="form-select" name="IdTipoDocumento" required>
                        <option value="1">Cédula</option>
                        <option value="2">RUC</option>
                        <option value="3">Pasaporte</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Cédula/RUC *</label>
                    <input type="text" class="form-control" name="CedulaRUC" value="{{ old('CedulaRUC') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="Email" value="{{ old('Email') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nombres *</label>
                    <input type="text" class="form-control" name="Nombres" value="{{ old('Nombres') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Apellidos *</label>
                    <input type="text" class="form-control" name="Apellidos" value="{{ old('Apellidos') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Teléfono</label>
                    <input type="text" class="form-control" name="Telefonos" value="{{ old('Telefonos') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Dirección</label>
                    <input type="text" class="form-control" name="Direccion" value="{{ old('Direccion') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Ciudad</label>
                    <input type="text" class="form-control" name="Ciudad" value="{{ old('Ciudad') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">País</label>
                    <input type="text" class="form-control" name="Pais" value="{{ old('Pais', 'ECUADOR') }}">
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar
                </button>
                <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
