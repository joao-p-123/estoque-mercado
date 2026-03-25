@extends('layouts.app')

@section('title', 'Produtos')
@section('page-title', 'Produtos')
@section('page-actions')
    @if (auth()->user()->isAdmin())
        <a class="button primary" href="{{ route('products.create') }}">Novo produto</a>
    @endif
@endsection

@section('content')
    <section class="panel-card">
        <form method="GET" class="inline-form">
            <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nome, SKU ou codigo de barras">
            <button class="button primary" type="submit">Buscar</button>
        </form>
    </section>

    <section class="panel-card">
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Produto</th><th>Categoria</th><th>Fornecedor</th><th>Preco</th><th>Estoque</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->name }}<br><small>{{ $product->sku }}</small></td>
                            <td>{{ $product->category->name }}</td>
                            <td>{{ $product->supplier->name }}</td>
                            <td>R$ {{ number_format($product->sale_price, 2, ',', '.') }}</td>
                            <td>{{ $product->stock }} {{ $product->unit }}</td>
                            <td><span class="badge {{ $product->status ? 'success' : 'muted' }}">{{ $product->status ? 'Ativo' : 'Inativo' }}</span></td>
                            <td class="row-actions">
                                <a href="{{ route('products.show', $product) }}">Ver</a>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('products.edit', $product) }}">Editar</a>
                                @endif
                                @if (auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('products.destroy', $product) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-button">Excluir</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7">Nenhum produto cadastrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $products->links() }}
    </section>
@endsection
