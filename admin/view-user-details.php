<?php
require('top.php');
$categories='';
$msg='';
$sub_categories='';
if(isset($_GET['id']) && $_GET['id']!=''){
	$id=get_safe_value($con,$_GET['id']);
	$res=mysqli_query($con,"SELECT * FROM `user` where id='$id'");
	$check=mysqli_num_rows($res);
	if($check>0){
		$row=mysqli_fetch_assoc($res);
		// $sub_categories=$row['sub_categories'];
		// $categories=$row['categories_id'];
	}else{
		header('location:sub_categories.php');
		die();
	}
}

if(isset($_POST['submit'])){
	$categories=get_safe_value($con,$_POST['categories_id']);
	$sub_categories=get_safe_value($con,$_POST['sub_categories']);
	$res=mysqli_query($con,"select * from sub_categories where categories_id='$categories' and sub_categories='$sub_categories'");
	$check=mysqli_num_rows($res);
	if($check>0){
		if(isset($_GET['id']) && $_GET['id']!=''){
			$getData=mysqli_fetch_assoc($res);
			if($id==$getData['id']){
			
			}else{
				$msg="Sub Categories already exist";
			}
		}else{
			$msg="Sub Categories already exist";
		}
	}
	
	if($msg==''){
		if(isset($_GET['id']) && $_GET['id']!=''){
			mysqli_query($con,"update sub_categories set categories_id='$categories',sub_categories='$sub_categories' where id='$id'");
		}else{
			
			mysqli_query($con,"insert into sub_categories(categories_id,sub_categories,status) values('$categories','$sub_categories','1')");
		}
		header('location:sub_categories.php');
		die();
	}
}
?>
<div class="content pb-0">
<div class="animated fadeIn">
               <div class="row">
                  <div class="col-lg-12">
                     <div class="card">
                        <div class="card-header"><strong>view User Details</strong><br>
                            <button type="button" class="btn btn-success" style="margin-top: 5px;"><a href="total-regusers.php" style="color: white;">Back</a></button>
                        </div>
                        <form method="post">
                        <table class="table table-bordered table-hover data-tables">
                                    <tr>
                                        
                                  
  <th>Full Name</th>
  <td><?php echo $row['name']?></td>
  </tr>
  <tr>
  <th>Email</th>
  <td><?php echo $row['email']?></td>
  </tr>
   <tr>
  <th>MobileNumber</th>
  <td><?php echo $row['contact']?></td>
  </tr>
  <tr>
  <th>Student ID</th>
  <td><?php echo $row['id']?></td>
  </tr>
    <tr>
  <th>Address</th>
  <td><?php echo $row['address']?></td>
  </tr>
  <tr>
  <th>Age</th>
  <td><?php echo $row['age']?></td>
  </tr>
  <tr>
  <th>DOB</th>
  <td><?php echo $row['dob']?></td>
  </tr>
  <tr>
  <th>User Registration Date</th>
  <td><?php echo $row['regdate']?></td>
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