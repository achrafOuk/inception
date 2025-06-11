FROM debian:11.11-slim

WORKDIR /var/www/html

COPY /tools/install_wp.sh /usr/bin/run.sh

RUN apt-get upgrade -y && \
    DEBIAN_FRONTEND=noninteractive apt-get install -y  \
    curl php7.4-fpm \
    php7.4-mysqli php7.4-curl php7.4-xml \
     mariadb-client  \
    php7.4-mbstring   &&\
    apt-get clean && rm -rf /var/lib/apt/lists/* && \
    mkdir -p /run/php 

# RUN curl -o /usr/bin/wp https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar 
# RUN chmod +x /usr/bin/wp &&  chmod +x /usr/bin/run.sh

RUN chmod +x /usr/bin/run.sh
EXPOSE 9000


CMD ["/usr/bin/run.sh"]
