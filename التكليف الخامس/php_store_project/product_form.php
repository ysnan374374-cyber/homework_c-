<?php
require_once 'config/database.php';
require_once 'config/helpers.php';
require_admin();
$id = (int)($_GET['id'] ?? 0);
$product = ['name'=>'','price'=>'','discount'=>0,'remaining'=>0,'image'=>''];
if ($id) {
    $stmt=$pdo->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([$id]); $found=$stmt->fetch();
    if (!$found) exit('المنتج غير موجود.');
    $product=$found;
}
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=trim($_POST['name'] ?? '');
    $price=(float)($_POST['price'] ?? 0);
    $discount=(float)($_POST['discount'] ?? 0);
    $remaining=(int)($_POST['remaining'] ?? 0);
    $image=$product['image'];
    if ($name==='' || $price<0 || $discount<0 || $discount>100 || $remaining<0) {
        $error='تحقق من البيانات المدخلة. الخصم يجب أن يكون بين 0 و100.';
    } else {
        if (!empty($_FILES['image']['name'])) {
            $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
            $mime=(new finfo(FILEINFO_MIME_TYPE))->file($_FILES['image']['tmp_name']);
            if (!isset($allowed[$mime]) || $_FILES['image']['size']>3*1024*1024) {
                $error='الصورة يجب أن تكون JPG أو PNG أو WEBP وألا يتجاوز حجمها 3MB.';
            } else {
                if (!is_dir('uploads')) mkdir('uploads',0755,true);
                $newName=bin2hex(random_bytes(12)).'.'.$allowed[$mime];
                if (move_uploaded_file($_FILES['image']['tmp_name'],'uploads/'.$newName)) {
                    if ($image && is_file($image)) unlink($image);
                    $image='uploads/'.$newName;
                } else $error='تعذر رفع الصورة.';
            }
        }
        if (!$error) {
            if ($id) {
                $stmt=$pdo->prepare("UPDATE products SET name=?,price=?,discount=?,remaining=?,image=? WHERE id=?");
                $stmt->execute([$name,$price,$discount,$remaining,$image,$id]);
            } else {
                $stmt=$pdo->prepare("INSERT INTO products(name,price,discount,remaining,image) VALUES(?,?,?,?,?)");
                $stmt->execute([$name,$price,$discount,$remaining,$image]);
            }
            header('Location: products.php'); exit;
        }
    }
    $product=array_merge($product,['name'=>$name,'price'=>$price,'discount'=>$discount,'remaining'=>$remaining,'image'=>$image]);
}
$pageTitle=$id?'تعديل منتج':'إضافة منتج';
require 'partials/header.php';
?>
<div class="form-card">
<h2><?= $id?'تعديل المنتج':'إضافة منتج جديد' ?></h2>
<?php if($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
 <div class="form-grid">
  <div class="field"><label>اسم المنتج</label><input name="name" value="<?= e($product['name']) ?>" required></div>
  <div class="field"><label>سعر المنتج</label><input type="number" name="price" min="0" step="0.01" value="<?= e($product['price']) ?>" required></div>
  <div class="field"><label>نسبة الخصم (%)</label><input type="number" name="discount" min="0" max="100" step="0.01" value="<?= e($product['discount']) ?>" required></div>
  <div class="field"><label>الكمية المتبقية</label><input type="number" name="remaining" min="0" value="<?= e($product['remaining']) ?>" required></div>
  <div class="field full"><label>صورة المنتج</label><input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"><small class="muted">اختياري — JPG أو PNG أو WEBP بحد أقصى 3MB.</small>
  <?php if($product['image']): ?><img src="<?= e($product['image']) ?>" style="width:110px;height:85px;object-fit:cover" alt="الصورة الحالية"><?php endif; ?></div>
 </div><br>
 <div class="actions"><button class="btn-green"><?= $id?'حفظ التعديلات':'حفظ المنتج' ?></button><a class="btn" href="products.php">رجوع</a></div>
</form>
</div>
<?php require 'partials/footer.php'; ?>
