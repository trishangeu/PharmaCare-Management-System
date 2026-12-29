<?php
require __DIR__ . '/config/database.php';
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = $pdo->prepare("SELECT * FROM medicines WHERE medicine_name LIKE ? OR category LIKE ? OR brand LIKE ? ORDER BY medicine_name");
    $like = "%{$q}%"; $stmt->execute([$like,$like,$like]); $medicines = $stmt->fetchAll();
} else {
    $medicines = $pdo->query("SELECT * FROM medicines ORDER BY medicine_name")->fetchAll();
}
$pageTitle = 'Medicines | PharmaCare';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div><h1>Medicine Inventory</h1><p class="sub">Add, search, update, and remove medicine records.</p></div><a class="btn" href="medicine_add.php">＋ Add Medicine</a></section>
<?php if (isset($_GET['saved'])): ?><div class="notice">Medicine record saved successfully.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="notice">Medicine record deleted.</div><?php endif; ?>
<div class="panel">
 <form class="search" method="get"><input type="search" name="q" placeholder="Search name, category, or brand..." value="<?= htmlspecialchars($q) ?>"><button class="btn">Search</button><a class="btn secondary" href="medicines.php">Clear</a></form>
 <div class="table-wrap" style="margin-top:18px"><table class="table"><thead><tr><th>Medicine</th><th>Category</th><th>Brand</th><th>Dosage</th><th>Stock</th><th>Price</th><th>Expiry</th><th>Actions</th></tr></thead><tbody>
 <?php if (!$medicines): ?><tr><td colspan="8" class="empty">No matching medicine records found.</td></tr><?php endif; ?>
 <?php foreach ($medicines as $m): $isExpired = $m['expiry_date'] && $m['expiry_date'] < date('Y-m-d'); ?>
 <tr><td><strong><?= htmlspecialchars($m['medicine_name']) ?></strong></td><td><?= htmlspecialchars($m['category']) ?></td><td><?= htmlspecialchars($m['brand'] ?: '—') ?></td><td><?= htmlspecialchars($m['dosage'] ?: '—') ?></td><td><span class="badge <?= $m['quantity'] <= 10 ? 'low' : '' ?>"><?= (int)$m['quantity'] ?></span></td><td>₱<?= number_format((float)$m['unit_price'],2) ?></td><td><span class="badge <?= $isExpired ? 'expired' : '' ?>"><?= htmlspecialchars($m['expiry_date'] ?: '—') ?></span></td>
 <td><div class="actions"><a class="btn secondary" href="medicine_edit.php?id=<?= (int)$m['id'] ?>">Edit</a><form method="post" action="medicine_delete.php" onsubmit="return confirm('Delete this medicine record?')"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn danger">Delete</button></form></div></td></tr>
 <?php endforeach; ?>
 </tbody></table></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
