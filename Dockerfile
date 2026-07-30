FROM php:8.2-fpm-alpine

RUN apk add --no-cache nginx

WORKDIR /var/www/html

COPY . /var/www/html/
COPY nginx.conf /etc/nginx/nginx.conf
COPY default.conf /etc/nginx/conf.d/default.conf

RUN mkdir -p /run/nginx /var/log/nginx /var/lib/nginx /var/www/html && \
    chown -R www-data:www-data /var/www/html /run/nginx /var/log/nginx /var/lib/nginx

EXPOSE 80

CMD ["sh", "-c", "php-fpm -D && nginx -g 'daemon off;'" ]
