<?php
$pageTitle = $pageTitle ?? 'PharmaCare Inventory';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php"><span class="brand-mark">✚</span> PharmaCare</a>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="medicines.php">Medicines</a>
        <a href="medicine_add.php">Add Medicine</a>
    </nav>
</header>
<main class="container">
