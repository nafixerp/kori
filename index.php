<?php
include('includes/header.php');
requireLogin();

$today = date('Y-m-d');

$sales_q = $conn->query("SELECT IFNULL(SUM(grand_total),0) AS total_sales FROM sales WHERE sales_date='$today'");
$sales = $sales_q->fetch_assoc()['total_sales'];

$exp_q = $conn->query("SELECT IFNULL(SUM(amount),0) AS total_expense FROM expenses WHERE expense_date='$today'");
$expense = $exp_q->fetch_assoc()['total_expense'];

$prod_q = $conn->query("SELECT IFNULL(SUM(qty),0) AS total_production FROM production WHERE production_date='$today'");
$production = $prod_q->fetch_assoc()['total_production'];

$pending_q = $conn->query("SELECT IFNULL(SUM(balance_amount),0) AS total_pending FROM sales WHERE balance_amount > 0");
$pending = $pending_q->fetch_assoc()['total_pending'];

$stock_q = $conn->query("SELECT COUNT(*) AS total_products FROM products");
$total_products = $stock_q->fetch_assoc()['total_products'];

// Recent sales
$recent_sales = $conn->query("SELECT s.*, c.customer_name FROM sales s LEFT JOIN customers c ON s.customer_id = c.id ORDER BY s.id DESC LIMIT 5");

// Recent expenses
$recent_expenses = $conn->query("SELECT * FROM expenses ORDER BY id DESC LIMIT 5");
?>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card card-box p-3 border-0">
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="bi bi-currency-rupee text-success fs-4"></i>
                </div>
                <div>
                    <small class="text-muted"><?php echo t('today_sales'); ?></small>
                    <h4 class="mb-0">&#8377; <?php echo number_format($sales, 2); ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-box p-3 border-0">
            <div class="d-flex align-items-center">
                <div class="bg-danger bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="bi bi-cash-stack text-danger fs-4"></i>
                </div>
                <div>
                    <small class="text-muted"><?php echo t('today_expense'); ?></small>
                    <h4 class="mb-0">&#8377; <?php echo number_format($expense, 2); ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-box p-3 border-0">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="bi bi-hammer text-primary fs-4"></i>
                </div>
                <div>
                    <small class="text-muted"><?php echo t('today_production'); ?></small>
                    <h4 class="mb-0"><?php echo number_format($production, 2); ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-box p-3 border-0">
            <div class="d-flex align-items-center">
                <div class="bg-warning bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="bi bi-exclamation-triangle text-warning fs-4"></i>
                </div>
                <div>
                    <small class="text-muted"><?php echo t('pending_payments'); ?></small>
                    <h4 class="mb-0">&#8377; <?php echo number_format($pending, 2); ?></h4>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-md-6">
        <div class="card card-box border-0 p-3">
            <h5 class="mb-3"><i class="bi bi-receipt"></i> Recent <?php echo t('sales'); ?></h5>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th><?php echo t('invoice_no'); ?></th>
                            <th><?php echo t('customer_name'); ?></th>
                            <th><?php echo t('grand_total'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recent_sales && $recent_sales->num_rows > 0): ?>
                            <?php while($row = $recent_sales->fetch_assoc()): ?>
                            <tr>
                                <td><a href="/modules/sales/invoice.php?id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['invoice_no']); ?></a></td>
                                <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                <td>&#8377; <?php echo number_format($row['grand_total'], 2); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-muted"><?php echo t('no_records'); ?></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="card card-box border-0 p-3">
            <h5 class="mb-3"><i class="bi bi-cash-stack"></i> Recent <?php echo t('expenses'); ?></h5>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th><?php echo t('date'); ?></th>
                            <th><?php echo t('expense_type'); ?></th>
                            <th><?php echo t('amount'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recent_expenses && $recent_expenses->num_rows > 0): ?>
                            <?php while($row = $recent_expenses->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['expense_date']; ?></td>
                                <td><?php echo htmlspecialchars($row['expense_type']); ?></td>
                                <td>&#8377; <?php echo number_format($row['amount'], 2); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-muted"><?php echo t('no_records'); ?></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
