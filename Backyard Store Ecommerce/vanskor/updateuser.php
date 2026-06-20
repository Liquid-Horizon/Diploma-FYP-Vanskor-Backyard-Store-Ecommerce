<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>Vanskor Admin Page - Add User Page</title>

  <!-- Bootstrap core CSS -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom fonts for this template -->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css">
  <link href='https://fonts.googleapis.com/css?family=Kaushan+Script' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Droid+Serif:400,700,400italic,700italic' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700' rel='stylesheet' type='text/css'>

  <!-- Custom styles for this template -->
  <link href="css/agency.min.css" rel="stylesheet">

</head>

<body id="page-top">

  <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
    <div class="container">
      <a class="navbar-brand js-scroll-trigger" href="#page-top" style="color:#FF5722; font-family:century gothic">Vanskor</a>
      <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        Menu
        <i class="fas fa-bars"></i>
      </button>
      <div class="collapse navbar-collapse" id="navbarResponsive">
        <ul class="navbar-nav text-uppercase ml-auto">
        </ul>
      </div>
    </div>
  </nav>


  <!-- Contact -->
  <section class="page-section" id="contact">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center">
          <h2 class="section-heading text-uppercase">Update User</h2>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <form action="updateuser_controller.php" method="post">
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                    <input type="hidden" name="id" value="<?php echo $_GET['id'];?>" />
                  <input class="form-control" name="username" type="text" placeholder="Your Name *" required="required" data-validation-required-message="Please enter your name." value="<?php echo $_GET['username'];?>">
                <p class="help-block text-danger"></p>
                </div>
              <div class="form-group">
                <p style="color: white; font-weight:bold;">Date of Birth <input class="form-control" name="dob" type="date"  required="required" data-validation-required-message="Please enter your date of birth." value="<?php echo $_GET['birth'];?>"></p>
                <p class="help-block text-danger"></p>
              </div>
              <h6 style="color: white">Gender :
			  <select name="gender" class="select-style" value="<?php echo $_GET['gender'];?>">
                <option value="male">Male</option>
                <option value="female">Female</option>
			</select>
              </h6>
              <div class="form-group">
                <input class="form-control" name="addresss" type="text" placeholder="Your Address *" required="required" data-validation-required-message="Please enter your address." value="<?php echo $_GET['address'];?>">
                <p class="help-block text-danger"></p>
              </div>
              <div class="form-group">
                <input class="form-control" type="email" name="email" placeholder="Your Email *" required="required" data-validation-required-message="Please enter your email address." value="<?php echo $_GET['email'];?>">
                <p class="help-block text-danger"></p>
              </div>
              <div class="form-group">
                <input class="form-control" type="tel" name="phone" placeholder="Your Phone Number *" required="required" data-validation-required-message="Please enter your phone number." value="<?php echo $_GET['phone'];?>">
                <p class="help-block text-danger"></p>
              </div>
              <div class="form-group">
                  <input class="form-control" type="text" name="password" placeholder="Your password *" required="required" data-validation-required-message="Please enter your password." value="<?php echo $_GET['password'];?>">
                  <p class="help-block text-danger"></p>
                </div>
              </div>
              <div class="col-lg-12 text-center">
                <div id="success"></div>
                <button id="addButton" class="btn btn-primary btn-xl text-uppercase" type="submit">Update</button>
              </div>
			  <a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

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
