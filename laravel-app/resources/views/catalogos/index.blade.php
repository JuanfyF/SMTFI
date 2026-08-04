@extends('layouts.app')
@section('title', 'Catálogos')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-book"></i> Catálogos</h2>
</div>

<div class="card">
    <div class="card-body">
        <ul class="nav nav-tabs" id="catalogoTabs">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#marcas">Marcas ({{ $marcas->total() }})</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#categorias">Categorías ({{ $categorias->total() }})</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#subcategorias">Subcategorías ({{ $subcategorias->total() }})</a>
            </li>
        </ul>

        <div class="tab-content mt-3">
            <div class="tab-pane fade show active" id="marcas">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Marca</th><th>Estado</th></tr>
                        </thead>
                        <tbody>
                            @foreach($marcas as $marca)
                                <tr>
                                    <td class="data-id">{{ $marca->IdMarca }}</td>
                                    <td>{{ $marca->NombreMarca ?? $marca->DescripcionMarca }}</td>
                                    <td><span class="badge {{ $marca->EstadoMarca == 'A' ? 'badge-success' : 'badge-danger' }}">{{ $marca->EstadoMarca }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $marcas->links() }}
            </div>
            <div class="tab-pane fade" id="categorias">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Categoría</th><th>Estado</th></tr>
                        </thead>
                        <tbody>
                            @foreach($categorias as $cat)
                                <tr>
                                    <td class="data-id">{{ $cat->IdCategoria }}</td>
                                    <td>{{ $cat->DescripcionCategoria }}</td>
                                    <td><span class="badge {{ $cat->EstadoCategoria == 'A' ? 'badge-success' : 'badge-danger' }}">{{ $cat->EstadoCategoria }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $categorias->links() }}
            </div>
            <div class="tab-pane fade" id="subcategorias">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Subcategoría</th><th>Estado</th></tr>
                        </thead>
                        <tbody>
                            @foreach($subcategorias as $sub)
                                <tr>
                                    <td class="data-id">{{ $sub->IdSubCategoria }}</td>
                                    <td>{{ $sub->DescripcionSubCategoria }}</td>
                                    <td><span class="badge {{ $sub->EstadoSubCategoria == 'A' ? 'badge-success' : 'badge-danger' }}">{{ $sub->EstadoSubCategoria }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $subcategorias->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
