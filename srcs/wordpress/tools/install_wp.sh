#!/bin/bash

# MYSQL_HOST=localhost
# MYSQL_DATABASE=wp
# MYSQL_USER=achraf
# MYSQL_PASSWORD=achraf123
# WP_MYSQL_HOST=mariadb

echo "$WP_MYSQL_HOST -u $MYSQL_USER -p$MYSQL_PASSWORD"

until mysql -h $WP_MYSQL_HOST -u $MYSQL_USER -p$MYSQL_PASSWORD -e ""; do
  echo "⌛ Waiting for MySQL in wordpress..."
  sleep 2
done

if [ ! -f /var/www/html/wp-config-example.php ]; then
	mkdir -p /var/www/html && cd /var/www/html
	wp core download --allow-root
	wp config create --dbname=$MYSQL_DATABASE --dbuser=$MYSQL_USER --dbpass=$MYSQL_PASSWORD --dbhost=$WP_MYSQL_HOST --allow-root

	wp core install --path="/var/www/html" --url="$WP_URL" \
	--title="$WP_TITLE" \
	--admin_user="$WP_ADMIN_USER" \
	--admin_password="$WP_ADMIN_PASSWORD"  \
	--admin_email="$WP_ADMIN_EMAIL" --allow-root
	#create first user
	wp user create $WP_ADMIN_USER $WP_ADMIN_EMAIL --role=administrator --user_pass=$WP_ADMIN_PASSWORD --allow-root 
	#create second user
	wp user create $WP_ADMIN_USER1 $WP_ADMIN_EMAIL1 --role=administrator --user_pass=$WP_ADMIN_PASSWORD1 --allow-root 
fi;

exec php-fpm7.4 --nodaemonize
