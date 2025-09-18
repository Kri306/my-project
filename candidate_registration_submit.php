<?php
require('connection.inc.php');
require ('function.inc.php');
// prx($_POST);
$name=get_safe_value($con,$_POST['name']);
$email=get_safe_value($con,$_POST['email']);
$contact=get_safe_value($con,$_POST['contact']);
$address=get_safe_value($con,$_POST['address']);
$dob=get_safe_value($con,$_POST['dob']);
$age=get_safe_value($con,$_POST['age']);
$password=get_safe_value($con,$_POST['password']);
// $logo=get_safe_value($con,$_POST['image']);
$added_on=date('Y-m-d h:i:s');
$check_user=mysqli_num_rows(mysqli_query($con,"select * from user where email='$email'"));
$check_mobile=mysqli_num_rows(mysqli_query($con,"select * from user where contact='$contact'"));
if($check_user>0){
	$_SESSION['ERROR_MESSAGE'] = 'Email Already Exists';
	redirect('company-login.php');
}elseif($check_mobile>0){
	$_SESSION['ERROR_MESSAGE'] = 'Contact Number Already Exists';
	redirect('company-login.php');
}else{
// prx($_FILES['image']);
	// if($_FILES['image']['type']!=''){
	// 	if($_FILES['image']['type']!='image/png' && $_FILES['image']['type']!='image/jpg' && $_FILES['image']['type']!='image/jpeg'){
	// 		$_SESSION['ERROR_MESSAGE']="Please select only png,jpg and jpeg image formate";
	// 	}
	// }
	// $image = rand(111111111, 999999999) . '_' . $_FILES['image']['name'];
        
	// // Move uploaded file to server
	// imageCompress($_FILES['image']['tmp_name'],PRODUCT_IMAGE_SERVER_PATH.$image);
	
	// $added_on=date('Y-m-d h:i:s');
	$test=mysqli_query($con,"INSERT INTO user (name, email, contact, address, dob, age, password,Regdate, type)
	VALUES ('$name', '$email', '$contact', '$address', '$dob', '$age', '$password','$added_on','3')
	");

$_SESSION['SUCCESS_MESSAGE'] = 'Candidate Register successful!';

redirect('index.php');
	
}



?>