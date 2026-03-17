<?php
include('../../includes/header.php');
requireLogin();

if (isset($_POST['save'])) {
    $stmt = $conn->prepare("INSERT INTO vehicles (vehicle_no, driver_name, driver_phone, type) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $_POST['vehicle_no'], $_POST['driver_name'], $_POST['driver_phone'], $_POST['type']);
    $stmt->execute();
    header("Location: list.php");
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-plus-circle"></i> <?php echo t('add_new'); ?> <?php echo t('vehicles'); ?></h4>
    <a href="list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> <?php echo t('back'); ?></a>
</div>

<div class="card card-box border-0 p-4">
    <form method="post">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('vehicle_no'); ?> *</label>
                <input type="text" name="vehicle_no" class="form-control" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('driver_name'); ?></label>
                <input type="text" name="driver_name" class="form-control">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('driver_phone'); ?></label>
                <input type="text" name="driver_phone" class="form-control">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('vehicle_type'); ?></label>
                <select name="type" class="form-select">
                    <option value="Lorry">Lorry</option>
                    <option value="Tipper">Tipper</option>
                    <option value="Mini Truck">Mini Truck</option>
                    <option value="Trailer">Trailer</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" name="save" class="btn btn-success"><i class="bi bi-check-circle"></i> <?php echo t('save'); ?></button>
            </div>
        </div>
    </form>
</div>

<?php include('../../includes/footer.php'); ?>
