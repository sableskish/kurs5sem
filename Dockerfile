FROM php:8.3-cli

WORKDIR /app

COPY . /app

EXPOSE 8000

CMD ["sh", "-c", "[ -f database/shop.db ] || php database/init.php; php -S 0.0.0.0:8000 -t public"]
