
<?php
require('connection.inc.php');
require('function.inc.php');
// prx($_SERVER);
error_reporting(0);
// $secboard=get_safe_value($con,$_POST['10thboard']);
// $secyop=get_safe_value($con,$_POST['10thpyear']);
// $secper=get_safe_value($con,$_POST['10thpercentage']);
// $seccgpa=get_safe_value($con,$_POST['10thcgpa']);
// $ssecboard=get_safe_value($con,$_POST['12thboard']);
// $ssecyop=get_safe_value($con,$_POST['12thpyear']);
// $ssecper=get_safe_value($con,$_POST['12thpercentage']);
// $sseccgpa=get_safe_value($con,$_POST['12thcgpa']);
// $grauni=get_safe_value($con,$_POST['graduation']);
// $grayop=get_safe_value($con,$_POST['graduationpyeaer']);
// $graper=get_safe_value($con,$_POST['graduationpercentage']);
// $gracgpa=get_safe_value($con,$_POST['graduationcgpa']);
// $pguni=get_safe_value($con,$_POST['postgraduation']);
// $pgyop=get_safe_value($con,$_POST['pgpyear']);
// $pgper=get_safe_value($con,$_POST['pgpercentage']);
// $pgcgpa=get_safe_value($con,$_POST['pgcgpa']);
// $extracurr=get_safe_value($con,$_POST['extracurr']);
// $otherach=get_safe_value($con,$_POST['otherach']);
// $resume=get_safe_value($con,$_POST['image']);


// if($_FILES['image']['type']!=''){
//     prx($_FILES);
//     if($_FILES['image']['type']!='image/pdf' && $_FILES['image']['type']!='image/jpg' && $_FILES['image']['type']!='image/jpeg'){
//         $_SESSION['ERROR_MESSAGE']="Please select only png,jpg and jpeg image formate";
//     }
// }
// $image = rand(111111111, 999999999) . '_' . $_FILES['image']['name'];
    
// // Move uploaded file to server
// move_uploaded_file($_FILES['image']['tmp_name'],PRODUCT_IMAGE_SERVER_PATH.$image);

// $query=mysqli_query($con, "insert into  tbl_education(User_Id,Secondary_Board,Secondary_Board_yop,Secondary_Board_per,Secondary_Board_cgpa,HSecondary_Board,Hsecondary_Board_yop,Hsecondary_Board_per,Hsecondary_Board_cgpa,Ug_Uni,Ug_yop,Ug_per,Ug_cgpa,Pg_uni,Pg_yop,Pg_per,Pg_cgpa,Extra_Curriculars,Other_Achievements,Resume) value('$uid','$secboard','$secyop','$secper','$seccgpa','$ssecboard','$ssecyop','$ssecper','$sseccgpa','$grauni','$grayop','$graper','$gracgpa','$pguni','$pgyop','$pgper','$pgcgpa','$extracurr','$otherach','$resume')");

//  prx($_SESSION['USER_ID']);
$sql="SELECT * FROM `tbl_education` WHERE User_Id = " . $_SESSION['USER_ID'] ;
$res=mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($res);


?>
<!DOCTYPE html>
<html lang="zxx">
<head>
   
    <title>Campus Recruitment Management System-Add Education Detail</title>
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
<?php include_once('cnd-sidebar.php');?>
<!--Sidebar End-->
<?php include_once('cnd-header.php');?>
    <div class="page has-sidebar-left">
    <header class="blue accent-3 relative">
        <div class="container-fluid text-white">
            <div class="row p-t-b-10 ">
                <div class="col">
                    <h4>
                        <i class="icon-package"></i>
                        Add Education Detail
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
                            <p>Education Detail</p>
                        </div>
                        <div class="card-body b-b">


<!--<table class="table table-bordered table-hover data-tables">
<tr>
  <th>#</th>
   <th>Board / University</th>
    <th>Year</th>
     <th>Percentage</th>
       <th>CGPA</th>

</tr>


<th>10th(Secondary)</th>
  <td></td>
  <td></td>
   <td></td>
   <td></td>
</tr>

<tr>
  <th>12th(Senior Secondary)</th>
  <td></td>
   <td></td>
   <td></td>
    <td></td>
</tr>
<tr>
  <th>Graduation</th>
  <td></td>
  <td></td>
  <td></td>
  <td></td>
</tr>

<tr>
  <th>Post Graduation</th>
  <td></td>
  <td></td>
  <td></td>
  <td></td>
</tr>



</table>-->


                            <form action="add_education_detail_submit.php"  method="post"  enctype="multipart/form-data">
                                <input type="hidden" name="user_id" value="<?php echo $_SESSION['USER_ID'] ?>">
                                <table class="table table-bordered table-hover data-tables">
  
<tr>
  <th>#</th>
   <th>Board / University</th>
    <th>Year</th>
     <th>Percentage</th>
       <th>CGPA</th>

</tr>
<tr>
<th>10th(Secondary)</th>
<td>   <input class="form-control white_bg" id="10thboard" value="<?php echo $row['Secondary_Board'] ?>" name="10thboard" placeholder="Board / University"  type="text" required='true'></td>
<td>   <input class="form-control white_bg" id="10thpyeaer"  value="<?php echo $row['Secondary_Board_yop'] ?>" name="10thpyear" placeholder="Year"  type="text" required='true'></td>
<td>   <input class="form-control white_bg" id="10thpercentage" value="<?php echo $row['Secondary_Board_per'] ?>" name="10thpercentage" placeholder="Percentage"  type="text" required='true'></td>
<td>   <input class="form-control white_bg" id="10thcgpa" value="<?php echo $row['Secondary_Board_cgpa'] ?>" name="10thcgpa" placeholder="CGPA"  type="text" required='true'></td>
</tr>
<tr>
<th>12th(Senior Secondary)</th>
<td>   <input class="form-control white_bg" id="12thboard" value="<?php echo $row['HSecondary_Board'] ?>" name="12thboard" placeholder="Board / University"  type="text" required='true'></td>
<td>   <input class="form-control white_bg" id="12thboard" value="<?php echo $row['Hsecondary_Board_yop'] ?>" name="12thpyear" placeholder="Year"  type="text" required='true'></td>
<td>   <input class="form-control white_bg" id="12thpercentage" value="<?php echo $row['Hsecondary_Board_per'] ?>" name="12thpercentage" placeholder="Percentage"  type="text" required='true'></td>
<td>   <input class="form-control white_bg" id="12thcgpa" value="<?php echo $row['Hsecondary_Board_cgpa'] ?>" name="12thcgpa" placeholder="CGPA"  type="text" required='true'></td>
</tr>
<tr>
<th>Graduation</th>
<td>   <input class="form-control white_bg" id="graduation" value="<?php echo $row['Ug_Uni'] ?>" name="graduation" placeholder="Board / University"  type="text"></td>
<td>   <input class="form-control white_bg" id="graduationpyeaer" value="<?php echo $row['Ug_yop'] ?>" name="graduationpyeaer" placeholder="Year"  type="text"></td>
<td>   <input class="form-control white_bg" id="graduationpercentage" value="<?php echo $row['Ug_per'] ?>" name="graduationpercentage" placeholder="Percentage"  type="text"></td>
<td>   <input class="form-control white_bg" id="graduationcgpa" value="<?php echo $row['Ug_cgpa'] ?>" name="graduationcgpa" placeholder="CGPA"  type="text" ></td>

</tr>
<tr>
<th>Post Graduation</th>
<td>   <input class="form-control white_bg" id="postgraduation" value="<?php echo $row['Pg_uni'] ?>" name="postgraduation" placeholder="Board / University"  type="text" ></td>
<td>   <input class="form-control white_bg" id="pgpyeaer" value="<?php echo $row['Pg_yop'] ?>" name="pgpyear" placeholder="Year"  type="text"></td>
<td>   <input class="form-control white_bg" id="pgpercentage" value="<?php echo $row['Pg_per'] ?>" name="pgpercentage" placeholder="Percentage"  type="text" ></td>
<td>   <input class="form-control white_bg" id="pgcgpa" value="<?php echo $row['Pg_cgpa'] ?>" name="pgcgpa" placeholder="CGPA"  type="text" ></td>
</tr>

</table>
<table class="table table-bordered table-hover data-tables">
    <tr>
<th>Extra Curriculars</th>
<td>   <input class="form-control white_bg" id="extracurr" value="<?php echo $row['Extra_Curriculars'] ?>" name="extracurr" placeholder="Extra Curriculars"  type="text" ></td>
</tr>
<tr>
<th>Other Achivement/Certificate/Qualification</th>
<td>   <input class="form-control white_bg" id="otherach"  value="<?php echo $row['Other_Achievements'] ?>"name="otherach" placeholder="Other Achivement/Certificate/Qualification"  type="text" ></td>
</tr>
<tr>
    <th>Upload Resume :</th>
    <td>
    <input type='file' name="image" placeholder="resume" rows="12" cols="14" class="form-control wd-450" required="true"></td>
  </tr>
</table>

                               <hr />
                                <button type="submit" class="btn btn-primary" name="submit">Submit</button>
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