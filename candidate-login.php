<?php require('top.php')?>
  <div class="wrapper">
    <form action="login_submit.php" method="post">
      <h1>Candidate Login</h1>
      <div class="input-box">
        <i class="fa-solid fa-envelope"></i>                            
        <input type="email" name="email" class="form-control"  placeholder="Company Email" required>
      </div>
      <div class="input-box">
        <i class="fas fa-lock"></i>
              <input type="password" name="password" placeholder="Password" />
      </div><br>
      <div class="remember-forgot">
        <label><input type="checkbox">Remember Me</label>
        <a href="forgot-password.php">Forgot Password</a>
      </div><br>
      <button type="submit" class="btn">Login</button>
      <div class="register-link">
        
        <p>Dont have an account? <a href="candidate-Registration.php">Registration</a></p>
      </div>
    </form>
  </div>
</body>
</html>