# Billetterie

## Membres
- Midori Baskara
- Pierre Peschard

## Installation
git clone URL
cd billetterie
composer install
Copier .env en .env.local et adapter DATABASE_URL
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
symfony serve