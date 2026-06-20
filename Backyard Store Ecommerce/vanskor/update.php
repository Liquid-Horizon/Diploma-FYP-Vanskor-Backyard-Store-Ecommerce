<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>Vanskor Admin Page - Update Product Page</title>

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
      <a class="navbar-brand js-scroll-trigger" href="allprodadmin.php" style="color:#FF5722; font-family:century gothic">Menu</a>
      <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        Menu
        <i class="fas fa-bars"></i>
      </button>
      <div class="collapse navbar-collapse" id="navbarResponsive">
        <ul class="navbar-nav text-uppercase ml-auto">
		  <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="add.php" style="color:#FFFF00; font-family:century gothic; ">Add</a>
          </li>
		  <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="lougout.php" style="color:#FFFF00; font-family:century gothic;">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>


  <!-- Contact -->
  <section class="page-section" id="contact">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center">
          <h2 class="section-heading text-uppercase">Update Product</h2>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <form action="update_controller.php" method="post">
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                    <input type="hidden" name="id" value="<?php echo $_GET['id'];?>" />
                  <input class="form-control" name="name" type="text" placeholder="Enter Product Name *" required="required" data-validation-required-message="Please enter name of item." value="<?php echo $_GET['name'];?>">
                  <p class="help-block text-danger"></p>
                </div>
                <div class="form-group">
                  <input class="form-control" name="description" type="text" placeholder="Enter product Description *" required="required" data-validation-required-message="Please enter description of item." value="<?php echo $_GET['desc'];?>">
                  <p class="help-block text-danger"></p>
                </div>
                <div class="form-group">
                  <input class="form-control" name="price" type="tel" placeholder="Enter Price *" required="required" data-validation-required-message="Please enter price of item." value="<?php echo $_GET['price'];?>">
                  <p class="help-block text-danger"></p>
                </div>
				<div class="form-group">
				<input class="form-control" name="catergory" type="tel" placeholder="Enter Category *" required="required" data-validation-required-message="Please enter category" value="<?php echo $_GET['catergory'];?>">
                  <p class="help-block text-danger">1 = backyard accessories / 2 = sport toys / 3 = electric cars</p>
                </div>
				<div class="form-group">
				<input class="form-control" name="stock" type="tel" placeholder="Enter Stock *" required="required" data-validation-required-message="Please enter stock" value="<?php echo $_GET['stock'];?>">
                  <p class="help-block text-danger"></p>
                </div>
                  <input class="form-control" name="image" type="text" placeholder="Enter Image URL *" required="required" data-validation-required-message="Please enter image link" value="<?php echo $_GET['image'];?>">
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
