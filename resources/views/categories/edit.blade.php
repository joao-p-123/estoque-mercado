@extends('layouts.app')

@section('title', 'Editar categoria')
@section('page-title', 'Editar categoria')

@section('content')
    <section class="panel-card">
        <form method="POST" action="{{ route('categories.update', $category) }}">
            @method('PUT')
            @include('partials.category-form')
        </form>
    </section>
@endsection
