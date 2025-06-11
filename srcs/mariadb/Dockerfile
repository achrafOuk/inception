FROM debian:11.11-slim
# FROM debian:bullseye

# Install MariaDB
RUN apt-get update && \
    apt-get upgrade -y && \
    DEBIAN_FRONTEND=noninteractive apt-get install mariadb-server sed -y --no-install-recommends && \
    rm -rf /var/lib/apt/lists/*

# Ensure correct permissions for MariaDB
RUN mkdir -p /var/lib/mysql && chown -R mysql:mysql /var/lib/mysql

# Copy initialization script
COPY ./tools/create_user.sh create_user.sh

RUN chmod +x create_user.sh

EXPOSE 3306

CMD ["bash", "./create_user.sh"]
