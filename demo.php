 <?php
 include('dbcon.php');
      $i = 1;
      $rows = mysqli_query($con, "SELECT * FROM product")
      ?>

      <?php foreach ($rows as $row) : ?>

        <?php $i++; ?>
         <div class="box">
            <span class="discount">-<?php echo $row["discount"]; ?>%</span>
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="product/<?php echo $row["image"]; ?>" width = 200 title="<?php echo $row['image']; ?>">
            <h3><?php echo $row["p_name"]; ?></h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="price">Rs.<?php echo $row["d_price"]; ?> <span>Rs.<?php echo $row["price"]; ?> </span> </div>
            <div class="quantity">
                <span>quantity : </span>
                <input type="number" min="1" max="10" value="1">
                <span> /kg </span>
            </div>
            <a href="#" class="btn">by now</a>
        </div>
       
        
      <?php endforeach; ?>

