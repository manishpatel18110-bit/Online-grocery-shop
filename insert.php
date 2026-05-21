<?php
if(isset($_POST['submit']))
{
	include('dbcon.php');
	$uname =$_POST['name'];
	$email =$_POST['email'];
	$pass =$_POST['pass'];
	$add =$_POST['ad'];
	$qry="INSERT INTO `users`(`name`, `email`, `password`, `address`) VALUES ('$uname','$email','$pass','$add')";
	$run=mysqli_query($con,$qry);
	if ($run==true)
    {
      
      echo " <script>
        alert(' Registered Successfully');
        document.location.href = 'login.php';
      </script>";
     
	}
}
?>