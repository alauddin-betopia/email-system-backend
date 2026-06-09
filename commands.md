php artisan migrate:fresh --seed


php artisan cache:clear && php artisan route:clear && php artisan view:clear && composer clear-cache && composer dump-autoload && php artisan optimize && php artisan config:clear && php artisan config:cache


php artisan queue:flush   # If using database queue
php artisan queue:clear   # If using Redis queue

php artisan queue:restart                          
php artisan queue:work


# Scheduler
php artisan schedule:work

php artisan schedule:list

php artisan schedule:clear-cache


<!-- php artisan config:cache -->
