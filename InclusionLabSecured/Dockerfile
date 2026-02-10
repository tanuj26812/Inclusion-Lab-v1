FROM php:7.4-apache
WORKDIR /var/www/html
COPY app/ /var/www/html/
# secure php settings inside container
RUN echo "allow_url_fopen = Off"  >> /usr/local/etc/php/conf.d/security.ini \
 && echo "allow_url_include = Off" >> /usr/local/etc/php/conf.d/security.ini \
 && echo "open_basedir = /var/www/html" >> /usr/local/etc/php/conf.d/security.ini
EXPOSE 80
FROM php:7.4-apache
WORKDIR /var/www/html
COPY app/ /var/www/html/
# Secure PHP settings
RUN echo "allow_url_fopen = Off"  >> /usr/local/etc/php/conf.d/security.ini \
 && echo "allow_url_include = Off" >> /usr/local/etc/php/conf.d/security.ini \
 && echo "open_basedir = /var/www/html" >> /usr/local/etc/php/conf.d/security.ini
EXPOSE 80
