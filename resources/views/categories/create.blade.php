@extends('layouts.app')

@section('title', 'Nova categoria')
@section('page-title', 'Nova categoria')

@section('content')
    <section class="panel-card">
        <form method="POST" action="{{ route('categories.store') }}">
            @include('partials.category-form')
        </form>
    </section>
@endsection
