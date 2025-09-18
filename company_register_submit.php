<?php
require('connection.inc.php');
require ('function.inc.php');
// prx($_POST);
$c_name=get_safe_value($con,$_POST['c_name']);
$c_email=get_safe_value($con,$_POST['c_email']);
$c_contact=get_safe_value($con,$_POST['c_contact']);
$c_url=get_safe_value($con,$_POST['c_url']);
$c_location=get_safe_value($con,$_POST['c_location']);
$cp_email=get_safe_value($con,$_POST['cp_email']);
$cp_contact=get_safe_value($con,$_POST['cp_contact']);
$passwd=get_safe_value($con,$_POST['passwd']);
// $logo=get_safe_value($con,$_POST['image']);
$added_on=date('Y-m-d h:i:s');

$check_user=mysqli_num_rows(mysqli_query($con,"select * from user where email='$c_email'"));
$check_mobile=mysqli_num_rows(mysqli_query($con,"select * from user where contact='$c_contact'"));
if($check_user>0){
	$_SESSION['ERROR_MESSAGE'] = 'Email Already Exists';
	redirect('company-login.php');
}elseif($check_mobile>0){
	$_SESSION['ERROR_MESSAGE'] = 'Contact Number Already Exists';
	redirect('company-login.php');
}else{
// prx($_FILES['image']);
	if($_FILES['image']['type']!=''){
		if($_FILES['image']['type']!='image/png' && $_FILES['image']['type']!='image/jpg' && $_FILES['image']['type']!='image/jpeg'){
			$_SESSION['ERROR_MESSAGE']="Please select only png,jpg and jpeg image formate";
		}
	}
	$image = rand(111111111, 999999999) . '_' . $_FILES['image']['name'];
        
	// Move uploaded file to server
	move_uploaded_file($_FILES['image']['tmp_name'],PRODUCT_IMAGE_SERVER_PATH.$image);
	
	$added_on=date('Y-m-d h:i:s');
	$test=mysqli_query($con,"INSERT INTO user (name, email, contact, c_contact, c_email, c_location, c_url, password, image, regdate, type)
	VALUES ('$c_name', '$c_email', '$c_contact', '$cp_contact', '$cp_email', '$c_location', '$c_url', '$passwd', '$image','$added_on', '2')
	");

$_SESSION['SUCCESS_MESSAGE'] = 'Company Register successful!';

redirect('index.php');
	
}



?>