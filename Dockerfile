FROM richarvey/nginx-php-fpm:latest
RUN apk update && apk add --no-cache nodejs npm

COPY . .


# Configuration du serveur web et des logs
ENV SKIP_COMPOSER 1
ENV WEBROOT /var/www/html/public
ENV PHP_ERRORS_STDERR 1
ENV RUN_SCRIPTS 1
ENV REAL_IP_HEADER 1

# Configuration de laravel en production
ENV APP_ENV production
ENV APP_DEBUG false
ENV LOG_CHANNEL stderr
ENV COMPOSER_ALLOW_SUPERUSER 1
CMD ["/start.sh"]
