# define docker compose file
compose_file = ./srcs/docker-compose.yml

# start containers
up:
	sudo mkdir -p /home/aoukouho/data/wordpress/ /home/aoukouho/data/mariadb/
	docker-compose -f $(compose_file) up -d

# stop and remove containers, networks, volumes defined in compose
down:
	docker-compose -f $(compose_file) down 

# rebuild and restart
re: clean_all 
	sudo mkdir -p /home/aoukouho/data/wordpress/ /home/aoukouho/data/mariadb/
	docker-compose -f $(compose_file) up -d --build

# full clean: down + system prune + volume data removal
clean_all: down
	sudo rm -rf /home/aoukouho/data/wordpress/* /home/aoukouho/data/mariadb/*

# optional: remove all containers, volumes, and networks (not just from compose)
nuke: 
	-docker stop $$(docker ps -qa) 2>/dev/null
	-docker rm $$(docker ps -qa) 2>/dev/null
	-docker rmi -f $$(docker images -qa) 2>/dev/null
	-docker volume rm $$(docker volume ls -q) 2>/dev/null
	-docker network rm $$(docker network ls -q ) 2>/dev/null

