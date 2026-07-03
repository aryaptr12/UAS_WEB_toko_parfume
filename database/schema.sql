-- Database: ecommerce_laravel
CREATE DATABASE IF NOT EXISTS ecommerce_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce_laravel;

CREATE TABLE IF NOT EXISTS kategoris (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS jasas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    kategori_id BIGINT UNSIGNED NULL,
    harga DECIMAL(15,2) DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (kategori_id) REFERENCES kategoris(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS produks (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(255) NOT NULL UNIQUE,
    nama VARCHAR(255) NOT NULL,
    kategori_id BIGINT UNSIGNED NULL,
    merk VARCHAR(255) NULL,
    harga_beli DECIMAL(15,2) DEFAULT 0,
    harga_jual DECIMAL(15,2) DEFAULT 0,
    diskon INT DEFAULT 0,
    stok INT DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (kategori_id) REFERENCES kategoris(id) ON DELETE SET NULL
);
