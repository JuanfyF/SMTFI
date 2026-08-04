@extends('layouts.app')
@section('title', 'Editar Marca')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="fas fa-tags"></i> Editar Marca</h2>
    <a href="{{ route('catalogos.marcas.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        @include('catalogos._form_marca', ['route' => route('catalogos.marcas.update', $marca), 'method' => 'PUT', 'marca' => $marca])
    </div>
</div>
@endsection
