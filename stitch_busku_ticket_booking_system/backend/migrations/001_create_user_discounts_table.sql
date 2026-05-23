-- Migration: Create user_discounts table
-- Run this SQL to set up the discount system

CREATE TABLE IF NOT EXISTS `user_discounts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `promo_code` VARCHAR(50) NOT NULL,
    `discount_type` ENUM('percentage', 'fixed', 'cashback') NOT NULL,
    `discount_value` VARCHAR(20) NOT NULL,
    `max_savings` INT DEFAULT 0,
    `status` ENUM('active', 'used', 'expired') DEFAULT 'active',
    `claimed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `used_at` TIMESTAMP NULL,
    `expires_at` TIMESTAMP NULL DEFAULT (DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 30 DAY)),
    `booking_id` INT NULL,
    UNIQUE KEY `user_promo_day` (`user_id`, `promo_code`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_status` (`user_id`, `status`),
    INDEX `idx_promo_code` (`promo_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
