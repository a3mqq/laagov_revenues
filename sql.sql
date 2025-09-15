CREATE TABLE `invoice_values` (
    `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    `airport_id` int(11) NOT NULL,
    `day_light_fee` tinyint(1) NOT NULL DEFAULT '0',
    `morning_light_fee` tinyint(1) NOT NULL DEFAULT '0',
    `sky_walk_fee` tinyint(1) NOT NULL DEFAULT '0',
    `sky_walk_power_fee` tinyint(1) NOT NULL DEFAULT '0',
    `vip_parking_fee` tinyint(1) NOT NULL DEFAULT '0',
    `waiting_fee` tinyint(1) NOT NULL DEFAULT '0',
    `overnight_fee` tinyint(1) NOT NULL DEFAULT '0',
    `ground_guidance_service_Fee` tinyint(1) NOT NULL DEFAULT '0',
    `discount` tinyint(1) NOT NULL DEFAULT '0',
    `firefighting_service_fee` tinyint(1) NOT NULL DEFAULT '0',
    `cars` tinyint(1) NOT NULL DEFAULT '0',
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB AUTO_INCREMENT = 1 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;



ALTER TABLE `landing_bills` ADD `airplane_name` VARCHAR(255) NULL DEFAULT NULL AFTER `mng_notes`;
