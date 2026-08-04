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
        <label for="DescripcionMarca" class="form-label">Descripción <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="DescripcionMarca" name="DescripcionMarca"
               value="{{ old('DescripcionMarca', $marca->DescripcionMarca ?? '') }}" required maxlength="100">
    </div>

    @if($marca)
    <div class="mb-3">
        <label for="EstadoMarca" class="form-label">Estado</label>
        <select class="form-select" id="EstadoMarca" name="EstadoMarca">
            <option value="A" {{ old('EstadoMarca', $marca->EstadoMarca ?? 'A') === 'A' ? 'selected' : '' }}>Activo</option>
            <option value="I" {{ old('EstadoMarca', $marca->EstadoMarca ?? '') === 'I' ? 'selected' : '' }}>Inactivo</option>
        </select>
    </div>
    @endif

    <div class="text-end">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Guardar
        </button>
    </div>
</form>
