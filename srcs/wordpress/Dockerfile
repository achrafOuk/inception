FROM debian:11.11-slim

WORKDIR /var/www/html

COPY /tools/install_wp.sh /usr/bin/run.sh

RUN apt-get update -y && \
    DEBIAN_FRONTEND=noninteractive apt-get install  \
    php-fpm php-mysql php-curl php-cli php-gd php-mbstring php-xml php-zip mariadb-server curl ca-certificates  -y --no-install-recommends && \
    apt-get clean && rm -rf /var/lib/apt/lists/* && \
    mkdir -p /run/php


# COPY /tools/www.conf /etc/php/7.4/fpm/pool.d/www.conf

# RUN curl -o /usr/bin/wp https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar 
# RUN chmod +x /usr/bin/wp &&  chmod +x /usr/bin/run.sh

RUN chmod +x /usr/bin/run.sh
EXPOSE 9000


CMD ["/usr/bin/run.sh"]
