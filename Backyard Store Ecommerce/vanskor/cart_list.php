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

	<script>
		function showProducts(str) {
				if (str.length == 0) { 
						document.getElementById("txt").innerHTML = "";
						return;
				} else {
						var xmlhttp = new XMLHttpRequest();
						xmlhttp.onreadystatechange = function() {
								if (this.readyState == 4 && this.status == 200) {
										document.getElementById("txt").innerHTML = this.responseText;
								}
						};
						console.log(str);
						xmlhttp.open("GET", "allprod.php?q=" + str, true);
						xmlhttp.send();
				}
		}

		function showProductsByView(str) {
				if (str.length == 0) { 
						document.getElementById("txt").innerHTML = "";
						return;
				} else {
						var xmlhttp = new XMLHttpRequest();
						xmlhttp.onreadystatechange = function() {
								if (this.readyState == 4 && this.status == 200) {
										document.getElementById("txt").innerHTML = this.responseText;
								}
						};
						console.log(str);
						xmlhttp.open("GET", "allprod.php?view=" + str, true);
						xmlhttp.send();
				}
		}
	</script>
	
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
			<a class="navbar-brand js-scroll-trigger" href="" style="position: relative; left: 40%; color:#FF5722; font-family:century gothic">Shopping Cart</a>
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
				<a class="navbar-brand js-scroll-trigger" href="index.php" style="position: relative; left: 95%; color:#FF5722; font-family:century gothic">User Profile</a>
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
            <table style='width:100%; border-radius: 4px; background: #1E88E5; color:white;' class='table' border=0>
                <th style='width:40%;'>Item</th>
                <th style='width:18%'>Price per Item</th>
                <th style='width:15%'>Quantity</th>
                <th style='width:15%'>Total</th>
                <th style='width:10%'>Remove</th>
            </table>
            <?php
                $sum = 0;
                for ($i = 0; $i < count($ids); $i++) {
                    // echo $_SESSION['cart'][$i] . "<br/>";

                    $sql = "SELECT * FROM product WHERE product_id = " . $ids[$i];
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
            
                        // output data of each row
                        while($row = $result->fetch_assoc()) {
                           echo "<table style='width:100%' class='table' border=0> ";
                                echo"<tr>";
                                    echo"<td style='width:15%'>";
                                        echo"<img src='" . $row['image'] . "' style='width:128px; border: 1px solid #AAAAAA; border-radius: 4px;'/>";
                                    echo"</td>";

                                    echo"<td style='width:25%'>";
                                        echo"<p>" . $row['name'] . "</p>";
                                    echo"</td>";

                                    echo"<td  style='width:15%'>";
                                        echo"<p>RM " . $row['price'] . "</p>";
                                    echo"</td>";

                                    echo"<td style='width:15%'>";
                                        // echo"<p>" . $qty[$i] . "</p>";
                                        echo "<a class='btn btn-warning btn-s text-uppercase js-scroll-trigger' href='cart_decrease.php?id=" . $row['product_id'] . "'>-</a> &nbsp;&nbsp;" . $qty[$i] . "&nbsp;&nbsp;";
                                        echo "<a class='btn btn-success btn-s text-uppercase js-scroll-trigger' href='cart_increase.php?id=" . $row['product_id'] . "'>+</a>";
                                    echo"</td>";

                                    echo"<td style='width:15%'>";
                                        echo"<p>RM " . ($qty[$i] * $row['price']) . "</p>";
                                        $sum += ($qty[$i] * $row['price']);
                                    echo"</td>";

                                    echo"<td  style='width:10%'>";
                                        echo"<a class='btn btn-danger btn-s text-uppercase js-scroll-trigger' href='cart_remove.php?id=" . $row['product_id'] . "'>Remove</a>";
                                    echo"</td>";
                                echo"</tr>";
                           echo "</table>";
                        }
                    } else {
                        echo "0 results";
                    }
                }
                $conn->close();
            ?>
            <br/><br/>
            <table  style='width:100%; border-radius: 10px; background: #FFFFFF; color:black; font-size:25px;' cellpadding="20" border=0>
                <th width='60%'><p style="float: left;"> Sub total : </p></th>
                <th><p style="float: right;"> RM <?php echo $sum;?></p></th>
                <th width='25%'><a class='btn btn-success btn-s text-uppercase js-scroll-trigger' href='checkout.php' style='float: right;'>Proceed to checkout</a></th>
            </table>
		</div>
	</section>
  
	

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-4">
          <span class="copyright">Copyright &copy; VANSKOR 2019</span>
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