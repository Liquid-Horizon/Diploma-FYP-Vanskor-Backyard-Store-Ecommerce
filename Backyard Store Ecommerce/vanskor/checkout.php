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
			<a class="navbar-brand js-scroll-trigger" href="" style="position: relative; left: 40%; color:#FF5722; font-family:century gothic">Checkout</a>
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
            <form action="place_order.php" method="post">
                <table style="width:100%" border=0 cellpadding=20>
                    <tr>
                        <td width="3%" valign="top">
                            <img src="img/marker.png" style="width:23px;"/>
                        </td>
                        <td valign="top">
                            <p>Delivery Address</p><p style="font-size: 0.9em; color: #555555;"><?php echo $_SESSION['address'];?></p>
                        </td>
                        <td valign="center" width="5%">
                            <a><img src="img/edit.png"style="width:150%;"/></a>
                        </td>
                    </tr>
                </table>
                <hr style="border-bottom: 5px dashed #ef9a9a; 
        ;"/>
                            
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
                    ?>
                    <table style='width:100%; border-radius: 4px; background: #1E88E5; color:white;' class='table' border=0>
                        <th style='width:40%;'>Item</th>
                        <th style='width:18%'>Price per Item</th>
                        <th style='width:20%'>Quantity</th>
                        <th style='width:10%'>Total</th>
                        
                    </table>
                    <?php
                        $sum = 0;
                        $str = "";
                        $date = date("Y-m-d");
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
                                            $str = $str . $row['product_id'];
                                            echo"<td style='width:25%'>";
                                                echo"<p>" . $row['name'] . "</p>";
                                            echo"</td>";

                                            echo"<td  style='width:15%'>";
                                                echo"<p>RM " . $row['price'] . "</p>";
                                            echo"</td>";

                                            echo"<td style='width:15%'>";
                                                // echo"<p>" . $qty[$i] . "</p>";
                                                echo " x" . $qty[$i] . "&nbsp;&nbsp;";
                                                $str = $str . "p_" . $qty[$i]; 
                                                $str = $str . "q;  ";
                                            echo"</td>";

                                            echo"<td style='width:10%'>";
                                                echo"<p>RM " . ($qty[$i] * $row['price']) . "</p>";
                                                $sum += ($qty[$i] * $row['price']);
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
                    <input type="hidden" name="item_list" value="<?php echo $str;?>" />
                    <input type="hidden" name="username" value="<?php echo $_SESSION['username'];?>" />
                    <table  style='width:100%; border-radius: 10px; background: #FFFFFF; color:black; font-size:25px;' cellpadding="20" border=0>
                        <th width='60%'><p style="float: left;"> Order Total : </p></th>
                        <th><p style="float: right;"> RM <?php echo $sum;?></p></th>
                    </table>
                    <br/>
                    <table style="width:100%" border=0 cellpadding=20>
                        <tr>
                            <td width="80%">
                                <img src="img/cashoption.png" style="width:23px"/> Payment Option
                            </td>
                            <td>
                                <select name="paymentopt">
                                    <option value="Pending">Cash on delivery</option>
                                    <option value="Paid">Online Banking</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <p style="font-size: 0.9em; color: #555555;">Merchandise Subtotal </p>
                            </td>
                            <td>
                            <p style="text-align:center; font-size: 0.9em; color: #555555;"> RM <?php echo $sum;?></p>
                            </td>
                        </tr>
						<?php if($sum >= 200){ 
							$sum = $sum - ($sum*20/100);
						?>
									<tr>
									<td>
									<p style="font-size: 0.9em; color: #555555;">DISCOUNT</p>
									</td>
									<td>
									<p style="text-align:center; font-size: 0.9em; color: #555555;"> 20%</p>
									</td>
									</tr>"
						
                            <tr>
							<tr>
                            <td>
                                <p style="font-size: 0.9em; color: #555555;">Merchandise Subtotal (after discount)</p>
                            </td>
                            <td>
                            <p style="text-align:center; font-size: 0.9em; color: #555555;"> RM <?php echo (round($sum,2));?></p>
                            </td>
							</tr>
							<?php } ?>
                        <tr>
                            <td>
                                <p style="font-size: 0.9em; color: #555555;">Shipping Subtotal </p>
                            </td>
                            <td>
                            <p style="text-align:center; font-size: 0.9em; color: #555555;"> RM 10</p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <p style="font-weight: bold;"> Total Payment </p>
                                <input type="hidden" name="datee" value="<?php echo $date;?>"/>		
                            </td>
                            <td>
                            <p style="text-align:center; font-weight: bold;"> RM <?php echo round(($sum + 10),2);?></p>
                            <input type="hidden" name="total_price" value="<?php echo round(($sum + 10),2);?>"/>						
                            </td>
                        </tr>
                        <tr>
                            <td colspan=2>
                            <center><input type="submit" class='btn btn-warning btn-s text-uppercase js-scroll-trigger' style="width: 40%;" value='Place Order'></center>
                            <br><br>
                            </td>
                            
                        </tr>

                    </table>
            </form>
		</div>
	</section>
  
	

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