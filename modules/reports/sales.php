<?php
include('../../includes/header.php');
requireLogin();

$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');

$result = $conn->query("SELECT s.*, c.customer_name FROM sales s
    LEFT JOIN customers c ON s.customer_id = c.id
    WHERE s.sales_date BETWEEN '$from' AND '$to'
    ORDER BY s.sales_date DESC");

$total_sales = 0;
$total_paid = 0;
$total_balance = 0;
?>

<h4 class="mb-3"><i class="bi bi-bar-chart"></i> <?php echo t('sales_report'); ?></h4>

<div class="card card-box border-0 p-3 mb-4">
    <form method="get" class="row g-3 align-items-end">
        <div class="col-auto">
            <label class="form-label"><?php echo t('from_date'); ?></label>
            <input type="date" name="from" class="form-control" value="<?php echo htmlspecialchars($from); ?>">
        </div>
        <div class="col-auto">
            <label class="form-label"><?php echo t('to_date'); ?></label>
            <input type="date" name="to" class="form-control" value="<?php echo htmlspecialchars($to); ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-success"><?php echo t('generate'); ?></button>
        </div>
    </form>
</div>

<div class="card card-box border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th><?php echo t('invoice_no'); ?></th>
                    <th><?php echo t('date'); ?></th>
                    <th><?php echo t('customer_name'); ?></th>
                    <th><?php echo t('grand_total'); ?></th>
                    <th><?php echo t('paid_amount'); ?></th>
                    <th><?php echo t('balance_amount'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()):
                    $total_sales += $row['grand_total'];
                    $total_paid += $row['paid_amount'];
                    $total_balance += $row['balance_amount'];
                ?>
                <tr>
                    <td><a href="/modules/sales/invoice.php?id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['invoice_no']); ?></a></td>
                    <td><?php echo $row['sales_date']; ?></td>
                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                    <td>&#8377; <?php echo number_format($row['grand_total'], 2); ?></td>
                    <td>&#8377; <?php echo number_format($row['paid_amount'], 2); ?></td>
                    <td>&#8377; <?php echo number_format($row['balance_amount'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
                <tr class="table-success fw-bold">
                    <td colspan="3"><?php echo t('total'); ?></td>
                    <td>&#8377; <?php echo number_format($total_sales, 2); ?></td>
                    <td>&#8377; <?php echo number_format($total_paid, 2); ?></td>
                    <td>&#8377; <?php echo number_format($total_balance, 2); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>
