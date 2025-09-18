<?php
require('connection.inc.php');
require('function.inc.php');
 error_reporting(0);

//   prx($_POST);

// Sanitize inputs
$user_id = get_safe_value($con, $_POST['user_id']);
$name = get_safe_value($con, $_POST['name']);
$email = get_safe_value($con, $_POST['email']);
$contact = get_safe_value($con, $_POST['contact']);
$address = get_safe_value($con, $_POST['address']);
$age = get_safe_value($con, $_POST['age']);
$dob = get_safe_value($con, $_POST['dob']);
$regdate = get_safe_value($con, $_POST['regdate']);



    $update_sql = "UPDATE user SET name='$name', email='$email', contact='$contact', address='$address', age='$age', dob='$dob', regdate='$regdate' WHERE id='$user_id'";
    mysqli_query($con, $update_sql);
    redirect_back();
//    prx($update_sql);


?>
