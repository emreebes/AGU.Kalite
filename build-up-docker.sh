#!/usr/bin/env bash
set -x
set -v

REGISTRY_NAME=docker.agu.edu.tr
REGISTRY_URL=https://$REGISTRY_NAME
REGISTRY_USERNAME=admin
REGISTRY_PASSWORD=D0ck3rReq1stRy
REGISTRY_REPO=lara620-php724

docker compose down
docker login -u $REGISTRY_USERNAME -p $REGISTRY_PASSWORD $REGISTRY_URL
docker compose up -d
docker logout $REGISTRY_URL
#docker exec cms-kalite-tr-app bash -c 'chmod o+w /var/www/kalite-tr/storage/ -R'
#docker exec cms-kalite-tr-app bash -c 'chmod o+w /var/www/kalite-tr/public/ -R'
#docker exec cms-kalite-tr-app bash -c 'chmod 777 /var/www/kalite-tr/public/uploads/ -R'
#docker exec cms-kalite-tr-app bash -c 'chmod 775 /var/www/kalite-tr/public/css/ -R'
#docker exec cms-kalite-tr-app bash -c 'chmod 775 /var/www/kalite-tr/public/fonts/ -R'
#docker exec cms-kalite-tr-app bash -c 'chmod 775 /var/www/kalite-tr/public/images/ -R'
#docker exec cms-kalite-tr-app bash -c 'chmod 775 /var/www/kalite-tr/public/js/ -R'
#docker exec cms-kalite-tr-app bash -c 'chmod 775 /var/www/kalite-tr/public/packages/ -R'
#docker exec cms-kalite-tr-app bash -c 'chmod 775 /var/www/kalite-tr/public/svg/ -R'
#docker exec cms-kalite-tr-app bash -c 'php artisan cache:clear'
#docker exec cms-kalite-tr-app bash -c 'php artisan view:clear'
#docker exec cms-kalite-tr-app bash -c 'php artisan clockwork:clean'
#
#docker exec cms-kalite-en-app bash -c 'chmod o+w /var/www/kalite-en/storage/ -R'
#docker exec cms-kalite-en-app bash -c 'chmod o+w /var/www/kalite-en/public/ -R'
#docker exec cms-kalite-en-app bash -c 'chmod 777 /var/www/kalite-en/public/uploads/ -R'
#docker exec cms-kalite-en-app bash -c 'chmod 775 /var/www/kalite-en/public/css/ -R'
#docker exec cms-kalite-en-app bash -c 'chmod 775 /var/www/kalite-en/public/fonts/ -R'
#docker exec cms-kalite-en-app bash -c 'chmod 775 /var/www/kalite-en/public/images/ -R'
#docker exec cms-kalite-en-app bash -c 'chmod 775 /var/www/kalite-en/public/js/ -R'
#docker exec cms-kalite-en-app bash -c 'chmod 775 /var/www/kalite-en/public/packages/ -R'
#docker exec cms-kalite-en-app bash -c 'chmod 775 /var/www/kalite-en/public/svg/ -R'
#docker exec cms-kalite-en-app bash -c 'php artisan cache:clear'
#docker exec cms-kalite-en-app bash -c 'php artisan view:clear'
#docker exec cms-kalite-en-app bash -c 'php artisan clockwork:clean'