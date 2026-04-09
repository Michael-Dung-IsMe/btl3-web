CREATE DATABASE IF NOT EXISTS `btl3_ltw`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `btl3_ltw`;

CREATE TABLE IF NOT EXISTS `users` (
    `id`         INT(11)      NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(100) NOT NULL,
    `email`      VARCHAR(150) NOT NULL UNIQUE,
    `password`   VARCHAR(255) NOT NULL,
    `role`       ENUM('admin', 'user', 'moderator') NOT NULL DEFAULT 'user',
    `status`     ENUM('active', 'inactive', 'banned') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `categories` (
    `id`          INT(11)      NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(150) NOT NULL,
    `slug`        VARCHAR(150) NOT NULL UNIQUE,
    `description` TEXT         NULL,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `products` (
    `id`          INT(11)        NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(255)   NOT NULL,
    `category_id` INT(11)        NOT NULL,
    `price`       DECIMAL(12,2)  NOT NULL DEFAULT 0.00,
    `quantity`    INT(11)        NOT NULL DEFAULT 0,
    `image`       VARCHAR(255)   NULL,
    `description` TEXT           NULL,
    `status`      ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `created_at`  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `orders` (
    `id`               INT(11)        NOT NULL AUTO_INCREMENT,
    `user_id`          INT(11)        NULL,
    `customer_name`    VARCHAR(150)   NOT NULL,
    `customer_email`   VARCHAR(150)   NOT NULL,
    `customer_phone`   VARCHAR(20)    NULL,
    `shipping_address` TEXT           NOT NULL,
    `total_amount`     DECIMAL(12,2)  NOT NULL DEFAULT 0.00,
    `status`           ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
    `created_at`       TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_details` (
    `id`           INT(11)       NOT NULL AUTO_INCREMENT,
    `order_id`     INT(11)       NOT NULL,
    `product_id`   INT(11)       NULL,
    `product_name` VARCHAR(255)  NOT NULL,
    `price`        DECIMAL(12,2) NOT NULL,
    `quantity`     INT(11)       NOT NULL,
    `created_at`   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_detail_order` FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_detail_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
