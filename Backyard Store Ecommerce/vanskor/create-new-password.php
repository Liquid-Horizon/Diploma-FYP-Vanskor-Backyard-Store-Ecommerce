<?php
    include('config.php');
    
    if(!isset($_GET["code"])){
      exit("Cannot find page");
    }

    $code = $_GET["code"];
    $getEmailQuery = mysqli_query($con, "SELECT email FROM resetpassword WHERE code = '$code'");
    if(mysqli_num_rows($getEmailQuery)==0){
      exit("Cannot find page");
    }

    if(isset($_POST["password"])){
      $pw = $_POST["password"];
      // $pw = md5($pw);

      $row = mysqli_fetch_array($getEmailQuery);
      $email = $row["email"];

      $query = mysqli_query($con, "UPDATE profile SET passwordd = '$pw' WHERE email= '$email' ");

      if($query){
        $query = mysqli_query($con, "DELETE FROM resetpassword WHERE code = '$code' ");
        exit("<script>alert('Password Updated!');document.location='index.php#login'</script>");
      }
      else{
        exit("<script>alert('Something went wrong...');document.location='index.php#login'</script>");
      }
    }

?>
<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>VANSKOR Password Reset</title>

  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css">
  <link href='https://fonts.googleapis.com/css?family=Kaushan+Script' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Droid+Serif:400,700,400italic,700italic' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700' rel='stylesheet' type='text/css'>
  <link href="css/agency.min.css" rel="stylesheet">

</head>

<body id="page-top">

  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
    <div class="container">
      <a class="navbar-brand js-scroll-trigger" href="index.php" style="color:#FF5722; font-family:century gothic">Vanskor</a>
      <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        Menu
        <i class="fas fa-bars"></i>
      </button>
    </div>
  </nav>
  

  <!-- Login -->
  <section class="page-section" id="reset" style="">
        
                        <form method="POST">
                                <input type="password" name="password" placeholder = "Enter new password*">
                                <button type = "submit" name="reset-password-submit">Reset Password</button>
                        </form>


  </section>

   <!-- Footer -->
   <footer class="footer">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-4">
          <span class="copyright">Copyright &copy; VANSKOR 2019</span>
        </div>
        <div class="col-md-4">
          <ul class="list-inline social-buttons">
            <li class="list-inline-item">
              <a href="#">
                <i class="fab fa-twitter"></i>
              </a>
            </li>
            <li class="list-inline-item">
              <a href="#">
                <i class="fab fa-facebook-f"></i>
              </a>
            </li>
            <li class="list-inline-item">
              <a href="#">
                <i class="fab fa-linkedin-in"></i>
              </a>
            </li>
          </ul>
        </div>
        <div class="col-md-4">
          <ul class="list-inline quicklinks">
            <li class="list-inline-item">
              <a href="#">Privacy Policy</a>
            </li>
            <li class="list-inline-item">
              <a href="#">Terms of Use</a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </footer>
  
  <br>
  <br>
  <br>

<div class="ad">
  <img src="advertisement.png" width="800px" height="79px" />
</div>

  <!-- Bootstrap core JavaScript -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Plugin JavaScript -->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Contact form JavaScript -->
  <script src="js/jqBootstrapValidation.js"></script>
  <script src="js/contact_me.js"></script>

  <!-- Custom scripts for this template -->
  <script src="js/agency.min.js"></script>

</body>

</html>
