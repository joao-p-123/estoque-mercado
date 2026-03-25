@extends('layouts.app')

@section('title', 'Novo produto')
@section('page-title', 'Novo produto')

@section('content')
    <section class="panel-card">
        <form method="POST" action="{{ route('products.store') }}">
            @include('partials.product-form')
        </form>
    </section>
@endsection
