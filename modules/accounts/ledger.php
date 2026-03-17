<?php
include('../../includes/header.php');
requireLogin();

$customers = $conn->query("SELECT * FROM customers ORDER BY customer_name");
$selected = isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : 0;
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-journal-text"></i> <?php echo t('customer_ledger'); ?></h4>
</div>

<div class="card card-box border-0 p-4 mb-4">
    <form method="get" class="row g-3">
        <div class="col-12 col-md-4">
            <label class="form-label"><?php echo t('customer_name'); ?></label>
            <select name="customer_id" class="form-select" onchange="this.form.submit()">
                <option value=""><?php echo t('select_customer'); ?></option>
                <?php while($c = $customers->fetch_assoc()): ?>
                <option value="<?php echo $c['id']; ?>" <?php echo $selected == $c['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['customer_name']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>
    </form>
</div>

<?php if ($selected > 0):
    $customer = $conn->query("SELECT * FROM customers WHERE id = $selected")->fetch_assoc();

    // Get all sales for this customer
    $sales = $conn->query("SELECT sales_date as txn_date, invoice_no as description, grand_total as debit, 0 as credit FROM sales WHERE customer_id = $selected
        UNION ALL
        SELECT receipt_date as txn_date, CONCAT('Receipt - ', payment_mode) as description, 0 as debit, amount as credit FROM receipts WHERE customer_id = $selected
        ORDER BY txn_date, description");

    $opening = $customer['opening_balance'];
    $balance = $opening;
?>

<div class="card card-box border-0">
    <div class="p-3">
        <strong><?php echo htmlspecialchars($customer['customer_name']); ?></strong>
        | <?php echo t('opening_balance'); ?>: &#8377; <?php echo number_format($opening, 2); ?>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th><?php echo t('date'); ?></th>
                    <th>Description</th>
                    <th>Debit</th>
                    <th>Credit</th>
                    <th><?php echo t('balance_amount'); ?></th>
                </tr>
            </thead>
            <tbody>
                <tr class="table-secondary">
                    <td colspan="4"><strong><?php echo t('opening_balance'); ?></strong></td>
                    <td><strong>&#8377; <?php echo number_format($opening, 2); ?></strong></td>
                </tr>
                <?php while($row = $sales->fetch_assoc()):
                    $balance += $row['debit'] - $row['credit'];
                ?>
                <tr>
                    <td><?php echo $row['txn_date']; ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td><?php echo $row['debit'] > 0 ? '&#8377; ' . number_format($row['debit'], 2) : ''; ?></td>
                    <td><?php echo $row['credit'] > 0 ? '&#8377; ' . number_format($row['credit'], 2) : ''; ?></td>
                    <td><strong>&#8377; <?php echo number_format($balance, 2); ?></strong></td>
                </tr>
                <?php endwhile; ?>
                <tr class="table-warning">
                    <td colspan="4"><strong>Closing Balance</strong></td>
                    <td><strong>&#8377; <?php echo number_format($balance, 2); ?></strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php include('../../includes/footer.php'); ?>
