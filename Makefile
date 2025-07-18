# Define Docker Compose file
COMPOSE_FILE = ./srcs/docker-compose.yml

.PHONY: up up-nocache down re clean_all nuke reset

# Start containers
up:
	mkdir -p $(FILES_PATH)/wordpress/data/ $(FILES_PATH)/mariadb/data/
	docker-compose -f $(COMPOSE_FILE) up -d


# Stop and remove containers, networks, volumes defined in Compose
down:
	docker-compose -f $(COMPOSE_FILE) down --volumes --remove-orphans

# Rebuild and restart
re: down
	docker-compose -f $(COMPOSE_FILE) up -d --build

# Full clean: down + system prune + volume data removal
clean_all: down
	docker system prune -a --volumes -f
	rm -rf $(FILES_PATH)/wordpress/data/* $(FILES_PATH)/mariadb/data/*

# Optional: Remove all containers, volumes, and networks (not just from Compose)
nuke:
	-docker stop $$(docker ps -qa) 2>/dev/null
	-docker rm $$(docker ps -qa) 2>/dev/null
	-docker rmi -f $$(docker images -qa) 2>/dev/null
	-docker volume rm $$(docker volume ls -q) 2>/dev/null
	-docker network rm $$(docker network ls -q | grep -v "bridge\|host\|none") 2>/dev/null
# Optional: Compose down + prune unused resources
reset: down
	docker container prune -f
	docker volume prune -f
	docker network prune -f

