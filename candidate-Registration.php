<?php require('top.php')?>
  <div class="wrapper extra-form">
    <form action="candidate_registration_submit.php" method="POST" enctype="multipart/form-data">
      <h1>Candidate Registration</h1>
      <div class="input-box">
        <i class="fas fa-user"></i>
        <input type="text" name="name" placeholder="Candidate Name" required>    
      </div>
      <div class="input-box">
        <i class="fa-solid fa-envelope"></i>                            
        <input type="email" name="email" class="form-control"  placeholder="Candidate Email" required>
      </div>
      <div class="input-box">
        <i class="fa-solid fa-phone"></i>
        <input type="text" name="contact" class="form-control" placeholder="Candidate number" required>
    </div>
    <div class="input-box">
        <i class="fa-solid fa-location-dot"></i>
        <input type="text" name="address" class="form-control"  placeholder="Address" required>   
    </div>

    <div class="input-box">
        <!--<i class="fa-solid fa-calendar-days"></i> -->
        <input type="date" name="dob" class="form-control" placeholder="date of birth" required>
    </div>
    <div class="input-box">
        <i class="fa-solid fa-calendar-days"></i>
        <input type="text" name="age" class="form-control" placeholder="Candidate age" required>
    </div>
    <div class="input-box">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" class="form-control"  placeholder="Candidate Password" required>
    </div>
      <button type="submit" class="btn">Registration</button>
      <div class="register-link">
        <p>Dont have an account? <a href="candidate-login.php">Login</a></p>
      </div>
    </form>
  </div>
</body>
</html>