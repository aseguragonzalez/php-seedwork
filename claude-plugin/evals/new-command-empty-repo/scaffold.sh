#!/usr/bin/env bash
# An empty PHP project that depends on the package, so the docs are in vendor/. Needs PHP 8.4+ and Composer.
set -euo pipefail
cat > composer.json <<'JSON'
{
  "name": "acme/customers",
  "type": "project",
  "require": { "php": "^8.4" },
  "autoload": { "psr-4": { "Customers\\": "src/" } }
}
JSON
composer require --quiet --no-interaction aseguragonzalez/php-seedwork
