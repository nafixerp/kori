<?php
include('../../includes/header.php');
requireLogin();

$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');

$result = $conn->query("SELECT * FROM expenses WHERE expense_date BETWEEN '$from' AND '$to' ORDER BY expense_date DESC");

// Summary by type
$summary = $conn->query("SELECT expense_type, SUM(amount) as total FROM expenses WHERE expense_date BETWEEN '$from' AND '$to' GROUP BY expense_type ORDER BY total DESC");

$grand_total = 0;
?>

<h4 class="mb-3"><i class="bi bi-bar-chart"></i> <?php echo t('expense_report'); ?></h4>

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

<div class="row g-3 mb-4">
    <?php while($s = $summary->fetch_assoc()): ?>
    <div class="col-6 col-md-3">
        <div class="card card-box p-3 border-0">
            <small class="text-muted"><?php echo htmlspecialchars($s['expense_type']); ?></small>
            <h5>&#8377; <?php echo number_format($s['total'], 2); ?></h5>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<div class="card card-box border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th><?php echo t('date'); ?></th>
                    <th><?php echo t('expense_type'); ?></th>
                    <th><?php echo t('amount'); ?></th>
                    <th><?php echo t('remarks'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()):
                    $grand_total += $row['amount'];
                ?>
                <tr>
                    <td><?php echo $row['expense_date']; ?></td>
                    <td><?php echo htmlspecialchars($row['expense_type']); ?></td>
                    <td>&#8377; <?php echo number_format($row['amount'], 2); ?></td>
                    <td><?php echo htmlspecialchars($row['remarks']); ?></td>
                </tr>
                <?php endwhile; ?>
                <tr class="table-danger fw-bold">
                    <td colspan="2"><?php echo t('total'); ?></td>
                    <td>&#8377; <?php echo number_format($grand_total, 2); ?></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>
