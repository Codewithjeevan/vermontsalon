INSERT INTO tbl_access (module_name, function_name, label_name, parent_id, del_status)
SELECT '', 'limit_sale_edits_to_current_month', 'Limit POS sale edits to the current month', sale.id, 'Live'
FROM tbl_access AS sale
WHERE sale.id = 138
  AND NOT EXISTS (
      SELECT 1 FROM tbl_access AS setting
      WHERE setting.parent_id = sale.id
        AND setting.function_name = 'limit_sale_edits_to_current_month'
  );
