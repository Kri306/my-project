<?php
require('connection.inc.php');
require('function.inc.php');
error_reporting(0)
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Career Nexa</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Montserrat:300,400,500,700" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="form.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
  
</head>

<body>



  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top d-flex align-items-center">
    <div class="container d-flex justify-content-between">

      <div class="logo">
        
        <a href="index.php"><img src=".\assets\img\career final (3).png" alt="" class="img-fluid"></a>
      </div>

      <nav id="navbar" class="navbar" >
        <ul>
          <li><a class="nav-link scrollto active" href="index.php">Home</a></li>
          <li><a class="nav-link scrollto" href="aboutus.php">About Us</a></li>
          <li><a class="nav-link scrollto" href="services.php">Services</a></li>
          <li><a class="nav-link scrollto " href="portfolio.php">Portfolio</a></li>
          <li><a class="nav-link scrollto" href="team.php">Team</a></li>
           <?php if($_SESSION['USER_TYPE']==3){  ?> 
          <li><a class="nav-link scrollto" href="Candidate/cnd-dashboard.php">Candidate Dashbord</a></li>
          <?php  } ?>
          <?php if($_SESSION['USER_TYPE']==2){  ?>
          <li><a class="nav-link scrollto" href="company/com-dashboard.php">Company Dashbord</a></li>
          <?php  } ?>
          <li><a class="nav-link scrollto" href="contact.php">Contact</a></li>
		  <ul>
      <?php if(isset($_SESSION['USER_LOGIN'])){
											?>
            <li class="dropdown"><a href="#"> Hi <?php echo $_SESSION['USER_NAME']?><span></span> <i class="bi bi-chevron-down"></i></a>
              <ul>
                <!-- <li><a href="candidate-login.php">Candidate-Login</a></li> -->
                <li><a href="logout.php">Logout</a></li>
                
            </ul>
          </li>
          
          <?php
										}else{
											echo '<li class="dropdown"><a href="#">Login<span></span> <i class="bi bi-chevron-down"></i></a>
                      <ul>
                        <li><a href="candidate-login.php">Candidate-Login</a></li>
                        <li><a href="company-login.php">Company-Login</a></li>
                        
                    </ul>
                  </li>';
										}
										?>
          </ul>
        </li>
        </ul>
          
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header><!-- #header -->