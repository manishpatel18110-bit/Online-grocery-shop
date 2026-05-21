<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>login</title>

   <!-- font awesome cdn link  -->
  

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/components.css">
   <link rel="stylesheet" type="text/css" href="css/all.css">
   <style > 

.a a:hover{
  color:var(--green);
}</style>


</head>
<body>


   
<section class="form-container">


   <form action="" method="POST">
              <a  href="adlogin.php" class="fas fa-user-circle" style="font-size: 1.5rem;
  color:;
  padding-left: 40rem;">admin login</a>
    
      <h3>login now</h3>
      <input type="email" name="email" class="box" placeholder="enter your email" required>
      <input type="password" name="pass" class="box" placeholder="enter your password" required>
      <input type="submit" value="login now" class="btn" name="submit">
      <p>don't have an account? <a href="register.php">register now</a></p>

      
   </form>

</section>


</body>
</html>
<<?php 
include('select.php') ;
?>