# Gunakan PHP 8.2 dengan Apache resmi berbasis Debian
FROM php:8.2-apache

# Hindari interaksi prompt apt
ENV DEBIAN_FRONTEND=noninteractive

# 1. Update dan install dependensi sistem (MariaDB, GD libraries, curl, zip)
RUN apt-get update && apt-get install -y --no-install-recommends \
    mariadb-server \
    mariadb-client \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libwebp-dev \
    libzip-dev \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# 2. Konfigurasi dan install PHP Extensions (GD dengan WebP/JPEG/Freetype, PDO MySQL, Exif)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
    pdo \
    pdo_mysql \
    gd \
    exif

# 3. Konfigurasi MariaDB agar sangat hemat memori (sesuai limit 512MB RAM Render)
RUN mkdir -p /etc/mysql/mariadb.conf.d \
    && echo "[mysqld]\nperformance_schema = OFF\ninnodb_buffer_pool_size = 32M\nkey_buffer_size = 8M\nmax_connections = 25\nskip-log-bin" > /etc/mysql/mariadb.conf.d/99-lean.cnf

# 4. Aktifkan modul Apache Rewrite dan konfigurasi AllowOverride All
RUN a2enmod rewrite \
    && sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# 5. Salin kode aplikasi ke direktori web Apache
WORKDIR /var/www/html
COPY . /var/www/html/

# 6. Setup izin akses folder upload
RUN mkdir -p /var/www/html/assets/uploads/products \
    /var/www/html/assets/uploads/services \
    /var/www/html/assets/uploads/references \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/assets/uploads

# 7. Setup entrypoint script
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80 10000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

