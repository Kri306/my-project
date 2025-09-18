<?php
require('connection.inc.php');
require('function.inc.php');

$sql="SELECT user.name AS candidate_name, tbl_vacancy.j_title, tbl_vacancy.post_date, apply.app_id,apply.status,apply.msg
FROM tbl_apply AS apply
JOIN user ON apply.cn_id = user.id
JOIN tbl_vacancy ON apply.v_id = tbl_vacancy.v_id 
WHERE apply.company_id = " . $_SESSION['USER_ID'];
// prx($sql);
$res=mysqli_query($con,$sql);
?>

<!DOCTYPE html>
<html lang="zxx">
<head>
    
    <title>Campus Recruitment Management System-Selected Applications</title>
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
                        Selected Applications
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
                        <div class="card-title">Selected Applications</div>
                        <table class="table table-bordered table-hover data-tables"
                               data-options='{ "paging": false; "searching":false}'>
                            <thead>
                             <tr>
                  <th>S.NO</th>
            
                  <th>Job Title</th>
                    <th>Job Posting Date</th>
                    <th>Job Applied By</th> 
                    <th>Status</th>
                    <th>Message</th>      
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
                  <td><?php echo $row['candidate_name']?></td>
                   <td><?php if($row['status']==1){ ?>  ShortList   <?php }elseif($row['status']==2){?> Rejected  <?php }else{?> Pendding  <?php }?></td>
                  <td><?php echo $row['msg']?></td>
                  <td><?php echo "<a href='view-applied-apllications.php?id=".$row['app_id']."'>View Details</a>" ?></td>
                </tr>
                <?php  } ?>
               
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
</body>
</html>
