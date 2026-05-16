#!/bin/sh
set -e

# Run composer install if vendor directory is missing
if [ ! -d "vendor" ]; then
    echo "Vendor directory not found, installing dependencies..."
    composer install --no-interaction --optimize-autoloader
fi

# Start the PHP built-in server
exec php -S 0.0.0.0:8000 -t public
