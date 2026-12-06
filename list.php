<?php
require 'db.php';
$pageTitle = 'Customer Invoices | Fast Fix Garage';
$customer = null;
$invoices = null;
$errorMessage = '';
$customerIdInput = trim($_GET['customer_id'] ?? '');
if ($customerIdInput !== '') {
    if (!ctype_digit($customerIdInput)) {
        $errorMessage = 'Please enter a valid numeric customer ID.';
    } else {
        $customerId = (int)$customerIdInput;
        $stmt = $conn->prepare('SELECT c.id_customer, c.customer_name, c.phone, c.address, lc.category_name FROM customer c JOIN loyalty_category lc ON c.id_category = lc.id_category WHERE c.id_customer = ?');
        $stmt->bind_param('i', $customerId);
        $stmt->execute();
        $customer = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$customer) {
            $errorMessage = 'No customer was found with ID ' . htmlspecialchars($customerIdInput, ENT_QUOTES, 'UTF-8') . '. Please check the ID and try again.';
        } else {
            $invoiceStmt = $conn->prepare('SELECT i.id_invoice, i.invoice_no, i.invoice_date, v.plate, i.total_due FROM invoice i JOIN vehicle v ON i.id_vehicle = v.id_vehicle WHERE v.id_customer = ? ORDER BY i.invoice_date DESC, i.invoice_no DESC');
            $invoiceStmt->bind_param('i', $customerId);
            $invoiceStmt->execute();
            $invoices = $invoiceStmt->get_result();
        }
    }
}
include 'header.php';
?>
<section class="page-heading"><p class="eyebrow">TASK 5</p><h1>Invoices of a customer</h1><p>Enter a customer ID to display their details and invoices.</p></section>
<section class="content-card form-card">
    <form action="list.php" method="GET" class="search-form">
        <div class="form-group"><label for="customer_id">Customer ID</label><input type="number" min="1" id="customer_id" name="customer_id" value="<?= htmlspecialchars($customerIdInput) ?>" placeholder="e.g. 205317" required></div>
        <button type="submit" class="button">Search</button>
    </form>
    <?php if ($errorMessage !== ''): ?><div class="alert alert-error spaced"><?= $errorMessage ?></div><?php endif; ?>
</section>
<?php if ($customer): ?>
<section class="content-card">
    <div class="section-top"><div><p class="eyebrow">CUSTOMER DETAILS</p><h2><?= htmlspecialchars($customer['customer_name']) ?></h2></div><span class="category-pill"><?= htmlspecialchars($customer['category_name']) ?></span></div>
    <div class="details-grid"><div><span>Customer ID</span><strong><?= (int)$customer['id_customer'] ?></strong></div><div><span>Phone</span><strong><?= htmlspecialchars($customer['phone']) ?></strong></div><div><span>Address</span><strong><?= htmlspecialchars($customer['address']) ?></strong></div></div>
    <h2 class="table-heading">Invoice history</h2>
    <?php if ($invoices && $invoices->num_rows > 0): ?>
    <div class="table-wrap"><table><thead><tr><th>Invoice number</th><th>Date</th><th>Vehicle plate</th><th class="amount">Total (OMR)</th></tr></thead><tbody>
    <?php while ($invoice = $invoices->fetch_assoc()): ?>
        <tr><td><a class="table-link" href="invoice.php?id=<?= (int)$invoice['id_invoice'] ?>"><?= htmlspecialchars($invoice['invoice_no']) ?></a></td><td><?= date('d/m/Y', strtotime($invoice['invoice_date'])) ?></td><td><?= htmlspecialchars($invoice['plate']) ?></td><td class="amount"><?= number_format((float)$invoice['total_due'], 3) ?></td></tr>
    <?php endwhile; ?>
    </tbody></table></div>
    <?php else: ?><p class="empty-state">This customer does not have any invoices yet.</p><?php endif; ?>
</section>
<?php endif; ?>
<?php include 'footer.php'; ?>
