<?php
require('connection.inc.php');
require ('function.inc.php');

if(isset($_GET['type']) && $_GET['type']!=''){
    $type=get_safe_value($con,$_GET['type']);
    
    }
    $id=get_safe_value($con,$_GET['id']);
    $sql="SELECT tbl_vacancy.*, user.name
    FROM tbl_vacancy
    INNER JOIN user ON tbl_vacancy.c_id = user.id
    WHERE tbl_vacancy.v_id = '$id'";
    $res=mysqli_query($con,$sql);
    $check=mysqli_num_rows($res);
		$row=mysqli_fetch_assoc($res);
    // prx($row);

 ?>


<!DOCTYPE html>
<html lang="zxx">
<head>
   
    <title>Campus Recruitment Management System-Vacancy Detail</title>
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
    <div class="page has-sidebar-left">
    <header class="blue accent-3 relative">
        <div class="container-fluid text-white">
            <div class="row p-t-b-10 ">
                <div class="col">
                    <h4>
                        <i class="icon-package"></i>
                        View Vacancy Detail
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
                            <p>View Vacancy Detail</p>
                        </div>
                        <div class="card-body b-b">
  

<table class="table table-bordered table-hover data-tables">
 
                     
                       
                           <tr>
    <tr>
  <th width="200">Job Title</th>
  <td><?php echo $row['j_title']?></td>
  <th>Company Name</th>
  <td><?php echo $row['name']?></td>
  </tr>
   <tr>
  <th>Job Descriptions</th>
  <td colspan="3"><?php echo $row['j_details']?></td>
  </tr>

  <tr>
  <th>Monthly In-hand Salary</th>
  <td><?php echo $row['j_esalary']?></td>
  <th>Job Location</th>
  <td><?php echo $row['j_location']?></td>
  </tr>
  <tr>
  <th>No of Opening</th>
  <td colspan="3"><?php echo $row['j_openings']?></td>
</tr>
  <th>Apply Date</th>
  <td><?php echo $row['j_op_date']?></td>

  <th>Last Date</th>
  <td><?php echo $row['j_clo_date']?></td>
  </tr>
</table>

<table class="table table-bordered table-hover data-tables">
<form method="post" action="vacancy_apply_submit.php" enctype="multipart/form-data">
  
                                
                 <input type="hidden" name="cn_id" value="<?php  echo $_SESSION['USER_ID'] ?>"> 
                 <input type="hidden" name="v_id" value="<?php echo $id ?>">   
                 <input type="hidden" name="company_id" value="<?php echo $row['c_id']?>">              
                 
                                
  <tr align="center">
    <td colspan="2"><button type="submit" name="submit" class="btn btn-primary">Apply Now</button></td>
  </tr>

  <tr>
<!--<th colspan="2" style="text-align:center; font-weight:bold; color:red; font-size:22px;">Job Expired</tthd>-->
  </tr>

  </form>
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
