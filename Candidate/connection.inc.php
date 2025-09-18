<?php
session_start();

$HOSTNAME = '127.0.0.1';
$USERNAME = 'root';
$PASSWORD = '';
$DATABASE = 'db_campus3';
$PORT = 3307;

$con = mysqli_connect($HOSTNAME, $USERNAME, $PASSWORD, $DATABASE, $PORT);

define('SERVER_PATH', $_SERVER['DOCUMENT_ROOT'].'/career-nexa-new/');
define('SITE_PATH', 'http://localhost/career-nexa-new/');

define('PRODUCT_IMAGE_SERVER_PATH', SERVER_PATH.'media/company/');
define('PRODUCT_IMAGE_SITE_PATH', SITE_PATH.'media/company/');

define('EDU_IMAGE_SERVER_PATH', SERVER_PATH.'uplode/');
define('EDU_IMAGE_SITE_PATH', SITE_PATH.'uplode/');

if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}
?>
