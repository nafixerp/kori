<?php
include('../../includes/header.php');
requireLogin();

$id = (int)$_GET['id'];

if (isset($_POST['save'])) {
    $stmt = $conn->prepare("UPDATE expenses SET expense_date=?, expense_type=?, amount=?, remarks=? WHERE id=?");
    $amount = floatval($_POST['amount']);
    $stmt->bind_param("ssdsi", $_POST['expense_date'], $_POST['expense_type'], $amount, $_POST['remarks'], $id);
    $stmt->execute();
    header("Location: list.php");
    exit;
}

$row = $conn->query("SELECT * FROM expenses WHERE id = $id")->fetch_assoc();
if (!$row) { header("Location: list.php"); exit; }
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-pencil-square"></i> <?php echo t('edit'); ?> <?php echo t('expenses'); ?></h4>
    <a href="list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> <?php echo t('back'); ?></a>
</div>

<div class="card card-box border-0 p-4">
    <form method="post">
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <label class="form-label"><?php echo t('date'); ?> *</label>
                <input type="date" name="expense_date" class="form-control" value="<?php echo $row['expense_date']; ?>" required>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label"><?php echo t('expense_type'); ?> *</label>
                <select name="expense_type" class="form-select" required>
                    <?php foreach(['Diesel','Labour','Machine Repair','Loading','Miscellaneous'] as $type): ?>
                    <option value="<?php echo $type; ?>" <?php echo $row['expense_type'] === $type ? 'selected' : ''; ?>><?php echo $type; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label"><?php echo t('amount'); ?> *</label>
                <input type="number" step="0.01" name="amount" class="form-control" value="<?php echo $row['amount']; ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label"><?php echo t('remarks'); ?></label>
                <input type="text" name="remarks" class="form-control" value="<?php echo htmlspecialchars($row['remarks']); ?>">
            </div>
            <div class="col-12">
                <button type="submit" name="save" class="btn btn-success"><i class="bi bi-check-circle"></i> <?php echo t('save'); ?></button>
            </div>
        </div>
    </form>
</div>

<?php include('../../includes/footer.php'); ?>
