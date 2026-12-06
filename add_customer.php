<?php
require 'db.php';
$pageTitle = 'Add Customer | Fast Fix Garage';
$categories = $conn->query('SELECT id_category, category_name, discount_pct FROM loyalty_category ORDER BY discount_pct ASC');
if (!$categories) { die('Unable to load loyalty categories.'); }
include 'header.php';
?>
<section class="page-heading"><p class="eyebrow">TASK 4</p><h1>Add a customer</h1><p>Enter the customer's details and choose a loyalty category.</p></section>
<section class="content-card form-card">
    <?php if (isset($_GET['error']) && $_GET['error'] === 'duplicate'): ?>
        <div class="alert alert-error">A customer with the same name and phone number already exists.</div>
    <?php elseif (isset($_GET['error']) && $_GET['error'] === 'invalid'): ?>
        <div class="alert alert-error">Please complete all fields and enter a valid phone number.</div>
    <?php elseif (isset($_GET['error']) && $_GET['error'] === 'database'): ?>
        <div class="alert alert-error">The customer could not be added. Please try again.</div>
    <?php endif; ?>
    <form action="insert.php" method="POST" class="form-grid">
        <div class="form-group full-width"><label for="customer_name">Customer name</label><input type="text" id="customer_name" name="customer_name" maxlength="100" required></div>
        <div class="form-group"><label for="phone">Phone number</label><input type="tel" id="phone" name="phone" maxlength="25" placeholder="e.g. 99123456" required><small>Enter an 8-digit Omani mobile number, optionally with +968.</small></div>
        <div class="form-group"><label for="address">Address</label><input type="text" id="address" name="address" maxlength="200" required></div>
        <div class="form-group full-width"><label for="id_category">Loyalty category</label>
            <select id="id_category" name="id_category" required>
                <option value="">Choose a category</option>
                <?php while ($category = $categories->fetch_assoc()): ?>
                    <option value="<?= (int)$category['id_category'] ?>"><?= htmlspecialchars($category['category_name']) ?> (<?= number_format((float)$category['discount_pct'], 0) ?>% discount)</option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-actions full-width"><button type="submit" class="button">Save customer</button><a class="text-link" href="index.php">Cancel</a></div>
    </form>
</section>
<?php include 'footer.php'; ?>
