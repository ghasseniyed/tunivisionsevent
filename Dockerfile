FROM php:8.2-apache

RUN apt-get update && apt-get install -y libzip-dev unzip && docker-php-ext-install zip
RUN a2enmod rewrite headers

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's#DocumentRoot /var/www/html#DocumentRoot ${APACHE_DOCUMENT_ROOT}#g' /etc/apache2/sites-available/000-default.conf     && sed -ri -e 's#<Directory /var/www/>#<Directory ${APACHE_DOCUMENT_ROOT}/>#g' /etc/apache2/apache2.conf

COPY . /var/www/html

RUN php -r "copy('https://getcomposer.org/installer','composer-setup.php');"     && php composer-setup.php --install-dir=/usr/local/bin --filename=composer     && composer install --no-dev --prefer-dist --working-dir=/var/www/html

RUN mkdir -p /var/www/html/storage/db /var/www/html/storage/submissions /var/www/html/storage/logs /var/www/html/storage/security     && chown -R www-data:www-data /var/www/html/storage

EXPOSE 80
