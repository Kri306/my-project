<?php

require ('top.php');
if (isset($_GET['type']) && $_GET['type']!='') {
   $type=get_safe_value($con,$_GET['type']);

  
   if($type=='delete'){
      
      $id=get_safe_value($con,$_GET['id']);
      
      $delete_sql="delete from user where id='$id'";
      // prx($delete_sql);
      mysqli_query($con,$delete_sql);
      
      // redirect_back();
   }
}
$sql="SELECT * FROM `user` WHERE type=2 ";
$res=mysqli_query($con,$sql);
?>
<div class="content pb-0">
            <div class="orders">
               <div class="row">
                  <div class="col-xl-12">
                     <div class="card">
                        <div class="card-body">
                           <h3 class="">Total Register Company </h3>
                           <!-- <button type="button" class="btn btn-primary" style="margin-top: 5px;"><a href="manage_categories.php" style="color: white;">Add Categories</a></button> -->
                        </div>
                        <div class="card-body--">
                           <div class="table-stats order-table ov-h">
                              <table class="table ">
                                 <thead>
                                    <tr>
                                    <th>S.NO</th>
            
            <th>Company Name</th>
              <th>Company Mobile Number</th>
              <th>Company Email</th>  
              <th>Company Registered Date</th>       
              <th>Action</th>
              <th>Action</th>
                                       
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                    $i=1;
                                       while ($row=mysqli_fetch_assoc($res)) {
                                          

                                    ?>
                                     <tr>
                <td><?php echo $i ?></td>
            <td><?php echo $row['name']?></td>
            <td><?php echo $row['contact']?></td>
            <td><?php echo $row['email']?></td>
            <td><?php echo $row['regdate']?></td>
            <td><?php echo "<span class='badge badge-edit'><a href='view-company-details.php?id=".$row['id']."'>View</a></span>&nbsp;";; ?></td>
            <td>
								<?php
								
								echo "<span class='badge badge-delete'><a href='?type=delete&id=".$row['id']."'>Delete</a></span>";
							
			
								?>
							   </td>       
         </tr>
                                    <?php
                                    $i++;
                                 }
                                    ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
		  </div>
         <div class="clearfix"></div>
<?php

require ('footer.php');

?>
