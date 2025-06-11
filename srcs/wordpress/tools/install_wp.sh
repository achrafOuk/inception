#!/bin/bash

set -e

sed -i '36s@/run/php/php7.4-fpm.sock@9000@' /etc/php/7.4/fpm/pool.d/www.conf

# until mysql -h"$WP_MYSQL_HOST" -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" -e "SELECT 1;" "$MYSQL_DATABASE" &>/dev/null; do
until mysqladmin ping -h "mariadb" --silent; do
    echo "Waiting for MariaDB to be ready..."
    sleep 2
done

if [ -f /var/www/html/wp-config.php ]; then
    echo "WordPress is already installed."
else
    sleep 5

    mkdir -p /var/www/html

    cd /var/www/html
    rm -rf *

    curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar 

    chown -R www-data:www-data /var/www/html/

    chmod 755 -R /var/www/html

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

    # Create additional users
    wp user create "$WP_ADMIN_USER1" "$WP_ADMIN_EMAIL1" --role=author --user_pass="$WP_ADMIN_PASSWORD1" --allow-root
fi

exec php-fpm7.4 --nodaemonize
