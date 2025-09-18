<?php
require('connection.inc.php');
require ('function.inc.php');
// prx($_POST);
    $j_title=get_safe_value($con,$_POST['jobname']);
    $j_details=get_safe_value($con,$_POST['jobdetaiis']);
    $j_timings=get_safe_value($con,$_POST['jobtimings']);
    $j_qualification=get_safe_value($con,$_POST['jobquali']);
    $j_esalary=get_safe_value($con,$_POST['jobsalary']);
    $j_location=get_safe_value($con,$_POST['jobloc']);
    $j_openings=get_safe_value($con,$_POST['noofopenings']);
    $j_op_date = isset($_POST['applydate']) ? get_safe_value($con, date('Y-m-d', strtotime($_POST['applydate']))) : '';
    $j_clo_date = isset($_POST['lastdate']) ? get_safe_value($con, date('Y-m-d', strtotime($_POST['lastdate']))) : '';
    $c_id=get_safe_value($con,$_POST['c_id']);

    if($_POST['v_id']!=""){
        // prx($_POST['v_id']);
        $id=get_safe_value($con,$_POST['v_id']);
        $update_sql="update tbl_vacancy set j_title='$j_title',j_details='$j_details',j_timings='$j_timings',j_qualification='$j_qualification',j_esalary='$j_esalary',j_location='$j_location',j_openings='$j_openings',j_op_date='$j_op_date',j_clo_date='$j_clo_date' where v_id='$id'";
			mysqli_query($con,$update_sql);
            $_SESSION['SUCCESS_MESSAGE'] = 'Company Update successful!';
            redirect('vacancy1.php');
    }


    $currentDate = date("Y-m-d");
	$test=mysqli_query($con,"INSERT INTO `tbl_vacancy`(`c_id`,`j_title`, `j_details`, `j_timings`, `j_qualification`, `j_esalary`, `j_location`, `j_openings`, `j_op_date`, `j_clo_date`,`status`,`post_date`) VALUES ('$c_id','$j_title', '$j_details', '$j_timings', '$j_qualification', '$j_esalary', '$j_location', '$j_openings', '$j_op_date', '$j_clo_date','1','$currentDate')");
    // prx($test);
    $_SESSION['SUCCESS_MESSAGE'] = ' Add Vacancy successful!';
    redirect('vacancy1.php');
    
?>
