<?php
require __DIR__ . '/config/database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT * FROM medicines WHERE id=?"); $stmt->execute([$id]); $medicine = $stmt->fetch();
if (!$medicine) { http_response_code(404); exit('Medicine record not found.'); }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['medicine_name'] ?? ''); $category = trim($_POST['category'] ?? '');
    $brand = trim($_POST['brand'] ?? ''); $dosage = trim($_POST['dosage'] ?? '');
    $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
    $price = filter_var($_POST['unit_price'] ?? null, FILTER_VALIDATE_FLOAT);
    $expiry = $_POST['expiry_date'] ?: null;
    if ($name === '' || $category === '' || $quantity === false || $quantity < 0 || $price === false || $price < 0) {
        $error = 'Please provide valid medicine details.';
    } else {
        $update = $pdo->prepare("UPDATE medicines SET medicine_name=?,category=?,brand=?,dosage=?,quantity=?,unit_price=?,expiry_date=? WHERE id=?");
        $update->execute([$name,$category,$brand ?: null,$dosage ?: null,$quantity,$price,$expiry,$id]);
        header('Location: medicines.php?saved=1'); exit;
    }
    $medicine = array_merge($medicine, $_POST);
}
$pageTitle = 'Edit Medicine | PharmaCare';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div><h1>Edit Medicine</h1><p class="sub">Update the selected medicine record.</p></div><a class="btn secondary" href="medicines.php">Back to Inventory</a></section>
<div class="panel"><?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" class="form-grid">
<div class="field"><label>Medicine Name *</label><input name="medicine_name" required value="<?= htmlspecialchars($medicine['medicine_name']) ?>"></div>
<div class="field"><label>Category *</label><input name="category" required value="<?= htmlspecialchars($medicine['category']) ?>"></div>
<div class="field"><label>Brand</label><input name="brand" value="<?= htmlspecialchars($medicine['brand'] ?? '') ?>"></div>
<div class="field"><label>Dosage</label><input name="dosage" value="<?= htmlspecialchars($medicine['dosage'] ?? '') ?>"></div>
<div class="field"><label>Quantity *</label><input type="number" min="0" name="quantity" required value="<?= htmlspecialchars((string)$medicine['quantity']) ?>"></div>
<div class="field"><label>Unit Price (PHP) *</label><input type="number" min="0" step="0.01" name="unit_price" required value="<?= htmlspecialchars((string)$medicine['unit_price']) ?>"></div>
<div class="field"><label>Expiry Date</label><input type="date" name="expiry_date" value="<?= htmlspecialchars($medicine['expiry_date'] ?? '') ?>"></div>
<div class="field full"><div class="actions"><button class="btn">Update Medicine</button><a class="btn secondary" href="medicines.php">Cancel</a></div></div>
</form></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
