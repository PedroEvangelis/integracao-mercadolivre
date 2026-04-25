#!/bin/bash
cd /var/www
RESULT=$(php ./vendor/bin/phpunit tests/Unit/DirectTest.php 2>&1)
echo "$RESULT" > /tmp/test.log
echo "DONE" >> /tmp/test.log