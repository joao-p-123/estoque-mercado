@extends('layouts.app')

@section('title', 'Fornecedores')
@section('page-title', 'Fornecedores')
@section('page-actions')
    @if (auth()->user()->isAdmin())
        <a class="button primary" href="{{ route('suppliers.create') }}">Novo fornecedor</a>
    @endif
@endsection

@section('content')
    <section class="panel-card">
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Nome</th><th>Contato</th><th>Telefone</th><th></th></tr></thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr>
                            <td>{{ $supplier->name }}</td>
                            <td>{{ $supplier->contact_name ?: '-' }}</td>
                            <td>{{ $supplier->phone ?: '-' }}</td>
                            <td class="row-actions">
                                <a href="{{ route('suppliers.show', $supplier) }}">Ver</a>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('suppliers.edit', $supplier) }}">Editar</a>
                                @endif
                                @if (auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-button">Excluir</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Nenhum fornecedor cadastrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $suppliers->links() }}
    </section>
@endsection
