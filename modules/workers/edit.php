<?php
include('../../includes/header.php');
requireLogin();

$id = (int)$_GET['id'];

if (isset($_POST['save'])) {
    $stmt = $conn->prepare("UPDATE workers SET worker_name=?, phone=?, work_type=?, daily_wage=? WHERE id=?");
    $daily_wage = floatval($_POST['daily_wage']);
    $stmt->bind_param("sssdi", $_POST['worker_name'], $_POST['phone'], $_POST['work_type'], $daily_wage, $id);
    $stmt->execute();
    header("Location: list.php");
    exit;
}

$row = $conn->query("SELECT * FROM workers WHERE id = $id")->fetch_assoc();
if (!$row) { header("Location: list.php"); exit; }
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-pencil-square"></i> <?php echo t('edit'); ?> <?php echo t('workers'); ?></h4>
    <a href="list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> <?php echo t('back'); ?></a>
</div>

<div class="card card-box border-0 p-4">
    <form method="post">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('worker_name'); ?> *</label>
                <input type="text" name="worker_name" class="form-control" value="<?php echo htmlspecialchars($row['worker_name']); ?>" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('phone'); ?></label>
                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($row['phone']); ?>">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('work_type'); ?></label>
                <input type="text" name="work_type" class="form-control" value="<?php echo htmlspecialchars($row['work_type']); ?>">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('daily_wage'); ?></label>
                <input type="number" step="0.01" name="daily_wage" class="form-control" value="<?php echo $row['daily_wage']; ?>">
            </div>
            <div class="col-12">
                <button type="submit" name="save" class="btn btn-success"><i class="bi bi-check-circle"></i> <?php echo t('save'); ?></button>
            </div>
        </div>
    </form>
</div>

<?php include('../../includes/footer.php'); ?>
