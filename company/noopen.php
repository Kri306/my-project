<?php
if (isset($_SESSION['USER_LOGIN']) && $_SESSION['USER_LOGIN']!='') {
    # code...
 }else{
    // redire'('location:login.php');
    redirect('http://localhost/career-nexa-new/company-login.php');
      die(); 
 }
?>