#!/bin/bash

# Exit immediately if a command exits with a non-zero status.
set -e

# Role of this script:
# 1. Check if the application needs its one-time setup (like key generation).
# 2. Run database migrations.
# 3. Optimize the application for production.
# 4. Hand off execution to the main container process (CMD).

# Check if the .env file exists, if not, copy the example
cp .env.example .env

# Wait for the database to be ready (optional but recommended)
# This part requires you to have `netcat` or another tool installed.
# while ! nc -z db 5432; do
#   echo "Waiting for database..."
#   sleep 1
# done

# Run database migrations. The --force flag is important for non-interactive environments.
echo "Running database migrations..."
# php artisan migrate --force

# Clear any previous cached configurations and then cache them for performance.
# This is crucial for a production environment.
echo "Optimizing application..."
php artisan key:generate
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
composer clear-cache
composer dump-autoload
php artisan optimize
php artisan config:cache

touch /var/www/storage/logs/worker.log
touch /var/www/storage/logs/laravel-serve.log
chown www-data:www-data /var/www/storage/logs/*.log
truncate -s 0 /var/www/storage/logs/laravel.log

echo "Starting Supervisor (managing both Web and Queue)..."
# Supervisor uses the config file to start BOTH artisan serve AND queue:work
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf

# Finally start the Laravel server
# echo "Starting Laravel development server..."
# php artisan serve --host=0.0.0.0 --port=8005



