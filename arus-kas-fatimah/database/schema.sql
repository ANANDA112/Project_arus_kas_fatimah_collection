-- =====================================================
-- DATABASE: arus_kas_fatimah
-- Sistem Monitoring Arus Kas - Fatimah Collection
-- Palet: Cream #FAF9F6 | Pink #FDD5D5 | Brown #6D4E3A
-- =====================================================

CREATE DATABASE IF NOT EXISTS arus_kas_fatimah
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE arus_kas_fatimah;

-- ---------------------------------------------------
-- Tabel: cash_flow_categories
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS cash_flow_categories (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)    NOT NULL,
    type        ENUM('income', 'expense') NOT NULL,
    description TEXT            NULL,
    is_active   BOOLEAN         DEFAULT TRUE,
    created_at  TIMESTAMP       NULL,
    updated_at  TIMESTAMP       NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------
-- Tabel: cash_flow_transactions
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS cash_flow_transactions (
    id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type             ENUM('income', 'expense') NOT NULL,
    amount           DECIMAL(15,2) NOT NULL,
    description      VARCHAR(255) NOT NULL,
    category_id      BIGINT UNSIGNED NULL,
    transaction_date DATE NOT NULL,
    payment_method   VARCHAR(50) NULL,
    reference_number VARCHAR(100) NULL,
    notes            TEXT NULL,
    created_at       TIMESTAMP NULL,
    updated_at       TIMESTAMP NULL,

    CONSTRAINT fk_transaction_category
        FOREIGN KEY (category_id) REFERENCES cash_flow_categories(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------
-- Index untuk performa query
-- ---------------------------------------------------
CREATE INDEX idx_transactions_date ON cash_flow_transactions(transaction_date);
CREATE INDEX idx_transactions_type ON cash_flow_transactions(type);
CREATE INDEX idx_categories_type   ON cash_flow_categories(type);
