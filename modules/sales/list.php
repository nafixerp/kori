<?php
include('../../includes/header.php');
requireLogin();

if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM sales_items WHERE sales_id = $del_id");
    $conn->query("DELETE FROM sales WHERE id = $del_id");
}

$result = $conn->query("SELECT s.*, c.customer_name FROM sales s
    LEFT JOIN customers c ON s.customer_id = c.id
    ORDER BY s.sales_date DESC, s.id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-receipt"></i> <?php echo t('sales'); ?></h4>
    <a href="add.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> <?php echo t('add_new'); ?></a>
</div>

<div class="card card-box border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th><?php echo t('sl_no'); ?></th>
                    <th><?php echo t('invoice_no'); ?></th>
                    <th><?php echo t('sales_date'); ?></th>
                    <th><?php echo t('customer_name'); ?></th>
                    <th><?php echo t('payment_type'); ?></th>
                    <th><?php echo t('grand_total'); ?></th>
                    <th><?php echo t('paid_amount'); ?></th>
                    <th><?php echo t('balance_amount'); ?></th>
                    <th><?php echo t('action'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><a href="invoice.php?id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['invoice_no']); ?></a></td>
                    <td><?php echo $row['sales_date']; ?></td>
                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                    <td><span class="badge <?php echo $row['payment_type'] === 'Cash' ? 'bg-success' : 'bg-warning text-dark'; ?>"><?php echo htmlspecialchars($row['payment_type']); ?></span></td>
                    <td>&#8377; <?php echo number_format($row['grand_total'], 2); ?></td>
                    <td>&#8377; <?php echo number_format($row['paid_amount'], 2); ?></td>
                    <td>&#8377; <?php echo number_format($row['balance_amount'], 2); ?></td>
                    <td>
                        <a href="invoice.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info text-white"><i class="bi bi-eye"></i></a>
                        <a href="list.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>
