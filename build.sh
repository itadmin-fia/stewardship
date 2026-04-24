#! /bin/bash -x
echo "Cleaning public folder..."
sudo rm -r stewardship/Http
sudo rm -r stewardship/public
sudo rm -r stewardship/node_modules
sudo rm -r stewardship/vendor
sudo rm -r stewardship/storage
echo "Unzip/Overwrite from $1..."
sudo unzip -o $1
echo "Setting Ownership..."
sudo chown -R www-data:www-data .
echo "CHMOD Files 664..."
sudo find . -type f -exec chmod 664 {} \;
echo "CHMOD Directories 775..."
sudo find . -type d -exec chmod 775 {} \;
cd stewardship
sudo chgrp -R www-data storage bootstrap/cache vendor
sudo chmod -R ug+rwx storage bootstrap/cache vendor
sudo chown -R www-data:www-data .
echo "Reset Laravel"
sudo php artisan config:clear
sudo php artisan cache:clear
sudo php artisan view:clear
sudo php artisan route:clear
sudo php artisan optimize
sudo chown -R www-data:www-data .
sudo rm -rf public/storage
sudo php artisan storage:link
echo "Site is Ready!"
