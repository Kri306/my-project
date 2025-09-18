<?php
require('connection.inc.php');
require('function.inc.php');
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
    <title>Campus Recruitment Management System-Change Password</title>
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/app.css">
    <style>
        .loader {
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: #F5F8FA;
            z-index: 9998;
            text-align: center;
        }

        .plane-container {
            position: absolute;
            top: 50%;
            left: 50%;
        }
    </style>
    <script type="text/javascript">
function checkpass()
{
if(document.changepassword.newpassword.value!=document.changepassword.confirmpassword.value)
{
alert('New Password and Confirm Password field does not match');
document.changepassword.confirmpassword.focus();
return false;
}
return true;
} 

</script>
</head>
<body class="light">
<!-- Pre loader -->
<div id="loader" class="loader">
    <div class="plane-container">
        <div class="preloader-wrapper small active">
            <div class="spinner-layer spinner-blue">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div><div class="gap-patch">
                <div class="circle"></div>
            </div><div class="circle-clipper right">
                <div class="circle"></div>
            </div>
            </div>

            <div class="spinner-layer spinner-red">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div><div class="gap-patch">
                <div class="circle"></div>
            </div><div class="circle-clipper right">
                <div class="circle"></div>
            </div>
            </div>

            <div class="spinner-layer spinner-yellow">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div><div class="gap-patch">
                <div class="circle"></div>
            </div><div class="circle-clipper right">
                <div class="circle"></div>
            </div>
            </div>

            <div class="spinner-layer spinner-green">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div><div class="gap-patch">
                <div class="circle"></div>
            </div><div class="circle-clipper right">
                <div class="circle"></div>
            </div>
            </div>
        </div>
    </div>
</div>
<div id="app">

<?php include_once('includs/sidebar_dashbord.php');?>
<div class="page has-sidebar-left">
<?php include_once('includs/top_dashbord.php');?>

  
    <header class="blue accent-3 relative">
        <div class="container-fluid text-white">
            <div class="row p-t-b-10 ">
                <div class="col">
                    <h4>
                        <i class="icon-package"></i>
                        Change Password
                    </h4>
                </div>
            </div>
        </div>
    </header>

    <div class="animatedParent animateOnce">
        <div class="container-fluid my-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                   
                        <div class="card-body b-b">
                            <form method="post"  action="update-password.php">
                                <p style="font-size:16px; color:red" align="center">
                                <div class="form-row">
                                <!-- <div class="form-group col-md-12">
                                        <label for="inputPassword4" class="col-form-label">curunt Password</label>
                                        <input type="password" name="oldpassword" class="form-control" value="" required="true">
                                    </div> -->
                                    <input type="hidden" name="user_id" value="<?php echo $_SESSION['USER_ID'] ?>">
                                       
                                    <div class="form-group col-md-12">
                                        <label for="inputPassword4" class="col-form-label">New Password</label>
                                        <input type="password" name="newpassword" class="form-control" value="" required="true">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="inputAddress" class="col-form-label">Confirm Password</label>
                                    <input type="password" name="confirmpassword" class="form-control" value="" required="true">
                                </div>
                                
                            
                               
                                <button type="submit" name="submit" class="btn btn-primary">Change</button>
                            </form>
                        </div>
                
                    </div>
                </div>
         
            </div>
        </div>
    </div>
</div>
<div class="control-sidebar-bg shadow white fixed"></div>
</div>
<!--/#app -->
<script src="assets/js/app.js"></script>
<div class="control-sidebar-bg shadow white fixed"></div>
</div>
<!--/#app -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

<?php
    // Check for success message
    if (isset($_SESSION['SUCCESS_MESSAGE'])) {
        echo "<script>
                $(document).ready(function(){
                    toastr.success('{$_SESSION['SUCCESS_MESSAGE']}');
                });
              </script>";
        unset($_SESSION['SUCCESS_MESSAGE']); // Clear the message to prevent it from being displayed again on page refresh
    }
    
    // Check for error message
    if (isset($_SESSION['ERROR_MESSAGE'])) {
        echo "<script>
                $(document).ready(function(){
                    toastr.error('{$_SESSION['ERROR_MESSAGE']}');
                });
              </script>";
        unset($_SESSION['ERROR_MESSAGE']); // Clear the message to prevent it from being displayed again on page refresh
    }
    ?>
</body>
</html>
