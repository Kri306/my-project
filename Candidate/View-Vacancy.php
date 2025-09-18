<?php
require('connection.inc.php');
require ('function.inc.php');

if(isset($_GET['type']) && $_GET['type']!=''){
    $type=get_safe_value($con,$_GET['type']);
    
    }
    
    $currentDate = date("Y-m-d");

    $sql = "SELECT tbl_vacancy.*, user.name
            FROM tbl_vacancy
            INNER JOIN user ON tbl_vacancy.c_id = user.id
            WHERE tbl_vacancy.j_clo_date > '$currentDate'";
$res=mysqli_query($con,$sql);

 ?>

<!DOCTYPE html>
<html lang="zxx">
<head>
    
    <title>Campus Recruitment Management System-View Vacancy</title>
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
<?php include_once('cnd-sidebar.php');?>
<!--Sidebar End-->
<?php include_once('cnd-header.php');?>
<div class="page has-sidebar-left bg-light height-full">
    <header class="blue accent-3 relative nav-sticky">
        <div class="container-fluid text-white">
            <div class="row">
                <div class="col">
                    <h3 class="my-3">
                        View Vacancy
                    </h3>
                </div>
            </div>
        </div>
    </header>
    <div class="container-fluid my-3">
        <div class="row">
            <div class="col-md-12">
              
                <div class="card my-3 no-b">
                    <div class="card-body">
                        <div class="card-title">View Vacancy</div>
                        <table class="table table-bordered table-hover data-tables"
                               data-options='{ "paging": false; "searching":false}'>
                            <thead>
                             <tr>
                  <th>S.NO</th>
            <th>Company Name</th>
                  <th>Job Title</th>
                    <th>Job Posting Date</th>   
                    <th>opening date</th>
                   <th>clossing date</th>    
                   <th>Action</th>
                </tr>

                            </thead>
                            <tbody>
                            <?php 
                     $i=1;
                     while($row=mysqli_fetch_assoc($res)){ ?>
                     
                           <tr>
                  <td><?php echo $i++?></td>
            <td><?php echo $row['name']?></td>
                  <td><?php echo $row['j_title']?></td>
                  <td><?php echo $row['post_date']?></td>
                  <td><?php echo $row['j_op_date']?></td>
                  <td><?php echo $row['j_clo_date']?></td>
                  <td><?php echo "<a href='View-Vacancy-details.php?id=".$row['v_id']."'>Apply For Job</a>" ?></td>
                </tr>
                <?php } ?>
                            </tbody>
                           
                        </table>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Add the sidebar's background. This div must be placed
         immediately after the control sidebar -->
<div class="control-sidebar-bg shadow white fixed"></div>
</div>
<!--/#app -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="assets/js/app.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

<?php
    // Check for success message
    if (isset($_SESSION['SUCCESS_MESSAGE'])) {
        echo "<script>
                $(document).ready(function(){
                    toastr.success('{$_SESSION['SUCCESS_MESSAGE']}');
                });
              </script>";
        unset($_SESSION['SUCCESS_MESSAGE']); // Clear the message to prevent it from being displayed again on page refresh
    }
    
    // Check for error message
    if (isset($_SESSION['ERROR_MESSAGE'])) {
        echo "<script>
                $(document).ready(function(){
                    toastr.error('{$_SESSION['ERROR_MESSAGE']}');
                });
              </script>";
        unset($_SESSION['ERROR_MESSAGE']); // Clear the message to prevent it from being displayed again on page refresh
    }
    ?>
</body>
</html>
