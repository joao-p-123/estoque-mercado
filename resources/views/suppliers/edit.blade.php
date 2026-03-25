@extends('layouts.app')

@section('title', 'Editar fornecedor')
@section('page-title', 'Editar fornecedor')

@section('content')
    <section class="panel-card">
        <form method="POST" action="{{ route('suppliers.update', $supplier) }}">
            @method('PUT')
            @include('partials.supplier-form')
        </form>
    </section>
@endsection
