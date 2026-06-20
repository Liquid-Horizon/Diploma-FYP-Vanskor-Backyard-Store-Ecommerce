<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>Vanskor Official Website</title>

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
<?php
	session_start();
	error_reporting(E_ERROR | E_PARSE);
?>
 <!-- Navigation -->
 
    
 <nav class="navbar navbar-expand-lg navbar-dark relative-top" id="mainNav">
  <?php
		if (isset($_SESSION['username'])) {
	?>
		<div class="container">
			<a class="navbar-brand js-scroll-trigger" href="" style="position: relative; left: 40%; color:#FF5722; font-family:century gothic">Vanskor</a>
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
  
  <!--checkout-->

  <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "vanskor";

    $product_id = -1;
    $name = '';
    $desc = '';
    $price = 0;
    $img = '';
    
    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    } 
    
    $sql = "SELECT * FROM product WHERE product_id = " . $_GET['id'];
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        // output data of each row
        while($row = $result->fetch_assoc()) {
            // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
            $name = $row["name"];
            $desc = $row["description"];
            $price = $row["price"];
            $img = $row["image"];
            $product_id = $row["product_id"];
        }
    } else {
        echo "0 results";
    }
    $conn->close();
  ?>
  
   <section class=" page-section" id="cart" style="background:#F5F5F5;">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center">
          <h2 class="section-heading text-uppercase">Item details</h2>
          <form action="cart.php" method="post">
		  <table border = 0 style = "width: 100%; background:#FFFFFF;" cellpadding=15>
			<tr>
				<td style="width: 30%;">
					<img src ="<?php echo $img ;?>" style= "width:100%; border: 1px solid #999999; border-radius: 4px;" >
				</td>
				<td valign="top" style="width: 50%;">
					<p style="font-size:25px; text-align:left; font-weight:bold;"><?php echo $name; ?></p>
					
					<p style="text-align:left;color:#777777; font-size:13px; position: relative; top: -15px;"><?php echo $desc;?></p>
					<p style="font-size:25px; text-align:left; font-weight:bold;color:#0D47A1">RM <?php echo $price;?></p>
					<p style="font-size:13px; text-align:left;">Quantity :  &nbsp;&nbsp;&nbsp;&nbsp;<input type="number" name="quantity" min="1" max="5" value="1" style="padding-left:5px; padding-right:5px;"></p> 
					<table style="width:80%;" border=0 cellpadding=10>
						<tr>
                            <td style="width:50%">
                                <a href=cart_list.php><input type='submit' name='buy_now' value='Buy now' class='btn btn-success btn-s text-uppercase js-scroll-trigger'/></a>
								<!-- <a class="btn btn-success btn-s text-uppercase js-scroll-trigger" href="buy_now.php?id=<?php echo $_GET['id'];?>" style="width:100%">Buy Now</a> -->
							</td>
							<td>
                                <input type='hidden' value="<?php echo $product_id; ?>" name="id" />
                                <input type='submit' name='add_to_cart' value='Add to Cart' class='btn btn-warning btn-s text-uppercase js-scroll-trigger'/>
                                <!-- <a class='btn btn-warning btn-s text-uppercase js-scroll-trigger' href="cart.php?id=<?php $_GET['id']?>">Add to cart</a> -->
							</td>
						</tr>
					</table>
				</td>
				<td valign="top" style="background: #EEEEEE;">
					<table cellpadding=5>
						<tr><td colspan=2><p style="text-align:left; font-size:10px; font-style:italic;color:#777777;">Delivery Options</p></td></tr>
						<tr>
							<td style="width:10%;" valign=top>
								<img src="img/marker.png" style="width:20px;float:left;"/>
							</td>
							<td>
								<p style="font-size:9px; text-align:left;">Wp Kuala Lumpur,Kuala Lumpur,50450</p>
							</td>
						</tr>
						<tr>
							<td style="width:10%;" valign=top>
								<img src="img/delivery.png" style="width:20px;float:left;"/>
							</td>
							<td>
								<p style="font-size:9px; text-align:left;">Express Delivery(3-5 working days)</p>
							</td>
						</tr>
						<tr>
							<td style="width:10%;" valign=top>
								<img src="img/cash.png" style="width:20px;float:left;"/>
							</td>
							<td>
								<p style="font-size:9px; text-align:left;">Cash on Delivery Available</p>
							</td>
						</tr>
					</table>
					<br>
					<table cellpadding=5>
						<tr><td colspan=2><p style="text-align:left; font-size:10px; font-style:italic;color:#777777;">Return & Warranty</p></td></tr>
						<tr>
							<td style="width:10%;" valign=top>
								<img src="img/return.png" style="width:20px;float:left;"/>
							</td>
							<td>
								<p style="font-size:9px; text-align:left;">Not returnable or refundable</p>
							</td>
						</tr>
						<tr>
							<td style="width:10%;" valign=top>
								<img src="img/xwarranty.png" style="width:20px;float:left;"/>
							</td>
							<td>
								<p style="font-size:9px; text-align:left;">Warranty not available</p>
							</td>
						</tr>
					</table>
				</td>
			</tr>
			
		  </table>
        </form>
		  
        </div>
      </div>
      <div class="row">
        
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
       
        <center>
          <ul class="list-inline quicklinks">
            <li class="list-inline-item">
              <a href="allprod.php">Vanskor</a>
            </li>
			 <li class="list-inline-item">
              <a href="allprod.php">View others</a>
            </li>
            
          </ul>
        </center>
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

</html>
