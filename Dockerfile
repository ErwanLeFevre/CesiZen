# ─────────────────────────────────────────────
# Stage 1 : dépendances Composer (builder)
# ─────────────────────────────────────────────
FROM composer:2.7 AS composer-builder

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-scripts \
    --no-autoloader \
    --prefer-dist \
    --ignore-platform-reqs

COPY . .
RUN composer dump-autoload --optimize --no-dev

# ─────────────────────────────────────────────
# Stage 2 : image de production PHP 8.2 + FPM
# ─────────────────────────────────────────────
FROM php:8.2-fpm-alpine AS production

LABEL maintainer="CESIZen Team"
LABEL version="1.0"
LABEL description="CESIZen - Application de santé mentale"

# Extensions PHP nécessaires
RUN apk add --no-cache \
    postgresql-dev \
    icu-dev \
    libzip-dev \
    oniguruma-dev \
    && docker-php-ext-install \
        pdo \
        pdo_pgsql \
        intl \
        zip \
        opcache \
        mbstring \
    && docker-php-ext-enable opcache

# Configuration OPcache optimisée production
RUN echo "opcache.enable=1" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.memory_consumption=256" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.max_accelerated_files=20000" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.validate_timestamps=0" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.save_comments=1" >> /usr/local/etc/php/conf.d/opcache.ini

# Utilisateur non-root pour la sécurité
RUN addgroup -g 1000 -S cesizen && adduser -u 1000 -S cesizen -G cesizen

WORKDIR /var/www/cesizen

# Copie depuis le builder
COPY --from=composer-builder --chown=cesizen:cesizen /app .

# Répertoires var (cache, logs)
RUN mkdir -p var/cache var/log public/uploads \
    && chown -R cesizen:cesizen var/ public/uploads

USER cesizen

EXPOSE 9000

CMD ["php-fpm"]
