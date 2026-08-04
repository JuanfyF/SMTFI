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
        <label for="IdCategoria" class="form-label">Categoría <span class="text-danger">*</span></label>
        <select class="form-select" id="IdCategoria" name="IdCategoria" required>
            <option value="">Seleccionar categoría</option>
            @foreach($categorias as $cat)
                <option value="{{ $cat->IdCategoria }}"
                    {{ old('IdCategoria', $subcategoria->IdCategoria ?? '') == $cat->IdCategoria ? 'selected' : '' }}>
                    {{ $cat->DescripcionCategoria }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="DescripcionSubCategoria" class="form-label">Descripción <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="DescripcionSubCategoria" name="DescripcionSubCategoria"
               value="{{ old('DescripcionSubCategoria', $subcategoria->DescripcionSubCategoria ?? '') }}" required maxlength="100">
    </div>

    @if($subcategoria)
    <div class="mb-3">
        <label for="EstadoSubCategoria" class="form-label">Estado</label>
        <select class="form-select" id="EstadoSubCategoria" name="EstadoSubCategoria">
            <option value="A" {{ old('EstadoSubCategoria', $subcategoria->EstadoSubCategoria ?? 'A') === 'A' ? 'selected' : '' }}>Activo</option>
            <option value="I" {{ old('EstadoSubCategoria', $subcategoria->EstadoSubCategoria ?? '') === 'I' ? 'selected' : '' }}>Inactivo</option>
        </select>
    </div>
    @endif

    <div class="text-end">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Guardar
        </button>
    </div>
</form>
