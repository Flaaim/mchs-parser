init: docker-down-clear app-clear docker-pull docker-build docker-up app-init
down: docker-down-clear
lint: app-lint
test: test-unit test-functional
check: lint test
fix: app-fix
test-unit: app-test-unit
test-functional: app-test-functional

docker-up:
	docker-compose up -d

docker-down-clear:
	docker-compose down -v --remove-orphans

docker-pull:
	docker-compose pull

docker-build:
	docker-compose build

app-clear :
	docker run --rm -v ${PWD}:/app -w /app alpine sh -c 'rm -rf var/cache/* var/log/*'

app-init: composer-install app-permissions

composer-install:
	docker-compose run --rm php-cli composer install

app-permissions:
	docker run --rm -v ${PWD}:/app -w /app alpine chmod 777 var/cache

composer-update:
	docker-compose run --rm php-cli composer update

app-lint:
	docker-compose run --rm php-cli composer lint
	docker-compose run --rm php-cli composer cs-check

app-fix:
	docker-compose run --rm php-cli composer cs-fix

app-test-unit:
	docker-compose run --rm php-cli composer test -- --testsuite=Unit

app-test-functional:
	docker-compose run --rm php-cli composer test -- --testsuite=Functional
