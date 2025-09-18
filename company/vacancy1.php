<?php
require('connection.inc.php');
require ('function.inc.php');

include_once('noopen.php');

if(isset($_GET['type']) && $_GET['type']!=''){
    $type=get_safe_value($con,$_GET['type']);
    
    
    if($type=='delete'){
       $id=get_safe_value($con,$_GET['id']);
       $delete_sql="delete from tbl_vacancy where v_id='$id'";
       mysqli_query($con,$delete_sql);
    }
 }

$sql="SELECT * FROM `tbl_vacancy` where c_id =" . $_SESSION['USER_ID'];
$res=mysqli_query($con,$sql);

?>

<!DOCTYPE html>
<html lang="zxx">
<head>
    
    <title>Campus Recruitment Management System-Manage Vacancy</title>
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

    <header class="blue accent-3 relative nav-sticky">
        <div class="container-fluid text-white">
            <div class="row">
                <div class="col">
                    <h3 class="my-3">
                        Manage Vacancy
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
                        <div class="card-title">
                        <p>Simple usage </p>
                        <a href="Add-vacancy.php">ADD Vacancy</a></div>
                        <table class="table table-bordered table-hover data-tables"
                               data-options='{ "paging": false; "searching":false}' >
                            <thead>
                             <tr>
                  <th>S.NO</th>
            
                  <th>Job Title</th>
                    <th>Job Posting Date</th>       
                   <th>Action</th>
                   <th>Action</th>
                   <th>Action</th>
                </tr>
                            </thead>
                            <tbody>
                            <?php 
                     $i=1;
                     while($row=mysqli_fetch_assoc($res)){ ?>  
                     
                           <tr>
                  <td><?php echo $i++?></td>
            
                  <td><?php echo $row['j_title']?></td>
                  <td><?php echo $row['post_date']?></td>
                  <td>
                 <?php echo "<span class='badge badge-edit'><a href='Add-vacancy.php?id=".$row['v_id']."'>Edit</a></span>&nbsp;"; ?>
                </td>
                  <td>
                  <?php
                       
                        
                        echo "<span class='badge badge-delete'><a href='?type=delete&id=".$row['v_id']."'>Delete</a></span>";
                        
                        ?>
                  </td>
                  <td>
                  <a href="Edit-vacancy.php">View Details</a>
                  </td>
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
