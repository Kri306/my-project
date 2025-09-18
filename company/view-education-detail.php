<?php
require('connection.inc.php');
require ('function.inc.php');

if(isset($_GET['type']) && $_GET['type']!=''){
    $type=get_safe_value($con,$_GET['type']);
    
    }
    
$sql="SELECT * FROM `tbl_education` ";
$res=mysqli_query($con,$sql);
$check=mysqli_num_rows($res);
    $row=mysqli_fetch_assoc($res);


 ?>

<!DOCTYPE html>
<html lang="zxx">
<head>
   
    <title>Campus Recruitment Management System-Education Detail</title>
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
                        View Education Detail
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
                            <p>View Education Detail</p>
                        </div>
                        <div class="card-body b-b">
                           
  
<table class="table table-bordered table-hover data-tables">
  
<tr>
  <th>#</th>
   <th>Board / University</th>
    <th>Year</th>
     <th>Percentage</th>
       <th>CGPA</th>

</tr>
<tr>
<th>10th(Secondary)</th>
<td><?php echo $row['Secondary_Board']?></td>
<td><?php echo $row['Secondary_Board_yop']?></td>
<td><?php echo $row['Secondary_Board_per']?></td>
<td><?php echo $row['Secondary_Board_cgpa']?></td>
</tr>
<tr>
<th>12th(Senior Secondary)</th>
<td><?php echo $row['HSecondary_Board']?></td>
<td><?php echo $row['Hsecondary_Board_yop']?></td>
<td><?php echo $row['Hsecondary_Board_per']?></td>
<td><?php echo $row['Hsecondary_Board_cgpa']?></td>
</tr>
<tr>
<th>Graduation</th>
<td><?php echo $row['Ug_Uni']?></td>
<td><?php echo $row['Ug_yop']?></td>
<td><?php echo $row['Ug_per']?></td>
<td><?php echo $row['Ug_cgpa']?></td>
</tr>
<tr>
<th>Post Graduation</th>
<td><?php echo $row['Pg_uni']?></td>
<td><?php echo $row['Pg_yop']?></td>
<td><?php echo $row['Pg_per']?></td>
<td><?php echo $row['Pg_cgpa']?></td>
</tr>

</table>
<table class="table table-bordered table-hover data-tables">
    <tr>
<th>Extra Curriculars</th>
<td><?php echo $row['Extra_Curriculars']?> </td>
</tr>
<tr>
<th>Other Achivement/Certificate/Qualification</th>
<td><?php echo $row['Other_Achievements']?></td>
</tr>
<tr>
<th>resume</th>
<td><?php echo $row['Resume']?></td>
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
