<?php
require('connection.inc.php');
require ('function.inc.php');

if(isset($_GET['type']) && $_GET['type']!=''){
    $type=get_safe_value($con,$_GET['type']);
    
    }
    
$sql="SELECT * FROM `tbl_vacancy` ";
$res=mysqli_query($con,$sql);
$check=mysqli_num_rows($res);
    $row=mysqli_fetch_assoc($res);


 ?>

<!DOCTYPE html>
<html lang="zxx">
<head>
   
    <title>Campus Recruitment Management System-Update Vacancy</title>
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/app.css">
    <style>
        .loader {
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: #F5F8FA;
            z-index: 9998;
            text-align: center;
        }

        .plane-container {
            position: absolute;
            top: 50%;
            left: 50%;
        }
    </style>
</head>
<body class="light">
<!-- Pre loader -->
<div id="loader" class="loader">
    <div class="plane-container">
        <div class="preloader-wrapper small active">
            <div class="spinner-layer spinner-blue">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div><div class="gap-patch">
                <div class="circle"></div>
            </div><div class="circle-clipper right">
                <div class="circle"></div>
            </div>
            </div>

            <div class="spinner-layer spinner-red">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div><div class="gap-patch">
                <div class="circle"></div>
            </div><div class="circle-clipper right">
                <div class="circle"></div>
            </div>
            </div>

            <div class="spinner-layer spinner-yellow">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div><div class="gap-patch">
                <div class="circle"></div>
            </div><div class="circle-clipper right">
                <div class="circle"></div>
            </div>
            </div>

            <div class="spinner-layer spinner-green">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div><div class="gap-patch">
                <div class="circle"></div>
            </div><div class="circle-clipper right">
                <div class="circle"></div>
            </div>
            </div>
        </div>
    </div>
</div>
<div id="app">
<?php include_once('includs/sidebar_dashbord.php');?>
<div class="page has-sidebar-left">
<?php include_once('includs/top_dashbord.php');?>

    
    <header class="blue accent-3 relative">
        <div class="container-fluid text-white">
            <div class="row p-t-b-10 ">
                <div class="col">
                    <h4>
                        <i class="icon-package"></i>
                         Vacancy
                    </h4>
                </div>
            </div>
        </div>
    </header>

    <div class="animatedParent animateOnce">
        <div class="container-fluid my-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                    
                        <div class="card-body b-b">
                            <p>Job Information</p>
                        </div>
                        <div class="card-body b-b">
                
                                <p style="font-size:16px; color:red" align="center"> 
   </p>
                             <table class="table table-bordered table-hover data-tables">
                                    <tr>
                                       
  <th>Job Name</th>
  <td><?php echo $row['j_title']?></td>
  </tr>
  <tr>
  <th>Job Detais</th>
  <td><?php echo $row['j_details']?></td>
  </tr>
   <tr>
  <th>Job Timings</th>
  <td><?php echo $row['j_timings']?></td>
  </tr>
  <tr>
  <th>Job Qualification</th>
  <td><?php echo $row['j_qualification']?></td>
  </tr>
 
  <tr>
  <th>Job Salary</th>
  <td><?php echo $row['j_esalary']?></td>
  </tr>
  <tr>
  <th>Job Location</th>
  <td><?php echo $row['j_location']?></td>
  </tr>
  <tr>
  <th>No. Of Openings</th>
  <td><?php echo $row['j_openings']?></td>
  </tr>
  <tr>
  <th>Opening Date</th>
  <td><?php echo $row['j_op_date']?></td>
  </tr>
  <tr>
  <th>Closing Date</th>
  <td><?php echo $row['j_clo_date']?></td>
  </tr>

</table>
                        </div>
              
                    </div>
                </div>
             
            </div>
        </div>
    </div>
</div>

<div class="control-sidebar-bg shadow white fixed"></div>
</div>
<!--/#app -->
<script src="assets/js/app.js"></script>
</body>
</html>
