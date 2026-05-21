
      <?php
      include('dbcon.php');
      
      $select_rows = mysqli_query($con, "SELECT * FROM `cart`") or die('query failed');
      $row_count = mysqli_num_rows($select_rows);

      ?>
<span><?php echo $row_count; ?></span>