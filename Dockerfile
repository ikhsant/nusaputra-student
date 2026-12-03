# Dokploy build (vendor/node_modules selalu dibangun ulang di image)
FROM node:22-alpine AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm ci --no-audit --no-fund
COPY . .
RUN npm run build

FROM serversideup/php:8.4-fpm-nginx
USER root
# Cloudflare -> Traefik terminates TLS; Laravel melihat semua request sebagai HTTPS
RUN install-php-extensions intl \
 && sed -i 's/^fastcgi_param  *HTTPS .*/fastcgi_param  HTTPS on;/' /etc/nginx/fastcgi_params
ENV PHP_DATE_TIMEZONE=Asia/Jakarta PHP_OPCACHE_ENABLE=1 PHP_MEMORY_LIMIT=256M \
    AUTORUN_ENABLED=true AUTORUN_LARAVEL_MIGRATION=false AUTORUN_LARAVEL_STORAGE_LINK=true
COPY --chown=www-data:www-data . /var/www/html
COPY --from=frontend --chown=www-data:www-data /app/public/build /var/www/html/public/build
COPY docker/nginx-security.conf /etc/nginx/server-opts.d/zz-app-security.conf
RUN rm -rf docker Dockerfile public/storage public/hot \
 && mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache
USER www-data
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress
