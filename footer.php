<footer id="footer">
    <div class="footer-top">
      <div class="container">
        <div class="row">

          <div class="col-lg-4 col-md-6 footer-info">
            <h3>Career Nexa</h3>
            <strong><p>Our mission is to empower individuals to unlock their full potential and achieve career success. With a team of experienced career coaches, industry experts, and skill development professionals, we are dedicated to providing personalized solutions tailored to your unique goals and circumstances.</p></strong>
          </div>

          <div class="col-lg-2 col-md-6 footer-links">
            <h4>Useful Links</h4>
            <ul>
              <li><a href="index.php">Home</a></li>
              <li><a href="aboutus.php">About us</a></li>
              <li><a href="services.php">Services</a></li>
              <li><a href="portfolio.php">Portfolio</a></li>
              <li><a href="team.php">Team</a></li>
			        <li><a href="contact.php">Contact </a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-6 footer-contact">
            <h4>Contact Us</h4>
            <p>
                Surat
               <br>
              <strong>Phone:</strong> +91 98251-77389<br>
              <strong>Email:</strong> careernexa4@gmail.com<br>
            </p>

            <div class="social-links">
              
              <a href="https://www.instagram.com/_career_nexa?igsh=MTBvNDNvNTFma2N6ZQ==" class="instagram"><i class="bi bi-instagram"></i></a>
              <a href="https://www.linkedin.com/in/career-nexa-892b822b5/" class="linkedin"><i class="bi bi-linkedin"></i></a>
            </div>

          </div>

          <div class="col-lg-3 col-md-6 footer-newsletter">
            <h4>Our Newsletter</h4>
            <strong><p>Our approach is rooted in collaboration, innovation, and a deep understanding of the current job market trends. We stay ahead of the curve to ensure that our clients have access to the latest tools, strategies, and resources needed to succeed in today’s competitive environment.</p></strong>
            
          </div>

        </div>
      </div>
    </div>

    <div class="container">
      <div class="copyright">
        &copy; Copyright <strong>Career Nexa</strong>. All Rights Reserved
      </div>
      <div class="credits">
        
        Designed by <a href="https://www.instagram.com/_career_nexa?igsh=MTBvNDNvNTFma2N6ZQ==">Career Nexa</a>
      </div>
    </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Vendor JS Files -->
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>
  <!-- Toastr JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

<?php
    // Check for success message
    if (isset($_SESSION['SUCCESS_MESSAGE'])) {
        echo "<script>
                $(document).ready(function(){
                    toastr.success('{$_SESSION['SUCCESS_MESSAGE']}');
                });
              </script>";
        unset($_SESSION['SUCCESS_MESSAGE']); // Clear the message to prevent it from being displayed again on page refresh
    }
    
    // Check for error message
    if (isset($_SESSION['ERROR_MESSAGE'])) {
        echo "<script>
                $(document).ready(function(){
                    toastr.error('{$_SESSION['ERROR_MESSAGE']}');
                });
              </script>";
        unset($_SESSION['ERROR_MESSAGE']); // Clear the message to prevent it from being displayed again on page refresh
    }
    ?>

</body>

</html>