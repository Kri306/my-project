<?php
require('connection.inc.php');
require('function.inc.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

//required files
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

$email=get_safe_value($con,$_POST['email']);
$res=mysqli_query($con,"select * from user where email='$email'");
$check_user=mysqli_num_rows($res);


	if($check_user>0){
	$row=mysqli_fetch_assoc($res);
	$pwd=$row['password'];
	$html="<p> Dear User

	If you've forgotten your password, don't worry, we've got you covered! We understand how frustrating it can be to lose access to your account. To assist you, we've reset your password to a temporary one: <strong>$pwd</strong>. You can use this old password to log in to your account. However, for enhanced security measures, we kindly advise you to update your password promptly. You can accomplish this by logging in to your dashboard and navigating to your profile settings. Once there, you'll find an option to change your password. Please ensure that the new password you select is unique and known only to you. Should you encounter any challenges or require further assistance, don't hesitate to reach out to our dedicated support team.
	
	Best regards,
	
	[Carrer Nexa] ";
	
	// include('smtp/PHPMailerAutoload.php');
	// $mail=new PHPMailer(true);
	// $mail->isSMTP();
	// $mail->Host="smtp.gmail.com";
	// $mail->Port=587;
	// $mail->SMTPSecure="tls";
	// $mail->SMTPAuth=true;
	// $mail->Username="patelshukan2000@gmail.com";
	// $mail->Password="8160229276";
	// $mail->SetFrom("patelshukan2000@gmail.com");
	// $mail->addAddress($email);
	// $mail->IsHTML(true);
	// $mail->Subject="New OTP";
	// $mail->Body=$html;
	// $mail->SMTPOptions=array('ssl'=>array(
	// 	'verify_peer'=>false,
	// 	'verify_peer_name'=>false,
	// 	'allow_self_signed'=>false
	// ));

    $mail = new PHPMailer(true);

    //Server settings
    $mail->isSMTP();                              //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';       //Set the SMTP server to send through
    $mail->SMTPAuth   = true;             //Enable SMTP authentication
    $mail->Username   = 'careernexa1@gmail.com';   //SMTP write your email
    $mail->Password   = 'mnso nbdp lmgy afjn';      //SMTP password
    $mail->SMTPSecure = 'ssl';            //Enable implicit SSL encryption
    $mail->Port       = 465;                                    

    //Recipients
    $mail->setFrom('careernexa1@gmail.com'); // Sender Email and name
    $mail->addAddress($email);     //Add a recipient email  
    $mail->addReplyTo($email); // reply to sender email

    //Content
    $mail->isHTML(true);               //Set email format to HTML
    $mail->Subject = "Password";   // email subject headings
    $mail->Body    = $html; //email message
	if($mail->send()){
		echo "done";
	}else{
		//echo "Error occur";
	}
}else{
	echo "Email id not registered with us";
	die();
}


?>