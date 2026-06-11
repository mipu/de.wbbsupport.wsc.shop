-- =============================================================================
-- WBB Support Shop – manuelle Deinstallation (ACP defekt)
-- Paket: de.wbbsupport.wsc.shop
--
-- VORHER: Datenbank-Backup anlegen!
-- Tabellenpräfix ggf. anpassen (Standard: wcf1_)
-- =============================================================================

-- Package-ID ermitteln
SET @package := 'de.wbbsupport.wsc.shop';
SET @packageID := (SELECT packageID FROM wcf1_package WHERE package = @package LIMIT 1);

-- ---------------------------------------------------------------------------
-- 0) Installations-Log für Shop-Tabellen (WICHTIG bei manuellem Tabellen-Drop!)
--    Ohne diesen Schritt: "unbekannte Tabelle wbbs1_* kann nicht verändert werden"
-- ---------------------------------------------------------------------------
DELETE FROM wcf1_package_installation_sql_log WHERE sqlTable LIKE 'wbbs1_%';

-- ---------------------------------------------------------------------------
-- 1) Installations-Warteschlange / Logs
-- ---------------------------------------------------------------------------
DELETE FROM wcf1_package_installation_queue WHERE package = @package;
DELETE FROM wcf1_package_installation_file_log WHERE packageID = @packageID;
DELETE FROM wcf1_package_update_file WHERE packageID = @packageID;

-- ---------------------------------------------------------------------------
-- 2) Event-Listener, Cronjobs
-- ---------------------------------------------------------------------------
DELETE FROM wcf1_event_listener WHERE packageID = @packageID;

DELETE FROM wcf1_cronjob WHERE packageID = @packageID
   OR cronjobName LIKE 'de.wbbsupport.wsc.shop.%';

-- ---------------------------------------------------------------------------
-- 3) Menüs & Seiten
-- ---------------------------------------------------------------------------
DELETE FROM wcf1_menu_item WHERE packageID = @packageID
   OR identifier LIKE 'de.wbbsupport.wsc.shop.%';

DELETE FROM wcf1_page_content WHERE pageID IN (
    SELECT pageID FROM wcf1_page WHERE packageID = @packageID
       OR identifier LIKE 'de.wbbsupport.wsc.shop.%'
);
DELETE FROM wcf1_page WHERE packageID = @packageID
   OR identifier LIKE 'de.wbbsupport.wsc.shop.%';

DELETE FROM wcf1_acp_menu_item WHERE packageID = @packageID
   OR menuItem LIKE 'wcf.acp.menu.link.wbb.shop%';

-- ---------------------------------------------------------------------------
-- 4) Benutzergruppen-Berechtigungen
-- ---------------------------------------------------------------------------
DELETE FROM wcf1_user_group_option_value WHERE optionID IN (
    SELECT optionID FROM wcf1_user_group_option
    WHERE optionName LIKE 'admin.shop.%' OR optionName LIKE 'user.shop.%'
);
DELETE FROM wcf1_user_group_option
WHERE optionName LIKE 'admin.shop.%' OR optionName LIKE 'user.shop.%';

-- ---------------------------------------------------------------------------
-- 5) Optionen
-- ---------------------------------------------------------------------------
DELETE FROM wcf1_option WHERE packageID = @packageID
   OR optionName LIKE 'wbb_shop_%';

DELETE FROM wcf1_option_category WHERE packageID = @packageID
   OR categoryName LIKE 'wbb_shop%';

-- ---------------------------------------------------------------------------
-- 6) Sprache (nur Kategorien/Items dieses Pakets)
-- ---------------------------------------------------------------------------
DELETE FROM wcf1_language_item WHERE languageCategoryID IN (
    SELECT languageCategoryID FROM wcf1_language_category WHERE packageID = @packageID
);
DELETE FROM wcf1_language_category WHERE packageID = @packageID;

-- ---------------------------------------------------------------------------
-- 7) Templates
-- ---------------------------------------------------------------------------
DELETE FROM wcf1_template WHERE templateGroupID IN (
    SELECT templateGroupID FROM wcf1_template_group WHERE packageID = @packageID
);
DELETE FROM wcf1_template_group WHERE packageID = @packageID;

-- ---------------------------------------------------------------------------
-- 8) Object Types (falls vorhanden)
-- ---------------------------------------------------------------------------
DELETE FROM wcf1_object_type WHERE packageID = @packageID;

-- ---------------------------------------------------------------------------
-- 9) Paket-Eintrag
-- ---------------------------------------------------------------------------
DELETE FROM wcf1_package WHERE package = @package;

-- ---------------------------------------------------------------------------
-- 10) Shop-Tabellen (Daten gehen verloren!)
--     WCF-Präfix beachten: wcf1_wbbs1_*
-- ---------------------------------------------------------------------------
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
