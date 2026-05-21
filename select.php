<?php
  session_start();
  include"dbcon.php";
  if(isset($_POST['email']) && isset($_POST['pass']))
  {
  	function validate($data)
  	{
  		$data = trim($data);
  		$data = stripslashes($data);
  		$data = htmlspecialchars($data);
  		return $data;
  	}
  	$text1 = validate($_POST['email']);
  	$pass1 = validate($_POST['pass']);
  	
  
      $qry = " SELECT * FROM users WHERE email='$text1' AND password='$pass1'";
      $run = mysqli_query($con,$qry);
      if(mysqli_num_rows($run) === 1)
      {
      	$row = mysqli_fetch_assoc($run);
      	if($row['email']===$text1 && $row['password']===$pass1)
      	{
          $_SESSION['email']=$text1;
      		header("location:index1.php");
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