<?php
if (!isset($_SESSION['user_login_id']) || !isset($_SESSION['user_email'])) {

?>
   <section class="logout-alert">
      <div class="d-flex align-items-center justify-content-center mt-50 mb-50">
         <div class="text-center">
            
            <p class="lead mt-10 mb-20">
               Please login to access this page.
            </p>
            <a href="#modal-login" data-bs-toggle="modal" class="btn btn-primary m-3">Login</a>
            <a href="index.php" class="btn btn-primary m-3"> Home</a>
         </div>
      </div>
   </section>
   

<script>
   document.addEventListener("DOMContentLoaded", function() {
      // Open the login modal by default
      const loginModal = new bootstrap.Modal(document.getElementById('modal-login'));
      loginModal.show();
   });
</script>

<?php
}
