<?php
include('../../includes/header.php');
requireLogin();

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM expenses WHERE id = " . (int)$_GET['delete']);
}

$result = $conn->query("SELECT * FROM expenses ORDER BY expense_date DESC, id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-cash-stack"></i> <?php echo t('expenses'); ?></h4>
    <a href="add.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> <?php echo t('add_new'); ?></a>
</div>

<div class="card card-box border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th><?php echo t('sl_no'); ?></th>
                    <th><?php echo t('date'); ?></th>
                    <th><?php echo t('expense_type'); ?></th>
                    <th><?php echo t('amount'); ?></th>
                    <th><?php echo t('remarks'); ?></th>
                    <th><?php echo t('action'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $row['expense_date']; ?></td>
                    <td><?php echo htmlspecialchars($row['expense_type']); ?></td>
                    <td>&#8377; <?php echo number_format($row['amount'], 2); ?></td>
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
