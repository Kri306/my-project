<?php
function pr($arr)
{
	echo "<pre>";
	print_r($arr);
}
function prx($arr)
{
	echo "<pre>";
	print_r($arr);
	die();
}
function get_safe_value($con,$str)
{
	if($str!=''){
		$str=trim($str);
	return strip_tags(mysqli_real_escape_string($con,$str));
	}
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function redirect_back() {
    if(isset($_SERVER['HTTP_REFERER'])) {
        header('Location: ' . $_SERVER['HTTP_REFERER']);
    } else {
        // If HTTP_REFERER is not set, redirect to a default page
        header('Location: .php'); // Replace index.php with your default page
    }
    exit();
}


function imageCompress($source,$path,$quality=60){
	$arr=getimagesize($source);
	if($arr['mime']=="image/png"){
		$i=imagecreatefrompng($source);
	}else{
		$i=imagecreatefromjpeg($source);
	}
	imagejpeg($i,$path,$quality);
}


?>