FROM debian:11.11-slim

WORKDIR /var/www/html

COPY /tools/install_wp.sh /usr/bin/run.sh

RUN apt-get update -y && \
    DEBIAN_FRONTEND=noninteractive apt-get install  \
    php-fpm php-mysql php-curl php-cli php-gd php-mbstring php-xml php-zip mariadb-server curl ca-certificates  php-redis -y --no-install-recommends && \
    apt-get clean && rm -rf /var/lib/apt/lists/* && \
    mkdir -p /run/php

RUN chmod +x /usr/bin/run.sh
EXPOSE 9000

CMD ["/usr/bin/run.sh"]
