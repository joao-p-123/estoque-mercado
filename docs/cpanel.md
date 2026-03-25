# Deploy final em cPanel

## Estrutura recomendada

- Aplicacao Laravel completa: `/home/SEU_USUARIO/laravel/controle-gastos`
- Raiz publica do dominio: `/home/SEU_USUARIO/public_html`

Copie apenas o conteudo da pasta `public/` para `public_html`.

## index.php do public_html

Troque `SEU_USUARIO` pelo usuario real do cPanel:

```php
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = '/home/SEU_USUARIO/laravel/controle-gastos/storage/framework/maintenance.php')) {
    require $maintenance;
}

require '/home/SEU_USUARIO/laravel/controle-gastos/vendor/autoload.php';

$app = require_once '/home/SEU_USUARIO/laravel/controle-gastos/bootstrap/app.php';

$app->handleRequest(Request::capture());
```

## .env de producao

```env
APP_NAME="Estoque SuperMercado"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://seu-dominio.com
APP_TIMEZONE=America/Sao_Paulo

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=nome_do_banco
DB_USERNAME=usuario_do_banco
DB_PASSWORD=senha_do_banco
```

## Comandos

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force --seed
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Permissoes

- `storage/`
- `bootstrap/cache/`

## Checklist

- Banco MySQL criado
- `.env` configurado
- `vendor/` instalado
- `public_html/index.php` ajustado
- Dominio apontando para `public_html`
- HTTPS ativo
