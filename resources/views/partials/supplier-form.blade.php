@csrf
<div class="form-grid">
    <label>
        Nome
        <input type="text" name="name" value="{{ old('name', $supplier->name) }}" required>
    </label>
    <label>
        Documento
        <input type="text" name="document" value="{{ old('document', $supplier->document) }}">
    </label>
    <label>
        E-mail
        <input type="email" name="email" value="{{ old('email', $supplier->email) }}">
    </label>
    <label>
        Telefone
        <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}">
    </label>
    <label>
        Contato
        <input type="text" name="contact_name" value="{{ old('contact_name', $supplier->contact_name) }}">
    </label>
    <label class="full">
        Endereco
        <input type="text" name="address" value="{{ old('address', $supplier->address) }}">
    </label>
</div>
<div class="form-actions">
    <button class="button primary" type="submit">Salvar</button>
    <a class="button" href="{{ route('suppliers.index') }}">Cancelar</a>
</div>
