# Image de l'application pour Render (service web gratuit) : FrankenPHP sert les pages.
FROM dunglas/frankenphp:1-php8.4

RUN install-php-extensions pdo_sqlite intl zip opcache gd bcmath \
    && apt-get update && apt-get install -y --no-install-recommends curl git unzip ca-certificates \
    && curl -fsSL https://deb.nodesource.com/setup_24.x | bash - \
    && apt-get install -y --no-install-recommends nodejs \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

# Dépendances PHP (avec celles de développement : le seeder se sert de Faker), puis les pages compilées.
# Wayfinder a besoin de PHP pendant la compilation.
RUN composer install --optimize-autoloader --no-interaction \
    && cp .env.example .env && php artisan key:generate \
    && npm ci && npm run build \
    && rm -rf node_modules .env

COPY docker/start.sh /usr/local/bin/start.sh
# Sous Windows, un éditeur peut enregistrer start.sh avec des fins de ligne que Linux refuse : on les retire.
RUN sed -i 's/\r$//' /usr/local/bin/start.sh && chmod +x /usr/local/bin/start.sh

# Render retire aux conteneurs le droit d'écouter sur les ports sous 1024. Le binaire frankenphp de l'image
# réclame ce droit, et Render refuse alors de le lancer (« Operation not permitted »). On retire cette demande :
# l'application écoute sur le port 10000, elle n'en a pas besoin.
RUN setcap -r /usr/local/bin/frankenphp

CMD ["start.sh"]
