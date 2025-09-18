<?php

require('connection.inc.php');
require('function.inc.php');

if(isset($_GET['id']) && $_GET['id']!=''){
    $id=get_safe_value($con,$_GET['id']);
    
    }
    $sql="SELECT 

    user.name AS name,
    user.email AS email,
    user.contact AS contact,
    user.id AS id,
    user.address,
    user.age,
    user.dob,
    tbl_vacancy.j_title,
    tbl_vacancy.j_esalary,
    tbl_vacancy.j_details,
    tbl_vacancy.j_location,
    tbl_vacancy.j_openings,
    tbl_vacancy.j_clo_date,
    tbl_vacancy.post_date,
    apply.app_date,
    apply.status,
    apply.msg,
    edu.Resume
    FROM 
    tbl_apply AS apply
    JOIN 
    user ON apply.cn_id = user.id
    JOIN
    tbl_education AS edu ON edu.User_Id = user.id
    JOIN 
    tbl_vacancy ON apply.v_id = tbl_vacancy.v_id
    
    WHERE 
    apply.app_id = " . $id;
    //  prx($sql);
    $res=mysqli_query($con,$sql);
$check=mysqli_num_rows($res);
    $row=mysqli_fetch_assoc($res);
    //  prx($row);
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
   
    <title>Campus Recruitment Management System-Apply Vacancy</title>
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
                        Applications Info.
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
                            <p>Applications Info.</p>
                        </div>
                        <div class="card-body b-b">
                           
 
<table class="table table-bordered table-hover data-tables">
    <tr>
  <th>Job Title</th>
  <td><?php echo $row['j_title'] ?></td>
  
  <th>Company Name</th>
  <td><?php echo $row['name']?></td>
  </tr>
  <tr>
  <th>Monthly In-hand Salary</th>
  <td colspan="3"><?php echo $row['j_esalary']?></td>
  </tr>
   <tr>
  <th>Job Descriptions</th>
  <td colspan="3"><?php echo $row['j_details']?></td>
  </tr>
  <tr>
  <th>Job Location</th>
<td><?php echo $row['j_location']?></td>

  <th>No of Opening</th>
  <td><?php echo $row['j_openings']?></td>
  </tr>
  <tr>
  <th>Apply Date</th>
  <td><?php echo $row['app_date']?></td>
  <th>Last Date</th>
  <td><?php echo $row['j_clo_date']?></td>
  </tr>
    </table>
  <div class="card-body b-b">
  <p>Information of Candidate</p>
                        </div>
                        <table class="table table-bordered table-hover data-tables">
  <tr>
  <th>Full Name</th>
  <td><?php echo $row['name']?></td>
  <th>Email</th>
  <td><?php echo $row['email']?></td>
  </tr>
  <tr>
  <th>Mobile Number</th>
  <td><?php echo $row['contact']?></td>
  <th>Student ID </th>
  <td><?php echo $row['id']?></td>
  </tr>
  <tr>
 
  <th>Address </th>
  <td colspan="3"><?php echo $row['address']?></td>
</tr>
<tr>
  <th>Age </th>
  <td><?php echo $row['age']?></td>

  <th>DOB </th>
  <td><?php echo $row['dob']?></td>
</tr>
<tr>
   
  <th>Education Detail </th>
  <td colspan="3"><a href="View-Education-Detail.php?eduid=" target="_blank">My Education Details</a></td>
</tr>
<tr>
  <th>Resume </th>
  <td> <a href ="../uplode/<?php echo $row['Resume'];?>" width="200" height="150" value="" target="_blank">Download</a></td>
  <th>Status</th>
  <td><?php if($row['status']==1){ ?>  ShortList   <?php }elseif($row['status']==2){?> Rejected  <?php }else{?> Pendding  <?php }?></td>
</tr>
<th>message</th>
<td><?php echo $row['msg'] ?></td>
</table>

<table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
  <tr align="center">
   <!-- <th colspan="4" >Message History</th> 
  </tr>
  <tr>
    <th>#</th>
<th>Message</th>
<th>Status</th>
<th>Time</th>
</tr>
\<tr>
  <td></td>
 <td></td> 
  <td></td> 
   <td></td> 
</tr>
 -->

<!-- <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
     <div class="modal-content">
      <div class="modal-header">
<h5 class="modal-title" id="exampleModalLabel">Take Action</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span>
 </button>
</div>
<div class="modal-body">
<table class="table table-bordered table-hover data-tables">

 <form method="post" name="submit"> -->
                              
<!-- <tr>
<th>Message :</th>
<td>
<textarea name="message" placeholder="Message" rows="12" cols="14" class="form-control wd-450" required="true"></textarea></td>
  </tr>                           

  <tr>
    <th>Status :</th>
    <td>

   <select name="status" class="form-control wd-450" required="true" >
     <option value="Rejected" selected="true">Rejected</option>
     <option value="Sorted">Sort Listed</option>
   </select></td>
  </tr>
</table>
</div>
 <div class="modal-footer">
 <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
<button type="submit" name="submit" class="btn btn-primary">Update</button>
   -->
  </form>

</div>



                                 
                            
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                            
                                </div>
                                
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
