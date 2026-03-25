<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Estoque SuperMercado')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="page-shell">
        <aside class="sidebar">
            <div>
                <p class="eyebrow">Sistema</p>
                <h1>Estoque SuperMercado</h1>
                <p class="sidebar-copy">Controle compras, reposicao, vendas e produtos em um unico painel.</p>
            </div>

            <div class="user-card">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ auth()->user()->isAdmin() ? 'Administrador' : 'Operador' }}</span>
                <small>{{ auth()->user()->email }}</small>
            </div>

            <nav class="nav-links">
                <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Painel</a>
                <a href="{{ route('products.index') }}" @class(['active' => request()->routeIs('products.*')])>Produtos</a>
                <a href="{{ route('categories.index') }}" @class(['active' => request()->routeIs('categories.*')])>Categorias</a>
                <a href="{{ route('suppliers.index') }}" @class(['active' => request()->routeIs('suppliers.*')])>Fornecedores</a>
                <a href="{{ route('stock-movements.index') }}" @class(['active' => request()->routeIs('stock-movements.*')])>Movimentacoes</a>
                <a href="{{ route('sales.index') }}" @class(['active' => request()->routeIs('sales.*')])>Vendas</a>
                <a href="{{ route('reports.index') }}" @class(['active' => request()->routeIs('reports.*')])>Relatorios</a>
            </nav>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="button">Sair</button>
            </form>
        </aside>

        <main class="content">
            <header class="topbar">
                <div>
                    <p class="eyebrow">Operacao diaria</p>
                    <h2>@yield('page-title', 'Painel')</h2>
                </div>
                <div class="actions">
                    @yield('page-actions')
                </div>
            </header>

            @if (session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert error">
                    <strong>Corrija os campos abaixo:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
