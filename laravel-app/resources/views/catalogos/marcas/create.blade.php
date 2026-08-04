@extends('layouts.app')
@section('title', 'Nueva Marca')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="fas fa-tags"></i> Nueva Marca</h2>
    <a href="{{ route('catalogos.marcas.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        @include('catalogos._form_marca', ['route' => route('catalogos.marcas.store'), 'method' => 'POST', 'marca' => null])
    </div>
</div>
@endsection
