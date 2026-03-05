#!/bin/bash
set -e

# Run default apache process in the background
apache2-foreground &

# Wait for database to be ready (optional: adjust host/user/pass)
echo "Waiting for database..."
until php -r "try { new PDO('mysql:host=${DB_HOST};dbname=${DB_DATABASE}', '${DB_USERNAME}', '${DB_PASSWORD}'); echo 'DB ready'; } catch (Exception \$e) { exit(1); }"; do
  sleep 3
done

# Run migrations + seeder
php artisan migrate:refresh --seed --force

# Keep container running with apache
wait -n
