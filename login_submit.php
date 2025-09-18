<?php
require('connection.inc.php');
require('function.inc.php');

$email=get_safe_value($con,$_POST['email']);
$password=get_safe_value($con,$_POST['password']);

$res=mysqli_query($con,"select * from user where email='$email' and password='$password'");
$check_user=mysqli_num_rows($res);
if($check_user>0){
	$row=mysqli_fetch_assoc($res);
	$_SESSION['USER_LOGIN']='yes';
	$_SESSION['USER_ID']=$row['id'];
	$_SESSION['USER_NAME']=$row['name'];
	$_SESSION['USER_TYPE']=$row['type'];

    $_SESSION['SUCCESS_MESSAGE'] = 'Login successful!';

	redirect('index.php');
}else{
    $_SESSION['ERROR_MESSAGE'] = 'Invalid email or password.';
	redirect_back();
}	
?>