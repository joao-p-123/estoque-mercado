# Deploy e banco MySQL

## Banco

1. Crie o banco `estoque_supermercado`
2. Configure o `.env` com `DB_CONNECTION=mysql`
3. Rode `php artisan migrate --seed`

## Producao

1. Rode `composer install --no-dev --optimize-autoloader`
2. Gere chave com `php artisan key:generate`
3. Aplique migracoes com `php artisan migrate --force`
4. Gere caches com:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Observacoes

- O DocumentRoot deve apontar para `public/`
- Se usar Apache/Nginx, garanta reescrita para `index.php`
- Para HTTPS, atualize `APP_URL`
