web: php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=$PORT
worker: php artisan queue:work database --queue=high,default --sleep=3 --tries=3
otp: php artisan queue:work database --queue=high --sleep=1 --tries=3
