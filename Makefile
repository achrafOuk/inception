up:
	docker-compose -f ./srcs/docker-compose.yml up -d
up-nocache:
	docker-compose -f ./srcs/docker-compose.yml up -d --build
down:
	docker-compose -f ./srcs/docker-compose.yml down -v
re: down
	docker-compose -f ./srcs/docker-compose.yml up --build -d
