<?php
include('../../includes/header.php');
requireLogin();

if (isset($_POST['save'])) {
    // Generate invoice number
    $last = $conn->query("SELECT MAX(id) as max_id FROM sales")->fetch_assoc();
    $next_id = ($last['max_id'] ?? 0) + 1;
    $invoice_no = 'INV-' . str_pad($next_id, 4, '0', STR_PAD_LEFT);

    $customer_id = (int)$_POST['customer_id'];
    $vehicle_id = !empty($_POST['vehicle_id']) ? (int)$_POST['vehicle_id'] : null;
    $sales_date = $_POST['sales_date'];
    $payment_type = $_POST['payment_type'];
    $transport_charge = floatval($_POST['transport_charge']);
    $paid_amount = floatval($_POST['paid_amount']);
    $remarks = $_POST['remarks'];

    $subtotal = 0;
    $product_ids = $_POST['product_id'] ?? [];
    $qtys = $_POST['item_qty'] ?? [];
    $rates = $_POST['item_rate'] ?? [];

    for ($j = 0; $j < count($product_ids); $j++) {
        if (!empty($product_ids[$j]) && $qtys[$j] > 0) {
            $subtotal += floatval($qtys[$j]) * floatval($rates[$j]);
        }
    }

    $grand_total = $subtotal + $transport_charge;
    $balance_amount = $grand_total - $paid_amount;

    $stmt = $conn->prepare("INSERT INTO sales (invoice_no, sales_date, customer_id, vehicle_id, payment_type, transport_charge, subtotal, grand_total, paid_amount, balance_amount, remarks) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiisdddds", $invoice_no, $sales_date, $customer_id, $vehicle_id, $payment_type, $transport_charge, $subtotal, $grand_total, $paid_amount, $balance_amount, $remarks);

    // Fix: handle nullable vehicle_id
    if ($vehicle_id === null) {
        $stmt = $conn->prepare("INSERT INTO sales (invoice_no, sales_date, customer_id, vehicle_id, payment_type, transport_charge, subtotal, grand_total, paid_amount, balance_amount, remarks) VALUES (?, ?, ?, NULL, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisddddds", $invoice_no, $sales_date, $customer_id, $payment_type, $transport_charge, $subtotal, $grand_total, $paid_amount, $balance_amount, $remarks);
    }

    $stmt->execute();
    $sales_id = $conn->insert_id;

    // Insert sale items
    $item_stmt = $conn->prepare("INSERT INTO sales_items (sales_id, product_id, qty, rate, total) VALUES (?, ?, ?, ?, ?)");
    for ($j = 0; $j < count($product_ids); $j++) {
        if (!empty($product_ids[$j]) && $qtys[$j] > 0) {
            $p_id = (int)$product_ids[$j];
            $q = floatval($qtys[$j]);
            $r = floatval($rates[$j]);
            $t = $q * $r;
            $item_stmt->bind_param("iiddd", $sales_id, $p_id, $q, $r, $t);
            $item_stmt->execute();
        }
    }

    header("Location: invoice.php?id=$sales_id");
    exit;
}

$customers = $conn->query("SELECT * FROM customers ORDER BY customer_name");
$vehicles = $conn->query("SELECT * FROM vehicles ORDER BY vehicle_no");
$products = $conn->query("SELECT * FROM products ORDER BY product_name");
$products_arr = [];
while ($p = $products->fetch_assoc()) { $products_arr[] = $p; }
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-plus-circle"></i> <?php echo t('add_new'); ?> <?php echo t('sales'); ?></h4>
    <a href="list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> <?php echo t('back'); ?></a>
</div>

<div class="card card-box border-0 p-4">
    <form method="post" id="salesForm">
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-3">
                <label class="form-label"><?php echo t('sales_date'); ?> *</label>
                <input type="date" name="sales_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label"><?php echo t('customer_name'); ?> *</label>
                <select name="customer_id" class="form-select" required>
                    <option value=""><?php echo t('select_customer'); ?></option>
                    <?php while($c = $customers->fetch_assoc()): ?>
                    <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['customer_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label"><?php echo t('vehicle_no'); ?></label>
                <select name="vehicle_id" class="form-select">
                    <option value=""><?php echo t('select_vehicle'); ?></option>
                    <?php while($v = $vehicles->fetch_assoc()): ?>
                    <option value="<?php echo $v['id']; ?>"><?php echo htmlspecialchars($v['vehicle_no'] . ' - ' . $v['driver_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label"><?php echo t('payment_type'); ?> *</label>
                <select name="payment_type" class="form-select" required>
                    <option value="Cash"><?php echo t('cash'); ?></option>
                    <option value="Credit"><?php echo t('credit'); ?></option>
                </select>
            </div>
        </div>

        <h5 class="mb-3">Items</h5>
        <div class="table-responsive">
            <table class="table" id="itemsTable">
                <thead>
                    <tr>
                        <th><?php echo t('product_name'); ?></th>
                        <th><?php echo t('qty'); ?></th>
                        <th><?php echo t('rate'); ?></th>
                        <th><?php echo t('total'); ?></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="itemsBody">
                    <tr>
                        <td>
                            <select name="product_id[]" class="form-select product-select" onchange="setRate(this)" required>
                                <option value=""><?php echo t('select_product'); ?></option>
                                <?php foreach($products_arr as $p): ?>
                                <option value="<?php echo $p['id']; ?>" data-rate="<?php echo $p['rate']; ?>"><?php echo htmlspecialchars($p['product_name'] . ' (' . $p['size'] . ')'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td><input type="number" step="0.01" name="item_qty[]" class="form-control item-qty" oninput="calcRow(this)" required></td>
                        <td><input type="number" step="0.01" name="item_rate[]" class="form-control item-rate" oninput="calcRow(this)" required></td>
                        <td><input type="number" step="0.01" class="form-control item-total" readonly></td>
                        <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)"><i class="bi bi-x"></i></button></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <button type="button" class="btn btn-outline-success btn-sm mb-3" onclick="addRow()"><i class="bi bi-plus"></i> <?php echo t('add_item'); ?></button>

        <div class="row g-3">
            <div class="col-12 col-md-3">
                <label class="form-label"><?php echo t('subtotal'); ?></label>
                <input type="number" step="0.01" id="subtotal" class="form-control" readonly>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label"><?php echo t('transport_charge'); ?></label>
                <input type="number" step="0.01" name="transport_charge" id="transport_charge" class="form-control" value="0" oninput="calcTotal()">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label"><?php echo t('grand_total'); ?></label>
                <input type="number" step="0.01" id="grand_total" class="form-control fw-bold" readonly>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label"><?php echo t('paid_amount'); ?></label>
                <input type="number" step="0.01" name="paid_amount" class="form-control" value="0">
            </div>
            <div class="col-12">
                <label class="form-label"><?php echo t('remarks'); ?></label>
                <input type="text" name="remarks" class="form-control">
            </div>
            <div class="col-12">
                <button type="submit" name="save" class="btn btn-success btn-lg"><i class="bi bi-check-circle"></i> <?php echo t('save'); ?> <?php echo t('invoice'); ?></button>
            </div>
        </div>
    </form>
</div>

<script>
var productsData = <?php echo json_encode($products_arr); ?>;

function setRate(sel) {
    var opt = sel.options[sel.selectedIndex];
    var rate = opt.getAttribute('data-rate') || 0;
    var row = sel.closest('tr');
    row.querySelector('.item-rate').value = rate;
    calcRow(sel);
}

function calcRow(el) {
    var row = el.closest('tr');
    var qty = parseFloat(row.querySelector('.item-qty').value) || 0;
    var rate = parseFloat(row.querySelector('.item-rate').value) || 0;
    row.querySelector('.item-total').value = (qty * rate).toFixed(2);
    calcTotal();
}

function calcTotal() {
    var totals = document.querySelectorAll('.item-total');
    var sub = 0;
    totals.forEach(function(t) { sub += parseFloat(t.value) || 0; });
    document.getElementById('subtotal').value = sub.toFixed(2);
    var transport = parseFloat(document.getElementById('transport_charge').value) || 0;
    document.getElementById('grand_total').value = (sub + transport).toFixed(2);
}

function addRow() {
    var tbody = document.getElementById('itemsBody');
    var firstRow = tbody.querySelector('tr');
    var newRow = firstRow.cloneNode(true);
    newRow.querySelectorAll('input').forEach(function(inp) { inp.value = ''; });
    newRow.querySelector('select').selectedIndex = 0;
    tbody.appendChild(newRow);
}

function removeRow(btn) {
    var tbody = document.getElementById('itemsBody');
    if (tbody.querySelectorAll('tr').length > 1) {
        btn.closest('tr').remove();
        calcTotal();
    }
}
</script>

<?php include('../../includes/footer.php'); ?>
