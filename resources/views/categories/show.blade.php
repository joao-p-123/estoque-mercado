@extends('layouts.app')

@section('title', 'Detalhes da categoria')
@section('page-title', $category->name)

@section('content')
    <section class="panel-card">
        <p><strong>Descricao:</strong> {{ $category->description ?: 'Nao informada' }}</p>
        <h3>Produtos vinculados</h3>
        <div class="stack-list">
            @forelse ($category->products as $product)
                <div class="list-item">
                    <strong>{{ $product->name }}</strong>
                    <span>Estoque: {{ $product->stock }} {{ $product->unit }}</span>
                </div>
            @empty
                <p>Nenhum produto vinculado.</p>
            @endforelse
        </div>
    </section>
@endsection
