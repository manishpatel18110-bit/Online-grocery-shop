<?php
include('dbcon.php');
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>product</title>
    <style>
      @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700&display=swap');

      *{
  font-family: 'Nunito', sans-serif;

 
  text-decoration: none;
  text-transform: capitalize;
}
a{
  background:rgb(17, 124, 153);
  padding: 10px;
}
a:hover {
  background:lightgreen;
}

    </style>

  </head>
  <body>
    <h3>Product list</h3>
    <table style="color: rgb(17, 124, 153); background: lightgray;" border = "3" cellspacing = 0 cellpadding = 10>
      <tr>
        <th>#</th>
        <th>dicount</th>
        <th>Image</th>
        <th>p_name</th>
        <th>d_price</th>
        <th>price</th>
      </tr>
      <?php
      $i = 1;
      $rows = mysqli_query($con, "SELECT * FROM product ORDER BY p_id DESC")
      ?>

      <?php foreach ($rows as $row) : ?>
      <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo $row["discount"]; ?></td>
        <td> <img src="product/<?php echo $row["image"]; ?>" width = 50 title="<?php echo $row['image']; ?>"> </td>
        <td ><?php echo $row["p_name"]; ?></td>
        <td><?php echo $row["d_price"]; ?></td>
        <td><?php echo $row["price"]; ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
    <br>
  
    <a  href="admin.php">back to dashboard</a>

  </body>
</html>
