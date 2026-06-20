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

  <title>VANSKOR ONLINE BANKING</title>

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
      <a class="navbar-brand js-scroll-trigger" href="#page-top" style="color:#FF5722; font-family:century gothic;">Vanskor Online Banking</a>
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

    <?php
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "vanskor";

                // Create connection
                $conn = new mysqli($servername, $username, $password, $dbname);
                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                } 

                $temp = $_SESSION['cart'];
                $qty = array();
                $ids = array();
                $used = array();
                for ($i = 0; $i < count($temp); $i++) {
                    array_push($used, false);
                }
                for ($i = 0; $i < count($temp); $i++) {
                    // echo $temp[$i] . " ";
                    if ($used[$i] != true) { 
                        $cnt = 0;
                        for ($j = 0; $j < count($temp); $j++) {
                            if ($temp[$i] == $temp[$j]) {
                                $cnt++;
                                $used[$j] = true;
                            }
                        }
                        array_push($ids, $temp[$i]);
                        array_push($qty, $cnt);
                    }
                }
                // for ($i = 0; $i < count($ids); $i++) {
                //     echo $ids[$i] . " " . $qty[$i] . "<br/>";
                // }
            ?>
            <?php
                        $sum = 0;
                        $str = "";
                        for ($i = 0; $i < count($ids); $i++) {
                            // echo $_SESSION['cart'][$i] . "<br/>";

                            $sql = "SELECT * FROM product WHERE product_id = " . $ids[$i];
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                // output data of each row
                                while($row = $result->fetch_assoc()) {
                                                $sum += ($qty[$i] * $row['price']);
                                }
                            } else {
                                echo "0 results";
                            }
                        }
                        $conn->close();
                    ?>
  <section class="page-section" id="online" style="background-color:#F5F5F5;">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center">
          <h2 style="color: #212121" class="section-heading text-uppercase">Vanskor Online Banking</h2>
          <h6 style="color: #212121">Welcome to our Online Banking form.</h6>
          <br>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
        <form action="payment_receipt.php" method="post">
          <div class="row">
            <div class="col-md-12">
			<label style="font-weight:bold">&nbsp;TO:&nbsp;</label>
			<div class="form-group">
			<input class="form-control" name="acc" id="vanskor" type="text" value="VANSKOR MALAYSIA SDN BHD" disabled><br>
                <p class="help-block text-danger"></p>
			  </div>
              <div class="form-group">
			  <label style="font-weight:bold">&nbsp;FROM:&nbsp;</label>
                <input class="form-control" name="acc" id="acc" type="text" placeholder="Account number *" autocomplete="off" required="required" data-validation-required-message="Please enter your account number."><br>
                <p class="help-block text-danger"></p>
			  </div>
			  <div class="form-group">
			  <label>SELECT ONLINE BANK:&nbsp;</label>
											<select class="select-style">
											<option>-</option>
                      <option value="1">PayPal</option>
                      <option value="1">Credit</option>
											<option value="1">Affin Bank Berhad</option>
											<option value="2">Alliance Bank Malaysia Berhad</option>
											<option value="3">AmBank (M) Berhad</option>
											<option value="4">CIMB Bank Berhad</option>
											<option value="5">Citibank Berhad</option>
											<option value="6">HSBC Bank Malaysia Berhad</option>
											<option value="7">Hong Leong Bank Berhad</option>
											<option value="8">Malayan Banking Berhad</option>
											<option value="9">OCBC Bank (Malaysia) Berhad</option>
											<option value="10">Public Bank Berhad</option>
											<option value="11">RHB Bank Berhad</option>
											</select>
                <p class="help-block text-danger"></p><br>
              </div>
              <div class="form-group">
                  <input class="form-control" type="password" name="password" id="pass" placeholder="Enter password for your online bank account* " required="required" data-validation-required-message="Please enter your password."><br>
                  <p class="help-block text-danger"></p>
                </div>
              <div class="form-group">
                  <input class="form-control" type="text" name="intruction" id="intruction" placeholder="Recipient Reference *"><br>
                  <p class="help-block text-danger"></p>
                </div>
                <div class="col-lg-12 text-center">
				<div id="success"></div>
				<?php if($sum >= 200){ 
					$sum = $sum - ($sum*20/100); }
				?>
				<h4 style="float:left">Total: RM <?php echo ((round($sum,2)) + 10);?></h4>
				<br><br> 
                <input type="submit" id="signupButton" class="btn btn-warning btn-xl text-uppercase" value="Submit Payment" />
                <center><?php echo "Today is " . date("Y/m/d") . "<br>";?></center>
			  </div>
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
          <span class="copyright">Copyright &copy; Vanskor 2019</span>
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
