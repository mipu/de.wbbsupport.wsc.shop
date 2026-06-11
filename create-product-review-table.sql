-- Rezensionstabelle manuell anlegen (sofortiger Fix in phpMyAdmin)
-- Datenbank: admin_wsc62

USE `admin_wsc62`;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_product_review (
	reviewID INT(10) NOT NULL AUTO_INCREMENT,
	productID INT(10) NOT NULL,
	userID INT(10) NOT NULL,
	rating INT(10) NOT NULL,
	title VARCHAR(255) NOT NULL DEFAULT '',
	message TEXT NOT NULL,
	isDisabled TINYINT(1) NOT NULL DEFAULT 0,
	time INT(10) NOT NULL,
	PRIMARY KEY (reviewID),
	KEY productID (productID),
	UNIQUE KEY userID_productID (userID, productID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

SHOW TABLES LIKE 'wcf1_wbbs1_product_review';
