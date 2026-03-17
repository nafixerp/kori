<?php
include('../../includes/header.php');
requireLogin();

$result = $conn->query("SELECT p.id, p.product_name, p.size, p.unit, p.opening_stock,
    IFNULL((SELECT SUM(qty) FROM production WHERE product_id=p.id), 0) AS produced,
    IFNULL((SELECT SUM(qty) FROM sales_items WHERE product_id=p.id), 0) AS sold,
    p.opening_stock + IFNULL((SELECT SUM(qty) FROM production WHERE product_id=p.id), 0)
    - IFNULL((SELECT SUM(qty) FROM sales_items WHERE product_id=p.id), 0) AS current_stock
    FROM products p ORDER BY p.product_name");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-box-seam"></i> <?php echo t('current_stock'); ?></h4>
</div>

<div class="card card-box border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th><?php echo t('sl_no'); ?></th>
                    <th><?php echo t('product_name'); ?></th>
                    <th><?php echo t('size'); ?></th>
                    <th><?php echo t('unit'); ?></th>
                    <th><?php echo t('opening_stock'); ?></th>
                    <th><?php echo t('production'); ?> (+)</th>
                    <th><?php echo t('sales'); ?> (-)</th>
                    <th><?php echo t('current_stock'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['size']); ?></td>
                    <td><?php echo htmlspecialchars($row['unit']); ?></td>
                    <td><?php echo number_format($row['opening_stock'], 2); ?></td>
                    <td class="text-success"><?php echo number_format($row['produced'], 2); ?></td>
                    <td class="text-danger"><?php echo number_format($row['sold'], 2); ?></td>
                    <td><strong><?php echo number_format($row['current_stock'], 2); ?></strong></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>
