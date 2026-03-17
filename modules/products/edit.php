<?php
include('../../includes/header.php');
requireLogin();

$id = (int)$_GET['id'];

if (isset($_POST['save'])) {
    $stmt = $conn->prepare("UPDATE products SET product_name=?, size=?, unit=?, rate=?, opening_stock=? WHERE id=?");
    $rate = floatval($_POST['rate']);
    $opening_stock = floatval($_POST['opening_stock']);
    $stmt->bind_param("sssddi", $_POST['product_name'], $_POST['size'], $_POST['unit'], $rate, $opening_stock, $id);
    $stmt->execute();
    header("Location: list.php");
    exit;
}

$row = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
if (!$row) { header("Location: list.php"); exit; }
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-pencil-square"></i> <?php echo t('edit'); ?> <?php echo t('products'); ?></h4>
    <a href="list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> <?php echo t('back'); ?></a>
</div>

<div class="card card-box border-0 p-4">
    <form method="post">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('product_name'); ?> *</label>
                <input type="text" name="product_name" class="form-control" value="<?php echo htmlspecialchars($row['product_name']); ?>" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label"><?php echo t('size'); ?></label>
                <input type="text" name="size" class="form-control" value="<?php echo htmlspecialchars($row['size']); ?>">
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label"><?php echo t('unit'); ?></label>
                <select name="unit" class="form-select">
                    <?php foreach(['Nos','CFT','Load','Ton','Sqft'] as $u): ?>
                    <option value="<?php echo $u; ?>" <?php echo $row['unit'] === $u ? 'selected' : ''; ?>><?php echo $u; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label"><?php echo t('rate'); ?></label>
                <input type="number" step="0.01" name="rate" class="form-control" value="<?php echo $row['rate']; ?>">
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label"><?php echo t('opening_stock'); ?></label>
                <input type="number" step="0.01" name="opening_stock" class="form-control" value="<?php echo $row['opening_stock']; ?>">
            </div>
            <div class="col-12">
                <button type="submit" name="save" class="btn btn-success"><i class="bi bi-check-circle"></i> <?php echo t('save'); ?></button>
            </div>
        </div>
    </form>
</div>

<?php include('../../includes/footer.php'); ?>
