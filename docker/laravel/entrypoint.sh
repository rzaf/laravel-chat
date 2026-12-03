#!/usr/bin/env bash
set -e

echo "Waiting for database..."
until php -r "try { new PDO('mysql:host=database;port=3306;dbname=' . getenv('DB_DATABASE'), getenv('DB_USERNAME'), getenv('DB_PASSWORD')); exit(0); } catch (\Exception \$e) { exit(1); }"; do
  echo "Database is unavailable - sleeping..."
  sleep 2
done
echo "Database is up and running!"

if [ ! -f "vendor/autoload.php" ]; then
    echo "Installing composer dependencies..."
    composer install --no-interaction --prefer-dist
fi

# Ensure storage and bootstrap/cache permissions are correct
mkdir -p storage/framework/{sessions,views,cache,testing}
chmod -R 775 storage bootstrap/cache

exec "$@"
