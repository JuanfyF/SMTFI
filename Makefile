.PHONY: up down restart build logs install migrate seed test

up:
	docker-compose up -d

down:
	docker-compose down

restart:
	docker-compose restart

build:
	docker-compose build --no-cache

logs:
	docker-compose logs -f

install:
	docker-compose run --rm php composer install
	docker-compose run --rm php php artisan key:generate

migrate:
	docker-compose run --rm php php artisan migrate

seed:
	docker-compose run --rm php php artisan db:seed

test:
	docker-compose run --rm php php artisan test

shell:
	docker-compose exec php bash

mysql:
	docker-compose exec mysql mysql -uroot -psecret compuvargas

legacy:
	@echo "Legacy app available at http://localhost/legacy/TIENDA/"
