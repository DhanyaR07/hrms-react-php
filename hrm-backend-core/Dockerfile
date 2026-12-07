FROM php:8.2-apache

RUN a2enmod rewrite \
    && apt-get update && apt-get install -y ca-certificates \
    && docker-php-ext-install pdo pdo_mysql mysqli \
    && sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

CMD ["bash", "-c", "php -r 'foreach(getenv() as $k=>$v){ if(preg_match(\"/^(APP_|CORS_|DB_|JWT_|SESSION_)/\",$k)) echo $k.\"=\".chr(39).str_replace(chr(39),\"\",$v).chr(39).\"\\n\"; }' > /var/www/html/.env && apache2-foreground"]