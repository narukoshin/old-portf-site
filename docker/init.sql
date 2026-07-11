CREATE DATABASE IF NOT EXISTS `sample_app` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sample_app`;

CREATE TABLE `accounts` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(64) NOT NULL,
    `password` VARCHAR(255) DEFAULT NULL,
    `locked` TINYINT(1) NOT NULL DEFAULT 0,
    `last_logged` TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB;

INSERT INTO `accounts` (`username`, `password`, `locked`) VALUES
('admin', '$2y$10$WJZvU4rm9YvjOghpfV4uu.44mxsZvMI0/ZY.fxfzjHDT9AUwGZZlO', 0);

CREATE TABLE `sessions` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(64) NOT NULL,
    `hash` VARCHAR(64) NOT NULL,
    `auth_date` INT UNSIGNED NOT NULL,
    `expire_date` INT UNSIGNED NOT NULL,
    `user_agent` TEXT NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE `failed_logins` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(64) NOT NULL,
    `type` VARCHAR(32) NOT NULL,
    `user_agent` TEXT NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE `login_history` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(64) NOT NULL,
    `user_agent` TEXT NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE `messages` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(128) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `user_agent` TEXT NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL
) ENGINE=InnoDB;
