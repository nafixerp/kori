<?php
include('../config/db.php');

if (isset($_GET['product_id'])) {
    $product_id = (int)$_GET['product_id'];

    $result = $conn->query("SELECT p.opening_stock,
        IFNULL((SELECT SUM(qty) FROM production WHERE product_id=p.id), 0) AS produced,
        IFNULL((SELECT SUM(qty) FROM sales_items WHERE product_id=p.id), 0) AS sold,
        p.opening_stock + IFNULL((SELECT SUM(qty) FROM production WHERE product_id=p.id), 0)
        - IFNULL((SELECT SUM(qty) FROM sales_items WHERE product_id=p.id), 0) AS current_stock
        FROM products p WHERE p.id = $product_id");

    $data = $result->fetch_assoc();
    header('Content-Type: application/json');
    echo json_encode($data);
}
?>
