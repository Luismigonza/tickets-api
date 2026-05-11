FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    git curl zip unzip gnupg2 apt-transport-https ca-certificates

# Drivers de SQL Server
RUN curl -sSL https://packages.microsoft.com/keys/microsoft.asc \
        | gpg --dearmor -o /usr/share/keyrings/microsoft-prod.gpg \
    && curl -sSL https://packages.microsoft.com/config/debian/12/prod.list \
        | sed 's/signed-by=\/etc\/apt\/trusted.gpg.d\/microsoft.asc/signed-by=\/usr\/share\/keyrings\/microsoft-prod.gpg/' \
        > /etc/apt/sources.list.d/mssql-release.list \
    && apt-get update \
    && ACCEPT_EULA=Y apt-get install -y msodbcsql18 unixodbc-dev \
    && pecl install sqlsrv pdo_sqlsrv \
    && docker-php-ext-enable sqlsrv pdo_sqlsrv

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

CMD ["php-fpm"]
