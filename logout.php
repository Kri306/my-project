<?php
require('connection.inc.php');
require('function.inc.php');
unset($_SESSION['USER_LOGIN']);
unset($_SESSION['USER_ID']);
unset($_SESSION['USER_NAME']);
unset($_SESSION['USER_TYPE']);
$_SESSION['SUCCESS_MESSAGE'] = 'Logout successful!';
redirect('index.php');
die();
?>