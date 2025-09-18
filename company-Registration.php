<?php require('top.php')?>
 
   
  <div class="wrapper">
  
    <form action="company_register_submit.php" method="POST" enctype="multipart/form-data">
    <h1>Company Registration</h1>
      <div class="input-box">
        <i class="fas fa-user"></i>
        <input type="text" name="c_name" placeholder="Company Name" required>    
      </div>
      <div class="input-box">
        <i class="fa-solid fa-envelope"></i>                            
        <input type="email" class="form-control" name="c_email" placeholder="Company Email" required>
      </div>
      <div class="input-box">
        <i class="fa-solid fa-phone"></i>
        <input type="text" class="form-control" name="c_contact" placeholder="Company Number" required>
    </div>
    <div class="input-box">
        <i class="fa-solid fa-link"></i>
        <input type="text" class="form-control" name="c_url" placeholder="Company URL (Website)" required>
    </div>
    <div class="input-box">
        <i class="fa-solid fa-location-dot"></i>
        <input type="text" class="form-control" name="c_location" placeholder="Company Location" required>   
    </div>
    <div class="input-box">
        <i class="fa-solid fa-envelope"></i> 
        <input type="email" class="form-control" name="cp_email" placeholder="Contact Person's Email" required>
    </div>
    <div class="input-box">
        <i class="fa-solid fa-phone"></i>
        <input type="text" class="form-control" name="cp_contact" placeholder="Person Contact Number" required>
    </div>
    <div class="input-box">
        <i class="fas fa-lock"></i>
        <input type="password" class="form-control" name="passwd" placeholder="Company Password" required>
    </div>
    <div class="input-box">
        <i class="fa-solid fa-file"></i>
        <input type="file" class="form-control" name="image" accept="image/*" required>
    </div>
      <button type="submit" class="btn" name="submit">Registration</button>
      <div class="register-link">
        <p>Dont have an account? <a href="company-login.php">Login</a></p>
      </div>
    </form>
  </div>
</body>
</html>
  


  
  
  
  
  
  
  