@extends('layouts.app')

@section('title', 'Nova movimentacao')
@section('page-title', 'Registrar movimentacao')

@section('content')
    <section class="panel-card">
        <form method="POST" action="{{ route('stock-movements.store') }}">
            @csrf
            <div class="form-grid">
                <label>
                    Produto
                    <select name="product_id" required>
                        <option value="">Selecione</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }} ({{ $product->stock }} {{ $product->unit }})</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Tipo
                    <select name="type" required>
                        <option value="entrada" @selected(old('type') === 'entrada')>Entrada</option>
                        <option value="saida" @selected(old('type') === 'saida')>Saida</option>
                        <option value="ajuste" @selected(old('type') === 'ajuste')>Ajuste</option>
                    </select>
                </label>
                <label><span>Quantidade</span><input type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}" required></label>
                <label><span>Data</span><input type="datetime-local" name="movement_date" value="{{ old('movement_date', now()->format('Y-m-d\TH:i')) }}" required></label>
                <label><span>Motivo</span><input type="text" name="reason" value="{{ old('reason') }}" required></label>
                <label class="full"><span>Observacao</span><textarea name="note" rows="4">{{ old('note') }}</textarea></label>
            </div>
            <div class="form-actions">
                <button class="button primary" type="submit">Registrar</button>
                <a class="button" href="{{ route('stock-movements.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
