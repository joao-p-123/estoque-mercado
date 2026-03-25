@csrf
<div class="form-grid">
    <label><span>Nome</span><input type="text" name="name" value="{{ old('name', $product->name) }}" required></label>
    <label><span>SKU</span><input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required></label>
    <label><span>Codigo de barras</span><input type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}"></label>
    <label>
        Categoria
        <select name="category_id" required>
            <option value="">Selecione</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </label>
    <label>
        Fornecedor
        <select name="supplier_id" required>
            <option value="">Selecione</option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected(old('supplier_id', $product->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
            @endforeach
        </select>
    </label>
    <label><span>Unidade</span><input type="text" name="unit" value="{{ old('unit', $product->unit ?: 'un') }}" required></label>
    <label><span>Preco de compra</span><input type="number" name="purchase_price" step="0.01" min="0" value="{{ old('purchase_price', $product->purchase_price) }}" required></label>
    <label><span>Preco de venda</span><input type="number" name="sale_price" step="0.01" min="0" value="{{ old('sale_price', $product->sale_price) }}" required></label>
    <label><span>Estoque atual</span><input type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? 0) }}" required></label>
    <label><span>Estoque minimo</span><input type="number" name="minimum_stock" min="0" value="{{ old('minimum_stock', $product->minimum_stock ?? 0) }}" required></label>
    <label>
        Status
        <select name="status" required>
            <option value="1" @selected(old('status', (int) $product->status) == 1)>Ativo</option>
            <option value="0" @selected(old('status', (int) $product->status) == 0)>Inativo</option>
        </select>
    </label>
    <label class="full"><span>Descricao</span><textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea></label>
</div>
<div class="form-actions">
    <button class="button primary" type="submit">Salvar</button>
    <a class="button" href="{{ route('products.index') }}">Cancelar</a>
</div>
