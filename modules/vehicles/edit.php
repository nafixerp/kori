<?php
include('../../includes/header.php');
requireLogin();

$id = (int)$_GET['id'];

if (isset($_POST['save'])) {
    $stmt = $conn->prepare("UPDATE vehicles SET vehicle_no=?, driver_name=?, driver_phone=?, type=? WHERE id=?");
    $stmt->bind_param("ssssi", $_POST['vehicle_no'], $_POST['driver_name'], $_POST['driver_phone'], $_POST['type'], $id);
    $stmt->execute();
    header("Location: list.php");
    exit;
}

$row = $conn->query("SELECT * FROM vehicles WHERE id = $id")->fetch_assoc();
if (!$row) { header("Location: list.php"); exit; }
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-pencil-square"></i> <?php echo t('edit'); ?> <?php echo t('vehicles'); ?></h4>
    <a href="list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> <?php echo t('back'); ?></a>
</div>

<div class="card card-box border-0 p-4">
    <form method="post">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('vehicle_no'); ?> *</label>
                <input type="text" name="vehicle_no" class="form-control" value="<?php echo htmlspecialchars($row['vehicle_no']); ?>" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('driver_name'); ?></label>
                <input type="text" name="driver_name" class="form-control" value="<?php echo htmlspecialchars($row['driver_name']); ?>">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('driver_phone'); ?></label>
                <input type="text" name="driver_phone" class="form-control" value="<?php echo htmlspecialchars($row['driver_phone']); ?>">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('vehicle_type'); ?></label>
                <select name="type" class="form-select">
                    <?php foreach(['Lorry','Tipper','Mini Truck','Trailer','Other'] as $t_val): ?>
                    <option value="<?php echo $t_val; ?>" <?php echo $row['type'] === $t_val ? 'selected' : ''; ?>><?php echo $t_val; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" name="save" class="btn btn-success"><i class="bi bi-check-circle"></i> <?php echo t('save'); ?></button>
            </div>
        </div>
    </form>
</div>

<?php include('../../includes/footer.php'); ?>
