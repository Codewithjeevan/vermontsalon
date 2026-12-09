-- Role permission checkboxes for the new Package list tab and the 3 new summary reports.
-- Safe to run more than once.

-- 1) Checkbox rows (shown on Role > Add/Edit)
INSERT INTO tbl_access (module_name, function_name, label_name, parent_id, del_status)
SELECT '', n.function_name, n.label_name, n.parent_id, 'Live'
FROM (
    SELECT 'package_list' AS function_name, 'List Package' AS label_name, 138 AS parent_id
    UNION ALL SELECT 'summary_sales_package_report', 'Summary Sales Package Report', 249
    UNION ALL SELECT 'all_summary_sales_report', 'All Summary Sales Report', 249
    UNION ALL SELECT 'audit_sales_report', 'Audit Sales Report', 249
) AS n
WHERE EXISTS (SELECT 1 FROM tbl_access p WHERE p.id = n.parent_id)
  AND NOT EXISTS (
      SELECT 1 FROM tbl_access a
      WHERE a.function_name = n.function_name
  );

-- 2) Keep current behaviour for existing roles: whoever could open the old
--    page gets the new checkbox ticked (they can untick it afterwards).
INSERT INTO tbl_role_access (role_id, access_parent_id, access_child_id)
SELECT DISTINCT ra.role_id, newa.parent_id, newa.id
FROM tbl_role_access ra
JOIN tbl_access olda ON olda.id = ra.access_child_id
JOIN tbl_access newa ON newa.parent_id = olda.parent_id
WHERE (
        (olda.parent_id = 249 AND olda.function_name = 'summary_sales_report'
            AND newa.function_name IN ('summary_sales_package_report','all_summary_sales_report','audit_sales_report'))
     OR (olda.parent_id = 138 AND olda.function_name = 'list'
            AND newa.function_name = 'package_list')
      )
  AND NOT EXISTS (
      SELECT 1 FROM tbl_role_access x
      WHERE x.role_id = ra.role_id AND x.access_child_id = newa.id
  );
