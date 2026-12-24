

<?php
//include "form.php";
$server="localhost";
$database="yousef";
$pass="";
$user="root";
$conn=mysqli_connect($server,$user,$pass,$database);
if($conn){
    echo " connect sucsessfly ";
}
else die(" connect failed " . mysqli_connect_error);



//include "form.php";

?>
