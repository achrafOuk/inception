*This project has been created as part of the 42 curriculum .*

# Inception

A containerized multi-service web infrastructure built from scratch using **Docker** and **Docker Compose** inside a Virtual Machine. The stack uses **NGINX** as a TLS reverse proxy, **WordPress with PHP-FPM**, and **MariaDB**, with Redis caching, FTP access, database administration, a static website, and container monitoring.

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Architecture](#architecture)
- [Project Description & Design Choices](#project-description--design-choices)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Project Structure](#project-structure)
- [Cleanup](#cleanup)
- [Resources](#resources)

## Overview

Inception demonstrates how to deploy a complete web infrastructure using Docker rather than installing the application services directly on the host. Each service is built into its own Debian-based image and connected through a private Docker bridge network.

The main application is available over HTTPS on port `443`. NGINX terminates TLS, serves the WordPress files, and forwards PHP requests to PHP-FPM on port `9000`. MariaDB stores the WordPress database, while Redis is used as an object-cache backend.

The project also includes several bonus services:

- Adminer for MariaDB administration
- A static portfolio website
- cAdvisor for container metrics
- VSFTPD for FTP access to the WordPress files


## Features

- Custom Dockerfiles for every service
- NGINX HTTPS reverse proxy with a generated self-signed certificate
- WordPress installed automatically with WP-CLI
- MariaDB initialized with a dedicated database and application user
- Redis object caching for WordPress
- Persistent WordPress and MariaDB bind-mounted volumes
- Health checks for MariaDB and Redis
- Isolated Docker bridge network
- FTP access to the WordPress directory
- Adminer, cAdvisor, and a static bonus website
- Make-based setup and cleanup commands

## Architecture

```text
                                Internet / VM host
                                       |
             +-------------------------+-------------------------+
             |                         |                         |
       HTTPS :443               FTP :20/21/21100-21110      HTTP bonus ports
             |                         |                         |
       +-----v-----+             +-----v-----+           +-------+-------+
       |   NGINX   |             |   VSFTPD  |           |  Adminer      |
       |  TLS proxy|             |  FTP server           |  :6400        |
       +-----+-----+             +-----+-----+           |  Static :1024 |
             |                         |                 |  cAdvisor :8080
     FastCGI :9000                     |                 +-------+-------+
             |                         |                         |
+------------v----------------------------------------------------v-----------+
|                         Docker bridge network                            |
|                             "inceptions"                                 |
|                                                                          |
|  +----------------+       +----------------+       +------------------+   |
|  |  WordPress     |------>|   MariaDB      |<------|     Adminer      |   |
|  |  PHP-FPM :9000 | 3306  |   :3306        | 3306  |                  |   |
|  +-------+--------+       +-------+--------+       +------------------+   |
|          |                        |                                      |
|      Redis :6379                  |                                      |
|          |                        |                                      |
|  +-------v--------+               |                                      |
|  |     Redis      |               |                                      |
|  |     :6379      |               |                                      |
|  +----------------+               |                                      |
|                                   |                                      |
|  wordpress_data <-----------------+                                      |
|  (shared by NGINX, WordPress and VSFTPD)                                 |
|                                                                          |
|  mariadb_data <----------------------------------------------------------+
+---------------------------+----------------------------------------------+
                            |
+---------------------------v----------------------------------------------+
|                            VM host                                      |
|  /home/aoukouho/data/wordpress  <--> wordpress_data                      |
|  /home/aoukouho/data/mariadb    <--> mariadb_data                        |
+-------------------------------------------------------------------------+
```

### Service Summary

| Service | Internal endpoint | Host endpoint | Purpose |
| --- | --- | --- | --- |
| NGINX | `443/tcp` | `443/tcp` | HTTPS entry point and PHP reverse proxy |
| WordPress | `9000/tcp` | Not published | WordPress PHP-FPM application |
| MariaDB | `3306/tcp` | Not published | WordPress database |
| Redis | `6379/tcp` | Not published | WordPress cache |
| Adminer | `80/tcp` | `6400/tcp` | Database web interface |
| Static website | `80/tcp` | `1024/tcp` | Static bonus website |
| cAdvisor | `8080/tcp` | `8080/tcp` | Container metrics and monitoring |
| FTP | `20, 21, 21100-21110` | Same ports | FTP access to WordPress files |

## Project Description & Design Choices

### NGINX

NGINX is the only public web entry point for WordPress. It listens on port `443`, uses a locally generated RSA self-signed certificate, enables TLSv1.3, and forwards `.php` requests to WordPress PHP-FPM. Static WordPress files are shared between NGINX and the WordPress container through `wordpress_data`.

### MariaDB

MariaDB runs on Debian 11 and listens on the private Docker network. Its initialization script creates the database and application user if they do not exist. The database files persist in the named volume `mariadb_data`, which is bind-mounted to `/home/aoukouho/data/mariadb`.

### WordPress

PHP-FPM serves WordPress on port `9000`; it is not exposed directly to the host. On first startup, the container downloads WordPress, creates `wp-config.php`, performs the WordPress installation with WP-CLI, creates a second author account, and activates/configures the Redis cache plugin. Existing installations are preserved on subsequent starts.

### Redis

Redis provides caching for WordPress on the private network. The service is protected with `protected-mode no` because the container is isolated from the host by the Docker network, and it is health-checked before WordPress starts.

### Data Persistence

Docker named volumes are configured with bind-mount drivers:

- `wordpress_data` -> `/home/aoukouho/data/wordpress/`
- `mariadb_data` -> `/home/aoukouho/data/mariadb/`

This keeps application files and database data available when containers are recreated.

### Bonus Services

- **Adminer:** PHP-based database administration interface.
- **Static website:** An NGINX service serving the portfolio page in `srcs/bonus/static/files`.
- **cAdvisor:** Collects Docker/container CPU, memory, filesystem, and network metrics.
- **VSFTPD:** Gives the configured user write access to the shared WordPress files.

## Prerequisites

- A Linux Virtual Machine
- Docker Engine
- Docker Compose
- `make`
- `sudo` access
- Ports `443`, `6400`, `1024`, `8080`, `20`, `21`, and `21100-21110` available

Docker Compose must support the `depends_on.condition: service_healthy` syntax. The project Makefile uses the legacy `docker-compose` command.

## Installation

Clone the repository:

```bash
git clone https://github.com/achrafOuk/inception.git
cd inception
```

Create the environment file:

```bash
cp srcs/.env.example srcs/.env
```

Fill in all values described in [Configuration](#configuration), then start the project:

```bash
make
```

The Makefile creates the persistent data directories and starts Docker Compose in detached mode.

## Configuration

Create `srcs/.env` from `srcs/.env.example`. Do not commit this file or real passwords.

```dotenv
# MariaDB
MYSQL_HOST=mariadb
MYSQL_DATABASE=wordpress
MYSQL_USER=wpuser
MYSQL_PASSWORD=change-me
MYSQL_ROOT_PASSWORD=change-me-too

# WordPress
WP_MYSQL_HOST=mariadb
WP_URL=https://localhost
WP_TITLE=Inception

# WordPress administrator
WP_ADMIN_USER=admin
WP_ADMIN_PASSWORD=change-me
WP_ADMIN_EMAIL=admin@example.com

# Second WordPress author
WP_ADMIN_USER1=author
WP_ADMIN_PASSWORD1=change-me
WP_ADMIN_EMAIL1=author@example.com

# Redis
WP_REDIS_HOST=redis
WP_REDIS_PORT=6379
WP_REDIS_DATABASE=0

# FTP
FTP_USER=ftpuser
FTP_PASSWORD=change-me
```

For remote access, set `WP_URL` to the domain or VM address used in the browser. Replace `localhost` accordingly and ensure the domain points to the VM.

## Usage

### Main WordPress site

Open:

```text
https://localhost
```

The browser will warn about the self-signed certificate. For local testing, accept the warning or install the generated certificate on the client.

### WordPress administration

Open:

```text
https://localhost/wp-admin
```

Log in with `WP_ADMIN_USER` and `WP_ADMIN_PASSWORD`.

### Bonus services

| Service | Address |
| --- | --- |
| Adminer | `http://localhost:6400` |
| Static website | `http://localhost:1024` |
| cAdvisor | `http://localhost:8080` |

For Adminer:

- **Server:** `mariadb`
- **Username:** value of `MYSQL_USER`
- **Password:** value of `MYSQL_PASSWORD`
- **Database:** value of `MYSQL_DATABASE`

For FTP:

```bash
ftp localhost
```

Authenticate with `FTP_USER` and `FTP_PASSWORD`. Passive mode is configured for ports `21100-21110`.

### Useful commands

```bash
# Start the infrastructure
make

# Rebuild and restart
make re

# Stop and remove Compose containers/networks
make down

# Remove containers/networks and application data
make clean_all

# View running containers
docker ps

# View service logs
docker-compose -f srcs/docker-compose.yml logs -f
```

## Project Structure

```text
inception/
├── Makefile
├── README.md
└── srcs/
    ├── .env.example
    ├── docker-compose.yml
    ├── mariadb/
    │   ├── Dockerfile
    │   └── tools/create_user.sh
    ├── nginx/
    │   ├── Dockerfile
    │   └── conf/nginx.conf
    ├── wordpress/
    │   ├── Dockerfile
    │   └── tools/install_wp.sh
    └── bonus/
        ├── adminer/Dockerfile
        ├── cadvisor/Dockerfile
        ├── ftp/
        │   ├── Dockerfile
        │   ├── config/vsftpd.conf
        │   └── tools/run.sh
        ├── redis/Dockerfile
        └── static/
            ├── Dockerfile
            ├── config/nginx.conf
            └── files/index.html
```

## Cleanup

Stop the Compose services:

```bash
make down
```

Stop services and remove the persistent WordPress and MariaDB data:

```bash
make clean_all
```

To also remove all Docker containers, images, volumes, and networks on the machine, use the Makefile nuke target:

```bash
make nuke
```

> **Warning:** `make nuke` removes Docker resources globally and is intended only for disposable machines or development VMs.

## Resources

- [Docker Documentation](https://docs.docker.com/)
- [Docker Compose Specification](https://docs.docker.com/compose/)
- [NGINX Documentation](https://nginx.org/en/docs/)
- [WordPress with WP-CLI](https://make.wordpress.org/cli/handbook/)
- [MariaDB Documentation](https://mariadb.com/kb/en/documentation/)
- [Redis Documentation](https://redis.io/docs/)
- [VSFTPD Documentation](https://security.appspot.com/vsftpd.html)
- [Adminer](https://www.adminer.org/)
- [cAdvisor](https://github.com/google/cadvisor)
