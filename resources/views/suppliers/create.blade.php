@extends('layouts.app')

@section('title', 'Novo fornecedor')
@section('page-title', 'Novo fornecedor')

@section('content')
    <section class="panel-card">
        <form method="POST" action="{{ route('suppliers.store') }}">
            @include('partials.supplier-form')
        </form>
    </section>
@endsection
