<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add_customer.php');
    exit;
}

$name = trim($_POST['customer_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$idCategory = filter_var($_POST['id_category'] ?? null, FILTER_VALIDATE_INT);

// Accept 8 digits, optionally separated by spaces, or an international +968 prefix.
$digits = preg_replace('/\D+/', '', $phone);
$validPhone = preg_match('/^(?:968)?[279]\d{7}$/', $digits) === 1;
if ($name === '' || mb_strlen($name) > 100 || $address === '' || mb_strlen($address) > 200 || !$idCategory || !$validPhone) {
    header('Location: add_customer.php?error=invalid');
    exit;
}

// Make sure the selected loyalty category exists.
$categoryCheck = $conn->prepare('SELECT id_category FROM loyalty_category WHERE id_category = ?');
$categoryCheck->bind_param('i', $idCategory);
$categoryCheck->execute();
$categoryExists = $categoryCheck->get_result()->num_rows === 1;
$categoryCheck->close();
if (!$categoryExists) {
    header('Location: add_customer.php?error=invalid');
    exit;
}

// Duplicate rule required by Task 4: same customer name and phone.
$duplicate = $conn->prepare('SELECT id_customer FROM customer WHERE LOWER(customer_name) = LOWER(?) AND phone = ? LIMIT 1');
$duplicate->bind_param('ss', $name, $phone);
$duplicate->execute();
$duplicateResult = $duplicate->get_result();
if ($duplicateResult->num_rows > 0) {
    $duplicate->close();
    header('Location: add_customer.php?error=duplicate');
    exit;
}
$duplicate->close();

// The existing LDM uses an integer customer ID as the primary key (no AUTO_INCREMENT).
// Generate the next available ID while holding a transaction lock.
$conn->begin_transaction();
try {
    $idResult = $conn->query('SELECT COALESCE(MAX(id_customer), 205316) + 1 AS next_id FROM customer FOR UPDATE');
    $newCustomerId = (int)$idResult->fetch_assoc()['next_id'];

    $insert = $conn->prepare('INSERT INTO customer (id_customer, customer_name, phone, address, id_category) VALUES (?, ?, ?, ?, ?)');
    $insert->bind_param('isssi', $newCustomerId, $name, $phone, $address, $idCategory);
    $insert->execute();
    $insert->close();
    $conn->commit();
} catch (Throwable $e) {
    $conn->rollback();
    header('Location: add_customer.php?error=database');
    exit;
}

$pageTitle = 'Customer Added | Fast Fix Garage';
include 'header.php';
?>
<section class="content-card success-card">
    <div class="success-icon">✓</div>
    <p class="eyebrow">CUSTOMER SAVED</p>
    <h1>Customer added successfully</h1>
    <p>The new customer record has been saved in the database.</p>
    <p class="new-id">Customer ID: <strong><?= htmlspecialchars((string)$newCustomerId) ?></strong></p>
    <div class="actions"><a class="button" href="add_customer.php">Add another customer</a><a class="button button-secondary" href="list.php?customer_id=<?= $newCustomerId ?>">View invoices</a></div>
</section>
<?php include 'footer.php'; ?>
