@extends('layouts.app')

@section('title', 'Detalhes do fornecedor')
@section('page-title', $supplier->name)

@section('content')
    <section class="panel-card">
        <div class="details-grid">
            <p><strong>Documento:</strong> {{ $supplier->document ?: '-' }}</p>
            <p><strong>E-mail:</strong> {{ $supplier->email ?: '-' }}</p>
            <p><strong>Telefone:</strong> {{ $supplier->phone ?: '-' }}</p>
            <p><strong>Contato:</strong> {{ $supplier->contact_name ?: '-' }}</p>
            <p class="full"><strong>Endereco:</strong> {{ $supplier->address ?: '-' }}</p>
        </div>
        <h3>Produtos fornecidos</h3>
        <div class="stack-list">
            @forelse ($supplier->products as $product)
                <div class="list-item">
                    <strong>{{ $product->name }}</strong>
                    <span>SKU: {{ $product->sku }} | Estoque: {{ $product->stock }}</span>
                </div>
            @empty
                <p>Nenhum produto vinculado.</p>
            @endforelse
        </div>
    </section>
@endsection
