-- =============================================================================

-- WBB Support Shop – Tabellen im WoltLab-Installationslog registrieren

--

-- Wann nötig? Tabellen existieren in MySQL (z. B. per fix-database-all-in-one.sql),

-- aber Paket-Updates schlagen fehl mit:

--   "Die unbekannte Tabelle wbbs1_* kann nicht verändert werden"

--

-- VORHER: Backup! Datenbankname ggf. anpassen.

-- =============================================================================



USE `admin_wsc62`;



SET @packageID := (

    SELECT packageID FROM wcf1_package WHERE package = 'de.wbbsupport.wsc.shop' LIMIT 1

);



-- Ohne installiertes Paket abbrechen (packageID muss gesetzt sein).

SELECT IF(@packageID IS NULL, 'FEHLER: Paket de.wbbsupport.wsc.shop nicht gefunden!', CONCAT('packageID = ', @packageID)) AS status;



INSERT IGNORE INTO wcf1_package_installation_sql_log (packageID, sqlTable, sqlColumn, sqlIndex, isDone)

SELECT @packageID, CONCAT('wcf1_', t.sqlTable), '', '', 1

FROM (

    SELECT 'wbbs1_category' AS sqlTable UNION ALL

    SELECT 'wbbs1_product' UNION ALL

    SELECT 'wbbs1_product_file' UNION ALL

    SELECT 'wbbs1_product_image' UNION ALL

    SELECT 'wbbs1_product_feature' UNION ALL

    SELECT 'wbbs1_product_page' UNION ALL

    SELECT 'wbbs1_product_review' UNION ALL

    SELECT 'wbbs1_coupon' UNION ALL

    SELECT 'wbbs1_membership' UNION ALL

    SELECT 'wbbs1_user_membership' UNION ALL

    SELECT 'wbbs1_order' UNION ALL

    SELECT 'wbbs1_order_item' UNION ALL

    SELECT 'wbbs1_invoice' UNION ALL

    SELECT 'wbbs1_license' UNION ALL

    SELECT 'wbbs1_cart_item' UNION ALL

    SELECT 'wbbs1_download_log' UNION ALL

    SELECT 'wbbs1_import_map'

) t

WHERE @packageID IS NOT NULL

  AND EXISTS (

      SELECT 1

      FROM information_schema.tables ist

      WHERE ist.table_schema = DATABASE()

        AND ist.table_name = CONCAT('wcf1_', t.sqlTable)

  );



-- Prüfung

SELECT sqlTable, packageID, isDone

FROM wcf1_package_installation_sql_log

WHERE sqlTable LIKE '%wbbs1_%' AND sqlColumn = '' AND sqlIndex = ''

ORDER BY sqlTable;


