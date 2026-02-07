FROM php:7.3-cli
WORKDIR /app
RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip curl zlib1g-dev libzip-dev \
  && docker-php-ext-install zip \
  && rm -rf /var/lib/apt/lists/*
RUN curl -sS https://getcomposer.org/installer | php -- --version=2.2.21 --install-dir=/usr/local/bin --filename=composer
