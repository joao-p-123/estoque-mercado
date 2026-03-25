@extends('layouts.app')

@section('title', 'Vendas')
@section('page-title', 'Vendas')
@section('page-actions')
    <a class="button primary" href="{{ route('sales.create') }}">Nova venda</a>
@endsection

@section('content')
    <section class="panel-card">
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Venda</th><th>Cliente</th><th>Pagamento</th><th>Total</th><th>Data</th><th></th></tr></thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td>#{{ $sale->id }}</td>
                            <td>{{ $sale->customer_name ?: 'Consumidor final' }}</td>
                            <td>{{ $sale->payment_method }}</td>
                            <td>R$ {{ number_format($sale->total, 2, ',', '.') }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($sale->sale_date)->format('d/m/Y H:i') }}</td>
                            <td><a href="{{ route('sales.show', $sale) }}">Detalhes</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Nenhuma venda registrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $sales->links() }}
    </section>
@endsection
