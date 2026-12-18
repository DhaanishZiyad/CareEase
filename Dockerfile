# syntax=docker/dockerfile:1
#
# CareEase on Railway: one container, PHP built-in server, SQLite database on a Railway volume.
# Stage 1 builds the Vite/Tailwind assets, stage 2 is the PHP runtime.

# ---- Stage 1: front-end assets ----------------------------------------------------------
FROM node:22-slim AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js postcss.config.js tailwind.config.js ./
COPY resources ./resources
RUN npm run build

# ---- Stage 2: PHP runtime ---------------------------------------------------------------
FROM php:8.3-cli-bookworm
RUN apt-get update \
 && apt-get install -y --no-install-recommends git unzip \
 && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --no-scripts --no-autoloader --prefer-dist

COPY . .
COPY --from=assets /app/public/build ./public/build

RUN sed -i 's/\r$//' docker/start.sh \
 && chmod +x docker/start.sh \
 && composer dump-autoload --optimize --no-dev --no-interaction --no-scripts \
 && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
 && chmod -R ug+rwx storage bootstrap/cache

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr

EXPOSE 8080
CMD ["./docker/start.sh"]
