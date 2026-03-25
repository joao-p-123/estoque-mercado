@extends('layouts.app')

@section('title', 'Relatorios')
@section('page-title', 'Relatorios gerenciais')

@section('content')
    <section class="panel-card">
        <form method="GET" class="inline-form">
            <label>
                Inicio
                <input type="date" name="start_date" value="{{ $filters['start'] }}">
            </label>
            <label>
                Fim
                <input type="date" name="end_date" value="{{ $filters['end'] }}">
            </label>
            <button class="button primary" type="submit">Atualizar</button>
        </form>
    </section>

    <section class="stats-grid">
        <article class="stat-card"><span>Vendas</span><strong>{{ $summary['salesCount'] }}</strong></article>
        <article class="stat-card"><span>Faturamento</span><strong>R$ {{ number_format($summary['salesTotal'], 2, ',', '.') }}</strong></article>
        <article class="stat-card"><span>Descontos</span><strong>R$ {{ number_format($summary['discountTotal'], 2, ',', '.') }}</strong></article>
        <article class="stat-card"><span>Entradas</span><strong>{{ $summary['entries'] }}</strong></article>
        <article class="stat-card"><span>Saidas</span><strong>{{ $summary['outputs'] }}</strong></article>
        <article class="stat-card"><span>Estoque baixo</span><strong>{{ $summary['lowStock'] }}</strong></article>
    </section>

    <section class="panel-grid">
        <article class="panel-card">
            <div class="panel-header"><h3>Produtos mais vendidos</h3></div>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>Produto</th><th>Quantidade</th><th>Receita</th></tr></thead>
                    <tbody>
                        @forelse ($topProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->total_quantity }}</td>
                                <td>R$ {{ number_format($product->total_revenue, 2, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3">Sem vendas no periodo.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="panel-card">
            <div class="panel-header"><h3>Produtos em alerta</h3></div>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>Produto</th><th>Categoria</th><th>Atual</th><th>Minimo</th></tr></thead>
                    <tbody>
                        @forelse ($lowStockProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category->name }}</td>
                                <td>{{ $product->stock }}</td>
                                <td>{{ $product->minimum_stock }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Nenhum produto em alerta.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>

    <section class="panel-card">
        <div class="panel-header"><h3>Ultimas vendas do periodo</h3></div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Venda</th><th>Cliente</th><th>Operador</th><th>Total</th><th>Data</th></tr></thead>
                <tbody>
                    @forelse ($recentSales as $sale)
                        <tr>
                            <td>#{{ $sale->id }}</td>
                            <td>{{ $sale->customer_name ?: 'Consumidor final' }}</td>
                            <td>{{ $sale->user?->name ?: '-' }}</td>
                            <td>R$ {{ number_format($sale->total, 2, ',', '.') }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($sale->sale_date)->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Sem vendas no periodo.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
