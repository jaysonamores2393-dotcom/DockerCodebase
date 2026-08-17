FROM devilbox/php-fpm:8.2-work

# Install PHP extensions needed for MySQL access and JSON/cURL for
# the microservice API calls (fetch_api.php uses cURL to reach the
# Course Directory microservice).
USER root

RUN docker-php-ext-install pdo pdo_mysql mysqli \
    && docker-php-ext-enable pdo_mysql mysqli

# cURL and JSON are bundled with the base image, but make sure
# they're enabled.
RUN php -m | grep -i curl || (apt-get update && apt-get install -y libcurl4-openssl-dev \
    && docker-php-ext-install curl && docker-php-ext-enable curl)

WORKDIR /var/www

EXPOSE 9000

USER devilbox
