FROM debian:11.11-slim

RUN apt-get update -y && \
    DEBIAN_FRONTEND=noninteractive apt-get install php-fpm php-mysql php-curl php-cli php-gd php-mbstring php-xml php-zip adminer -y --no-install-recommends && \
    apt-get clean   && \
    rm -rf /var/lib/apt/lists/* 

RUN mv /usr/share/adminer/adminer.php  /usr/share/adminer/index.php 

CMD ["php", "-S", "0.0.0.0:80", "-t", "/usr/share/adminer/"]
