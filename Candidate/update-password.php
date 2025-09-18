<?php
require('connection.inc.php');
require('function.inc.php');
error_reporting(0);
//  prx($_POST,);



$password = get_safe_value($con, $_POST['confirmpassword']);
$newpassword = get_safe_value($con, $_POST['newpassword']);
$user_id = get_safe_value($con, $_POST['user_id']);
// Check if form is submitted
if($newpassword==$password){
$update_sql = "UPDATE user SET password='$password' WHERE id='$user_id'";

mysqli_query($con, $update_sql);
$_SESSION['SUCCESS_MESSAGE'] = 'You are password change  ';
redirect_back();
}else{

    $_SESSION['ERROR_MESSAGE'] = 'Confirmpassword & Newpassword not match ';
    redirect_back();
}