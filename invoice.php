<?php
require 'db.php';
$pageTitle = 'Invoice | Fast Fix Garage';
$invoiceId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$invoiceId || $invoiceId < 1) {
    $invoice = null;
} else {
    $stmt = $conn->prepare('SELECT i.id_invoice, i.invoice_no, i.invoice_date, i.discount_pct_applied, i.vat_pct_applied, i.total_due, c.id_customer, c.customer_name, c.phone AS customer_phone, c.address AS customer_address, v.plate, v.make, v.model, v.model_year, g.garage_name, g.address AS garage_address, g.phone AS garage_phone, g.email AS garage_email FROM invoice i JOIN vehicle v ON i.id_vehicle = v.id_vehicle JOIN customer c ON v.id_customer = c.id_customer JOIN garage g ON i.id_garage = g.id_garage WHERE i.id_invoice = ?');
    $stmt->bind_param('i', $invoiceId);
    $stmt->execute();
    $invoice = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
$labourLines = [];
$partLines = [];
$labourTotal = 0.0;
$partsTotal = 0.0;
if ($invoice) {
    $labourStmt = $conn->prepare('SELECT s.service_name, m.mechanic_name, il.hours_worked, il.hourly_rate_applied FROM invoice_labour il JOIN service s ON il.id_service = s.id_service JOIN mechanic m ON il.id_mechanic = m.id_mechanic WHERE il.id_invoice = ? ORDER BY s.service_name, m.mechanic_name');
    $labourStmt->bind_param('i', $invoiceId);
    $labourStmt->execute();
    $result = $labourStmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $row['amount'] = (float)$row['hours_worked'] * (float)$row['hourly_rate_applied'];
        $labourTotal += $row['amount'];
        $labourLines[] = $row;
    }
    $labourStmt->close();

    $partStmt = $conn->prepare('SELECT p.part_name, ip.quantity, ip.unit_price_applied FROM invoice_part ip JOIN part p ON ip.id_part = p.id_part WHERE ip.id_invoice = ? ORDER BY p.part_name');
    $partStmt->bind_param('i', $invoiceId);
    $partStmt->execute();
    $result = $partStmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $row['amount'] = (int)$row['quantity'] * (float)$row['unit_price_applied'];
        $partsTotal += $row['amount'];
        $partLines[] = $row;
    }
    $partStmt->close();
}
include 'header.php';
?>
<?php if (!$invoice): ?>
<section class="content-card"><div class="alert alert-error">The requested invoice could not be found. Please return to the customer invoice list and select a valid invoice.</div><a class="button" href="list.php">Back to customer invoices</a></section>
<?php else:
    $subtotal = $labourTotal + $partsTotal;
    $discountAmount = $subtotal * ((float)$invoice['discount_pct_applied'] / 100);
    $afterDiscount = $subtotal - $discountAmount;
    $vatAmount = $afterDiscount * ((float)$invoice['vat_pct_applied'] / 100);
    $calculatedTotal = $afterDiscount + $vatAmount;
?>
<div class="invoice-toolbar"><a class="text-link" href="list.php?customer_id=<?= (int)$invoice['id_customer'] ?>">← Back to customer invoices</a><button class="button button-secondary no-print" onclick="window.print()">Print invoice</button></div>
<section class="invoice-sheet">
    <div class="invoice-top"><div><h1><?= htmlspecialchars($invoice['garage_name']) ?></h1><p><?= htmlspecialchars($invoice['garage_address']) ?><br>Phone: <?= htmlspecialchars($invoice['garage_phone']) ?><br>Email: <?= htmlspecialchars($invoice['garage_email']) ?></p></div><div class="invoice-label">INVOICE</div></div>
    <div class="invoice-meta"><div><span>Invoice number</span><strong><?= htmlspecialchars($invoice['invoice_no']) ?></strong></div><div><span>Date</span><strong><?= date('d/m/Y', strtotime($invoice['invoice_date'])) ?></strong></div></div>
    <div class="invoice-customer"><h3>Customer details</h3><p><strong><?= htmlspecialchars($invoice['customer_name']) ?></strong> (ID: <?= (int)$invoice['id_customer'] ?>)<br>Phone: <?= htmlspecialchars($invoice['customer_phone']) ?><br>Address: <?= htmlspecialchars($invoice['customer_address']) ?></p><p><strong>Vehicle:</strong> <?= htmlspecialchars($invoice['make'] . ' ' . $invoice['model'] . ' ' . $invoice['model_year']) ?><br><strong>Plate:</strong> <?= htmlspecialchars($invoice['plate']) ?></p></div>

    <h3 class="invoice-section-title">Labour</h3>
    <div class="table-wrap"><table><thead><tr><th>Service</th><th>Mechanic</th><th class="amount">Hours</th><th class="amount">Hourly rate</th><th class="amount">Amount (OMR)</th></tr></thead><tbody>
    <?php foreach ($labourLines as $line): ?><tr><td><?= htmlspecialchars($line['service_name']) ?></td><td><?= htmlspecialchars($line['mechanic_name']) ?></td><td class="amount"><?= number_format((float)$line['hours_worked'], 2) ?></td><td class="amount"><?= number_format((float)$line['hourly_rate_applied'], 3) ?></td><td class="amount"><?= number_format($line['amount'], 3) ?></td></tr><?php endforeach; ?>
    <?php if (!$labourLines): ?><tr><td colspan="5" class="empty-cell">No labour lines.</td></tr><?php endif; ?>
    </tbody><tfoot><tr><th colspan="4">Labour total</th><th class="amount"><?= number_format($labourTotal, 3) ?></th></tr></tfoot></table></div>

    <h3 class="invoice-section-title">Parts</h3>
    <div class="table-wrap"><table><thead><tr><th>Part</th><th class="amount">Quantity</th><th class="amount">Unit price</th><th class="amount">Amount (OMR)</th></tr></thead><tbody>
    <?php foreach ($partLines as $line): ?><tr><td><?= htmlspecialchars($line['part_name']) ?></td><td class="amount"><?= (int)$line['quantity'] ?></td><td class="amount"><?= number_format((float)$line['unit_price_applied'], 3) ?></td><td class="amount"><?= number_format($line['amount'], 3) ?></td></tr><?php endforeach; ?>
    <?php if (!$partLines): ?><tr><td colspan="4" class="empty-cell">No parts on this invoice.</td></tr><?php endif; ?>
    </tbody><tfoot><tr><th colspan="3">Parts total</th><th class="amount"><?= number_format($partsTotal, 3) ?></th></tr></tfoot></table></div>

    <div class="totals-box">
        <div><span>Total before discount</span><strong><?= number_format($subtotal, 3) ?> OMR</strong></div>
        <div><span>Discount (<?= number_format((float)$invoice['discount_pct_applied'], 2) ?>%)</span><strong>(<?= number_format($discountAmount, 3) ?>) OMR</strong></div>
        <div><span>Total after discount</span><strong><?= number_format($afterDiscount, 3) ?> OMR</strong></div>
        <div><span>VAT (<?= number_format((float)$invoice['vat_pct_applied'], 2) ?>%)</span><strong><?= number_format($vatAmount, 3) ?> OMR</strong></div>
        <div class="grand-total"><span>TOTAL DUE (OMR)</span><strong><?= number_format($calculatedTotal, 3) ?></strong></div>
    </div>
    <?php if (abs($calculatedTotal - (float)$invoice['total_due']) > 0.001): ?><p class="small-note">Note: The displayed total is calculated from the saved invoice line prices and historical rates. The stored total_due is <?= number_format((float)$invoice['total_due'], 3) ?> OMR.</p><?php endif; ?>
</section>
<?php endif; ?>
<?php include 'footer.php'; ?>
