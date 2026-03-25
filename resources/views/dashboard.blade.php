@extends('layouts.app')

@section('title', 'Painel | Estoque SuperMercado')
@section('page-title', 'Painel de controle')

@section('page-actions')
    @if (auth()->user()->isAdmin())
        <a class="button primary" href="{{ route('products.create') }}">Novo produto</a>
    @endif
    <a class="button" href="{{ route('sales.create') }}">Nova venda</a>
@endsection

@section('content')
    <section class="stats-grid">
        <article class="stat-card"><span>Total de produtos</span><strong>{{ $stats['products'] }}</strong></article>
        <article class="stat-card"><span>Produtos ativos</span><strong>{{ $stats['activeProducts'] }}</strong></article>
        <article class="stat-card"><span>Estoque baixo</span><strong>{{ $stats['lowStock'] }}</strong></article>
        <article class="stat-card"><span>Valor em estoque</span><strong>R$ {{ number_format($stats['stockValue'], 2, ',', '.') }}</strong></article>
        <article class="stat-card"><span>Vendas hoje</span><strong>R$ {{ number_format($stats['salesToday'], 2, ',', '.') }}</strong></article>
    </section>

    <section class="panel-grid">
        <article class="panel-card">
            <div class="panel-header"><h3>Produtos com estoque baixo</h3></div>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>Produto</th><th>Atual</th><th>Minimo</th></tr></thead>
                    <tbody>
                        @forelse ($lowStockProducts as $product)
                            <tr><td>{{ $product->name }}</td><td>{{ $product->stock }}</td><td>{{ $product->minimum_stock }}</td></tr>
                        @empty
                            <tr><td colspan="3">Nenhum item em alerta no momento.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="panel-card">
            <div class="panel-header"><h3>Movimentacoes recentes</h3></div>
            <div class="stack-list">
                @forelse ($recentMovements as $movement)
                    <div class="list-item">
                        <strong>{{ $movement->product->name }}</strong>
                        <span>{{ ucfirst($movement->type) }} de {{ $movement->quantity }} {{ $movement->product->unit }}</span>
                        <small>{{ \Illuminate\Support\Carbon::parse($movement->movement_date)->format('d/m/Y H:i') }} - {{ $movement->reason }}</small>
                    </div>
                @empty
                    <p>Nenhuma movimentacao registrada.</p>
                @endforelse
            </div>
        </article>
    </section>

    <section class="panel-card">
        <div class="panel-header"><h3>Ultimas vendas</h3></div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Cliente</th><th>Pagamento</th><th>Total</th><th>Data</th></tr></thead>
                <tbody>
                    @forelse ($recentSales as $sale)
                        <tr>
                            <td>{{ $sale->customer_name ?: 'Consumidor final' }}</td>
                            <td>{{ $sale->payment_method }}</td>
                            <td>R$ {{ number_format($sale->total, 2, ',', '.') }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($sale->sale_date)->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Nenhuma venda cadastrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
