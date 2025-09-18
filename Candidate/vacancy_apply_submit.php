<?php
require('connection.inc.php');
require ('function.inc.php');

$cn_id=get_safe_value($con,$_POST['cn_id']);
$v_id=get_safe_value($con,$_POST['v_id']);
$company_id=get_safe_value($con,$_POST['company_id']);
$check = mysqli_num_rows(mysqli_query($con, "select * from tbl_apply where cn_id='$cn_id' and v_id='$v_id'"));

if($check>0){
    $_SESSION['ERROR_MESSAGE'] = 'You are Already Apply';
}else{
    $added_on=date('Y-m-d h:i:s');
    $query=mysqli_query($con, "insert into  tbl_apply(cn_id,v_id,status,company_id,app_date) value('$cn_id','$v_id','O','$company_id','$added_on')");
    $_SESSION['SUCCESS_MESSAGE'] = 'You are Successfuly Apply';
}

redirect('View-Vacancy.php');

 ?>

