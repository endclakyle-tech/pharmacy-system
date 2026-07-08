#!/bin/bash
echo "=== Running Migrations ==="
php artisan migrate --force || echo "Warning: Migration had issues, continuing..."

echo "=== Running Seeder ==="
php artisan db:seed --force || echo "Warning: Seeder had issues, continuing..."

echo "=== Starting Server on port ${PORT:-8000} ==="
php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
