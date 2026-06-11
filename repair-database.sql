-- =============================================================================
-- WBB Support Shop – Nur Aufräumen (DROP + SQL-Log löschen)
-- VORHER: Backup!
--
-- ACHTUNG: Nach diesem Skript sind KEINE Shop-Tabellen mehr da!
-- SHOW TABLES LIKE 'wcf1_wbbs1%' → leer ist NORMAL bis Schritt 2.
--
-- Besser: fix-database-all-in-one.sql (macht Aufräumen + Anlegen in einem Schritt)
-- Oder danach: install-tables-manual.sql ausführen
-- =============================================================================

USE `admin_wsc62`;

DELETE FROM wcf1_package_installation_sql_log WHERE sqlTable LIKE 'wbbs1_%';
DELETE FROM wcf1_package_installation_sql_log WHERE sqlTable LIKE '%wbbs1_%';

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

-- Anschließend install-tables-manual.sql ausführen (legt Tabellen neu an).
