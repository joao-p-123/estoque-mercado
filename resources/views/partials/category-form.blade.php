@csrf
<div class="form-grid">
    <label>
        Nome
        <input type="text" name="name" value="{{ old('name', $category->name) }}" required>
    </label>
    <label class="full">
        Descricao
        <textarea name="description" rows="4">{{ old('description', $category->description) }}</textarea>
    </label>
</div>
<div class="form-actions">
    <button class="button primary" type="submit">Salvar</button>
    <a class="button" href="{{ route('categories.index') }}">Cancelar</a>
</div>
