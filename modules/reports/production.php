<?php
include('../../includes/header.php');
requireLogin();

$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');

$result = $conn->query("SELECT p.*, pr.product_name, q.location_name FROM production p
    LEFT JOIN products pr ON p.product_id = pr.id
    LEFT JOIN quarry_locations q ON p.location_id = q.id
    WHERE p.production_date BETWEEN '$from' AND '$to'
    ORDER BY p.production_date DESC");

$total_qty = 0;
$total_cost = 0;
?>

<h4 class="mb-3"><i class="bi bi-bar-chart"></i> <?php echo t('daily_production_report'); ?></h4>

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
                    <th><?php echo t('date'); ?></th>
                    <th><?php echo t('location_name'); ?></th>
                    <th><?php echo t('product_name'); ?></th>
                    <th><?php echo t('qty'); ?></th>
                    <th><?php echo t('worker_cost'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()):
                    $total_qty += $row['qty'];
                    $total_cost += $row['worker_cost'];
                ?>
                <tr>
                    <td><?php echo $row['production_date']; ?></td>
                    <td><?php echo htmlspecialchars($row['location_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                    <td><?php echo number_format($row['qty'], 2); ?></td>
                    <td>&#8377; <?php echo number_format($row['worker_cost'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
                <tr class="table-success fw-bold">
                    <td colspan="3"><?php echo t('total'); ?></td>
                    <td><?php echo number_format($total_qty, 2); ?></td>
                    <td>&#8377; <?php echo number_format($total_cost, 2); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>
