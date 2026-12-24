<?php
require_once 'config/database.php';
$pageTitle = 'المنتجات المتاحة';
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
require 'partials/header.php';
?>
<section class="hero">
  <h1>مرحباً بكم في متجر المنتجات</h1>
  <p>تصفح المنتجات وأسعارها والخصومات والكميات المتبقية.</p>
</section>
<h2>المنتجات</h2>
<?php if (!$products): ?><div class="panel">لا توجد منتجات حالياً.</div><?php else: ?>
<div class="grid">
<?php foreach ($products as $p): $final = (float)$p['price'] * (1 - (float)$p['discount']/100); ?>
<article class="card">
  <img src="<?= e($p['image'] ?: 'assets/no-image.svg') ?>" alt="<?= e($p['name']) ?>">
  <div class="card-body">
    <h3><?= e($p['name']) ?></h3>
    <div>
      <?php if ((float)$p['discount'] > 0): ?><span class="old-price"><?= money($p['price']) ?></span><?php endif; ?>
      <span class="price"><?= money($final) ?> ريال</span>
    </div>
    <?php if ((float)$p['discount'] > 0): ?><p class="discount">خصم <?= e($p['discount']) ?>%</p><?php endif; ?>
    <p>الكمية المتبقية: <?= e($p['remaining']) ?></p>
    <?php if ((int)$p['remaining'] <= 0): ?><span class="stock-out">غير متوفر حالياً</span><?php endif; ?>
  </div>
</article>
<?php endforeach; ?>
</div>
<?php endif; ?>
<?php require 'partials/footer.php'; ?>
