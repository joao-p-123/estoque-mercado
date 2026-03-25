@extends('layouts.app')

@section('title', 'Detalhes da venda')
@section('page-title', 'Venda #' . $sale->id)

@section('content')
    <section class="panel-card">
        <div class="details-grid">
            <p><strong>Cliente:</strong> {{ $sale->customer_name ?: 'Consumidor final' }}</p>
            <p><strong>Pagamento:</strong> {{ $sale->payment_method }}</p>
            <p><strong>Responsavel:</strong> {{ $sale->user?->name ?: '-' }}</p>
            <p><strong>Desconto:</strong> R$ {{ number_format($sale->discount, 2, ',', '.') }}</p>
            <p><strong>Total:</strong> R$ {{ number_format($sale->total, 2, ',', '.') }}</p>
            <p><strong>Data:</strong> {{ \Illuminate\Support\Carbon::parse($sale->sale_date)->format('d/m/Y H:i') }}</p>
            <p class="full"><strong>Observacoes:</strong> {{ $sale->notes ?: '-' }}</p>
        </div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Produto</th><th>Quantidade</th><th>Preco unitario</th><th>Subtotal</th></tr></thead>
                <tbody>
                    @foreach ($sale->items as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>R$ {{ number_format($item->unit_price, 2, ',', '.') }}</td>
                            <td>R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
