<?php 
//error_reporting(0);
include('dbcon.php');
$qry = " SELECT * FROM users";
$run = mysqli_query($con,$qry);
$total = mysqli_num_rows($run);

echo "$total";


 ?>