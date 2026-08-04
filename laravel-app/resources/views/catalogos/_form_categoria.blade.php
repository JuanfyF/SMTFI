@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $route }}" method="POST">
    @csrf
    @method($method)

    <div class="mb-3">
        <label for="DescripcionCategoria" class="form-label">Descripción <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="DescripcionCategoria" name="DescripcionCategoria"
               value="{{ old('DescripcionCategoria', $categoria->DescripcionCategoria ?? '') }}" required maxlength="100">
    </div>

    @if($categoria)
    <div class="mb-3">
        <label for="EstadoCategoria" class="form-label">Estado</label>
        <select class="form-select" id="EstadoCategoria" name="EstadoCategoria">
            <option value="A" {{ old('EstadoCategoria', $categoria->EstadoCategoria ?? 'A') === 'A' ? 'selected' : '' }}>Activo</option>
            <option value="I" {{ old('EstadoCategoria', $categoria->EstadoCategoria ?? '') === 'I' ? 'selected' : '' }}>Inactivo</option>
        </select>
    </div>
    @endif

    <div class="text-end">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Guardar
        </button>
    </div>
</form>
