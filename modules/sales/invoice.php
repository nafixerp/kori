<?php
include('../../includes/header.php');
requireLogin();

$id = (int)$_GET['id'];

$sale = $conn->query("SELECT s.*, c.customer_name, c.phone, c.whatsapp, c.address, c.place,
    v.vehicle_no, v.driver_name
    FROM sales s
    LEFT JOIN customers c ON s.customer_id = c.id
    LEFT JOIN vehicles v ON s.vehicle_id = v.id
    WHERE s.id = $id")->fetch_assoc();

if (!$sale) { header("Location: list.php"); exit; }

$items = $conn->query("SELECT si.*, p.product_name, p.size, p.unit FROM sales_items si
    LEFT JOIN products p ON si.product_id = p.id
    WHERE si.sales_id = $id");

// Build WhatsApp message
$whatsapp_number = preg_replace('/[^0-9]/', '', $sale['whatsapp'] ?? '');
if (!$whatsapp_number) {
    $whatsapp_number = preg_replace('/[^0-9]/', '', $sale['phone'] ?? '');
}

// Build message in current language
$items_list = [];
$items->data_seek(0);
while ($item = $items->fetch_assoc()) {
    $items_list[] = $item;
}

if ($lang === 'ml') {
    $wa_msg = "ഇൻവോയ്സ് നമ്പർ: " . $sale['invoice_no'] . "\n";
    $wa_msg .= "തീയതി: " . $sale['sales_date'] . "\n";
    $wa_msg .= "---\n";
    foreach ($items_list as $item) {
        $wa_msg .= $item['product_name'] . " - " . $item['qty'] . " x Rs." . number_format($item['rate'], 2) . " = Rs." . number_format($item['total'], 2) . "\n";
    }
    $wa_msg .= "---\n";
    if ($sale['transport_charge'] > 0) {
        $wa_msg .= "ട്രാൻസ്പോർട്ട്: Rs." . number_format($sale['transport_charge'], 2) . "\n";
    }
    $wa_msg .= "ആകെ തുക: Rs." . number_format($sale['grand_total'], 2) . "\n";
    $wa_msg .= "അടച്ച തുക: Rs." . number_format($sale['paid_amount'], 2) . "\n";
    if ($sale['balance_amount'] > 0) {
        $wa_msg .= "ബാലൻസ്: Rs." . number_format($sale['balance_amount'], 2) . "\n";
    }
    $wa_msg .= "\nനന്ദി! - Kori ERP";
} else {
    $wa_msg = "Invoice No: " . $sale['invoice_no'] . "\n";
    $wa_msg .= "Date: " . $sale['sales_date'] . "\n";
    $wa_msg .= "---\n";
    foreach ($items_list as $item) {
        $wa_msg .= $item['product_name'] . " - " . $item['qty'] . " x Rs." . number_format($item['rate'], 2) . " = Rs." . number_format($item['total'], 2) . "\n";
    }
    $wa_msg .= "---\n";
    if ($sale['transport_charge'] > 0) {
        $wa_msg .= "Transport: Rs." . number_format($sale['transport_charge'], 2) . "\n";
    }
    $wa_msg .= "Grand Total: Rs." . number_format($sale['grand_total'], 2) . "\n";
    $wa_msg .= "Paid: Rs." . number_format($sale['paid_amount'], 2) . "\n";
    if ($sale['balance_amount'] > 0) {
        $wa_msg .= "Balance: Rs." . number_format($sale['balance_amount'], 2) . "\n";
    }
    $wa_msg .= "\nThank you! - Kori ERP";
}

$whatsapp_url = "https://wa.me/" . $whatsapp_number . "?text=" . rawurlencode($wa_msg);
?>

<div class="no-print d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-file-earmark-text"></i> <?php echo t('invoice'); ?></h4>
    <div>
        <a href="list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> <?php echo t('back'); ?></a>
        <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> <?php echo t('print'); ?></button>
        <?php if ($whatsapp_number): ?>
        <a href="<?php echo $whatsapp_url; ?>" target="_blank" class="btn btn-whatsapp"><i class="bi bi-whatsapp"></i> <?php echo t('share_whatsapp'); ?></a>
        <?php endif; ?>
    </div>
</div>

<div class="card card-box border-0 p-4" id="invoiceArea">
    <div class="row mb-4">
        <div class="col-6">
            <h3 class="text-success fw-bold"><?php echo t('company_name'); ?></h3>
            <p class="text-muted mb-0">Kerala Chenkallu Business</p>
        </div>
        <div class="col-6 text-end">
            <h4><?php echo t('invoice'); ?></h4>
            <p class="mb-0"><strong><?php echo t('invoice_no'); ?>:</strong> <?php echo htmlspecialchars($sale['invoice_no']); ?></p>
            <p class="mb-0"><strong><?php echo t('date'); ?>:</strong> <?php echo $sale['sales_date']; ?></p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-6">
            <strong><?php echo t('customer_name'); ?>:</strong><br>
            <?php echo htmlspecialchars($sale['customer_name']); ?><br>
            <?php if ($sale['address']): ?>
                <?php echo htmlspecialchars($sale['address']); ?><br>
            <?php endif; ?>
            <?php if ($sale['place']): ?>
                <?php echo htmlspecialchars($sale['place']); ?><br>
            <?php endif; ?>
            <?php if ($sale['phone']): ?>
                <i class="bi bi-telephone"></i> <?php echo htmlspecialchars($sale['phone']); ?>
            <?php endif; ?>
        </div>
        <div class="col-6 text-end">
            <?php if ($sale['vehicle_no']): ?>
                <strong><?php echo t('vehicle_no'); ?>:</strong> <?php echo htmlspecialchars($sale['vehicle_no']); ?><br>
                <strong><?php echo t('driver_name'); ?>:</strong> <?php echo htmlspecialchars($sale['driver_name']); ?><br>
            <?php endif; ?>
            <strong><?php echo t('payment_type'); ?>:</strong>
            <span class="badge <?php echo $sale['payment_type'] === 'Cash' ? 'bg-success' : 'bg-warning text-dark'; ?>">
                <?php echo htmlspecialchars($sale['payment_type']); ?>
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th><?php echo t('sl_no'); ?></th>
                    <th><?php echo t('product_name'); ?></th>
                    <th><?php echo t('size'); ?></th>
                    <th><?php echo t('qty'); ?></th>
                    <th><?php echo t('unit'); ?></th>
                    <th><?php echo t('rate'); ?></th>
                    <th><?php echo t('total'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach($items_list as $item): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td><?php echo htmlspecialchars($item['size']); ?></td>
                    <td><?php echo number_format($item['qty'], 2); ?></td>
                    <td><?php echo htmlspecialchars($item['unit']); ?></td>
                    <td>&#8377; <?php echo number_format($item['rate'], 2); ?></td>
                    <td>&#8377; <?php echo number_format($item['total'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="row">
        <div class="col-md-6 offset-md-6">
            <table class="table table-sm">
                <tr>
                    <td class="text-end"><strong><?php echo t('subtotal'); ?>:</strong></td>
                    <td class="text-end">&#8377; <?php echo number_format($sale['subtotal'], 2); ?></td>
                </tr>
                <?php if ($sale['transport_charge'] > 0): ?>
                <tr>
                    <td class="text-end"><strong><?php echo t('transport_charge'); ?>:</strong></td>
                    <td class="text-end">&#8377; <?php echo number_format($sale['transport_charge'], 2); ?></td>
                </tr>
                <?php endif; ?>
                <tr class="table-success">
                    <td class="text-end"><strong><?php echo t('grand_total'); ?>:</strong></td>
                    <td class="text-end"><strong>&#8377; <?php echo number_format($sale['grand_total'], 2); ?></strong></td>
                </tr>
                <tr>
                    <td class="text-end"><strong><?php echo t('paid_amount'); ?>:</strong></td>
                    <td class="text-end">&#8377; <?php echo number_format($sale['paid_amount'], 2); ?></td>
                </tr>
                <?php if ($sale['balance_amount'] > 0): ?>
                <tr class="table-danger">
                    <td class="text-end"><strong><?php echo t('balance_amount'); ?>:</strong></td>
                    <td class="text-end"><strong>&#8377; <?php echo number_format($sale['balance_amount'], 2); ?></strong></td>
                </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <?php if ($sale['remarks']): ?>
    <p><strong><?php echo t('remarks'); ?>:</strong> <?php echo htmlspecialchars($sale['remarks']); ?></p>
    <?php endif; ?>

    <hr>
    <p class="text-center text-muted"><?php echo t('thank_you'); ?></p>
</div>

<?php include('../../includes/footer.php'); ?>
