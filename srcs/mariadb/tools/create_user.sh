#!/bin/bash

mysqld_safe &

# Wait until MariaDB is fully up and running
until mariadb -u root -e "SELECT 1" &>/dev/null; do
    echo "Waiting for MariaDB to start..."
    sleep 2
done

mariadb -u root <<EOF
CREATE DATABASE IF NOT EXISTS $MYSQL_DATABASE;
CREATE USER '$MYSQL_USER'@'%' IDENTIFIED BY '$MYSQL_PASSWORD';
GRANT ALL ON $MYSQL_DATABASE.* TO '$MYSQL_USER'@'%' IDENTIFIED BY '$MYSQL_PASSWORD' WITH GRANT OPTION;
FLUSH PRIVILEGES;
EOF

# mysqld_safe
#
wait
