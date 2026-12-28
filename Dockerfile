FROM dunglas/frankenphp:1-php8.4-bookworm
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && install-php-extensions intl zip pdo_pgsql

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY --from=node:22-bookworm-slim /usr/local/bin/node /usr/local/bin/node
COPY --from=node:22-bookworm-slim /usr/local/lib/node_modules /usr/local/lib/node_modules
RUN ln -s /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm

WORKDIR /app
COPY . .
RUN mkdir -p storage/framework/cache storage/framework/sessions \
    storage/framework/views bootstrap/cache \
 && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
 && npm ci && npm run build && rm -rf node_modules

COPY Caddyfile /etc/frankenphp/Caddyfile
RUN chown -R www-data:www-data storage bootstrap/cache /config/caddy /data/caddy

USER www-data
EXPOSE 8080
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]