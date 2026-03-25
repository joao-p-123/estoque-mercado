@extends('layouts.app')

@section('title', 'Detalhes do produto')
@section('page-title', $product->name)

@section('content')
    <section class="panel-card">
        <div class="details-grid">
            <p><strong>SKU:</strong> {{ $product->sku }}</p>
            <p><strong>Codigo de barras:</strong> {{ $product->barcode ?: '-' }}</p>
            <p><strong>Categoria:</strong> {{ $product->category->name }}</p>
            <p><strong>Fornecedor:</strong> {{ $product->supplier->name }}</p>
            <p><strong>Compra:</strong> R$ {{ number_format($product->purchase_price, 2, ',', '.') }}</p>
            <p><strong>Venda:</strong> R$ {{ number_format($product->sale_price, 2, ',', '.') }}</p>
            <p><strong>Estoque:</strong> {{ $product->stock }} {{ $product->unit }}</p>
            <p><strong>Minimo:</strong> {{ $product->minimum_stock }}</p>
            <p class="full"><strong>Descricao:</strong> {{ $product->description ?: 'Nao informada' }}</p>
        </div>
    </section>

    <section class="panel-grid">
        <article class="panel-card">
            <div class="panel-header"><h3>Ultimas movimentacoes</h3></div>
            <div class="stack-list">
                @forelse ($product->stockMovements as $movement)
                    <div class="list-item">
                        <strong>{{ ucfirst($movement->type) }}</strong>
                        <span>{{ $movement->quantity }} {{ $product->unit }} - {{ $movement->reason }}</span>
                        <small>{{ \Illuminate\Support\Carbon::parse($movement->movement_date)->format('d/m/Y H:i') }}</small>
                    </div>
                @empty
                    <p>Sem movimentacoes ainda.</p>
                @endforelse
            </div>
        </article>

        <article class="panel-card">
            <div class="panel-header"><h3>Historico em vendas</h3></div>
            <div class="stack-list">
                @forelse ($product->saleItems as $item)
                    <div class="list-item">
                        <strong>Venda #{{ $item->sale->id }}</strong>
                        <span>{{ $item->quantity }} {{ $product->unit }} - R$ {{ number_format($item->subtotal, 2, ',', '.') }}</span>
                        <small>{{ \Illuminate\Support\Carbon::parse($item->sale->sale_date)->format('d/m/Y H:i') }}</small>
                    </div>
                @empty
                    <p>Sem vendas registradas.</p>
                @endforelse
            </div>
        </article>
    </section>
@endsection
