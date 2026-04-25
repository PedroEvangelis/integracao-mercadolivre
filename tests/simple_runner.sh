#!/bin/bash
cd /var/www
php ./vendor/bin/phpunit tests/Unit/DirectTest.php --testdox > /tmp/output.txt 2>&1
EXIT=$?
echo "EXIT_CODE=$EXIT" >> /tmp/output.txt