<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>$mart.com</title>


    <!-- custom css file link  -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" type="text/css" href="css/all.css">

</head>
<body>

<!-- header section starts  -->


<header>

    <div class="header-1">

        <a href="index.php" class="logo"><i class="fas fa-shopping-basket"></i>$mart.com</a>

        <form action="" class="search-box-container">
            <input type="search" id="search-box" placeholder="search here...">
            <label for="search-box" class="fas fa-search"></label>
        </form>

    </div>

    <div class="header-2">

        <div id="menu-bar" class="fas fa-bars"></div>

        <nav class="navbar">
            <a href="index.php#home">home</a>
            
            <a href="#product">product</a>
            <a href="#deal">deal</a>
            <a href="#contact">contact</a>
        </nav>

        <div class="icons">
            <a href="#" class="fas fa-shopping-cart"> <?php
      include('dbcon.php');
      
      $select_rows = mysqli_query($con, "SELECT * FROM `cart`") or die('query failed');
      $row_count = mysqli_num_rows($select_rows);

      ?>
<sup><?php echo $row_count; ?></sup></a>
            <a href="#" class="fas fa-heart"></a>
            <a href="login.php" class="fas fa-user-circle"></a>
        </div>

    </div>

</header>
