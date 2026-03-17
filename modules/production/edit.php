<?php
include('../../includes/header.php');
requireLogin();

$id = (int)$_GET['id'];

if (isset($_POST['save'])) {
    $stmt = $conn->prepare("UPDATE production SET production_date=?, location_id=?, product_id=?, qty=?, worker_cost=?, remarks=? WHERE id=?");
    $location_id = (int)$_POST['location_id'];
    $product_id = (int)$_POST['product_id'];
    $qty = floatval($_POST['qty']);
    $worker_cost = floatval($_POST['worker_cost']);
    $stmt->bind_param("siiddsi", $_POST['production_date'], $location_id, $product_id, $qty, $worker_cost, $_POST['remarks'], $id);
    $stmt->execute();
    header("Location: list.php");
    exit;
}

$row = $conn->query("SELECT * FROM production WHERE id = $id")->fetch_assoc();
if (!$row) { header("Location: list.php"); exit; }

$locations = $conn->query("SELECT * FROM quarry_locations ORDER BY location_name");
$products = $conn->query("SELECT * FROM products ORDER BY product_name");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-pencil-square"></i> <?php echo t('edit'); ?> <?php echo t('production'); ?></h4>
    <a href="list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> <?php echo t('back'); ?></a>
</div>

<div class="card card-box border-0 p-4">
    <form method="post">
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <label class="form-label"><?php echo t('production_date'); ?> *</label>
                <input type="date" name="production_date" class="form-control" value="<?php echo $row['production_date']; ?>" required>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label"><?php echo t('location_name'); ?> *</label>
                <select name="location_id" class="form-select" required>
                    <?php while($loc = $locations->fetch_assoc()): ?>
                    <option value="<?php echo $loc['id']; ?>" <?php echo $row['location_id'] == $loc['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($loc['location_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label"><?php echo t('product_name'); ?> *</label>
                <select name="product_id" class="form-select" required>
                    <?php while($prod = $products->fetch_assoc()): ?>
                    <option value="<?php echo $prod['id']; ?>" <?php echo $row['product_id'] == $prod['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($prod['product_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label"><?php echo t('qty'); ?> *</label>
                <input type="number" step="0.01" name="qty" class="form-control" value="<?php echo $row['qty']; ?>" required>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label"><?php echo t('worker_cost'); ?></label>
                <input type="number" step="0.01" name="worker_cost" class="form-control" value="<?php echo $row['worker_cost']; ?>">
            </div>
            <div class="col-12 col-md-4">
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
