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
                        Update Education Detail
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

                            <form method="post">
                               <p style="font-size:16px; color:red" align="center"> 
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
<td>   <input class="form-control white_bg" id="10thboard" name="10thboard" value=""  type="text" required='true'></td>
<td>   <input class="form-control white_bg" id="10thpyeaer" name="10thpyear" value=""  type="text" required='true'></td>
<td>   <input class="form-control white_bg" id="10thpercentage" name="10thpercentage" value=""  type="text" required='true'></td>
<td>   <input class="form-control white_bg" id="10thcgpa" name="10thcgpa" value=""  type="text" required='true'></td>
</tr>
<tr>
<th>12th(Senior Secondary)</th>
<td>   <input class="form-control white_bg" id="12thboard" name="12thboard" value=""  type="text" required='true'></td>
<td>   <input class="form-control white_bg" id="12thboard" name="12thpyear" value=""  type="text" required='true'></td>
<td>   <input class="form-control white_bg" id="12thpercentage" name="12thpercentage" value=""  type="text" required='true'></td>
<td>   <input class="form-control white_bg" id="12thcgpa" name="12thcgpa" value=""  type="text" required='true'></td>
</tr>
<tr>
<th>Graduation</th>
<td>   <input class="form-control white_bg" id="graduation" name="graduation" value=""  type="text" required='true'></td>
<td>   <input class="form-control white_bg" id="graduationpyeaer" name="graduationpyeaer" value=""  type="text" required='true'></td>
<td>   <input class="form-control white_bg" id="graduationpercentage" name="graduationpercentage" value=""  type="text" required='true'></td>
<td>   <input class="form-control white_bg" id="graduationcgpa" name="graduationcgpa" value=""  type="text" required='true'></td>

</tr>
<tr>
<th>Post Graduation</th>
<td>   <input class="form-control white_bg" id="postgraduation" name="postgraduation" value=""  type="text" ></td>
<td>   <input class="form-control white_bg" id="pgpyeaer" name="pgpyear" value=""  type="text"></td>
<td>   <input class="form-control white_bg" id="pgpercentage" name="pgpercentage" value=""  type="text" ></td>
<td>   <input class="form-control white_bg" id="pgcgpa" name="pgcgpa" value=""  type="text" ></td>
</tr>

</table>
<table class="table table-bordered table-hover data-tables">
    <tr>
<th>Extra Curriculars</th>
<td>   <input class="form-control white_bg" id="extracurr" name="extracurr" value=""  type="text" ></td>
</tr>
<tr>
<th>Other Achivement/Certificate/Qualification</th>
<td>   <input class="form-control white_bg" id="otherach" name="otherach" value=""  type="text" ></td>
</tr>
<tr>
    <th>Upload Resume :</th>
    <td>
    <input type='file' name="image" placeholder="resume" rows="12" cols="14" class="form-control wd-450" required="true"></td>
  </tr>

</table>

                         <hr />
 <button type="submit" class="btn btn-primary" name="submit">Update</button>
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
