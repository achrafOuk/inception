#!/bin/bash

set -e

sed -i 's|^listen = .*|listen = 9000|' /etc/php/7.4/fpm/pool.d/www.conf


until mysqladmin ping -h "mariadb" --silent; do
    echo "Waiting for MariaDB to be ready..."
    sleep 2
done

if [  -f /var/www/html/wp-config.php ]; then
    echo "WordPress is already installed."
else
    sleep 5

    mkdir -p /var/www/html

    cd /var/www/html
    rm -rf *

    # download and install wordpress
    curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar 

    chmod +x wp-cli.phar

    mv wp-cli.phar /usr/local/bin/wp

    wp core download --allow-root

    wp config create \
        --dbname="$MYSQL_DATABASE" \
        --dbuser="$MYSQL_USER" \
        --dbpass="$MYSQL_PASSWORD" \
        --dbhost="$WP_MYSQL_HOST" \
        --allow-root

    wp core install \
        --url="$WP_URL" \
        --title="$WP_TITLE" \
        --admin_user="$WP_ADMIN_USER" \
        --admin_password="$WP_ADMIN_PASSWORD" \
        --admin_email="$WP_ADMIN_EMAIL" \
        --allow-root

    
    wp option update home "$WP_URL"  --allow-root

    wp option update siteurl "$WP_URL" --allow-root

	
   #install plugin for caching
    wp plugin install redis-cache --activate --allow-root|| echo "Failed to install redis-cache"
    wp config set  WP_REDIS_HOST $WP_REDIS_HOST --allow-root || echo "Failed to set redis-cache host"
    wp config set  WP_REDIS_PORT $WP_REDIS_PORT --allow-root|| echo "Failed to set port of redis-cache"
    # # wp config set WP_REDIS_DATABASE $WP_REDIS_DATABASE --allow-root|| echo "Failed to set database redis-cache"
    # wp redis enable --allow-root|| echo "Failed to enble redis-cache"

    wp user create "$WP_ADMIN_USER1" "$WP_ADMIN_EMAIL1" --role=author --user_pass="$WP_ADMIN_PASSWORD1" --allow-root
    echo "wordpress is installed succesfully"
    # create main user
    # wp user create "$WP_ADMIN_USER" "$WP_ADMIN_EMAIL" --role=admin --user_pass="$WP_ADMIN_PASSWORD" --allow-root 
    # # Create additional users


fi

exec php-fpm7.4 --nodaemonize
