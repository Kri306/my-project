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
      $update_status_sql="update product set status='$status' where id='$id'";
      mysqli_query($con,$update_status_sql);
   }
   
   if($type=='delete'){
      $id=get_safe_value($con,$_GET['id']);
      $delete_sql="delete from product where id='$id'";
      mysqli_query($con,$delete_sql);
   }
}

$sql="SELECT tbl_vacancy.*, user.name
FROM tbl_vacancy
INNER JOIN user ON tbl_vacancy.c_id = user.id";
$res=mysqli_query($con,$sql);
?>
<div class="content pb-0">
   <div class="orders">
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body">
            <h3 class="">Total Vacancy </h3>
               <!-- <button type="button" cla?ss="btn btn-primary" style="margin-top: 5px;"><a href="manage_product.php" style="color: white;">Add Product</a></button> -->
            </div>
            <div class="card-body--">
               <div class="table-stats order-table ov-h">
                 <table class="table ">
                   <thead>
                     <tr>
                        <th class="serial">#</th>
                        <th>Company Name</th>
                  <th>Job Title</th>
                    <th>Job Posting Date</th>       
                   <th>opening date</th>
                   <th>clossing date</th>
                   <th>Action</th>
                     </tr>
                   </thead>
                   <tbody>
                     <?php 
                     $i=1;
                     while($row=mysqli_fetch_assoc($res)){?>
                     <tr>
                        <td class="serial"><?php echo $i?></td>
                        <td><?php echo $row['name']?></td>
                  <td><?php echo $row['j_title']?></td>
                  <td><?php echo $row['post_date']?></td>
                  <td><?php echo $row['j_op_date']?></td>
                  <td><?php echo $row['j_clo_date']?></td>
                        <td>
                        <?php
                                               echo "<span class='badge badge-edit'><a href='View-Vacancy-Details.php?id=".$row['v_id']."'>View</a></span>&nbsp;";
                        
                        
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