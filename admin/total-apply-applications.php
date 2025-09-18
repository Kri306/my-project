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
		$update_status_sql="update banner set status='$status' where id='$id'";
		mysqli_query($con,$update_status_sql);
	}
	
	if($type=='delete'){
		$id=get_safe_value($con,$_GET['id']);
		$delete_sql="delete from banner where id='$id'";
		mysqli_query($con,$delete_sql);
	}
}

$sql="SELECT user.name AS candidate_name, tbl_vacancy.j_title, tbl_vacancy.post_date, apply.app_id,apply.status,apply.msg
FROM tbl_apply AS apply
JOIN user ON apply.cn_id = user.id
JOIN tbl_vacancy ON apply.v_id = tbl_vacancy.v_id";
$res=mysqli_query($con,$sql);
?>
<div class="content pb-0">
	<div class="orders">
	   <div class="row">
		  <div class="col-xl-12">
			 <div class="card">
				<div class="card-body">
				<h3 class="">Total Apply Application </h3>
				   <!-- <button type="button" class="btn btn-primary" style="margin-top: 5px;"><a href="manage_banner.php" style="color: white;">Add Banner</a></button> -->
				</div>
				<div class="card-body--">
				   <div class="table-stats order-table ov-h">
					  <table class="table ">
						 <thead>
							<tr>
							   <th class="serial">#</th>
							   <th>Job Title</th>
                    <th>Job Posting Date</th>
                    <th>Job Applied By</th> 
                    <th>Status</th>
                    <th>Message</th>      
                   <th>Action</th>
							</tr>
						 </thead>
						 <tbody>
							<?php 
							$i=1;
							while($row=mysqli_fetch_assoc($res)){?>
							<tr>
							   <td class="serial"><?php echo $i?></td>
							   </td>
							   <td><?php echo $row['j_title']?></td>
            
                  <td><?php echo $row['post_date']?></td>
                  <td><?php echo $row['candidate_name']?></td>
                   <td><?php if($row['status']==1){ ?>  ShortList   <?php }elseif($row['status']==2){?> Rejected  <?php }else{?> Pendding  <?php }?></td>
                  <td><?php echo $row['msg']?></td>
							   <td>
								<?php
								
								echo "<span class='badge badge-edit'><a href='applied-apllications.php?id=".$row['app_id']."'>View</a></span>&nbsp;";
								
								
								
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