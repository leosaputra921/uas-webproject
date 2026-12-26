CREATE DATABASE IF NOT EXISTS uas_web;
USE uas_web;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user'
);

CREATE TABLE barang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kategori VARCHAR(30) NOT NULL,
  harga_beli INT UNSIGNED NOT NULL,
  harga_jual INT UNSIGNED NOT NULL,
  stok INT UNSIGNED NOT NULL,
  gambar VARCHAR(100) NOT NULL DEFAULT ''
);

INSERT INTO users (username,password,role) VALUES
('admin','$2y$12$P0vtbP7xRqTDJnXyI2BwguTMcVyVV5P9yZK2Aedzw833bI8kClqAy','admin'),
('user','$2y$12$lUbxkt6VQ.mZtc61CMmw0ef1pNiZt7r1Cz6PwmXMHALOBg9V65ljW','user');

INSERT INTO barang (nama,kategori,harga_beli,harga_jual,stok) VALUES
('HP Samsung Android','Hand Phone',2000000,2400000,5),
('HP Xiaomi Android','Hand Phone',1000000,1400000,5),
('HP OPPO Android','Hand Phone',1800000,2300000,5),
('Laptop ASUS','Komputer',5000000,5800000,3),
('Mouse Wireless','Komputer',60000,90000,20),
('Televisi 32 inci','Elektronik',1700000,2100000,4),
('Kipas Angin','Elektronik',150000,210000,10);
