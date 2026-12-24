<?php
include "db.php";


$name=$_POST['name'];
$num=$_POST['num'];
$place=$_POST['place'];

 mysqli_query($conn,"insert into mybro (name,num,place)

 values('$name','$num','$place')
 ");
 header ("location : index.php");
 exite();

?>