<?php
include('../../includes/header.php');
requireLogin();

$id = (int)$_GET['id'];

if (isset($_POST['save'])) {
    $stmt = $conn->prepare("UPDATE customers SET customer_name=?, phone=?, whatsapp=?, address=?, place=?, opening_balance=? WHERE id=?");
    $opening_balance = floatval($_POST['opening_balance']);
    $stmt->bind_param("sssssdi", $_POST['customer_name'], $_POST['phone'], $_POST['whatsapp'], $_POST['address'], $_POST['place'], $opening_balance, $id);
    $stmt->execute();
    header("Location: list.php");
    exit;
}

$row = $conn->query("SELECT * FROM customers WHERE id = $id")->fetch_assoc();
if (!$row) { header("Location: list.php"); exit; }
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-pencil-square"></i> <?php echo t('edit'); ?> <?php echo t('customers'); ?></h4>
    <a href="list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> <?php echo t('back'); ?></a>
</div>

<div class="card card-box border-0 p-4">
    <form method="post">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('customer_name'); ?> *</label>
                <input type="text" name="customer_name" class="form-control" value="<?php echo htmlspecialchars($row['customer_name']); ?>" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('phone'); ?></label>
                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($row['phone']); ?>">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('whatsapp'); ?></label>
                <input type="text" name="whatsapp" class="form-control" value="<?php echo htmlspecialchars($row['whatsapp']); ?>">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('place'); ?></label>
                <input type="text" name="place" class="form-control" value="<?php echo htmlspecialchars($row['place']); ?>">
            </div>
            <div class="col-12">
                <label class="form-label"><?php echo t('address'); ?></label>
                <textarea name="address" class="form-control" rows="2"><?php echo htmlspecialchars($row['address']); ?></textarea>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('opening_balance'); ?></label>
                <input type="number" step="0.01" name="opening_balance" class="form-control" value="<?php echo $row['opening_balance']; ?>">
            </div>
            <div class="col-12">
                <button type="submit" name="save" class="btn btn-success"><i class="bi bi-check-circle"></i> <?php echo t('save'); ?></button>
            </div>
        </div>
    </form>
</div>

<?php include('../../includes/footer.php'); ?>
