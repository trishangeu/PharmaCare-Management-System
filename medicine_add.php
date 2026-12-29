<?php
require __DIR__ . '/config/database.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['medicine_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $dosage = trim($_POST['dosage'] ?? '');
    $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
    $price = filter_var($_POST['unit_price'] ?? null, FILTER_VALIDATE_FLOAT);
    $expiry = $_POST['expiry_date'] ?: null;
    if ($name === '' || $category === '' || $quantity === false || $quantity < 0 || $price === false || $price < 0) {
        $error = 'Enter a medicine name and category, and provide valid non-negative quantity and price values.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO medicines (medicine_name,category,brand,dosage,quantity,unit_price,expiry_date) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$name,$category,$brand ?: null,$dosage ?: null,$quantity,$price,$expiry]);
        header('Location: medicines.php?saved=1'); exit;
    }
}
$pageTitle = 'Add Medicine | PharmaCare';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div><h1>Add Medicine</h1><p class="sub">Enter the details of a medicine item.</p></div><a class="btn secondary" href="medicines.php">Back to Inventory</a></section>
<div class="panel">
 <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
 <form method="post" class="form-grid">
  <div class="field"><label>Medicine Name *</label><input name="medicine_name" required value="<?= htmlspecialchars($_POST['medicine_name'] ?? '') ?>"></div>
  <div class="field"><label>Category *</label><input name="category" required placeholder="e.g. Analgesic" value="<?= htmlspecialchars($_POST['category'] ?? '') ?>"></div>
  <div class="field"><label>Brand</label><input name="brand" value="<?= htmlspecialchars($_POST['brand'] ?? '') ?>"></div>
  <div class="field"><label>Dosage</label><input name="dosage" placeholder="e.g. 500 mg" value="<?= htmlspecialchars($_POST['dosage'] ?? '') ?>"></div>
  <div class="field"><label>Quantity *</label><input type="number" min="0" name="quantity" required value="<?= htmlspecialchars($_POST['quantity'] ?? '0') ?>"></div>
  <div class="field"><label>Unit Price (PHP) *</label><input type="number" min="0" step="0.01" name="unit_price" required value="<?= htmlspecialchars($_POST['unit_price'] ?? '0.00') ?>"></div>
  <div class="field"><label>Expiry Date</label><input type="date" name="expiry_date" value="<?= htmlspecialchars($_POST['expiry_date'] ?? '') ?>"></div>
  <div class="field full"><div class="actions"><button class="btn">Save Medicine</button><a class="btn secondary" href="medicines.php">Cancel</a></div></div>
 </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
