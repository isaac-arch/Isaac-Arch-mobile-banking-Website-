-- database.sql
CREATE DATABASE IF NOT EXISTS isaacpay CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE isaacpay;

CREATE TABLE IF NOT EXISTS sessions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  session_token VARCHAR(128) NOT NULL UNIQUE,
  name VARCHAR(150) DEFAULT 'Guest',
  avatar VARCHAR(255) DEFAULT NULL,
  balance DECIMAL(30,8) DEFAULT 0,
  points INT DEFAULT 0,
  theme VARCHAR(50) DEFAULT 'purple',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  last_seen DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  session_token VARCHAR(128) NOT NULL,
  type VARCHAR(50) NOT NULL, -- deposit, withdraw, bill, crypto_buy, crypto_sell, transfer, reward
  details TEXT,
  amount DECIMAL(30,8) DEFAULT 0,
  status VARCHAR(50) DEFAULT 'completed',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS virtual_cards (
  id INT AUTO_INCREMENT PRIMARY KEY,
  session_token VARCHAR(128) NOT NULL,
  card_number VARCHAR(32) NOT NULL,
  cvv VARCHAR(8) NOT NULL,
  expiry VARCHAR(10) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);