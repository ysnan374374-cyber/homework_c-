<?php
require_once 'config/database.php';
require_once 'config/helpers.php';
require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)($_POST['id']??0);
 if($id !== (int)$_SESSION['user']['id']){$stmt=$pdo->prepare("DELETE FROM users WHERE id=?");$stmt->execute([$id]);}
}
header('Location: users.php');exit;
