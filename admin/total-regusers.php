<?php
require('top.php');

if(isset($_GET['type']) && $_GET['type']!=''){
	$type=get_safe_value($con,$_GET['type']);
	if($type=='status'){
		$operation=get_safe_value($con,$_GET['operation']);
		$id=get_safe_value($con,$_GET['id']);
		if($operation=='active'){
			$status='1';
		}else{
			$status='0';
		}
		$update_status_sql="update sub_categories set status='$status' where id='$id'";
		mysqli_query($con,$update_status_sql);
	}
	
	if($type=='delete'){
		$id=get_safe_value($con,$_GET['id']);
		$delete_sql="delete from user where id='$id'";
		mysqli_query($con,$delete_sql);
	}
}

$sql="SELECT * FROM `user` WHERE type=3 ";
$res=mysqli_query($con,$sql);
?>
<div class="content pb-0">
	<div class="orders">
	   <div class="row">
		  <div class="col-xl-12">
			 <div class="card">
				<div class="card-body">
				   <h3 class="">Total Register User</h3>
				   <!-- <h4 class="box-link"><a href="manage_sub_categories.php">Add Sub Categories</a> </h4> -->
				   <!-- <button type="button" class="btn btn-primary" style="margin-top: 5px;"><a href="manage_sub_categories.php" style="color: white;">Add Sub Categories</a></button> -->
				</div>
				<div class="card-body--">
				   <div class="table-stats order-table ov-h">
					  <table class="table ">
						 <thead>
							
							<tr>
							<th>S.NO</th>
            
			<th>Full Name</th>
			  <th>Mobile Number</th>
			  <th>Company Email</th>       
			  <th>User Registered Date</th>       
			 <th>Action</th>
			 <th>Action</th>
							</tr>
						 </thead>
						 <tbody>
							<?php 
							$i=1;
							while($row=mysqli_fetch_assoc($res)){?>
							<tr>
							   <td class="serial"><?php echo $i++?></td>
							   <td><?php echo $row['name']?></td>
            <td><?php echo $row['contact']?></td>
            <td><?php echo $row['email']?></td>
			<td><?php echo $row['regdate']?></td>
							   <td>
								<?php
								
								echo "<span class='badge badge-edit'><a href='view-user-details.php?id=".$row['id']."'>view</a></span>&nbsp;";
								
								
								?>
							   </td>
							   <td>
								<?php
								
								echo "<span class='badge badge-delete'><a href='?type=delete&id=".$row['id']."'>Delete</a></span>";
							
			
								?>
							   </td>
							</tr>
							<?php } ?>
						 </tbody>
					  </table>
				   </div>
				</div>
			 </div>
		  </div>
	   </div>
	</div>
</div>
<?php
require('footer.php');
?>