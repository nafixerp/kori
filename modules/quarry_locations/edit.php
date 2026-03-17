<?php
include('../../includes/header.php');
requireLogin();

$id = (int)$_GET['id'];

if (isset($_POST['save'])) {
    $stmt = $conn->prepare("UPDATE quarry_locations SET location_name=?, address=? WHERE id=?");
    $stmt->bind_param("ssi", $_POST['location_name'], $_POST['address'], $id);
    $stmt->execute();
    header("Location: list.php");
    exit;
}

$row = $conn->query("SELECT * FROM quarry_locations WHERE id = $id")->fetch_assoc();
if (!$row) { header("Location: list.php"); exit; }
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-pencil-square"></i> <?php echo t('edit'); ?> <?php echo t('quarry_locations'); ?></h4>
    <a href="list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> <?php echo t('back'); ?></a>
</div>

<div class="card card-box border-0 p-4">
    <form method="post">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('location_name'); ?> *</label>
                <input type="text" name="location_name" class="form-control" value="<?php echo htmlspecialchars($row['location_name']); ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label"><?php echo t('address'); ?></label>
                <textarea name="address" class="form-control" rows="2"><?php echo htmlspecialchars($row['address']); ?></textarea>
            </div>
            <div class="col-12">
                <button type="submit" name="save" class="btn btn-success"><i class="bi bi-check-circle"></i> <?php echo t('save'); ?></button>
            </div>
        </div>
    </form>
</div>

<?php include('../../includes/footer.php'); ?>
