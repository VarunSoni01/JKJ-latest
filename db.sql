
Table	Create table


phonepe_transactions =>	CREATE TABLE `phonepe_transactions` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `merchant_order_id` varchar(128) NOT NULL,
 `amount` bigint(20) NOT NULL,
 `status` varchar(64) DEFAULT 'created',
 `payload` text DEFAULT NULL,
 `response` text DEFAULT NULL,
 `created_at` datetime DEFAULT current_timestamp(),
 `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
 `phonepe_txn_id` varchar(128) DEFAULT NULL,
 `instrument_url` text DEFAULT NULL,
 `user_number` varchar(20) DEFAULT NULL,
 PRIMARY KEY (`id`),
 UNIQUE KEY `uniq_order` (`merchant_order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci

user => CREATE TABLE `user` (
 `iduser` int(11) NOT NULL AUTO_INCREMENT,
 `user_uid` varchar(56) NOT NULL,
 `user_token` varchar(255) DEFAULT NULL,
 `user_number` varchar(20) NOT NULL,
 `user_status` enum('ACTIVE','INACTIVE') NOT NULL DEFAULT 'ACTIVE',
 `user_planexpiry` timestamp NULL DEFAULT NULL,
 `user_addedon` timestamp NOT NULL DEFAULT current_timestamp(),
 `user_addedby` enum('SELF','ADMIN') NOT NULL DEFAULT 'SELF',
 `user_modifiedon` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
 `user_modifiedby` enum('SELF','ADMIN','SYSTEM') DEFAULT NULL,
 PRIMARY KEY (`iduser`),
 UNIQUE KEY `user_uid_unique` (`user_uid`),
 UNIQUE KEY `user_number_unique` (`user_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci


usertoken =>	CREATE TABLE `usertoken` (
 `idusertoken` int(11) NOT NULL AUTO_INCREMENT,
 `usertoken_uid` varchar(100) DEFAULT NULL,
 `usertoken_mobilenumber` varchar(10) DEFAULT NULL,
 `usertoken_used` enum('TRUE','FALSE') NOT NULL DEFAULT 'FALSE',
 `usertoken_addedon` timestamp NOT NULL DEFAULT current_timestamp(),
 `usertoken_expirytime` timestamp NULL DEFAULT NULL,
 PRIMARY KEY (`idusertoken`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci



campaign => CREATE TABLE `campaign` (
 `idcampaign` int(11) NOT NULL AUTO_INCREMENT,
 `campaign_uid` varchar(56) NOT NULL,
 `campaign_name` varchar(255) NOT NULL,
 `campaign_thumbnail` varchar(512) DEFAULT NULL,
 `campaign_description` text,
 `campaign_addedon` timestamp NOT NULL DEFAULT current_timestamp(),
 `campaign_addedby` enum('ADMIN','SYSTEM') NOT NULL DEFAULT 'ADMIN',
 `campaign_modifiedon` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
 `campaign_modifiedby` enum('ADMIN','SYSTEM') DEFAULT NULL,
 PRIMARY KEY (`idcampaign`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci

campaign_image =>	CREATE TABLE `campaign_image` (
 `idcampaign_image` int(11) NOT NULL AUTO_INCREMENT,
 `campaign_image_uid` varchar(56) NOT NULL,
 `campaign_idcampaign` int(11) NOT NULL,
 `campaign_image_url` varchar(512) NOT NULL,
 `campaign_image_position` int(11) NOT NULL DEFAULT '0',
 `campaign_image_addedon` timestamp NOT NULL DEFAULT current_timestamp(),
 `campaign_image_status` enum('ACTIVE','INACTIVE') NOT NULL DEFAULT 'ACTIVE',
  PRIMARY KEY (`idcampaign_image`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci