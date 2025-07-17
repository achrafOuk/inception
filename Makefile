up:
	docker-compose -f ./srcs/docker-compose.yml up -d
up-nocache:
	docker-compose -f ./srcs/docker-compose.yml up -d --build
down:
	docker-compose -f ./srcs/docker-compose.yml down 
re: down
	docker-compose -f ./srcs/docker-compose.yml up --build -d

clean_all:
	docker system prune -a --volumes -f
	rm -rf /home/aoukouho/wordpress/data /home/aoukouho/mariadb/data