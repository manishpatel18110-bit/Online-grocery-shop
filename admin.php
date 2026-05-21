 <?php
include('includes/header.php'); 
include('includes/navbar.php'); 
?>


<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- Page Heading -->
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
   
  </div>

  <!-- Content Row -->
  <div class="row">

    <!-- Earnings (Monthly) Card Example -->
   <a href="users.php"> <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Registered users</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">

               <h4><?php 
//error_reporting(0);
include('dbcon.php');
$qry = " SELECT * FROM users";
$run = mysqli_query($con,$qry);
$total = mysqli_num_rows($run);

echo "$total";


 ?></h4>

              </div>
            </div>
            
          </div>
        </div>
      </div>
    </a>
    </div>

    <!-- Earnings (Monthly) Card Example -->
    <a href="product.php"><div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-success text-uppercase mb-1">products</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">add product</div>
            </div>
          </div>
        </div>
      </div></a>
    </div>


      <a href="data2.php"><div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-success text-uppercase mb-1"> total products<h5 style="color:black;"><?php 
//error_reporting(0);
include('dbcon.php');
$qry = " SELECT * FROM product";
$run = mysqli_query($con,$qry);
$total = mysqli_num_rows($run);

echo "$total";


 ?></h5></div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">view products</div>
            </div>
          </div>
        </div>
      </div></a>
    </div>

    <!-- Earnings (Monthly) Card Example -->
   <a href="prnding.php"> <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-info text-uppercase mb-1"> pending order</div>
              <div class="row no-gutters align-items-center">
                <div class="col-auto">
                  <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">10</div>
                </div>
                
              </div>
            </div>
            <div class="col-auto">
              <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
            </div>
          </div>
        </div>
      </div></a>
    </div>

    <!-- Pending Requests Card Example -->
   <a href="deliverd.php"> <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-warning shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">order deliverd</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">18</div>
            </div>
            
          </div>
        </div>
      </div></a>
    </div>
  </div>

  <!-- Content Row -->








  <?php
include('includes/scripts.php');

?>