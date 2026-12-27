-- Exécuter uniquement sur bihelia_eval2, après migrations. Aucun accès aux clients.
USE bihelia_eval2;
CREATE OR REPLACE SQL SECURITY DEFINER VIEW bi_product_stock AS
SELECT nom AS product_name, stock, prix AS price, disponible AS available FROM produits;
CREATE OR REPLACE SQL SECURITY DEFINER VIEW bi_sales_monthly AS
SELECT oi.product_name, oi.quantity,
       CAST(DATE_FORMAT(o.created_at, '%Y-%m-01') AS DATE) AS sale_month
FROM order_items oi JOIN orders o ON o.id = oi.order_id
WHERE o.status IN ('confirmed','shipped','delivered');
CREATE OR REPLACE SQL SECURITY DEFINER VIEW bi_order_summary AS
SELECT status, total FROM orders;
-- Créer un compte dédié avec un mot de passe fort choisi par vous, puis uniquement :
-- GRANT SELECT ON bihelia_eval2.bi_product_stock TO 'bihelia_reader'@'localhost';
-- GRANT SELECT ON bihelia_eval2.bi_sales_monthly TO 'bihelia_reader'@'localhost';
-- GRANT SELECT ON bihelia_eval2.bi_order_summary TO 'bihelia_reader'@'localhost';
-- Vérifier SHOW GRANTS : aucun autre privilège, notamment sur les tables brutes.
