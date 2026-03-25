@extends('layouts.app')

@section('title', 'Movimentacoes')
@section('page-title', 'Movimentacoes de estoque')
@section('page-actions')
    <a class="button primary" href="{{ route('stock-movements.create') }}">Nova movimentacao</a>
@endsection

@section('content')
    <section class="panel-card">
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Produto</th><th>Tipo</th><th>Quantidade</th><th>Motivo</th><th>Data</th></tr></thead>
                <tbody>
                    @forelse ($movements as $movement)
                        <tr>
                            <td>{{ $movement->product->name }}</td>
                            <td>{{ ucfirst($movement->type) }}</td>
                            <td>{{ $movement->quantity }} {{ $movement->product->unit }}</td>
                            <td>{{ $movement->reason }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($movement->movement_date)->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Nenhuma movimentacao registrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $movements->links() }}
    </section>
@endsection
