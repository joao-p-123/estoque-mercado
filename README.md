# Estoque SuperMercado

Sistema completo de estoque de supermercado feito com PHP, Laravel, HTML, CSS e JavaScript.

## Recursos

- Login com perfis `admin` e `operator`
- Dashboard com indicadores do estoque
- Cadastro de produtos, categorias e fornecedores
- Movimentacoes de entrada, saida e ajuste
- Vendas com calculo automatico no navegador
- Relatorios de vendas, faturamento, movimentacoes e estoque baixo

## Rodando com SQLite

```bash
composer install --no-dev
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve --host=127.0.0.1 --port=8000
```

Acesse: [http://127.0.0.1:8000](http://127.0.0.1:8000)

## Criando o primeiro usuario

Crie o primeiro administrador manualmente com:

```bash
php artisan tinker
```

```php
\App\Models\User::create([
    'name' => 'Administrador',
    'email' => 'seu-email@exemplo.com',
    'role' => 'admin',
    'password' => 'sua-senha-segura',
]);
```

## Rodando com MySQL

Atualize o `.env` com algo como:

```env
APP_NAME="Estoque SuperMercado"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://seu-dominio.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=estoque_supermercado
DB_USERNAME=root
DB_PASSWORD=sua_senha
```

Depois execute:

```bash
php artisan config:clear
php artisan migrate --seed
```

## Checklist de deploy

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force --seed
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Em producao, use servidor web apontando para a pasta `public/` e configure:

- PHP 8.3+
- extensoes `pdo_mysql` ou `pdo_sqlite`
- `session` e `cache` funcionando
- `APP_DEBUG=false`
- permissao de escrita em `storage/` e `bootstrap/cache/`
