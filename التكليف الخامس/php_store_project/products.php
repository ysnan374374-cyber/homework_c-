<?php
require_once 'config/database.php';
require_once 'config/helpers.php';
require_admin();
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
$pageTitle = 'إدارة المنتجات';
require 'partials/header.php';
?>
<div class="panel">
 <div class="actions" style="justify-content:space-between;align-items:center"><h2>إدارة المنتجات</h2><a class="btn btn-green" href="product_form.php">+ إضافة منتج</a></div>
 <div class="table-wrap"><table>
 <thead><tr><th>#</th><th>الصورة</th><th>اسم المنتج</th><th>السعر</th><th>الخصم %</th><th>المتبقي</th><th>الإجراءات</th></tr></thead>
 <tbody>
 <?php foreach($products as $p): ?><tr>
 <td><?= $p['id'] ?></td><td><img src="<?= e($p['image'] ?: 'assets/no-image.svg') ?>" alt=""></td>
 <td><?= e($p['name']) ?></td><td><?= money($p['price']) ?></td><td><?= e($p['discount']) ?></td><td><?= e($p['remaining']) ?></td>
 <td><div class="actions"><a class="btn btn-yellow" href="product_form.php?id=<?= $p['id'] ?>">تعديل</a>
 <form method="post" action="product_delete.php" onsubmit="return confirm('هل أنت متأكد من حذف المنتج؟')"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn-red">حذف</button></form></div></td>
 </tr><?php endforeach; ?>
 <?php if(!$products): ?><tr><td colspan="7">لا توجد منتجات.</td></tr><?php endif; ?>
 </tbody></table></div>
</div>
<?php require 'partials/footer.php'; ?>
