#!/bin/bash
set -e

# Port configuration for Render (Render sets $PORT, default to 80 if unset)
PORT="${PORT:-80}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf

# Check if external DB_HOST is provided
if [ -z "$DB_HOST" ] || [ "$DB_HOST" = "127.0.0.1" ] || [ "$DB_HOST" = "localhost" ]; then
    echo "===> Menggunakan internal MariaDB database..."
    
    # Start MariaDB service
    service mariadb start

    # Wait for MariaDB to be ready
    for i in {1..30}; do
        if mysqladmin ping -u root --silent; then
            break
        fi
        sleep 1
    done

    # Check if umkm_jahit database already initialized
    DB_EXISTS=$(mysql -u root -e "SHOW DATABASES LIKE 'umkm_jahit';" | grep "umkm_jahit" || true)
    if [ -z "$DB_EXISTS" ]; then
        echo "===> Menginisialisasi database umkm_jahit dari database.sql..."
        mysql -u root -e "CREATE DATABASE IF NOT EXISTS umkm_jahit CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
        if [ -f /var/www/html/database.sql ]; then
            mysql -u root umkm_jahit < /var/www/html/database.sql
            echo "===> Berhasil import database.sql!"
        fi
    fi
else
    echo "===> Terdeteksi konfigurasi external DB_HOST: $DB_HOST"
fi

echo "===> Menjalankan Apache Web Server pada port ${PORT}..."
exec apache2-foreground

