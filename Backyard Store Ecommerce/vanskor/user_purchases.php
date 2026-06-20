<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>Vanskor Official Website</title>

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
    error_reporting(E_ERROR | E_PARSE);
?>
<div id="txt">
<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark relative-top" id="mainNav">
  <?php
		if (isset($_SESSION['username'])) {
	?>
		<div class="container">
			<a class="navbar-brand js-scroll-trigger" href="" style="position: relative; left: 40%; color:#FF5722; font-family:century gothic">Purchase History</a>
		</div>
		<div class="container">
			<a class="navbar-brand js-scroll-trigger" href="allprod.php" style="position: relative; left: 190%; color:#FF5722; font-family:century gothic">Menu</a>
        </div>
        <div class="container">
			<a class="navbar-brand js-scroll-trigger" href="cart_list.php" style="position: relative; left: 125%; color:#FF5722; font-family:century gothic"><img src="img/cart.png" style="width:40px;"/> <?php echo(count($_SESSION['cart']));?></a>
		</div>
		<div class="container">
			<a class="navbar-brand js-scroll-trigger" href="#" style="position: relative; left: 70%; color:#FF5722; font-family:century gothic"> 
				<?php
					echo "<a href='userpage.php' style='position: relative; left: 15%; font-size: 1.5em; color:#FF5722;'>" . $_SESSION['username'] . " | <a href='logout.php'><img src='img/logout.png' style='width:28px;'/></a>";
				?>
			</a>
		</div>
	<?php
		} else {
	?>
			<div class="container">
				<a class="navbar-brand js-scroll-trigger" href="index.php" style="position: relative; left: 95%; color:#FF5722; font-family:century gothic">My Purchases    </a>
			</div>
			<div class="container">
				<a class="navbar-brand js-scroll-trigger" href="cart_list.php" style="position: relative; left: 80%; color:#FF5722; font-family:century gothic"><img src="img/cart.png" style="width:40px;"/> <?php echo(count($_SESSION['cart']));?></a>
			</div>
	<?php
		}
	?>

  </nav>  

	<section class="bg-light page-section" id="portfolio">
		<div class="container">
        <form method="post">
                    <table style='width:100%; border-radius: 4px; background: #1E88E5; color:white;' class='table' border=0>
                        <th style='width:20%;'>username</th>
                        <th style='width:20%;'>Date purchased</th>
                        <th style='width:18%'>Order Details</th>
                        <th style='width:20%'>Price Total</th>
                        <th style='width:10%'>Status</th>
                        
                    </table>
                    <?php
                        $servername = "localhost";
                        $username = "root";
                        $password = "";
                        $dbname = "vanskor";

                        $user = $_SESSION['username'];

                        // Create connection
                        $conn = new mysqli($servername, $username, $password, $dbname);
                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        } 
                        $sql = "SELECT * FROM purchases WHERE username = '$user' ORDER BY order_id DESC";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<table style='width:100%' class='table' border=0> ";
                                        echo"<tr>";
                                            echo"<td style='width:20%'>";
                                                echo"<p>" . $row['username'] . "</p>";
                                            echo"</td>";

                                            echo"<td style='width:20%'>";
                                                echo"<p>" . $row['purchasedate'] . "</p>";
                                            echo"</td>";

                                            echo"<td style='width:18%'>";
                                                echo"<p>" . $row['item'] . "</p>";
                                            echo"</td>";

                                            echo"<td style='width:13%'>";
                                              echo"<p style= font-weight:bold;>RM " . $row['total_price'] . "</p>";
                                            echo"</td>";
											
                                            echo"<td style='width:16%'>";
											echo "<p>Delivery Status: <b style= font-size:18px;>". $row['status'] . "</b> </p>";
											echo"   <p style='font-size:13px;'> Date Purchased: <b>". $row['purchasedate'] ."</b></p>";
											echo "  <a href='updateorderstatus.php?order_id=" . $row['order_id'] . "&statuus=".$row['status'] ."'>Order Received?</a>";
											echo"</td>";
											
                                        echo"</tr>";
                                echo "</table>";
                            }
                        } else {
                            echo "0 results";
                        }
                         $conn->close();
                    ?>
                    <!-- </form>z -->
            </form>
            <!-- <a class="btn btn-warning btn-xl text-uppercase js-scroll-trigger" style="float:right;" href="http://localhost/vanskor/star-rating/">Rate our website!</a> -->
		</div>
	</section>
  
    <?php
        // $_SESSION['cart'] = array();
    ?>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-4">
          <span class="copyright">Copyright &copy; Vanskor 2019</span>
        </div>

        
      </div>
    </div>
		</div>
  </footer>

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

<style>
.select-style {
    border: 1px solid #ccc;
    width: 20%;
    border-radius: 3px;
    overflow: hidden;
	padding: 5px 5px;
}

.select-style select {
    padding: 5px 8px;
    border: none;
    box-shadow: none;
    background: transparent;
    background-image: none;
    -webkit-appearance: none;
}

.select-style select:focus {
    outline: none;
}

.select-style:hover{
	background-color: #DCDCDC;
}
</style>

</html>