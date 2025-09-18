
<?php
require('connection.inc.php');
require('function.inc.php');
error_reporting(0);

//  prx($_POST);
$user_id=get_safe_value($con,$_POST['user_id']);
$secboard=get_safe_value($con,$_POST['10thboard']);
$secyop=get_safe_value($con,$_POST['10thpyear']);
$secper=get_safe_value($con,$_POST['10thpercentage']);
$seccgpa=get_safe_value($con,$_POST['10thcgpa']);
$ssecboard=get_safe_value($con,$_POST['12thboard']);
$ssecyop=get_safe_value($con,$_POST['12thpyear']);
$ssecper=get_safe_value($con,$_POST['12thpercentage']);
$sseccgpa=get_safe_value($con,$_POST['12thcgpa']);
$grauni=get_safe_value($con,$_POST['graduation']);
$grayop=get_safe_value($con,$_POST['graduationpyeaer']);
$graper=get_safe_value($con,$_POST['graduationpercentage']);
$gracgpa=get_safe_value($con,$_POST['graduationcgpa']);
$pguni=get_safe_value($con,$_POST['postgraduation']);
$pgyop=get_safe_value($con,$_POST['pgpyear']);
$pgper=get_safe_value($con,$_POST['pgpercentage']);
$pgcgpa=get_safe_value($con,$_POST['pgcgpa']);
$extracurr=get_safe_value($con,$_POST['extracurr']);
$otherach=get_safe_value($con,$_POST['otherach']);
// $resume=get_safe_value($con,$_POST['resume']);


// if($_FILES['image']['type']!=''){
//     prx($_FILES);
//     if($_FILES['image']['type']!='image/pdf' && $_FILES['image']['type']!='image/jpg' && $_FILES['image']['type']!='image/jpeg'){
//         $_SESSION['ERROR_MESSAGE']="Please select only png,jpg and jpeg image formate";
//     }
// }
// $image = rand(111111111, 999999999) . '_' . $_FILES['image']['name'];
    
// Move uploaded file to server
// move_uploaded_file($_FILES['image']['tmp_name'],PRODUCT_IMAGE_SERVER_PATH.$image);

$sql="SELECT * FROM `tbl_education` WHERE User_Id = " . $_SESSION['USER_ID'] ;
$res=mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($res);

// prx($row);
if($row==""){
    
    
    if ($_FILES['image']['name'] != '') {
        $img_loc = $_FILES['image']['tmp_name'];
        $img_name = $_FILES['image']['name'];
        $img_des = "uplode/".$img_name;
        move_uploaded_file($img_loc,'../uplode/'.$img_name);
        // Directory where images will be saved
       
    }
    
    $query=mysqli_query($con, "insert into  tbl_education(User_Id,Secondary_Board,Secondary_Board_yop,Secondary_Board_per,Secondary_Board_cgpa,HSecondary_Board,Hsecondary_Board_yop,Hsecondary_Board_per,Hsecondary_Board_cgpa,Ug_Uni,Ug_yop,Ug_per,Ug_cgpa,Pg_uni,Pg_yop,Pg_per,Pg_cgpa,Extra_Curriculars,Other_Achievements,resume) value('$user_id','$secboard','$secyop','$secper','$seccgpa','$ssecboard','$ssecyop','$ssecper','$sseccgpa','$grauni','$grayop','$graper','$gracgpa','$pguni','$pgyop','$pgper','$pgcgpa','$extracurr','$otherach','$img_name')");
}else{
    
    
    if ($_FILES['image']['name'] != '') {
        // $img_loc = "http://localhost/career-nexa-new/";
        // prx($img_loc);
        $img_loc = $_FILES['image']['tmp_name'];
        $img_name = $_FILES['image']['name'];
        $img_des = "uplode/".$img_name;
        move_uploaded_file($img_loc,'../uplode/'.$img_name);

        // Directory where images will be saved on the server
        // $upload_dir = "media/";
        
        // Move uploaded file to server
        // if (move_uploaded_file($file_tmp, $upload_dir.$file_name)) {
        //     echo "File uploaded successfully.";
        // } else {
        //     echo "Error uploading file. Error code: " . $_FILES['image']['error'];exit;
        // }
    }
    
    
    $id=get_safe_value($con,$_POST['user_id']);
    $update_sql="update tbl_education set Secondary_Board='$secboard',Secondary_Board_yop='$secyop',Secondary_Board_per='$secper',Secondary_Board_cgpa='$seccgpa',HSecondary_Board='$ssecboard',Hsecondary_Board_yop='$ssecyop',Hsecondary_Board_per='$ssecper',Hsecondary_Board_cgpa='$sseccgpa',Ug_Uni='$grauni',Ug_yop='$grayop',Ug_per='$graper',Ug_cgpa='$gracgpa',Pg_uni='$pguni',Pg_yop='$pgyop',Pg_per='$pgper',Pg_cgpa='$pgcgpa',Extra_Curriculars='$extracurr',Other_Achievements='$otherach',resume='$img_name' where User_Id='$user_id'";
    mysqli_query($con,$update_sql);
}

return redirect_back();

?>
