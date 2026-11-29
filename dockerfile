FROM php:8.4-apache

# RUN 

COPY /src/infrastructure/index.php /var/www/html/index.php
COPY /src/infrastructure/articlePage.php /var/www/html/articlePage.php
COPY /src/infrastructure/commentsPage.php /var/www/html/commentsPage.php
COPY /src/infrastructure/signUpLogInPage.php /var/www/html/signUpLogInPage.php
COPY /src/infrastructure/style.css /var/www/html/style.css