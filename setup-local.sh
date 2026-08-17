#!/usr/bin/env bash
set -e

echo "==> Local Docker kurulumu başlatılıyor..."

# Storage ve cache klasörlerine yazma izni ver
echo "==> Klasör izinleri ayarlanıyor..."
mkdir -p tr/storage/framework/{views,cache,sessions} tr/storage/logs tr/bootstrap/cache
mkdir -p en/storage/framework/{views,cache,sessions} en/storage/logs
chmod -R 775 tr/storage tr/bootstrap/cache 2>/dev/null || true
chmod -R 775 en/storage 2>/dev/null || true

# Docker image'larını build et ve container'ları başlat
echo "==> Container'lar build ediliyor ve başlatılıyor..."
docker compose -f docker-compose.local.yaml up -d --build

# TR uygulaması için bağımlılık ve cache işlemleri
echo ""
echo "==> TR uygulaması hazırlanıyor..."
docker exec cms-kalite-tr-app bash -c '
  cd /var/www/kalite-tr
  if [ ! -d vendor ]; then
    echo "  -> composer install çalıştırılıyor..."
    composer install --no-interaction --prefer-dist
  fi
  php artisan cache:clear
  php artisan config:clear
  php artisan view:clear
  php artisan storage:link 2>/dev/null || true
  chmod -R 775 storage bootstrap/cache
  echo "  -> TR uygulaması hazır."
'

echo ""
echo "==> Kurulum tamamlandı!"
echo ""
echo "  TR Uygulaması : http://localhost:9030"
echo "  EN Uygulaması : http://localhost:9031"
echo ""
echo "  MySQL          : localhost:3307"
echo "  Kullanıcı      : kalite_user"
echo "  Şifre          : kalite_pass"
echo ""
echo "Container'ları durdurmak için: docker compose -f docker-compose.local.yaml down"
