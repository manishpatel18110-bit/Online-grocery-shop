<?php
if(isset($_POST['submit']))
{
   include('dbcon.php');
   $name =$_POST['n1'];
   $mail =$_POST['e1'];
   $pas =$_POST['p1'];
   $qry="INSERT INTO `admin`(`id`, `name`, `email`, `password`) VALUES ('','$name','$mail','$pas')";
   $run=mysqli_query($con,$qry);
   if ($run==true)
    {
     ?>
     <script>
      alert("registered succesfully");
     </script>
     <?php
    
   }
}
?>