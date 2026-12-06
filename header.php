<?php
if (!isset($pageTitle)) { $pageTitle = 'Fast Fix Garage'; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="index.php">FAST FIX <span>GARAGE</span></a>
        <p class="tagline">Reliable service. Every time.</p>
    </div>
</header>
<nav class="main-nav" aria-label="Main navigation">
    <a href="index.php">Home</a>
    <a href="add_customer.php">Add customer</a>
    <a href="list.php">Customer invoices</a>
</nav>
<main class="container">
