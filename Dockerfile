FROM php:8.2-apache

# Activer les extensions PDO SQLite
RUN docker-php-ext-install pdo pdo_sqlite \
    && docker-php-ext-enable pdo pdo_sqlite

# Activer mod_rewrite
RUN a2enmod rewrite

# Copier la configuration Apache
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

# Copier le code source
COPY src/ /var/www/html/

# Créer le dossier data/ et lui donner les droits d'écriture
RUN mkdir -p /var/www/html/data \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && chmod 775 /var/www/html/data

EXPOSE 80
