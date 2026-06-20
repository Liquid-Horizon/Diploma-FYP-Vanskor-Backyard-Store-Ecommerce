<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'config.php';

// Instantiation and passing `true` enables exceptions


if(isset($_POST["email"])){

  $emailTo=$_POST["email"];
  $code  = uniqid(true);
  $query = mysqli_query($con, "INSERT INTO resetpassword(code, email) VALUES('$code', '$emailTo')");

  if(!$query){
    exit("Error");
  }

  $mail = new PHPMailer(true);

  try {

      $mail->isSMTP();                                            // Set mailer to use SMTP
      $mail->Host       = 'email@gmail.com';  // Specify main and backup SMTP servers
      $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
      $mail->Username   = 'email@gmail.com';                     // SMTP username
      $mail->Password   = 'password';                               // SMTP password
      $mail->SMTPSecure = 'ssl';                                  // Enable TLS encryption, `ssl` also accepted
      $mail->Port       = portnumber;                                    // TCP port to connect to

      //Recipients
      $mail->setFrom('email@gmail.com', 'Jack Vanskor');
      $mail->addAddress("$emailTo");
      $mail->addReplyTo('email@gmail.com', 'No Reply');

      // Content
      $url = "http://" . $_SERVER["HTTP_HOST"] . dirname($_SERVER["PHP_SELF"]) . "/create-new-password.php?code=$code";
      $mail->isHTML(true);                                  // Set email format to HTML
      $mail->Subject = 'Here is the link for reset-password';
      $mail->Body    = "<h1>You requested a password reset</h1> Click <a href= $url this link</a> to do so";
      $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

      $mail->send();
      echo "<script>alert('Check your email!');document.location='index.php#login'</script>";
  } catch (Exception $e) {
    echo "<script>alert('Gmail server down..');document.location='index.php#login'</script> {$mail->ErrorInfo}";
  }
  exit();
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
  <section class="page-section" id="login" style="">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center">
          <h2 class="section-heading text-uppercase" style="color: #212121">Password Reset</h2>
          <h6 style="color: #212121">An email will be sent to you for you to reset your password.</h6>
		      <br>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
        <form method="post">
            <div class="row">
              <div class="col-md-12">
				<div class="form-group">
                  <input class="form-control" type="email" name="email" placeholder="Your Email *" required="required" data-validation-required-message="Please enter your email address." autocomplete="off">
                  <p class="help-block text-danger"></p>
                </div>      
              </div>
              <div class="col-lg-12 text-center">
                <div id="success"></div>
                <input type="submit" name="reset-request-submit" class="btn btn-primary btn-xl text-uppercase" value="Receive new password by email" />
              </div>
            </div>
          </form>
           
        </div>
      </div>
    </div>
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
<style>
.ad {
   position: fixed;
   display: block;
   left: 18.5%;
   top: 87%;
   width: 63%;
   height: 13%;
   color: white;
   text-align: center;
   z-index: 100;
   ;
}
</style>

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
