#!/bin/bash
set -euo pipefail

PORT="${PORT:-80}"

sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf

php bin/console cache:clear --env=prod --no-warmup
php bin/console cache:warmup --env=prod
php bin/console doctrine:migrations:migrate --no-interaction --env=prod
php bin/console app:seed-referentials --no-interaction --env=prod

chown -R www-data:www-data var

exec docker-php-entrypoint "$@"
