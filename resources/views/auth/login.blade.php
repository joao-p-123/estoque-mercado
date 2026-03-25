<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Estoque SuperMercado</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body.auth-body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #ffffff;
        }

        .auth-shell.compact {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .auth-card-green {
            width: min(420px, 100%);
            padding: 32px;
            border-radius: 24px;
            background: linear-gradient(180deg, #1c7c54, #166043);
            color: #ffffff;
            box-shadow: 0 24px 45px rgba(22, 96, 67, 0.22);
        }

        .auth-card-green h1 {
            margin: 0 0 10px;
            font-size: 2rem;
        }

        .auth-subtitle {
            margin: 0 0 22px;
            color: rgba(255, 255, 255, 0.84);
            line-height: 1.6;
        }

        .eyebrow.light {
            color: #d9f7df;
        }

        .auth-card-green label,
        .auth-card-green .remember-row span {
            color: #ffffff;
        }

        .auth-card-green input {
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: #ffffff;
            color: #1f2937;
        }

        .auth-card-green .button.primary {
            width: 100%;
            justify-content: center;
            background: #ffffff;
            color: #0f5132;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .remember-row input {
            width: auto;
        }

        .demo-box.compact {
            margin-top: 20px;
            padding: 16px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.1);
            display: grid;
            gap: 6px;
            color: rgba(255, 255, 255, 0.9);
        }

        .demo-box.compact strong {
            color: #ffffff;
        }
    </style>
</head>
<body class="auth-body">
    <main class="auth-shell compact">
        <section class="auth-card auth-card-green">
            <p class="eyebrow light">Acesso</p>
            <h1>Entrar no sistema</h1>
            <p class="auth-subtitle">Use seu e-mail e senha para acessar o controle de estoque.</p>
            @if ($errors->any())
                <div class="alert error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="form-grid">
                    <label class="full">
                        E-mail
                        <input type="email" name="email" value="{{ old('email') }}" required>
                    </label>
                    <label class="full">
                        Senha
                        <input type="password" name="password" required>
                    </label>
                    <label class="remember-row full">
                        <input type="checkbox" name="remember" value="1">
                        <span>Manter conectado</span>
                    </label>
                </div>
                <div class="form-actions">
                    <button class="button primary" type="submit">Acessar sistema</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
