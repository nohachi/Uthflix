run:
	php -S localhost:8000

test:
	./vendor/bin/phpunit

test-func:
	./vendor/bin/phpunit --filter $(FUNC) ./tests/$(D)

test-suite:
	./vendor/bin/phpunit --testsuite $(SUITE)