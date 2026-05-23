-- Migration: Add promo_code and discount_amount to bookings table
-- Run this SQL to support promo codes in bookings

ALTER TABLE `bookings` 
ADD COLUMN `promo_code` VARCHAR(50) NULL AFTER `payment_method`,
ADD COLUMN `discount_amount` DECIMAL(10, 2) DEFAULT 0 AFTER `promo_code`,
ADD COLUMN `final_price` DECIMAL(10, 2) AFTER `discount_amount`,
ADD UNIQUE INDEX `idx_promo_booking` (`user_id`, `promo_code`);
