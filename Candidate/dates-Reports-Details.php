<?php
require('connection.inc.php');
require('function.inc.php');
//  error_reporting(0);

?>
<!DOCTYPE html>
<html lang="zxx">
<head>
    
    <title>Campus Recruitment Management System-Between dates reports details</title>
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
                        Between dates reports</h3>
                </div>
            </div>
        </div>
    </header>
    <div class="container-fluid my-3">
        <div class="row">
            <div class="col-md-12">
              
                <div class="card my-3 no-b">
                    <div class="card-body">
                        <div class="card-title">Between dates reports Details</div>
                        <?php
$fdate=$_POST['fromdate'];
$tdate=$_POST['todate'];
                        ?>
                        
<h5 align="center" style="color:blue">Applied Job Reports from  to<?php echo $fdate?> to <?php echo $tdate?> </h5>
                        <table class="table table-bordered table-hover data-tables"
                               data-options='{ "paging": false; "searching":false}'>
                            <thead>
                             <tr>
                  <th>S.NO</th>
                  <th>Company</th>
                  <th>Job Title</th>
                    <th>Job Applied Date</th>
                    <th>Status</th>       
                   <th>Action</th>
                </tr>
                        
            </thead>
                            <tbody>
                                
                            <?php

$ret=mysqli_query($con,"SELECT tbl_apply.*, user.name, tbl_vacancy.j_title
FROM `tbl_apply`
JOIN `user` ON tbl_apply.company_id = user.id
JOIN `tbl_vacancy` ON tbl_apply.v_id = tbl_vacancy.v_id
WHERE tbl_apply.app_date BETWEEN '$fdate' AND '$tdate'
AND tbl_apply.cn_id = '".$_SESSION['USER_ID']."'
");



$i=1;
while ($row=mysqli_fetch_array($ret)) {

?>
                           <tr>
                  <td><?php echo $i++?></td>
           
                  <td><?php echo $row['name']?></td>
                  <td><?php echo $row['j_title']?></td>
                  <td><?php echo $row['app_date']?></td>
                  <td><?php if($row['status']==1){ ?>  ShortList   <?php }elseif($row['status']==2){?> Rejected  <?php }else{?> Pendding  <?php }?></td>
                 
                  <td><?php echo "<a href='View-History-Appliedjob.php?id=".$row['app_id']."'>View Details</a>" ?></td>
                </tr>
<?php 

}?>
               
                          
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
