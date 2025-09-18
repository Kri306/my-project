<?php
require('top.php');
$categories_id='';
$sub_categories_id='';
$name='';
$mrp='';
$price='';
$qty='';
$image='';
$short_desc ='';
$description   ='';
$meta_title ='';
$meta_desc ='';
$meta_keyword='';
$best_seller='';
$multipleImageArr=[];
$msg='';
$image_required='required';

if(isset($_GET['pi']) && $_GET['pi']>0){
   $pi=get_safe_value($con,$_GET['pi']);
   $delete_sql="delete from product_images where id='$pi'";
   mysqli_query($con,$delete_sql);
}


if(isset($_GET['id']) && $_GET['id']!=''){
   $image_required='';
   $id=get_safe_value($con,$_GET['id']);
    $sql="SELECT tbl_vacancy.*, user.name
    FROM tbl_vacancy
    INNER JOIN user ON tbl_vacancy.c_id = user.id
    WHERE tbl_vacancy.v_id = '$id'";
    $res=mysqli_query($con,$sql);
    $check=mysqli_num_rows($res);
		$row=mysqli_fetch_assoc($res);
}
if(isset($_POST['submit'])){
   $categories_id=get_safe_value($con,$_POST['categories_id']);
   $sub_categories_id=get_safe_value($con,$_POST['sub_categories_id']);
   $name=get_safe_value($con,$_POST['name']);
   $mrp=get_safe_value($con,$_POST['mrp']);
   $price=get_safe_value($con,$_POST['price']);
   $qty=get_safe_value($con,$_POST['qty']);
   $short_desc=get_safe_value($con,$_POST['short_desc']);
   $description=get_safe_value($con,$_POST['description']);
   $meta_title=get_safe_value($con,$_POST['meta_title']);
   $meta_desc=get_safe_value($con,$_POST['meta_desc']);
   $meta_keyword=get_safe_value($con,$_POST['meta_keyword']);
   $best_seller=get_safe_value($con,$_POST['best_seller']);
   
   $res=mysqli_query($con,"select * from product where name='$name'");
   $check=mysqli_num_rows($res);
   if($check>0){
      if(isset($_GET['id']) && $_GET['id']!=''){
         $getData=mysqli_fetch_assoc($res);
         if($id==$getData['id']){
         
         }else{
            $msg="Product already exist";
         }
      }else{
         $msg="Product already exist";
      }
   }
   
   
   if($_GET['id']==0){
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
   if(isset($_FILES['product_images'])){
      foreach($_FILES['product_images']['type'] as $key=>$val){
         if($_FILES['product_images']['type'][$key]!=''){
            if($_FILES['product_images']['type'][$key]!='image/png' && $_FILES['product_images']['type'][$key]!='image/jpg' && $_FILES['product_images']['type'][$key]!='image/jpeg'){
               $msg="Please select only png,jpg and jpeg image formate in multipel product images";
            }
         }
      }
   }
   if($msg==''){
      if(isset($_GET['id']) && $_GET['id']!=''){
         if($_FILES['image']['name']!=''){
            $image=rand(111111111,999999999).'_'.$_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'],PRODUCT_IMAGE_SERVER_PATH.$image);
            $update_sql="update product set categories_id='$categories_id',name='$name',mrp='$mrp',price='$price',qty='$qty',short_desc='$short_desc',description='$description',meta_title='$meta_title',meta_desc='$meta_desc',meta_keyword='$meta_keyword',best_seller='$best_seller',image='$image',sub_categories_id='$sub_categories_id' where id='$id'";
         }else{
            $update_sql="update product set categories_id='$categories_id',name='$name',mrp='$mrp',price='$price',qty='$qty',short_desc='$short_desc',description='$description',meta_title='$meta_title',meta_desc='$meta_desc',meta_keyword='$meta_keyword',best_seller='$best_seller',sub_categories_id='$sub_categories_id' where id='$id'";
         }
         mysqli_query($con,$update_sql);
      }else{
         $image=rand(111111111,999999999).'_'.$_FILES['image']['name'];
         move_uploaded_file($_FILES['image']['tmp_name'],PRODUCT_IMAGE_SERVER_PATH.$image);
         mysqli_query($con,"insert into product(categories_id,name,mrp,price,qty,short_desc,description,meta_title,meta_desc,meta_keyword,status,image,best_seller,sub_categories_id) values('$categories_id','$name','$mrp','$price','$qty','$short_desc','$description','$meta_title','$meta_desc','$meta_keyword',1,'$image','$best_seller','$sub_categories_id')");
         $id=mysqli_insert_id($con);
      }

     /*Product Multiple Images Start*/
      if(isset($_GET['id']) && $_GET['id']!=''){
         foreach($_FILES['product_images']['name'] as $key=>$val){
            if($_FILES['product_images']['name'][$key]!=''){
               if(isset($_POST['product_images_id'][$key])){
                  $image=rand(111111111,999999999).'_'.$_FILES['product_images']['name'][$key];
                  move_uploaded_file($_FILES['product_images']['tmp_name'][$key],PRODUCT_MULTIPLE_IMAGE_SERVER_PATH.$image);
                  mysqli_query($con,"update product_images set product_images='$image' where id='".$_POST['product_images_id'][$key]."'");
               }else{
                  $image=rand(111111111,999999999).'_'.$_FILES['product_images']['name'][$key];
                  move_uploaded_file($_FILES['product_images']['tmp_name'][$key],PRODUCT_MULTIPLE_IMAGE_SERVER_PATH.$image);
                  mysqli_query($con,"insert into product_images(product_id,product_images) values('$id','$image')");
               }
               
            }
         }
      }else{
         if(isset($_FILES['product_images']['name'])){
            foreach($_FILES['product_images']['name'] as $key=>$val){
               if($_FILES['product_images']['name'][$key]!=''){
                  $image=rand(111111111,999999999).'_'.$_FILES['product_images']['name'][$key];
                  move_uploaded_file($_FILES['product_images']['tmp_name'][$key],PRODUCT_MULTIPLE_IMAGE_SERVER_PATH.$image);
                  mysqli_query($con,"insert into product_images(product_id,product_images) values('$id','$image')");
               }
            }
         }
      }
      /*Product Multiple Images End*/
      
      redirect('product.php');
       
   }
}
?>
<div class="content pb-0">
            <div class="animated fadeIn">
               <div class="row">
                  <div class="col-lg-12">
                     <div class="card">
                        <div class="card-header"><strong>view Vacancy Details</strong><br>
                            <button type="button" class="btn btn-success" style="margin-top: 5px;"><a href="total-Vacancy.php" style="color: white;">Back</a></button>
                        </div>
                        <form method="post">
                        <table class="table table-bordered table-hover data-tables">
                     
                       
                           <tr>
    <tr>
  <th width="200">Job Title</th>
  <td><?php echo $row['j_title']?></td>
  <th>Company Name</th>
  <td><?php echo $row['name']?></td>
  </tr>
   <tr>
  <th>Job Descriptions</th>
  <td colspan="3"><?php echo $row['j_details']?></td>
  </tr>

  <tr>
  <th>Monthly In-hand Salary</th>
  <td><?php echo $row['j_esalary']?></td>
  <th>Job Location</th>
  <td><?php echo $row['j_location']?></td>
  </tr>
  <tr>
  <th>No of Opening</th>
  <td colspan="3"><?php echo $row['j_openings']?></td>
</tr>
  <th>Apply Date</th>
  <td><?php echo $row['j_op_date']?></td>

  <th>Last Date</th>
  <td><?php echo $row['j_clo_date']?></td>
  </tr>
</table>
                  </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
  <script>
         function get_sub_cat(sub_cat_id){
            var categories_id=jQuery('#categories_id').val();
            jQuery.ajax({
               url:'get_sub_cat.php',
               type:'post',
               data:'categories_id='+categories_id+'&sub_cat_id='+sub_cat_id,
               success:function(result){
                  jQuery('#sub_categories_id').html(result);
               }
            });
         }

         var total_image=1;
         function add_more_images(){
            total_image++;
            var html='<div class="col-lg-6" style="margin-top:20px;" id="add_image_box_'+total_image+'"><label for="categories" class=" form-control-label">Image</label><input type="file" name="product_images[]" class="form-control" required><button type="button" class="btn btn-lg btn-danger btn-block" onclick=remove_image("'+total_image+'")><span id="payment-button-amount">Remove</span></button></div>';
            jQuery('#image_box').append(html);
         }
         
         function remove_image(id){
            jQuery('#add_image_box_'+id).remove();
         }
   </script>       
<?php
require('footer.php');
?>
<script>
<?php
if(isset($_GET['id'])){
?>
get_sub_cat('<?php echo $sub_categories_id?>');
<?php } ?>
</script>