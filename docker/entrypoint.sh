#!/bin/bash

# Exit on error
set -e

# Function to check database connection
wait_for_db() {
    echo "Checking database connection..."
    # Simple wait loop or could use php artisan db:monitor
    # For now, we rely on the app to handle connection retries or just wait a bit
    sleep 5
}

echo "🚀 Starting Ariba SOC Admin Container..."

# Ensure storage permissions
echo "🔧 Fixing permissions..."
# chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
# chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Wait for DB (Optional, can be improved)
wait_for_db

# Run migrations if needed (Optional, depending on dev/prod)
# echo "🗄️ Running Migrations..."
# php artisan migrate --force

echo "✅ Initialization Complete. Starting Supervisord..."

# Use the command passed to docker run (which is supervisord from docker-compose)
exec "$@"
