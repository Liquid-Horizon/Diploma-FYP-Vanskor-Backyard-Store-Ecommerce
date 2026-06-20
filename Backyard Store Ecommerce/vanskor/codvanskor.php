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

  <title>VANSKOR BANKING</title>

  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css">
  <link href='https://fonts.googleapis.com/css?family=Kaushan+Script' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Droid+Serif:400,700,400italic,700italic' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700' rel='stylesheet' type='text/css'>

  <link href="css/banking.min.css" rel="stylesheet">

</head>

<body id="page-top">

  <?php
    session_start();
  ?>

  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
    <div class="container">
      <a class="navbar-brand js-scroll-trigger" href="#page-top" style="color:#FF5722; font-family:century gothic;">Vanskor Banking</a>
      <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        Menu
        <i class="fas fa-bars"></i>
	  </button>
	  <div class="collapse navbar-collapse" id="navbarResponsive">
        <ul class="navbar-nav text-uppercase ml-auto">
		  <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="cart_list.php" style="color:red; font-family:century gothic;">Back to shopping cart</a>
		  </li>
		</ul>	
    </div>
  </nav>

  <!-- Login -->
  <section class="page-section" id="cod" style="">
  <form action="purchase_history.php" method="post">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center">
		<br><br><br><br><br>
		  <h2 class="section-heading text-uppercase" style="color: #212121">Cash on Delivery</h2>
		  <br><br>
          <h6 style="color: #212121">If you choose Cash payment, you will pay directly to your courier during parcel handover.
		   We encourage you to use online payment method. Your payment is held on our secure payment platform and only released to the courier once 
		   delivery has been completed to your satisfaction. In case of expiry, transaction will be voided. We support all international 
		   credit cards (VISA, MasterCard, AmEx, JCB), PayPal and all major direct banking payment solutions and currencies in SEA available 
		   in the checkout process.</h6>
			  <br>
			<h6 style="color: #212121">If you wish to continue with this payment option, please click the button below. You will receive a payment receipt after payment has been 
      fully paid.</h6>
        </div>
      </div>
      <div class="row">
              </div>
              <div class="col-lg-12 text-center">
				<div id="success"></div>
				<br><br><br><br>
				<input type="submit" class="btn btn-primary btn-xl text-uppercase" value="Continue" />
				<br>
				<br>
				
              </div>
        </div>
      </div>
	</div>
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
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@8"></script>
  <script type="text/javascript">
    $(function(){
      $('#signupButton').click(function(){

        
        Swal.fire('Any fool can use a computer')
      
        var name = $('#name').val();
        var birth = $('#bday').val();
        var gender = $('#gender').val();
        var address = $('#address').val();
        var email = $('#email').val();
        var phone = $('#tel').val();
        var password = $('#pass').val();
        )
      })
    });
  </script>

</body>

</html>
