-- =============================================================================
-- WBB Support Shop – ALLES IN EINEM
-- VORHER: Backup!
--
-- WICHTIG: Zeile USE unten muss deine WCF-Datenbank heißen (Standard: admin_wsc62).
-- Nicht in "information_schema" oder "mysql" ausführen!
--
-- Danach: shop_tabellen = 16 → ACP Cache leeren → Produkt hinzufügen testen
-- =============================================================================

USE `admin_wsc62`;

DROP TABLE IF EXISTS wcf1_wbbs1_import_map;
DROP TABLE IF EXISTS wcf1_wbbs1_download_log;
DROP TABLE IF EXISTS wcf1_wbbs1_cart_item;
DROP TABLE IF EXISTS wcf1_wbbs1_license;
DROP TABLE IF EXISTS wcf1_wbbs1_invoice;
DROP TABLE IF EXISTS wcf1_wbbs1_order_item;
DROP TABLE IF EXISTS wcf1_wbbs1_order;
DROP TABLE IF EXISTS wcf1_wbbs1_user_membership;
DROP TABLE IF EXISTS wcf1_wbbs1_membership;
DROP TABLE IF EXISTS wcf1_wbbs1_coupon;
DROP TABLE IF EXISTS wcf1_wbbs1_product_page;
DROP TABLE IF EXISTS wcf1_wbbs1_product_feature;
DROP TABLE IF EXISTS wcf1_wbbs1_product_image;
DROP TABLE IF EXISTS wcf1_wbbs1_product_file;
DROP TABLE IF EXISTS wcf1_wbbs1_product;
DROP TABLE IF EXISTS wcf1_wbbs1_category;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_category (
	categoryID INT(10) NOT NULL AUTO_INCREMENT,
	title VARCHAR(255) NOT NULL,
	description TEXT NOT NULL,
	showOrder INT(10) NOT NULL DEFAULT 0,
	isDisabled TINYINT(1) NOT NULL DEFAULT 0,
	time INT(10) NOT NULL,
	PRIMARY KEY (categoryID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_product (
	productID INT(10) NOT NULL AUTO_INCREMENT,
	categoryID INT(10) NOT NULL DEFAULT 0,
	title VARCHAR(255) NOT NULL,
	description TEXT NOT NULL,
	shortDescription TEXT NOT NULL,
	packageIdentifier VARCHAR(191) NOT NULL DEFAULT '',
	price INT(10) NOT NULL DEFAULT 0,
	currencyID INT(10) NOT NULL DEFAULT 1,
	productType ENUM('download','membership','free') NOT NULL DEFAULT 'download',
	membershipID INT(10) NOT NULL DEFAULT 0,
	membershipDuration INT(10) NOT NULL DEFAULT 0,
	isDisabled TINYINT(1) NOT NULL DEFAULT 0,
	isFeatured TINYINT(1) NOT NULL DEFAULT 0,
	showOrder INT(10) NOT NULL DEFAULT 0,
	cumulativeLikes INT(10) NOT NULL DEFAULT 0,
	time INT(10) NOT NULL,
	updateTime INT(10) NOT NULL,
	PRIMARY KEY (productID),
	KEY packageIdentifier (packageIdentifier),
	KEY categoryID (categoryID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_product_file (
	fileID INT(10) NOT NULL AUTO_INCREMENT,
	productID INT(10) NOT NULL,
	filename VARCHAR(255) NOT NULL,
	version VARCHAR(255) NOT NULL,
	filesize INT(10) NOT NULL DEFAULT 0,
	sha256 VARCHAR(255) NOT NULL,
	downloads INT(10) NOT NULL DEFAULT 0,
	isLatest TINYINT(1) NOT NULL DEFAULT 0,
	time INT(10) NOT NULL,
	PRIMARY KEY (fileID),
	KEY productID (productID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_product_image (
	imageID INT(10) NOT NULL AUTO_INCREMENT,
	productID INT(10) NOT NULL,
	imageType ENUM('cover','screenshot','gallery','icon') NOT NULL DEFAULT 'gallery',
	filename VARCHAR(255) NOT NULL,
	originalFilename VARCHAR(255) NOT NULL DEFAULT '',
	title VARCHAR(255) NOT NULL DEFAULT '',
	filesize INT(10) NOT NULL DEFAULT 0,
	mimeType VARCHAR(100) NOT NULL DEFAULT '',
	showOrder INT(10) NOT NULL DEFAULT 0,
	isCover TINYINT(1) NOT NULL DEFAULT 0,
	time INT(10) NOT NULL,
	PRIMARY KEY (imageID),
	KEY productID (productID),
	KEY productID_imageType (productID, imageType)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_product_feature (
	featureID INT(10) NOT NULL AUTO_INCREMENT,
	productID INT(10) NOT NULL,
	title VARCHAR(255) NOT NULL,
	description TEXT NOT NULL,
	showOrder INT(10) NOT NULL DEFAULT 0,
	time INT(10) NOT NULL,
	PRIMARY KEY (featureID),
	KEY productID (productID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_product_page (
	pageID INT(10) NOT NULL AUTO_INCREMENT,
	productID INT(10) NOT NULL,
	title VARCHAR(255) NOT NULL,
	slug VARCHAR(255) NOT NULL,
	content MEDIUMTEXT NOT NULL,
	showOrder INT(10) NOT NULL DEFAULT 0,
	isDisabled TINYINT(1) NOT NULL DEFAULT 0,
	time INT(10) NOT NULL,
	PRIMARY KEY (pageID),
	KEY productID (productID),
	UNIQUE KEY productID_slug (productID, slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_coupon (
	couponID INT(10) NOT NULL AUTO_INCREMENT,
	code VARCHAR(255) NOT NULL,
	discountType ENUM('percent','fixed') NOT NULL DEFAULT 'percent',
	discountValue INT(10) NOT NULL DEFAULT 0,
	maxRedemptions INT(10) NOT NULL DEFAULT 0,
	redemptionCount INT(10) NOT NULL DEFAULT 0,
	minOrderValue INT(10) NOT NULL DEFAULT 0,
	validFrom INT(10) DEFAULT NULL,
	validTo INT(10) DEFAULT NULL,
	isDisabled TINYINT(1) NOT NULL DEFAULT 0,
	productIDs TEXT NOT NULL,
	time INT(10) NOT NULL,
	PRIMARY KEY (couponID),
	UNIQUE KEY code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_membership (
	membershipID INT(10) NOT NULL AUTO_INCREMENT,
	title VARCHAR(255) NOT NULL,
	description TEXT NOT NULL,
	groupID INT(10) NOT NULL,
	durationDays INT(10) NOT NULL DEFAULT 30,
	price INT(10) NOT NULL DEFAULT 0,
	isDisabled TINYINT(1) NOT NULL DEFAULT 0,
	time INT(10) NOT NULL,
	PRIMARY KEY (membershipID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_user_membership (
	userMembershipID INT(10) NOT NULL AUTO_INCREMENT,
	userID INT(10) NOT NULL,
	membershipID INT(10) NOT NULL,
	groupID INT(10) NOT NULL,
	validFrom INT(10) DEFAULT NULL,
	validTo INT(10) DEFAULT NULL,
	isActive TINYINT(1) NOT NULL DEFAULT 1,
	orderID INT(10) NOT NULL DEFAULT 0,
	time INT(10) NOT NULL,
	PRIMARY KEY (userMembershipID),
	KEY userID (userID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_order (
	orderID INT(10) NOT NULL AUTO_INCREMENT,
	orderNumber VARCHAR(255) NOT NULL,
	userID INT(10) NOT NULL,
	total INT(10) NOT NULL DEFAULT 0,
	discount INT(10) NOT NULL DEFAULT 0,
	couponID INT(10) NOT NULL DEFAULT 0,
	paymentMethod ENUM('paypal','banktransfer','free') NOT NULL DEFAULT 'banktransfer',
	status ENUM('pending','awaiting_payment','paid','cancelled','refunded') NOT NULL DEFAULT 'pending',
	paymentReference VARCHAR(255) NOT NULL DEFAULT '',
	billingAddress MEDIUMTEXT NOT NULL,
	time INT(10) NOT NULL,
	paidTime INT(10) DEFAULT NULL,
	PRIMARY KEY (orderID),
	UNIQUE KEY orderNumber (orderNumber),
	KEY userID (userID),
	KEY status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_order_item (
	orderItemID INT(10) NOT NULL AUTO_INCREMENT,
	orderID INT(10) NOT NULL,
	productID INT(10) NOT NULL,
	title VARCHAR(255) NOT NULL,
	price INT(10) NOT NULL DEFAULT 0,
	quantity INT(10) NOT NULL DEFAULT 1,
	PRIMARY KEY (orderItemID),
	KEY orderID (orderID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_invoice (
	invoiceID INT(10) NOT NULL AUTO_INCREMENT,
	orderID INT(10) NOT NULL,
	invoiceNumber VARCHAR(255) NOT NULL,
	userID INT(10) NOT NULL,
	total INT(10) NOT NULL DEFAULT 0,
	taxRate INT(10) NOT NULL DEFAULT 0,
	taxAmount INT(10) NOT NULL DEFAULT 0,
	billingAddress MEDIUMTEXT NOT NULL,
	lineItems MEDIUMTEXT NOT NULL,
	status ENUM('draft','issued','paid','cancelled') NOT NULL DEFAULT 'issued',
	time INT(10) NOT NULL,
	PRIMARY KEY (invoiceID),
	UNIQUE KEY invoiceNumber (invoiceNumber),
	KEY orderID (orderID),
	KEY userID (userID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_license (
	licenseID INT(10) NOT NULL AUTO_INCREMENT,
	userID INT(10) NOT NULL,
	productID INT(10) NOT NULL,
	packageIdentifier VARCHAR(255) NOT NULL,
	licenseKey VARCHAR(255) NOT NULL,
	serialNumber VARCHAR(255) NOT NULL,
	orderID INT(10) NOT NULL DEFAULT 0,
	isActive TINYINT(1) NOT NULL DEFAULT 1,
	validTo INT(10) DEFAULT NULL,
	time INT(10) NOT NULL,
	PRIMARY KEY (licenseID),
	UNIQUE KEY licenseKey (licenseKey),
	UNIQUE KEY serialNumber (serialNumber),
	KEY userID_package (userID, packageIdentifier)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_cart_item (
	cartItemID INT(10) NOT NULL AUTO_INCREMENT,
	userID INT(10) NOT NULL,
	productID INT(10) NOT NULL,
	quantity INT(10) NOT NULL DEFAULT 1,
	time INT(10) NOT NULL,
	PRIMARY KEY (cartItemID),
	KEY userID (userID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_download_log (
	logID INT(10) NOT NULL AUTO_INCREMENT,
	userID INT(10) NOT NULL,
	productID INT(10) NOT NULL,
	fileID INT(10) NOT NULL,
	ipAddress VARCHAR(39) NOT NULL DEFAULT '',
	time INT(10) NOT NULL,
	PRIMARY KEY (logID),
	KEY userID (userID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

CREATE TABLE IF NOT EXISTS wcf1_wbbs1_import_map (
	mapID INT(10) NOT NULL AUTO_INCREMENT,
	entityType VARCHAR(255) NOT NULL,
	sourceID INT(10) NOT NULL,
	targetID INT(10) NOT NULL,
	time INT(10) NOT NULL,
	PRIMARY KEY (mapID),
	UNIQUE KEY entityType_sourceID (entityType, sourceID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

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

-- Prüfung: Liste der Shop-Tabellen (sollte 17 Zeilen zeigen)
SHOW TABLES LIKE 'wcf1_wbbs1%';
