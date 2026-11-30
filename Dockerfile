# ============================================================
#  Image de production pour Railway (PHP 8.2 + Apache)
#  La racine web est public/ ; Railway fournit le port via $PORT.
# ============================================================
FROM php:8.2-apache

# Extension MySQL (PDO) — cURL est déjà incluse dans l'image (utilisée par Stripe)
RUN docker-php-ext-install pdo_mysql \
 && a2enmod rewrite headers

# Racine web = public/ et autorise les .htaccess (réécriture d'URL)
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf \
 && echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Limites d'upload (vignettes / documents de cours)
RUN { echo "upload_max_filesize=20M"; echo "post_max_size=25M"; echo "expose_php=Off"; } \
    > /usr/local/etc/php/conf.d/app.ini

COPY . /var/www/html/

# Dossiers d'upload accessibles en écriture par Apache
RUN mkdir -p public/assets/uploads/thumbnails public/assets/uploads/documents \
 && chown -R www-data:www-data public/assets/uploads

# Railway impose le port d'écoute via la variable PORT
CMD ["sh", "-c", "sed -i \"s/Listen 80$/Listen ${PORT:-80}/\" /etc/apache2/ports.conf && sed -i \"s/:80>/:${PORT:-80}>/\" /etc/apache2/sites-available/000-default.conf && chown -R www-data:www-data public/assets/uploads && php database/init.php; exec apache2-foreground"]
