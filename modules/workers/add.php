<?php
include('../../includes/header.php');
requireLogin();

if (isset($_POST['save'])) {
    $stmt = $conn->prepare("INSERT INTO workers (worker_name, phone, work_type, daily_wage) VALUES (?, ?, ?, ?)");
    $daily_wage = floatval($_POST['daily_wage']);
    $stmt->bind_param("sssd", $_POST['worker_name'], $_POST['phone'], $_POST['work_type'], $daily_wage);
    $stmt->execute();
    header("Location: list.php");
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-plus-circle"></i> <?php echo t('add_new'); ?> <?php echo t('workers'); ?></h4>
    <a href="list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> <?php echo t('back'); ?></a>
</div>

<div class="card card-box border-0 p-4">
    <form method="post">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('worker_name'); ?> *</label>
                <input type="text" name="worker_name" class="form-control" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('phone'); ?></label>
                <input type="text" name="phone" class="form-control">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('work_type'); ?></label>
                <input type="text" name="work_type" class="form-control">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('daily_wage'); ?></label>
                <input type="number" step="0.01" name="daily_wage" class="form-control" value="0">
            </div>
            <div class="col-12">
                <button type="submit" name="save" class="btn btn-success"><i class="bi bi-check-circle"></i> <?php echo t('save'); ?></button>
            </div>
        </div>
    </form>
</div>

<?php include('../../includes/footer.php'); ?>
