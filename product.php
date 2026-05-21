<?php 
 ?>
 <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
 	<title>add product</title>


   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/components.css">
 </head>
 <body>

  <section class="form-container">

 	<form action="" method="POST" enctype="multipart/form-data">
 		<h3>dicount in %:</h3><input type="text" name="dis" id="dis" placeholder="" class="box"><br>
 		<h3>product img:</h3><input type="file" name="image" id = "image" accept=".jpg, .jpeg, .png" value="" class="box"><br>
 		<h3>product name:</h3><input type="text" name="name" placeholder="product name" class="box"><br>
 		<h3>price:</h3><input type="text" name="p1" placeholder="price after dicount" class="box"><br>
 		<h3>price:<h3><input type="text" name="p2" placeholder="original price" class="box"><br>

 		<input type="submit" value="add product" class="btn" name="submit">
 		 
 	</form>

  </section>
 
 </body>
 </html>
 <?php
include('dbcon.php');
if(isset($_POST["submit"])){
  $discount = $_POST['dis'];
  $name = $_POST["name"];
  $price = $_POST['p1'];
  $price2 = $_POST['p2'];

  if($_FILES["image"]["error"] == 4){
    echo
    "<script> alert('Image Does Not Exist'); </script>"
    ;
  }
  else{
    $fileName = $_FILES["image"]["name"];
    $fileSize = $_FILES["image"]["size"];
    $tmpName = $_FILES["image"]["tmp_name"];

    $validImageExtension = ['jpg', 'jpeg', 'png'];
    $imageExtension = explode('.', $fileName);
    $imageExtension = strtolower(end($imageExtension));
    if ( !in_array($imageExtension, $validImageExtension) ){
      echo
      "
      <script>
        alert('Invalid Image Extension');
      </script>
      ";
    }
    else if($fileSize > 1000000){
      echo
      "
      <script>
        alert('Image Size Is Too Large');
      </script>
      ";
    }
    else{
      $newImageName = uniqid();
      $newImageName .= '.' . $imageExtension;

      move_uploaded_file($tmpName, 'product/' . $newImageName);
      $query = "INSERT INTO product VALUES('','$discount', '$newImageName','$name','$price','$price2')";
      mysqli_query($con, $query);
      echo
      "
      <script>
        alert('Successfully Added');
        document.location.href = 'data2.php';
      </script>
      ";
    }
  }
}
?>
