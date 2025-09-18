<?php
  require('top.php');
$categories='';
$msg='';
if(isset($_GET['id']) && $_GET['id']!=''){
   $id=get_safe_value($con,$_GET['id']);
   $res=mysqli_query($con,"SELECT * FROM `user` where id='$id'");
   $check=mysqli_num_rows($res);
   if($check>0){
      $row=mysqli_fetch_assoc($res);
      // $categories=$row['categories'];
   }else{
      header('location:categories.php');
      die();
   }
}

if(isset($_POST['submit'])){
   $categories=get_safe_value($con,$_POST['categories']);
   $res=mysqli_query($con,"select * from categories where categories='$categories'");
   $check=mysqli_num_rows($res);
   if($check>0){
      if(isset($_GET['id']) && $_GET['id']!=''){
         $getData=mysqli_fetch_assoc($res);
         if($id==$getData['id']){
         
         }else{
            $msg="Categories already exist";
         }
      }else{
         $msg="Categories already exist";
      }
   }
   
   if($msg==''){
      if(isset($_GET['id']) && $_GET['id']!=''){
         mysqli_query($con,"update categories set categories='$categories' where id='$id'");
      }else{
         mysqli_query($con,"insert into categories(categories,status) values('$categories','1')");
      }
      header('location:categories.php');
      die();
   }
}


?>

<div class="content pb-0">
            <div class="animated fadeIn">
               <div class="row">
                  <div class="col-lg-12">
                     <div class="card">
                        <div class="card-header"><strong>view Company Details</strong><br>
                            <button type="button" class="btn btn-success" style="margin-top: 5px;"><a href="total-regcompany.php" style="color: white;">Back</a></button>
                        </div>
                        <form method="post">
                        <table class="table table-bordered table-hover data-tables">
                                    <tr>
                                      
  <th>Company Name</th>
  <td><?php echo $row['name']?></td>
  </tr>
  <tr>
  <th>Contact Person</th>
  <td><?php echo $row['c_contact']?></td>
  </tr>
   <tr>
  <th>Company URL</th>
  <td><?php echo $row['c_url']?></td>  
  </tr>
  <tr>
  <th>Company Address</th>
  <td><?php echo $row['c_location']?></td>
  </tr>
 
  <tr>
  <th>Mobile Number</th>
  <td><?php echo $row['contact']?></td>
  </tr>
  <tr>
  <th>Email address</th>
  <td><?php echo $row['email']?></td>
  </tr>
  <tr>
  <th>Company Logo</th>
  <td><?php echo $row['image']?></td>
  <!-- <img src="../company/images/<?php echo $row['CompanyLogo'];?>" width="200" height="150" value="<?php  echo $row['CompanyLogo'];?>"> -->
  </tr>
  <tr>
  <th>Company Registration Date</th>
  <td><?php echo $row['regdate']?></td>
  </tr>

</table>
                     </form>
                      <div style="color: red; text-align: center; margin-top: 10px; "> <?php echo $msg ?></div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="clearfix"></div>
<?php
require ('footer.php');
?>         