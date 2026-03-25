@extends('layouts.app')

@section('title', 'Categorias')
@section('page-title', 'Categorias')
@section('page-actions')
    @if (auth()->user()->isAdmin())
        <a class="button primary" href="{{ route('categories.create') }}">Nova categoria</a>
    @endif
@endsection

@section('content')
    <section class="panel-card">
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Nome</th><th>Descricao</th><th>Produtos</th><th></th></tr></thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description }}</td>
                            <td>{{ $category->products()->count() }}</td>
                            <td class="row-actions">
                                <a href="{{ route('categories.show', $category) }}">Ver</a>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('categories.edit', $category) }}">Editar</a>
                                @endif
                                @if (auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-button">Excluir</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Nenhuma categoria cadastrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $categories->links() }}
    </section>
@endsection
