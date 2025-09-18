<?php
require('top.php');

$heading1='';
$heading2='';
$btn_txt='';
$btn_link='';
$image='';
$msg='';
$order_no=0;
$image_required='required';
if(isset($_GET['id']) && $_GET['id']!=''){
	$id=get_safe_value($con,$_GET['id']);
	$image_required='';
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
    apply.app_id,
    apply.status
    FROM 
    tbl_apply AS apply
    JOIN 
    user ON apply.cn_id = user.id
    JOIN 
    tbl_vacancy ON apply.v_id = tbl_vacancy.v_id
    
    WHERE 
    apply.app_id = " . $id;
    //  prx($sql);
    $res=mysqli_query($con,$sql);
$check=mysqli_num_rows($res);
    $row=mysqli_fetch_assoc($res);
}

if(isset($_POST['submit'])){
	$heading1=get_safe_value($con,$_POST['heading1']);
	$heading2=get_safe_value($con,$_POST['heading2']);
	$btn_txt=get_safe_value($con,$_POST['btn_txt']);
	$btn_link=get_safe_value($con,$_POST['btn_link']);
	$order_no=get_safe_value($con,$_POST['order_no']);
	
	if(isset($_GET['id']) && $_GET['id']==0){
		if($_FILES['image']['type']!='image/png' && $_FILES['image']['type']!='image/jpg' && $_FILES['image']['type']!='image/jpeg'){
			$msg="Please select only png,jpg and jpeg image formate";
		}
	}else{
		if($_FILES['image']['type']!=''){
				if($_FILES['image']['type']!='image/png' && $_FILES['image']['type']!='image/jpg' && $_FILES['image']['type']!='image/jpeg'){
				$msg="Please select only png,jpg and jpeg image formate";
			}
		}
	}
	
	$msg="";
	
	if($msg==''){
		if(isset($_GET['id']) && $_GET['id']!=''){
			if($_FILES['image']['name']!=''){
				$image=rand(111111111,999999999).'_'.$_FILES['image']['name'];
				move_uploaded_file($_FILES['image']['tmp_name'],BANNER_SERVER_PATH.$image);
				mysqli_query($con,"update banner set heading1='$heading1',heading2='$heading2',btn_txt='$btn_txt',btn_link='$btn_link',image='$image',order_no='$order_no' where id='$id'");
			}else{
				mysqli_query($con,"update banner set heading1='$heading1',heading2='$heading2',btn_txt='$btn_txt',btn_link='$btn_link',order_no='$order_no'  where id='$id'");
			}
		}else{
			$image=rand(111111111,999999999).'_'.$_FILES['image']['name'];
			move_uploaded_file($_FILES['image']['tmp_name'],BANNER_SERVER_PATH.$image);
			mysqli_query($con,"insert into banner(heading1,heading2,btn_txt,btn_link,image,status,order_no) values('$heading1','$heading2','$btn_txt','$btn_link','$image','1','$order_no')");
		}
		header('location:banner.php');
		die();
	}
}
?>
<div class="content pb-0">
            <div class="animated fadeIn">
               <div class="row">
                  <div class="col-lg-12">
                     <div class="card">
                        <div class="card-header"><strong>Total View Apply Application</strong><br>
                            <button type="button" class="btn btn-success" style="margin-top: 5px;"><a href="total-apply-applications.php" style="color: white;">Back</a></button>
                        </div>
                        <form method="post">
                        <table class="table table-bordered table-hover data-tables">
                     
                        <form method="post" enctype="multipart/form-data">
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
  <td> <a href ="images/" width="200" height="150" value="" target="_blank">Download</a></td>

    <th>Status</th>
    <td><?php if($row['status']==1){ ?>  ShortList   <?php }elseif($row['status']==2){?> Rejected  <?php }else{?> Pendding  <?php }?></td>
  </tr>
</table>
						</form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         
<?php
require('footer.php');
?>