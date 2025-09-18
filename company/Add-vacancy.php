
<?php
require('connection.inc.php');
require('function.inc.php');
// error_reporting(0);


$j_title="";
$j_details="";
$j_timings="";
$j_qualification="";
$j_esalary="";
$j_location="";
$j_openings="";
$j_op_date = "";
$j_clo_date = "";
$c_id="";
$v_id="";

if(isset($_GET['id']) && $_GET['id']!=''){
	$image_required='';
	$id=get_safe_value($con,$_GET['id']);
	$res=mysqli_query($con,"select * from tbl_vacancy where v_id='$id'");
	$check=mysqli_num_rows($res);
	if($check>0){
		$row=mysqli_fetch_assoc($res);
		$j_title=$row['j_title'];
		$j_details=$row['j_details'];
		$j_timings=$row['j_timings'];
		$j_qualification=$row['j_qualification'];
        $j_esalary=$row['j_esalary'];
        $j_openings=$row['j_openings'];
        $j_location=$row['j_location'];
        $j_op_date=$row['j_op_date'];
        $j_clo_date=$row['j_clo_date'];
        $v_id=$row['v_id'];
        
	}else{
		return redirect_back();
		// die();
	}
}

// if(isset($_POST['submit'])){
// if(isset($_GET['id']) && $_GET['id']!=''){
//     if($_FILES['image']['name']!=''){
//         $image=rand(111111111,999999999).'_'.$_FILES['image']['name'];
//         move_uploaded_file($_FILES['image']['tmp_name'],PRODUCT_IMAGE_SERVER_PATH.$image);
//         $update_sql="update tbl_vacancy set j_title='$j_title',j_details='$j_details',j_timings='$j_timings',j_qualification='$j_qualification',j_esalary='$j_esalary',j_location='$j_location',j_openings='$j_openings',j_op_date='$j_op_date',j_clo_date='$j_clo_date',image='$image' where id='$id'";
//      }else{
//         $update_sql="update tbl_vacancy set j_title='$j_title',j_details='$j_details',j_timings='$j_timings',j_qualification='$j_qualification',j_esalary='$j_esalary',j_location='$j_location',j_openings='$j_openings',j_op_date='$j_op_date',j_clo_date='$j_clo_date' where id='$id'";
//      }
//      mysqli_query($con,$update_sql);
// }
// }

?>

<!DOCTYPE html>
<html lang="zxx">
<head>
   
    <title>Campus Recruitment Management System-Add Vacancy</title>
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
                        Add Vacancy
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
                            <form  action="vacancy_submit.php" method="post">
                                <input type="hidden" name="c_id" value="<?php echo $_SESSION['USER_ID']?>">
                                
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="inputEmail4" class="col-form-label">Job Name</label>
                                        <input type="text" class="form-control" id="jobname" value="<?php echo $j_title?>" name="jobname" required="true" 
                                               placeholder="Job Name">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="inputPassword4" class="col-form-label">Job Detais</label>
                                        <input type="text" class="form-control" id="jobdetails"  value="<?php echo $j_details?>" name="jobdetaiis" 
                                               placeholder="Job Detais" required="true">

                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="inputAddress" class="col-form-label">Job Timings</label>
                                    <textarea type="text" class="form-control" id="jobtimings" name="jobtimings" 
                                           placeholder="Job Timings" required="true"><?php echo $j_timings?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="inputAddress" class="col-form-label">Job Qualification</label>
                                    <input type="text" class="form-control"  value="<?php echo $j_qualification?>" id="jobquali" name="jobquali" 
                                           placeholder="Job Qualification " required="true">
                                </div>
								<div class="form-group">
                                    <label for="inputAddress" class="col-form-label">Job Salary</label>
                                    <input type="text" class="form-control" id="jobsalary" name="jobsalary" 
                                           placeholder="Job Salary" value="<?php echo $j_esalary?>" required="true">
                                </div>
								<div class="form-group">
                                    <label for="inputAddress" class="col-form-label">Job Location</label>
                                    <input type="text" class="form-control" id="jobloc" name="jobloc" 
                                           placeholder="Job Location" value="<?php echo $j_location?>" required="true">
                                </div>
                               
                                <div class="form-row">
                                    
                            <div class="card-title">No. Of Openings</div>
                            <div class="input-group">
                                <input type="text" class="form-control"
                                        name="noofopenings" required="true" value="<?php echo $j_openings?>"  placeholder="No. Of Openings">
                                
                            </div>
                       
                                   
                                    
                            <div class="card-title" style="padding-top: 20px">Opening Date</div>
                            <div class="input-group">
                                <input type="text" class="date-time-picker form-control"  value="<?php echo $j_op_date?>"
                                       data-options='{"timepicker":false, "format":"d-m-Y"}'  id="applydate" name="applydate" required="true">
                                <span class="input-group-append">
                                    <span class="input-group-text add-on white">
                                        <i class="icon-calendar"></i>
                                    </span>
                                </span>
                            </div>
                        
                                  
                                    
                            <div class="card-title" style="padding-top: 20px">Closing Date</div>
                            <div class="input-group">
                                <input type="text" class="date-time-picker form-control"  value="<?php echo $j_clo_date?>"
                                       data-options='{"timepicker":false, "format":"d-m-Y"}'  id="lastdate" name="lastdate" required="true">
                                <span class="input-group-append">
                                    <span class="input-group-text add-on white">
                                        <i class="icon-calendar"></i>
                                    </span>
                                </span>
                            </div>
                       
                                   
                                </div>
                               <hr />
                               <input type="hidden" value="<?php echo $v_id ?>" name="v_id" >
                                <button type="submit" class="btn btn-primary" name="submit">ADD</button>
                            </form>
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
