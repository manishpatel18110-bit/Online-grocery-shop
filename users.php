<?php
include('includes/header.php'); 
include('includes/navbar.php'); 
?>


<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- Page Heading -->
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"></h1>
   
  </div>

  <!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>users detail</title>


   <style>
    
.a{
  background:rgb(17, 124, 153);
  color: #fff;
  padding: 10px;
}
.a:hover {
  background:lightgreen;
}

    </style>



</head>
<body>
  <h4>users:</h4>
  <table border="2">

    <tr>
      <th>user_id</th>
      <th>name</th>
      <th>email</th>
      <th>address</th>
    </tr>
  
<?php 
//error_reporting(0);
include('dbcon.php');
$qry = " SELECT * FROM users";
$run = mysqli_query($con,$qry);
$total = mysqli_num_rows($run);

if($total!=0)
{
  
  while($result=mysqli_fetch_assoc($run))
  {
    echo "
    <tr>
    <td>".$result['u_id']."</td>
    <td>".$result['name']."</td>
    <td>".$result['email']."</td>
    <td>".$result['address']."</td>
    </tr>
    ";
  }
  //echo "table has record";
}
else
{
  echo "no record found";
}


 ?>
</table><br>
 <a class="a" href="admin.php">back to dashboard</a>
</body>
</html>
 








  <?php
include('includes/scripts.php');

?>