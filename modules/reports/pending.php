<?php
include('../../includes/header.php');
requireLogin();

$result = $conn->query("SELECT c.id, c.customer_name, c.phone, c.whatsapp, c.place, c.opening_balance,
    IFNULL((SELECT SUM(grand_total) FROM sales WHERE customer_id = c.id), 0) AS total_sales,
    IFNULL((SELECT SUM(amount) FROM receipts WHERE customer_id = c.id), 0) AS total_receipts,
    c.opening_balance + IFNULL((SELECT SUM(grand_total) FROM sales WHERE customer_id = c.id), 0)
    - IFNULL((SELECT SUM(paid_amount) FROM sales WHERE customer_id = c.id), 0)
    - IFNULL((SELECT SUM(amount) FROM receipts WHERE customer_id = c.id), 0) AS pending_amount
    FROM customers c
    HAVING pending_amount > 0
    ORDER BY pending_amount DESC");

$total_pending = 0;
?>

<h4 class="mb-3"><i class="bi bi-exclamation-triangle"></i> <?php echo t('pending_report'); ?></h4>

<div class="card card-box border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th><?php echo t('sl_no'); ?></th>
                    <th><?php echo t('customer_name'); ?></th>
                    <th><?php echo t('phone'); ?></th>
                    <th><?php echo t('place'); ?></th>
                    <th>Pending <?php echo t('amount'); ?></th>
                    <th><?php echo t('action'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while($row = $result->fetch_assoc()):
                    $total_pending += $row['pending_amount'];
                    $wa_number = preg_replace('/[^0-9]/', '', $row['whatsapp'] ?: $row['phone']);
                    $wa_msg = ($lang === 'ml')
                        ? "നമസ്കാരം " . $row['customer_name'] . ", നിങ്ങളുടെ ബാക്കി തുക Rs." . number_format($row['pending_amount'], 2) . " ആണ്. ദയവായി പേയ്മെന്റ് ചെയ്യുക. - Kori ERP"
                        : "Dear " . $row['customer_name'] . ", your pending amount is Rs." . number_format($row['pending_amount'], 2) . ". Please make the payment. - Kori ERP";
                ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['place']); ?></td>
                    <td class="text-danger fw-bold">&#8377; <?php echo number_format($row['pending_amount'], 2); ?></td>
                    <td>
                        <a href="/modules/accounts/ledger.php?customer_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info text-white"><i class="bi bi-eye"></i></a>
                        <?php if ($wa_number): ?>
                        <a href="https://wa.me/<?php echo $wa_number; ?>?text=<?php echo rawurlencode($wa_msg); ?>" target="_blank" class="btn btn-sm btn-whatsapp"><i class="bi bi-whatsapp"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
                <tr class="table-danger fw-bold">
                    <td colspan="4"><?php echo t('total'); ?> <?php echo t('pending_payments'); ?></td>
                    <td>&#8377; <?php echo number_format($total_pending, 2); ?></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>
