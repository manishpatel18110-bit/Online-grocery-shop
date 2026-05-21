<?php
session_start();
$abc=$_SESSION['email'];
if($abc==true)
{

}
else
{
        header("location:login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>$mart.com</title>


    <!-- custom css file link  -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" type="text/css" href="css/all.css">
    <link rel="stylesheet" type="text/css" href="css/list.css">

</head>
<body>

<!-- header section starts  -->

<header>

    <div class="header-1">

        <a href="index.php" class="logo"><i class="fas fa-shopping-basket"></i>$mart.com</a>

        <form action="" class="search-box-container">
            <input type="search"  name="search" required value="<?php if(isset($_GET['search'])){echo $_GET['search']; } ?>" id="search-box" placeholder="search here...">
             <button type="submit" class="btn btn-primary" style="width: 20%; padding-top: 8px; "><i class="fas fa-search"></i></button>
        </form>

    </div>

    <div class="header-2">

        <div id="menu-bar" class="fas fa-bars"></div>

        <nav class="navbar">
            <a href="index.php">home</a>
            
            <a href="#product">product</a>
            <a href="#deal">deal</a>
            <a href="#contact">contact</a>
        </nav>

        <div class="icons">
            <a href="cart.php" class="fas fa-shopping-cart"><?php
      include('dbcon.php');
      
      $select_rows = mysqli_query($con, "SELECT * FROM `cart`") or die('query failed');
      $row_count = mysqli_num_rows($select_rows);

      ?>
<sup><?php echo $row_count; ?></sup></a>
            <a href="#" class="fas fa-heart"></a>
             <a href="logout.php" class="fa-solid fa-right-from-bracket" onclick="return confirm('are your sure you want to logOut?');"></a>
        </div>

    </div>

</header>

<!-- header section ends -->

<!-- home section starts  -->



<!-- home section ends -->


<!-- product section starts  -->





<?php

@include 'dbcon.php';

if(isset($_POST['add_to_cart'])){

   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_POST['product_image'];
   $product_quantity = 1;

   $select_cart = mysqli_query($con, "SELECT * FROM `cart` WHERE name = '$product_name'");

   if(mysqli_num_rows($select_cart) > 0){
      ?><script>alert('product already added to cart');</script><?php
   }else{
      $insert_product = mysqli_query($con, "INSERT INTO `cart`(name, price, image, quantity) VALUES('$product_name', '$product_price', '$product_image', '$product_quantity')");
      ?><script>alert('product added to cart succesfully');</script><?php
   }

}

?>


<section class="product" id="product">

    <h1 class="heading">result <span></span></h1>
 <div class="box-container">

      <?php
      include('dbcon.php');

     if(isset($_GET['search']))
      
      {
            $filtervalues = $_GET['search'];
            $query = "SELECT * FROM product WHERE CONCAT(discount,image,p_name,d_price,price) LIKE '%$filtervalues%' ";
       $query_run = mysqli_query($con, $query);
     if(mysqli_num_rows($query_run) > 0){
         foreach($query_run as $items){
      ?>

      <form action="" method="post">
         <div class="box">
             <span class="discount">-<?= $items['discount']; ?>%</span>
              <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="product/<?= $items['image']; ?>" alt="">
            <h3><?= $items['p_name']; ?></h3>
            <div class="price"> Rs.  <?= $items['d_price']; ?> <span>Rs.<?= $items['price']; ?> </span> </div>
            <input type="hidden" name="product_name" value="<?= $items['p_name']; ?>">

            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>

            <input type="hidden" name="product_price" value="<?= $items['d_price']; ?>">
            <input type="hidden" name="product_image" value="<?= $items['image']; ?>">
            <input type="submit" class="btn" value="add to cart" name="add_to_cart">
         </div>
     </form>
      

      <?php
         }
      }
       else
              {
                   ?><div style="text-align: center;">
                    
                        <h1 class="heading">"oops" <span style="color: red;">product not found</span></h1>          

                        </div>                    
                 <?php
              }
  }
      ?>

   </div>

       
        
     


    </div>

</section>

<!-- product section ends -->


<!-- banner section starts  -->

<section class="banner-container">

    <div class="banner">
        <img src="images/banner-1.jpg" alt="">
        <div class="content">
            <h3>special offer</h3>
            <p>upto 45% off</p>
            <a href="index.php" class="btn">check out</a>
        </div>
    </div>

    <div class="banner">
        <img src="images/banner-2.jpg" alt="">
        <div class="content">
            <h3>limited offer</h3>
            <p>upto 50% off</p>
            <a href="index.php" class="btn">check out</a>
        </div>
    </div>

</section>

<!-- banner section ends -->
<!-- deal section starts  -->

<section class="deal" id="deal">

    <div class="content">

        <h3 class="title">deal of the day</h3>


        <div class="count-down">
            <div class="box">
                <h3 id="day">00</h3>
                <span>day</span>
            </div>
            <div class="box">
                <h3 id="hour">00</h3>
                <span>hour</span>
            </div>
            <div class="box">
                <h3 id="minute">00</h3>
                <span>minute</span>
            </div>
            <div class="box">
                <h3 id="second">00</h3>
                <span>second</span>
            </div>
        </div>

        <a href="index.php" class="btn">check the deal</a>

    </div>

</section>

<!-- deal section ends -->


<!-- contact section starts  -->

<section class="contact" id="contact">

    <h1 class="heading"> <span>contact</span> us </h1>

    <form action="">

        <div class="inputBox">
            <input type="text" placeholder="name">
            <input type="email" placeholder="email">
        </div>

        <div class="inputBox">
            <input type="number" placeholder="number">
            <input type="text" placeholder="subject">
        </div>

        <textarea placeholder="message" name="" id="" cols="30" rows="10"></textarea>

        <input type="submit" value="send message" class="btn">

    </form>

</section>

<!-- contact section ends -->

<!-- newsletter section starts  -->

<section class="newsletter">

    <h3>subscribe us for latest updates</h3>

    <form action="">
        <input class="box" type="email" placeholder="enter your email">
        <input type="submit" value="subscribe" class="btn">
    </form>

</section>

<!-- newsletter section ends -->

<!-- footer section starts  -->

<section class="footer">

    <div class="box-container">

        <div class="box">
            <a href="#" class="logo"><i class="fas fa-shopping-basket"></i>$mart.com</a>
            <p>$mart.com A complete online grocery store where you can find all of yours daily needs products in good price and great quality!</p>
            <div class="share">
                <a href="#" class="btn fab fa-facebook-f"></a>
                <a href="#" class="btn fab fa-twitter"></a>
                <a href="#" class="btn fab fa-instagram"></a>
                <a href="#" class="btn fab fa-linkedin"></a>
            </div>
        </div>
        
        <div class="box">
            <h3>our location</h3>
            <div class="links">
                <a href="#">raigarh</a>
                <a href="#">bilaspur</a>
                <a href="#">durg</a>
                <a href="#">raipur</a>
                <a href="#">jashpur</a>
            </div>
        </div>

        <div class="box">
            <h3>quick links</h3>
            <div class="links">
                <a href="#">home</a>
               
                <a href="#">product</a>
                <a href="#">deal</a>
                <a href="#">contact</a>
            </div>
        </div>

        <div class="box">
            <h3>download app</h3>
            <div class="links">
                <a href="#">google play</a>
                <a href="#">window xp</a>
                <a href="#">app store</a>
            </div>
        </div>

    </div>


</section>
 <div class="down">

    <!-- <h1 class="credit"> created by <span> Mr.Ar </span>| &copy;2022 | Arun ram </h1> -->

</div>
<!-- footer section ends -->


<!-- custom js file link  -->
<script>let menu = document.querySelector('#menu-bar');
let navbar = document.querySelector('.navbar');
let header = document.querySelector('.header-2');

menu.addEventListener('click', () =>{
    menu.classList.toggle('fa-times');
    navbar.classList.toggle('active');
});

window.onscroll = () =>{
    menu.classList.remove('fa-times');
    navbar.classList.remove('active');

    if(window.scrollY >150){
        header.classList.add('active');
    }else{
        header.classList.remove('active');
    }

}

let countDate = new Date('february 17, 2023 00:00:00').getTime();

function CountDown(){

    let now = new Date().getTime();
    gap = countDate - now;

    let second = 1000;
    let minute = second * 60;
    let hour = minute * 60;
    let day = hour * 24;

    let d = Math.floor(gap / (day));
    let h = Math.floor((gap % (day)) / (hour));
    let m = Math.floor((gap % (hour)) / (minute));
    let s = Math.floor((gap % (minute)) / (second));

    document.getElementById('day').innerText = d;
    document.getElementById('hour').innerText = h;
    document.getElementById('minute').innerText = m;
    document.getElementById('second').innerText = s;

}

setInterval(function(){
    CountDown();
},1000)</script>
    
    
    
</body>
</html>


     