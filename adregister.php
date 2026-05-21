

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>register</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/components.css">

</head>
<body>

   
<section class="form-container">

   <form action="" enctype="multipart/form-data" method="POST">
      <h3>admin register</h3>
      <input type="text" name="n1" class="box" placeholder="enter your name" required>
      <input type="email" name="e1" class="box" placeholder="enter your email" required>
      <input type="password" name="p1" class="box" placeholder="enter your password" required>
   
     
      <input type="submit" value="register now" class="btn" name="submit">
      <p>already have an account? <a href="adlogin.php">login now</a></p>
   </form>

</section>


</body>
</html>

<?php
include('adinsert.php')

?>
