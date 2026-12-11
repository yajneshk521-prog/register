FROM php:8.3-apache
COPY . /var/www/html/
RUN rm -f /var/www/html/Dockerfile /var/www/html/README.md
EXPOSE 80
