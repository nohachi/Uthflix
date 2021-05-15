run:
	php -S localhost:8000

socket:
	php -f socket.php

test:
	./vendor/bin/phpunit

test-int:
	./vendor/bin/phpunit --filter $(FUNC) ./tests/IntegrationTests/$(D)

test-unit:
	./vendor/bin/phpunit --filter $(FUNC) ./tests/UnitTests/$(D)

test-func:
	./vendor/bin/phpunit --filter $(FUNC) ./tests/$(D)

test-suite:
	./vendor/bin/phpunit --testsuite $(SUITE)

test-group:
	./vendor/bin/phpunit --group $(G)