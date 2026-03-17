<?php
include('../../includes/header.php');
requireLogin();

if (isset($_POST['save'])) {
    $stmt = $conn->prepare("INSERT INTO expenses (expense_date, expense_type, amount, remarks) VALUES (?, ?, ?, ?)");
    $amount = floatval($_POST['amount']);
    $stmt->bind_param("ssds", $_POST['expense_date'], $_POST['expense_type'], $amount, $_POST['remarks']);
    $stmt->execute();
    header("Location: list.php");
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-plus-circle"></i> <?php echo t('add_new'); ?> <?php echo t('expenses'); ?></h4>
    <a href="list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> <?php echo t('back'); ?></a>
</div>

<div class="card card-box border-0 p-4">
    <form method="post">
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <label class="form-label"><?php echo t('date'); ?> *</label>
                <input type="date" name="expense_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label"><?php echo t('expense_type'); ?> *</label>
                <select name="expense_type" class="form-select" required>
                    <option value="Diesel"><?php echo t('diesel'); ?></option>
                    <option value="Labour"><?php echo t('labour'); ?></option>
                    <option value="Machine Repair"><?php echo t('machine_repair'); ?></option>
                    <option value="Loading"><?php echo t('loading'); ?></option>
                    <option value="Miscellaneous"><?php echo t('miscellaneous'); ?></option>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label"><?php echo t('amount'); ?> *</label>
                <input type="number" step="0.01" name="amount" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label"><?php echo t('remarks'); ?></label>
                <input type="text" name="remarks" class="form-control">
            </div>
            <div class="col-12">
                <button type="submit" name="save" class="btn btn-success"><i class="bi bi-check-circle"></i> <?php echo t('save'); ?></button>
            </div>
        </div>
    </form>
</div>

<?php include('../../includes/footer.php'); ?>
