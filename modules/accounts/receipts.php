<?php
include('../../includes/header.php');
requireLogin();

if (isset($_POST['save'])) {
    $stmt = $conn->prepare("INSERT INTO receipts (receipt_date, customer_id, amount, payment_mode, remarks) VALUES (?, ?, ?, ?, ?)");
    $customer_id = (int)$_POST['customer_id'];
    $amount = floatval($_POST['amount']);
    $stmt->bind_param("sidss", $_POST['receipt_date'], $customer_id, $amount, $_POST['payment_mode'], $_POST['remarks']);
    $stmt->execute();
    echo '<div class="alert alert-success alert-dismissible fade show">Receipt saved successfully</div>';
}

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM receipts WHERE id = " . (int)$_GET['delete']);
}

$customers = $conn->query("SELECT * FROM customers ORDER BY customer_name");
$receipts = $conn->query("SELECT r.*, c.customer_name FROM receipts r LEFT JOIN customers c ON r.customer_id = c.id ORDER BY r.receipt_date DESC, r.id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-wallet2"></i> <?php echo t('receipts'); ?></h4>
</div>

<div class="card card-box border-0 p-4 mb-4">
    <h5 class="mb-3"><?php echo t('add_new'); ?> <?php echo t('receipts'); ?></h5>
    <form method="post">
        <div class="row g-3">
            <div class="col-12 col-md-3">
                <label class="form-label"><?php echo t('date'); ?> *</label>
                <input type="date" name="receipt_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label"><?php echo t('customer_name'); ?> *</label>
                <select name="customer_id" class="form-select" required>
                    <option value=""><?php echo t('select_customer'); ?></option>
                    <?php while($c = $customers->fetch_assoc()): ?>
                    <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['customer_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label"><?php echo t('amount'); ?> *</label>
                <input type="number" step="0.01" name="amount" class="form-control" required>
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label"><?php echo t('payment_mode'); ?></label>
                <select name="payment_mode" class="form-select">
                    <option value="Cash"><?php echo t('cash'); ?></option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="UPI">UPI</option>
                    <option value="Cheque">Cheque</option>
                </select>
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label"><?php echo t('remarks'); ?></label>
                <input type="text" name="remarks" class="form-control">
            </div>
            <div class="col-12">
                <button type="submit" name="save" class="btn btn-success"><i class="bi bi-check-circle"></i> <?php echo t('save'); ?></button>
            </div>
        </div>
    </form>
</div>

<div class="card card-box border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th><?php echo t('sl_no'); ?></th>
                    <th><?php echo t('date'); ?></th>
                    <th><?php echo t('customer_name'); ?></th>
                    <th><?php echo t('amount'); ?></th>
                    <th><?php echo t('payment_mode'); ?></th>
                    <th><?php echo t('remarks'); ?></th>
                    <th><?php echo t('action'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while($row = $receipts->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $row['receipt_date']; ?></td>
                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                    <td>&#8377; <?php echo number_format($row['amount'], 2); ?></td>
                    <td><?php echo htmlspecialchars($row['payment_mode']); ?></td>
                    <td><?php echo htmlspecialchars($row['remarks']); ?></td>
                    <td>
                        <a href="receipts.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>
