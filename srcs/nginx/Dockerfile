FROM debian:11.11-slim AS first_stage

RUN apt-get update -y && \
    DEBIAN_FRONTEND=noninteractive apt-get install nginx openssl  -y --no-install-recommends && \
    rm -rf /var/lib/apt/lists/*

WORKDIR /etc/nginx

#todo: remove localhost
RUN mkdir -p /etc/nginx/ssl && openssl req -x509 -nodes -days 365 -newkey rsa:4096 \
  -keyout /etc/nginx/ssl/nginx.key -out /etc/nginx/ssl/nginx.crt -sha256\
  -subj "/C=MA/ST=Beni-mellal/L=Kouribga/O=42/OU=1337/CN=localhost" 


FROM debian:11.11-slim 

RUN apt-get update -y && \
    DEBIAN_FRONTEND=noninteractive apt-get install nginx -y --no-install-recommends && \
    rm -rf /var/lib/apt/lists/*

WORKDIR /etc/nginx

COPY --from=first_stage /etc/nginx/ssl /etc/nginx/ssl 
COPY ./conf/nginx.conf /etc/nginx/sites-available/default

CMD ["nginx", "-g", "daemon off;"]
