<?php
require __DIR__ . '/config/database.php';
$total = (int)$pdo->query("SELECT COUNT(*) FROM medicines")->fetchColumn();
$units = (int)$pdo->query("SELECT COALESCE(SUM(quantity),0) FROM medicines")->fetchColumn();
$low = (int)$pdo->query("SELECT COUNT(*) FROM medicines WHERE quantity <= 10")->fetchColumn();
$expired = (int)$pdo->query("SELECT COUNT(*) FROM medicines WHERE expiry_date IS NOT NULL AND expiry_date < CURDATE()")->fetchColumn();
$recent = $pdo->query("SELECT * FROM medicines ORDER BY created_at DESC LIMIT 5")->fetchAll();
$pageTitle = 'Dashboard | PharmaCare';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
 <div><h1>Dashboard</h1><p class="sub">Overview of your pharmacy medicine inventory.</p></div>
 <a class="btn" href="medicine_add.php">＋ Add Medicine</a>
</section>
<div class="stats">
 <div class="card"><div class="stat-label">MEDICINE TYPES</div><div class="stat-value"><?= $total ?></div></div>
 <div class="card"><div class="stat-label">TOTAL STOCK UNITS</div><div class="stat-value"><?= $units ?></div></div>
 <div class="card"><div class="stat-label">LOW STOCK ITEMS</div><div class="stat-value"><?= $low ?></div></div>
 <div class="card"><div class="stat-label">EXPIRED MEDICINES</div><div class="stat-value"><?= $expired ?></div></div>
</div>
<section class="panel">
 <div class="page-head"><div><h2>Recently Added Medicines</h2><p class="sub">The five most recently recorded items.</p></div><a class="btn secondary" href="medicines.php">View All</a></div>
 <div class="table-wrap"><table class="table"><thead><tr><th>Medicine</th><th>Category</th><th>Quantity</th><th>Unit Price</th><th>Expiry Date</th></tr></thead><tbody>
 <?php if (!$recent): ?><tr><td colspan="5" class="empty">No medicines have been added yet.</td></tr><?php endif; ?>
 <?php foreach ($recent as $m): ?><tr>
 <td><strong><?= htmlspecialchars($m['medicine_name']) ?></strong></td><td><?= htmlspecialchars($m['category']) ?></td><td><?= (int)$m['quantity'] ?></td><td>₱<?= number_format((float)$m['unit_price'],2) ?></td><td><?= htmlspecialchars($m['expiry_date'] ?: '—') ?></td>
 </tr><?php endforeach; ?>
 </tbody></table></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
