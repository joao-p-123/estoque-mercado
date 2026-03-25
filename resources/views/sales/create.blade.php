@extends('layouts.app')

@section('title', 'Nova venda')
@section('page-title', 'Registrar venda')

@section('content')
    <section class="panel-card">
        <form method="POST" action="{{ route('sales.store') }}">
            @csrf
            <div class="form-grid">
                <label><span>Cliente</span><input type="text" name="customer_name" value="{{ old('customer_name') }}"></label>
                <label>
                    Forma de pagamento
                    <select name="payment_method" required>
                        @foreach (['Dinheiro', 'Cartao', 'Pix', 'Fiado'] as $method)
                            <option value="{{ $method }}" @selected(old('payment_method') === $method)>{{ $method }}</option>
                        @endforeach
                    </select>
                </label>
                <label><span>Desconto</span><input type="number" step="0.01" min="0" name="discount" value="{{ old('discount', 0) }}"></label>
                <div class="info-box">
                    <span>Horario do registro</span>
                    <strong>{{ now()->format('d/m/Y H:i:s') }}</strong>
                    <small>A venda sera gravada automaticamente com o horario exato do sistema.</small>
                </div>
                <label class="full"><span>Observacoes</span><textarea name="notes" rows="3">{{ old('notes') }}</textarea></label>
            </div>

            <section class="panel-card">
                <div class="form-grid">
                    <label class="full">
                        <span>Leitor de codigo de barras</span>
                        <input type="text" id="barcode-input" placeholder="Bipe o codigo de barras e pressione Enter">
                        <small id="barcode-feedback">Ao ler um codigo valido, o produto sera adicionado automaticamente na venda.</small>
                    </label>
                </div>
            </section>

            <div class="section-head">
                <h3>Itens da venda</h3>
                <button class="button" type="button" id="add-sale-item">Adicionar item</button>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead><tr><th>Produto</th><th>Preco</th><th>Quantidade</th><th>Subtotal</th><th></th></tr></thead>
                    <tbody id="sale-items-body">
                        @for ($i = 0; $i < 3; $i++)
                            <tr>
                                <td>
                                    <select name="items[{{ $i }}][product_id]" class="sale-product">
                                        <option value="">Selecione</option>
                                        @foreach ($products as $product)
                                            <option
                                                value="{{ $product->id }}"
                                                data-price="{{ $product->sale_price }}"
                                                data-stock="{{ $product->stock }}"
                                                data-barcode="{{ $product->barcode }}"
                                                data-name="{{ $product->name }}"
                                                @selected(old("items.$i.product_id") == $product->id)
                                            >
                                                {{ $product->name }} - estoque {{ $product->stock }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><span class="sale-price">R$ 0,00</span></td>
                                <td><input type="number" name="items[{{ $i }}][quantity]" min="1" value="{{ old("items.$i.quantity") }}" class="sale-quantity"></td>
                                <td><strong class="sale-subtotal">R$ 0,00</strong></td>
                                <td><button type="button" class="link-button remove-sale-item">Remover</button></td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            <section class="summary-strip">
                <div><span>Subtotal bruto</span><strong id="sale-gross-total">R$ 0,00</strong></div>
                <div><span>Desconto</span><strong id="sale-discount-preview">R$ 0,00</strong></div>
                <div><span>Total final</span><strong id="sale-final-total">R$ 0,00</strong></div>
            </section>

            <div class="form-actions">
                <button class="button primary" type="submit">Finalizar venda</button>
                <a class="button" href="{{ route('sales.index') }}">Cancelar</a>
            </div>
        </form>
    </section>

    <template id="sale-item-template">
        <tr>
            <td>
                <select class="sale-product">
                    <option value="">Selecione</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->sale_price }}" data-stock="{{ $product->stock }}" data-barcode="{{ $product->barcode }}" data-name="{{ $product->name }}">
                            {{ $product->name }} - estoque {{ $product->stock }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td><span class="sale-price">R$ 0,00</span></td>
            <td><input type="number" min="1" class="sale-quantity"></td>
            <td><strong class="sale-subtotal">R$ 0,00</strong></td>
            <td><button type="button" class="link-button remove-sale-item">Remover</button></td>
        </tr>
    </template>

    <script src="{{ asset('js/sales-form.js') }}"></script>
@endsection
