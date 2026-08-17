-- EN uygulaması için ayrı veritabanı oluştur
CREATE DATABASE IF NOT EXISTS cms_kalite_en_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON cms_kalite_en_db.* TO 'kalite_user'@'%';
FLUSH PRIVILEGES;
