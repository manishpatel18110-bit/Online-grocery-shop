<?php
  
  include"dbcon.php";
  if(isset($_POST['e2']) && isset($_POST['p2']))
  {
  	function validate($data)
  	{
  		$data = trim($data);
  		$data = stripslashes($data);
  		$data = htmlspecialchars($data);
  		return $data;
  	}
  	$text = validate($_POST['e2']);
  	$pass = validate($_POST['p2']);
  	
  
      $qry = "SELECT * FROM `admin` WHERE email='$text' AND password='$pass'";
      $run = mysqli_query($con,$qry);
      if(mysqli_num_rows($run) === 1)
      {
      	$row = mysqli_fetch_assoc($run);
      	if($row['email']===$text && $row['password']===$pass)
      	{
      		header("location:admin.php");
      	}
      	else
      	{
      		?>
      		<script>
      			alert("incorrect user id or password");
      		</script>
      		<?php
      	}
      }
      else
      {
      	  ?>
      		<script>
      			alert("incorrect user id or password");
      		</script>
      		<?php 
      }
  	
  } 
?>