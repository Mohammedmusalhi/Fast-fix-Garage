<?php $pageTitle = 'Fast Fix Garage | Home'; include 'header.php'; ?>
<section class="hero">
    <p class="eyebrow">DATABASE SYSTEMS PROJECT</p>
    <h1>Welcome to Fast Fix Garage</h1>
    <p>Manage customer records and view garage invoices using the Fast Fix Garage database.</p>
    <div class="actions">
        <a class="button" href="add_customer.php">Add a customer</a>
        <a class="button button-secondary" href="list.php">Find customer invoices</a>
    </div>
</section>
<section class="content-card">
    <h2>Project pages</h2>
    <div class="feature-grid">
        <article><h3>Task 4 – Add customer</h3><p>Register a customer and select their loyalty category from the database.</p><a href="add_customer.php">Open customer form →</a></article>
        <article><h3>Task 5 – Invoices</h3><p>Search for a customer, view their invoices and open a complete invoice.</p><a href="list.php">Find invoices →</a></article>
    </div>
</section>
<?php include 'footer.php'; ?>
