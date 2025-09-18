<?php

require('connection.inc.php');
require('function.inc.php');

$status=get_safe_value($con,$_POST['status']);
$msg=get_safe_value($con,$_POST['msg']);

$id=get_safe_value($con,$_POST['app_id']);
$update_sql="update tbl_apply set status='$status',msg='$msg' where app_id='$id'";
    mysqli_query($con,$update_sql);
    $_SESSION['SUCCESS_MESSAGE'] = 'Company Update successful!';
    redirect('New-Applications.php');

?>
