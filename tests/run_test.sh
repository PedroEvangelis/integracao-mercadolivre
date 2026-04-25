#!/bin/bash
cd /var/www
php ./vendor/bin/phpunit "$1" --testdox > /tmp/test_result.txt 2>&1
echo "EXIT_CODE: $?" >> /tmp/test_result.txt