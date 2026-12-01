FROM php:8.4-apache


# Source - https://stackoverflow.com/a/58694421
# Posted by ybenhssaien, modified by community. See post 'Timeline' for change history
# Retrieved 2026-12-01, License - CC BY-SA 4.0

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libxml2-dev \
    libonig-dev \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install zip dom mbstring xml


COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer


COPY composer.json /var/www/html/composer.json
COPY /src/domain /var/www/html/domain
COPY /src/interfaces /var/www/html/interfaces
COPY /src/useCases /var/www/html/useCases
COPY /src/infrastructure /var/www/html/infrastructure
COPY /src/infrastructure/html /var/www/html

RUN composer install --no-interaction --no-dev --optimize-autoloader
RUN composer dump-autoload --optimize



# COPY /src/infrastructure/index.php /var/www/html/index.php
# COPY /src/infrastructure/articlePage.php /var/www/html/articlePage.php
# COPY /src/infrastructure/commentsPage.php /var/www/html/commentsPage.php
# COPY /src/infrastructure/signUpLogInPage.php /var/www/html/signUpLogInPage.php
# COPY /src/infrastructure/style.css /var/www/html/style.css
