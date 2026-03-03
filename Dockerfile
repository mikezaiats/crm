# # ---------- base with PHP extensions ----------
# FROM php:8.4-fpm-alpine AS php-base

# # install system dependencies and PHP extensions for Laravel
# RUN apk add --no-cache \
#         unzip icu-dev oniguruma-dev libzip-dev libpng-dev freetype-dev libjpeg-turbo-dev \
#         autoconf g++ make hiredis-dev  linux-headers libbpf-dev postgresql-dev
# RUN pecl install redis
# RUN docker-php-ext-enable redis
# RUN docker-php-ext-configure gd --with-freetype --with-jpeg
# RUN docker-php-ext-install  pdo_mysql intl mbstring zip gd opcache bcmath sockets pdo_pgsql

# # working dir + ensure www-data exists with UID/GID 1000
# WORKDIR /var/www/html/
# # RUN usermod -u 1000 www-data || true && groupmod -g 1000 www-data || true

# ---------- composer builder ----------
# FROM php-base AS vendor-builder

FROM 183300739804.dkr.ecr.eu-central-1.amazonaws.com/php-fpm:8.4.1-alpine AS vendor-builder

ENV COMPOSER_ALLOW_SUPERUSER=1
ADD https://getcomposer.org/installer  installer
RUN php installer --install-dir=/usr/local/bin --filename=composer

# copy composer files first for cache efficiency
COPY composer.json composer.lock* ./

# install vendor deps WITHOUT scripts/autoloader (app files not present yet)
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --no-scripts --no-autoloader

# ---------- app final image ----------
FROM php-base AS app
WORKDIR /var/www/html/
RUN sed -i 's|^listen = .*|listen = /var/run/php/php-fpm.sock|' /usr/local/etc/php-fpm.d/docker.conf
RUN echo 'listen.mode = 0666' >> /usr/local/etc/php-fpm.d/docker.conf

###############

RUN echo -e \
  "upload_max_filesize=16M\npost_max_size=20M" \
  > /usr/local/etc/php/conf.d/uploads.ini


RUN sed -i \
  -e 's/^pm.max_children = .*/pm.max_children = 16/' \
  -e 's/^pm.start_servers = .*/pm.start_servers = 4/' \
  -e 's/^pm.min_spare_servers = .*/pm.min_spare_servers = 4/' \
  -e 's/^pm.max_spare_servers = .*/pm.max_spare_servers = 8/' \
  /usr/local/etc/php-fpm.d/www.conf


RUN grep -q '^pm.status_path' /usr/local/etc/php-fpm.d/www.conf \
 || echo 'pm.status_path = /status' >> /usr/local/etc/php-fpm.d/www.conf

RUN grep -q '^ping.path' /usr/local/etc/php-fpm.d/www.conf \
 || echo 'ping.path = /ping' >> /usr/local/etc/php-fpm.d/www.conf


RUN echo 'memory_limit=3G' > /usr/local/etc/php/conf.d/memory-limit.ini

##################
RUN echo 'opcache.validate_timestamps=0' >>   /usr/local/etc/php/conf.d/99-opcache.ini


# copy vendor from builder 1
COPY --from=vendor-builder --chown=82:82 /var/www/html/vendor ./vendor
# copy composer binary so we can dump autoload in final image
COPY --from=vendor-builder --chown=82:82 /usr/local/bin/composer /usr/local/bin/composer

# copy the rest of the application
#
#COPY --exclude=./.git --exclude=./.vscode --exclude=./.github --exclude=./Dockerfile --chown=82:82 . .

COPY --chown=82:82 . .


# set permissions for Laravel
RUN mkdir -p storage bootstrap/cache \
    # && chown -R www-data:www-data /var/www/html \
    && chmod -R ug+rwx storage bootstrap/cache

# # now that full app is present, generate optimized autoload (still skip scripts)
RUN composer dump-autoload --optimize --no-dev --no-interaction --no-scripts

# # php-fpm default port
EXPOSE 9000

# # simple healthcheck

# # drop to non-root
USER www-data
RUN php artisan storage:link

