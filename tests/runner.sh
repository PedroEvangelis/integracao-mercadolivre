#!/bin/bash
cd /var/www

FILE="/tmp/phpunit_test_$$.txt"
echo "Starting test at $(date)" > $FILE

php ./vendor/bin/phpunit tests/Unit/DirectTest.php --testdox >> $FILE 2>&1
EXIT_CODE=$?

echo "" >> $FILE
echo "Exit code: $EXIT_CODE" >> $FILE
echo "Finished at $(date)" >> $FILE