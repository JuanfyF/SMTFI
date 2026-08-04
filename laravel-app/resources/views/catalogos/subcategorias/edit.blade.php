@extends('layouts.app')
@section('title', 'Editar Subcategoría')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="fas fa-sitemap"></i> Editar Subcategoría</h2>
    <a href="{{ route('catalogos.subcategorias.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        @include('catalogos._form_subcategoria', ['route' => route('catalogos.subcategorias.update', $subcategoria), 'method' => 'PUT', 'subcategoria' => $subcategoria])
    </div>
</div>
@endsection
