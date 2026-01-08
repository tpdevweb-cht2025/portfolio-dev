DROP DATABASE IF EXISTS portfoliodev;
CREATE DATABASE portfoliodev;

USE portfoliodev;

CREATE TABLE `projects` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `url` VARCHAR(255) NULL,
    `customer_id` BIGINT UNSIGNED NOT NULL
);

ALTER TABLE `projects` ADD UNIQUE `projects_url_unique` (`url`);

CREATE TABLE `employees` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `first_name` VARCHAR(255) NOT NULL,
    `last_name` VARCHAR(255) NOT NULL,
    `bio` TEXT NULL,
    `email` VARCHAR(255) NOT NULL,
    `city_id` BIGINT UNSIGNED NOT NULL
);

ALTER TABLE `employees`
ADD UNIQUE `employees_email_unique` (`email`);

CREATE TABLE `statuses` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `job_title` VARCHAR(255) NOT NULL
);

ALTER TABLE `statuses`
ADD UNIQUE `statuses_job_title_unique` (`job_title`);

CREATE TABLE `stacks` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `version` VARCHAR(20) NOT NULL,
    `release_date` DATE NULL,
    `link` VARCHAR(255) NULL
);

CREATE TABLE `images` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `path` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `alt` VARCHAR(255) NULL
);

ALTER TABLE `images` ADD UNIQUE `images_path_unique` (`path`);

CREATE TABLE `customers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `email` VARCHAR(255) NULL,
    `phone_number` VARCHAR(20) NULL,
    `url` VARCHAR(255) NULL,
    `type` ENUM(
        'TPE/PME',
        'Artisans',
        'Associations',
        'Administration',
        'Collectivités',
        'Startups',
        'ETI',
        'Grand compte',
        'Commerçants',
        'Professions libérales',
        'ONG',
        'Établissements publics',
        'Fédérations',
        'Coopératives',
        'Franchises'
    ) NOT NULL,
    `city_id` BIGINT UNSIGNED NOT NULL
);

ALTER TABLE `customers`
ADD UNIQUE `customers_email_unique` (`email`);

ALTER TABLE `customers`
ADD UNIQUE `customers_phone_number_unique` (`phone_number`);

ALTER TABLE `customers` ADD UNIQUE `customers_url_unique` (`url`);

CREATE TABLE `cities` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(200) NOT NULL,
    `postal_code` VARCHAR(5) NOT NULL,
    `department` VARCHAR(3) NOT NULL
);

CREATE TABLE `projects_stacks` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `project_id` BIGINT UNSIGNED NOT NULL,
    `stack_id` BIGINT UNSIGNED NOT NULL
);

CREATE TABLE `images_projects` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `project_id` BIGINT UNSIGNED NOT NULL,
    `image_id` BIGINT UNSIGNED NOT NULL
);

CREATE TABLE `employees_projects_statuses` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `project_id` BIGINT UNSIGNED NOT NULL,
    `employee_id` BIGINT UNSIGNED NOT NULL,
    `status_id` BIGINT UNSIGNED NOT NULL,
    `is_resp` BOOLEAN NOT NULL
);

ALTER TABLE `employees_projects_statuses`
ADD CONSTRAINT `employees_projects_statuses_status_id_foreign` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`);

ALTER TABLE `customers`
ADD CONSTRAINT `customers_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`);

ALTER TABLE `employees_projects_statuses`
ADD CONSTRAINT `employees_projects_statuses_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`);

ALTER TABLE `projects_stacks`
ADD CONSTRAINT `projects_stacks_stack_id_foreign` FOREIGN KEY (`stack_id`) REFERENCES `stacks` (`id`);

ALTER TABLE `employees`
ADD CONSTRAINT `employees_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`);

ALTER TABLE `images_projects`
ADD CONSTRAINT `images_projects_image_id_foreign` FOREIGN KEY (`image_id`) REFERENCES `images` (`id`);

ALTER TABLE `employees_projects_statuses`
ADD CONSTRAINT `employees_projects_statuses_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`);

ALTER TABLE `projects`
ADD CONSTRAINT `projects_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`);

ALTER TABLE `projects_stacks`
ADD CONSTRAINT `projects_stacks_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`);

ALTER TABLE `images_projects`
ADD CONSTRAINT `images_projects_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`);