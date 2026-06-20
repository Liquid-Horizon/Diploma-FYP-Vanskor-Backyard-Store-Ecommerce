<!DOCTYPE html>
<html lang="en">

<head>
<script language="javascript" type="text/javascript"> 
	window.history.forward(0);
</script>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>VANSKOR Official Website</title>

  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css">
  <link href='https://fonts.googleapis.com/css?family=Kaushan+Script' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Droid+Serif:400,700,400italic,700italic' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700' rel='stylesheet' type='text/css'>
  <link href="css/agency.min.css" rel="stylesheet">

</head>

<body id="page-top">

  <?php
    session_start();
  ?>

  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
    <div class="container">
      <a class="navbar-brand js-scroll-trigger" href="#page-top" style="color:#FF5722; font-family:century gothic">Vanskor</a>
      <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        Menu
        <i class="fas fa-bars"></i>
      </button>
      <div class="collapse navbar-collapse" id="navbarResponsive">
        <ul class="navbar-nav text-uppercase ml-auto">
		  <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="#product" style="color:#FFFF00; font-family:century gothic; ">PRODUCTS</a>
          </li>
          <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="#login" style="color:#FFFF00; font-family:century gothic;">LOGIN</a>
          </li>
          <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="#register" style="color:#FFFF00; font-family:century gothic;">REGISTER</a>
          </li>
		  <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="#about" style="color:#FFFF00; font-family:century gothic;">ABOUT</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Header -->
  <header class="masthead">
    <div class="container">
	
      <div class="intro-text">
		
		<div class="intro-lead-in">Welcome To VANSKOR!</div>
        <div class="intro-heading text-uppercase">It's Nice To Meet You</div>
        <a class="btn btn-primary btn-xl text-uppercase js-scroll-trigger" href="#product">I'm interested!!</a>
      </div>
    </div>
  </header>
 
 

  <!-- Products -->
  <section id="product" style="background-color:#F5F5F5;">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center">
          <h2 class="section-heading text-uppercase" style="color: black">Products</h2>
          <h6 style="color: black">These are the 3 product categories we are selling.</h6>
		  <br>
        </div>
      </div>
      <div class="row">
        <div class="col-md-4 col-sm-6 portfolio-item">
          <p class="portfolio-link">
            <img class="img-fluid" src="img/cat1.jpg" alt="">
          </p>
          <div class="portfolio-caption">
            <h4 style="color: black; text-align: center;">
				Backyard Accessories
			</h4>
          </div>
        </div>
        <div class="col-md-4 col-sm-6 portfolio-item">
          <p class="portfolio-link">
            <img class="img-fluid" src="img/sport.jpg" alt="">
          </p>
          <div class="portfolio-caption">
            <h4 style="color: black; text-align: center;">
				Sport Toys
			</h4>
          </div>
        </div>
        <div class="col-md-4 col-sm-6 portfolio-item">
          <p class="portfolio-link">
            <img class="img-fluid" src="img/toycar.jpg" alt="">
          </p>
          <div class="portfolio-caption">
            <h4 style="color: black; text-align: center;">
				Kids' Electric Vehicles
			</h4>
          </div>
        </div>
		<div class="col-lg-12 text-center">
                <div id="success"></div>
				<br>
                <a id="viewproductbutton" class="btn btn-warning btn-xl text-uppercase" href="allprod.php">View All</a>
              </div>
      </div>
    </div>
  </section>
  
  

  <!-- Login -->
  <section class="page-section" id="login" style="">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center">
          <h2 class="section-heading text-uppercase" style="color: #212121">Login</h2>
          <h6 style="color: #212121">Welcome to our login form.</h6>
		      <br>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
        <form action="login.php" method="post">
            <div class="row">
              <div class="col-md-12">
				<div class="form-group">
                  <input class="form-control" type="text" name="username" placeholder="Your Username *" required="required" data-validation-required-message="Please enter your email address.">
                  <p class="help-block text-danger"></p>
                </div>
                <div class="form-group">
                  <input class="form-control" name="password" type="password" placeholder="Your Password *" required="required" data-validation-required-message="Please enter your password.">
                  <p class="help-block text-danger"></p>
                </div>
                
              </div>
              <div class="col-lg-12 text-center">
                <div id="success"></div>
                <input type="submit" id="loginButton" class="btn btn-primary btn-xl text-uppercase" value="Login" />
              </div>
			  <a class="nav-link js-scroll-trigger" href="#register" style="color:#FF5722">Click here to register an account now!</a>
            </div>
            <div><a href="forgot_password.php" style="color:#FF5722;">Forgot Password?</a></div>
          </form>
        </div>
      </div>
    </div>
  </section>
  
  <!--signup-->
  
  <section class="page-section" id="register" style="background-color:#F5F5F5;">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center">
          <h2 style="color: #212121" class="section-heading text-uppercase">Register</h2>
          <h6 style="color: #212121">Welcome to our registration form.</h6>
          <br>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
        <form action="registration.php" method="post">
          <div class="row">
            <div class="col-md-12">
            <div class="form-group">
                <input class="form-control" name="fullname" type="text" placeholder="Your Name *" required="required" data-validation-required-message="Please enter your name.">
                <p class="help-block text-danger"></p>
              </div>
              <div class="form-group">
                <input class="form-control" name="username" type="text" placeholder="Your Username *" required="required" data-validation-required-message="Please enter your name.">
                <p class="help-block text-danger"></p>
              </div>
              <div class="form-group">
                <p style="color: #212121; font-weight:bold;">Date of Birth <input class="form-control" name="dob" type="date"  required="required" data-validation-required-message="Please enter your date of birth."></p>
                <p class="help-block text-danger"></p>
              </div>
              <h6 style="color: #212121">Gender :
                <select name="gender" class="select-style">
                <option value="male">Male</option>
                <option value="female">Female</option>
				</select>
              </h6>
              <div class="form-group">
                <input class="form-control" name="address" type="text" placeholder="Your Address *" required="required" data-validation-required-message="Please enter your address.">
                <p class="help-block text-danger"></p>
              </div>
              <div class="form-group">
                <input class="form-control" type="email" name="email" placeholder="Your Email *" required="required" data-validation-required-message="Please enter your email address.">
                <p class="help-block text-danger"></p>
              </div>
              <div class="form-group">
                <input class="form-control" type="tel" name="phone" placeholder="Your Phone Number *" required="required" data-validation-required-message="Please enter your phone number.">
                <p class="help-block text-danger"></p>
              </div>
              <div class="form-group">
                  <input class="form-control" type="password" name="password" placeholder="Your password *" required="required" data-validation-required-message="Please enter your password.">
                  <p class="help-block text-danger"></p>
                </div>
                <div class="col-lg-12 text-center">
                <div id="success"></div>
                <input type="submit" id="signupButton" class="btn btn-primary btn-xl text-uppercase" value="Sign up!!" />
              </div>
            </div>
          </div>
        </form>
          
        </div>
      </div>
    </div>
  </section>

<!-- About -->
  <section class="page-section" id="about" style="">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center">
          <h2 class="section-heading text-uppercase" style="color: black">About Us</h2>
          <div class="row">
			<div class="col-lg-12 text-center">
			  <h6 style="color: black">VANSKOR provides the best toys and backyard accessories for you.</h6>
			  <br>
			</div>
		  </div>
		  <div class="row">
			<div class="col-sm-6">
			  <div class="team-member">
				<img class="mx-auto rounded-circle" src="img/faris1.jpg" alt="">
				<h4 style="color: black">Faris</h4>
				<p style="color: black">Developer</p>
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
			</div>
			<div class="col-sm-4">
			  <div class="team-member">
				<img class="mx-auto rounded-circle" src="img/jack.jpg" alt="">
				<h4 style="color: black">Jack</h4>
				<p style="color: black">Co-Developer</p>
				<ul class="list-inline social-buttons">
				  <li class="list-inline-item">
					<a href="https://www.instagram.com/justminching_/">
					  <i class="fab fa-instagram"></i>
					</a>
				  </li>
				  <li class="list-inline-item">
					<a href="https://www.facebook.com/GohMinChing">
					  <i class="fab fa-facebook-f"></i>
					</a>
				  </li>
				  <li class="list-inline-item">
					<a href="https://www.linkedin.com/in/goh-min-ching-283025194/">
					  <i class="fab fa-linkedin-in"></i>
					</a>
				  </li>
				</ul>
			  </div>
			</div>
		  </div>
		  <div class="row">
			<div class="col-lg-8 mx-auto text-center">
			  <p style="color: black">Created by a team of two, VANSKOR is dedicated to selling the best backyard sport toys and accessories at the best price for you.</p>
			</div>
		  </div>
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


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@8"></script>
    <script>
        // $(function(){
        //   // alert('hello');
        //   Swal.fire('Any fool can use a computer')
        // });
    </script>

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
