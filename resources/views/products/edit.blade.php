@extends('layouts.app')

@section('title', 'Editar produto')
@section('page-title', 'Editar produto')

@section('content')
    <section class="panel-card">
        <form method="POST" action="{{ route('products.update', $product) }}">
            @method('PUT')
            @include('partials.product-form')
        </form>
    </section>
@endsection
