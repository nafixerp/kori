<?php
include('../../includes/header.php');
requireLogin();

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM production WHERE id = " . (int)$_GET['delete']);
}

$result = $conn->query("SELECT p.*, pr.product_name, q.location_name FROM production p
    LEFT JOIN products pr ON p.product_id = pr.id
    LEFT JOIN quarry_locations q ON p.location_id = q.id
    ORDER BY p.production_date DESC, p.id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-hammer"></i> <?php echo t('production'); ?></h4>
    <a href="add.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> <?php echo t('add_new'); ?></a>
</div>

<div class="card card-box border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th><?php echo t('sl_no'); ?></th>
                    <th><?php echo t('production_date'); ?></th>
                    <th><?php echo t('location_name'); ?></th>
                    <th><?php echo t('product_name'); ?></th>
                    <th><?php echo t('qty'); ?></th>
                    <th><?php echo t('worker_cost'); ?></th>
                    <th><?php echo t('remarks'); ?></th>
                    <th><?php echo t('action'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $row['production_date']; ?></td>
                    <td><?php echo htmlspecialchars($row['location_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                    <td><?php echo number_format($row['qty'], 2); ?></td>
                    <td>&#8377; <?php echo number_format($row['worker_cost'], 2); ?></td>
                    <td><?php echo htmlspecialchars($row['remarks']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                        <a href="list.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>
