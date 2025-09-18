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
$c_contact = get_safe_value($con, $_POST['c_contact']);
$c_email = get_safe_value($con, $_POST['c_email']);
$c_location = get_safe_value($con, $_POST['c_location']);
$c_url = get_safe_value($con, $_POST['c_url']);

$regdate = get_safe_value($con, $_POST['regdate']);
if ($_FILES['image']['name'] != '') {
    // $img_loc = "http://localhost/career-nexa-new/";
    // prx($img_loc);
    $img_loc = $_FILES['image']['tmp_name'];
    $img_name = $_FILES['image']['name'];
    $img_des = "uplode/".$img_name;
    move_uploaded_file($img_loc,'../media/company/'.$img_name);
    $update_sql = "UPDATE user SET name='$name', email='$email', contact='$contact', c_contact='$c_contact', c_email='$c_email', c_location='$c_location', c_url='$c_url', image='$img_name', regdate='$regdate' WHERE id='$user_id'";
    mysqli_query($con, $update_sql);
    redirect_back();

}else{
    $update_sql = "UPDATE user SET name='$name', email='$email', contact='$contact', c_contact='$c_contact', c_email='$c_email', c_location='$c_location', c_url='$c_url', regdate='$regdate' WHERE id='$user_id'";
    mysqli_query($con, $update_sql);
    redirect_back();
}
   


?>
