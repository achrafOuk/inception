#!/bin/bash

# # Start MariaDB in the background
# echo "🟢 Starting MariaDB..."
# mysqld_safe --datadir=/var/lib/mysql &

# # Wait until MariaDB is ready
# echo "⏳ Waiting for MariaDB to be ready..."
# until mariadb -u root -e "SELECT 1" &>/dev/null; do
#     sleep 2
# done

# echo "✅ MariaDB is up. Creating database and user..."

# mariadb -u root <<EOF
# CREATE DATABASE IF NOT EXISTS $MYSQL_DATABASE;
# CREATE USER IF NOT EXISTS '$MYSQL_USER'@'%' IDENTIFIED BY '$MYSQL_PASSWORD';
# GRANT ALL PRIVILEGES ON $MYSQL_DATABASE.* TO '$MYSQL_USER'@'%';
# FLUSH PRIVILEGES;
# EOF

# echo "✅ Done creating database and user."

# # Keep the container running with the DB
# exec mariadb

# MYSQL_HOST=localhost
# MYSQL_DATABASE=wp
# MYSQL_USER=achraf
# MYSQL_PASSWORD=achraf123
# MYSQL_ROOT_PASSWORD=achraf1234

service mariadb start

echo "Setting up MariaDB..."
mysqladmin -u root password  "${MYSQL_ROOT_PASSWORD}"
mariadb -e "CREATE DATABASE IF NOT EXISTS \`${MYSQL_DATABASE}\`;"
mariadb -e "CREATE USER IF NOT EXISTS '${MYSQL_USER}'@'%' IDENTIFIED BY '${MYSQL_PASSWORD}';"
mariadb -e "GRANT ALL ON \`${MYSQL_USER}\`.* TO '${MYSQL_DATABASE}'@'%' IDENTIFIED BY '${MYSQL_PASSWORD}';"
mariadb -e "FLUSH PRIVILEGES;"
echo "MariaDB has been set up!"

service mariadb stop

exec mariadbd
