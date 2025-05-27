FROM debian:11.11-slim

WORKDIR /var/www/html

COPY /tools/install_wp.sh /usr/bin/run.sh

RUN apt-get update -y && \
    DEBIAN_FRONTEND=noninteractive apt-get install -y --no-install-recommends \
      php-fpm php-mysql php-curl php-cli php-gd php-mbstring php-xml php-zip mariadb-server curl ca-certificates && \
    apt-get clean && rm -rf /var/lib/apt/lists/* && \
    mkdir -p /run/php 

RUN curl -o /usr/bin/wp https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar 
RUN chmod +x /usr/bin/wp &&  chmod +x /usr/bin/run.sh



CMD ["run.sh"]
