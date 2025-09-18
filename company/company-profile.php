
 <?php
require('connection.inc.php');
require('function.inc.php');
error_reporting(0);

 $sql="SELECT * FROM `user` WHERE id = " . $_SESSION['USER_ID'] ;
 $res=mysqli_query($con,$sql);
 $row = mysqli_fetch_assoc($res);


?> 
<!DOCTYPE html>
<html lang="zxx">
<head>
    <title>Campus Recruitment Management System-Company Profile</title>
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
                        Company Profile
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
                            <form action="company-profile-submit.php" method="post" enctype="multipart/form-data">
                                <p style="font-size:16px; color:red" align="center">
                                <div class="form-row">
                                    <div class="form-group col-md-12">
                                    <input type="hidden" name="user_id" value="<?php echo $_SESSION['USER_ID'] ?>">
                                        <label for="inputEmail4" class="col-form-label">Company Name</label>
                                        <input type="text" class="form-control" id="comname" name="name" value="<?php echo $row['name']?>" required='true'>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="inputPassword4" class="col-form-label"> Company Contact </label>
                                        <input type="text" id="conperson" name="contact" class="form-control" value="<?php echo $row['contact']?>" required='true'>
                                    </div>
                                    
                                </div>
                                <div class="form-group">
                                    <label for="inputAddress" class="col-form-label">Company URL</label>
                                    <input type="text" id="comurl" name="c_url" class="form-control" value="<?php echo $row['c_url']?>" required='true'>
                                </div>
                                <div class="form-group" >
                                    <label for="inputAddress" class="col-form-label">Company Address</label>
                                    <input type="text" id="compadd" name="c_location" class="form-control" value="<?php echo $row['c_location']?>" required='true'>
                                </div> 
                                
                                <div class="form-group" >
                                    <label for="inputAddress" class="col-form-label">Company email</label>
                                    <input type="text" id="compadd" name="email" class="form-control" value="<?php echo $row['email']?>" required='true'>
                                </div> 
                                <div class="form-group">
                                    <label for="inputAddress2" class="col-form-label">Company Logo</label>
                                    <img src="../media/company/<?php echo $row['image'];?>" width="200" height="150" value=""><br>
                                    <input type="file" class="form-control" name="image" accept="image/*" >
                                </div>
                                <div class="form-group">
                                    <label for="inputAddress2" class="col-form-label">Company Registration Date</label>
                                    <input type="text" id="" name="regdate" class="form-control" value="<?php echo $row['regdate']?>" readonly='true'>
                                </div>
                                <br>
                                
                                <h4> Company Contact Persone details <h4><br>
                                
                                <div class="form-group">
                                    <label for="inputAddress" class="col-form-label">Mobile Number</label>
                                    <input type="text" id="$mobno" name="$c_contact" class="form-control" value="<?php echo $row['c_contact']?>" readonly='true'>
                                </div>
                                <div class="form-group">
                                    <label for="inputAddress2" class="col-form-label">Email address</label>
                                    <input type="email" id="compemail" name="c_email" class="form-control" value="<?php echo $row['c_email']?>" readonly='true'>
                                </div>
                    
                                <button type="submit" name="submit" class="btn btn-primary">Update</button>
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
</body>
</html>
