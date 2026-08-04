@extends('layouts.app')
@section('title', 'Editar Categoría')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="fas fa-layer-group"></i> Editar Categoría</h2>
    <a href="{{ route('catalogos.categorias.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        @include('catalogos._form_categoria', ['route' => route('catalogos.categorias.update', $categoria), 'method' => 'PUT', 'categoria' => $categoria])
    </div>
</div>
@endsection
