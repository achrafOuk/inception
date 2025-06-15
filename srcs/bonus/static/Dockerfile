FROM debian:11.11-slim 

RUN apt-get update -y && \
    DEBIAN_FRONTEND=noninteractive apt-get install nginx -y --no-install-recommends && \
    rm -rf /var/lib/apt/lists/*

WORKDIR /etc/nginx

COPY ./config/nginx.conf /etc/nginx/sites-available/default
COPY ./files/index.html /var/www/html/index.html

CMD ["nginx", "-g", "daemon off;"]
