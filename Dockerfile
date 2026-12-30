FROM php:8.3-apache
COPY index.html style.css validation.js jquery.min.js process.php /var/www/html/
EXPOSE 80
