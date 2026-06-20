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
	
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@8"></script>
    <script>
	if(sessionStorage.getItem('alertState') != 'shown')
	{
		//run the function
		$(function(){
		
		// alert('hello');
		Swal.fire({
		  title: 'Get a 20% DISCOUNT on purchases over RM200!!',
		  width: 600,
		  padding: '3em',
		  background: '#fff ',
		  backdrop: `
			  rgba(0,0,123,0.4)
			  url("img/megumin.gif") center right
			  no-repeat
		  `
		  })
	  });
		sessionStorage.setItem('alertState','shown')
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
			<a class="navbar-brand js-scroll-trigger" href="allprod.php" style="position: relative; left: 145%; color:#FF5722; font-family:century gothic">Vanskor</a>
		</div>
		<div class="container">
			<a class="navbar-brand js-scroll-trigger" href="cart_list.php" style="position: relative; left: 140%; color:#FF5722; font-family:century gothic"><img src="img/cart.png" style="width:40px;"/> <?php echo(count($_SESSION['cart']));?></a>
		</div>
		<div class="container">
			<a class="navbar-brand js-scroll-trigger" href="#" style="position: relative; left: 70%; color:#FF5722; font-family:century gothic"> 
			<?php
					echo "<a href='userpage.php' style='position: relative; left: 25%; font-size: 1.5em; color:#FF5722;'>" . $_SESSION['username'] . " | <a href='logout.php'><img src='img/logout.png' style='width:28px;'/></a>";
				?>
			</a>
		</div>
	<?php
		} else {
	?>
			<div class="container">
				<a class="navbar-brand js-scroll-trigger" href="allprod.php" style="position: relative; left: 95%; color:#FF5722; font-family:century gothic">Vanskor</a>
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
			
				<div id="txt">
				
						<table style="width:100%;" border=0 cellpadding=20>
							<tr>
								
								<td>
									<table style="width:100%;" cellpadding=20>
										<tr>
											<form action="allprod.php" method="POST">
											&nbsp;							
											<label>FILTERED BY:&nbsp;</label>
											<select name="prod"  class="select-style">
												<option value="ALL">ALL</option>
												<option value="SPORT">Sport Toys</option>
												<option value="CAR">Kids' Electric Vehicle</option>
												<option value="ACC">Backyard Accessories</option>
											</select>
											&nbsp;
											
											<label>SORT BY:&nbsp;</label>
											<select name="sort"  class="select-style">
												<option value="LW">Price: Low to High</option>
												<option value="HL">Price: High to Low</option>
												<option value="AZ">Alphabet: A-Z</option>
												<option value="ZA">Alphabet: Z-A</option>
											</select>
											&nbsp;
											
											<label>DISPLAY:&nbsp;</label>
											<select name="view" class="select-style">
												<option value="grid">Grid View</option>
												<option value="list">List View</option>
											</select>
											&nbsp;
											<input type="submit" value="Apply Filter" name="Submit" class="jarvis">
											</form>
										</tr>
										<tr>
											<td colspan="2">
												<div class="row">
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
													if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'ALL' && $_POST['sort'] == 'LW') 
													{   
														$sql = "SELECT * FROM product ORDER BY price ASC";  
													} 
													else if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'SPORT' && $_POST['sort'] == 'LW') 
													{   
														$sql = "SELECT * FROM product WHERE catergory = '2' ORDER BY price ASC";  
													}
													else if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'CAR' && $_POST['sort'] == 'LW') 
													{   
														$sql = "SELECT * FROM product WHERE catergory = '3' ORDER BY price ASC";  
													}
													else if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'ACC' && $_POST['sort'] == 'LW') 
													{   
														$sql = "SELECT * FROM product WHERE catergory = '1' ORDER BY price ASC";  
													}
													else if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'ALL' && $_POST['sort'] == 'HL') 
													{   
														$sql = "SELECT * FROM product ORDER BY price DESC";  
													} 
													else if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'SPORT' && $_POST['sort'] == 'HL') 
													{   
														$sql = "SELECT * FROM product WHERE catergory = '2' ORDER BY price DESC";  
													}
													else if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'CAR' && $_POST['sort'] == 'HL') 
													{   
														$sql = "SELECT * FROM product WHERE catergory = '3' ORDER BY price DESC";  
													}
													else if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'ACC' && $_POST['sort'] == 'HL') 
													{   
														$sql = "SELECT * FROM product WHERE catergory = '1' ORDER BY price DESC";  
													}
													else if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'ALL' && $_POST['sort'] == 'AZ') 
													{   
														$sql = "SELECT * FROM product ORDER BY name ASC";  
													} 
													else if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'SPORT' && $_POST['sort'] == 'AZ') 
													{   
														$sql = "SELECT * FROM product WHERE catergory = '2' ORDER BY name ASC";  
													}
													else if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'CAR' && $_POST['sort'] == 'AZ') 
													{   
														$sql = "SELECT * FROM product WHERE catergory = '3' ORDER BY name ASC";  
													}
													else if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'ACC' && $_POST['sort'] == 'AZ') 
													{   
														$sql = "SELECT * FROM product WHERE catergory = '1' ORDER BY name ASC";  
													}
													else if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'ALL' && $_POST['sort'] == 'ZA') 
													{   
														$sql = "SELECT * FROM product ORDER BY name DESC";  
													} 
													else if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'SPORT' && $_POST['sort'] == 'ZA') 
													{   
														$sql = "SELECT * FROM product WHERE catergory = '2' ORDER BY name DESC";  
													}
													else if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'CAR' && $_POST['sort'] == 'ZA') 
													{   
														$sql = "SELECT * FROM product WHERE catergory = '3' ORDER BY name DESC";  
													}
													else if( isset($_POST['prod']) && isset($_POST['sort']) && $_POST['prod'] == 'ACC' && $_POST['sort'] == 'ZA') 
													{   
														$sql = "SELECT * FROM product WHERE catergory = '1' ORDER BY name DESC";  
													}
													else
													{
														$sql = "SELECT * FROM product ORDER BY price ASC";
													}
													
													$result = $conn->query($sql);
													
													if( isset($_POST['view']) && $_POST['view'] == 'grid') 
													{   
														$viewchoice = 1;  
													} 
													else if( isset($_POST['view']) && $_POST['view'] == 'list') 
													{   
														$viewchoice = 2;  
													}
													else
													{
														$viewchoice = 1;
													}
												?>
												<table style="width:100%;" cellpadding=20>
												<?php
												if($viewchoice==1){
													$i = 0;
													if ($result->num_rows > 0) {
															// output data of each row
															while($row = $result->fetch_assoc()) {
																if ($i % 4 == 0) {
																	echo "<tr>";
																}
																echo "<td>";
																	echo "<table style='width:100%;' cellpadding=10>";
																		echo "<tr><td><img src='" . $row["image"] . "' style='width:200px; border: 1px solid #AAAAAA; border-radius: 10px;'/></td></tr>";
																		echo "<tr><td><a href='productdetails.php?id=" . $row['product_id'] . "'>" . $row["name"]. "</a></td></tr>";
																		echo"<tr><td>RM ". $row["price"]. "</td></tr>";
																		echo "<tr><td><a class='btn btn-warning btn-s text-uppercase js-scroll-trigger' href='cart.php?id=" . $row['product_id'] . "'>Add to cart</a></td></tr>";
																	echo "</table>";
																echo "</td>";
																$i++;
																	// echo "id: " . $row["product_id"]. " - Name: " . $row["name"]. " " . $row["price"].  " " . $row["description"].  " " . $row["image"]."<br>";
															}
													} else {
															echo "0 results";
													}
													$conn->close();
												}
												else if($viewchoice==2){
													if ($result->num_rows > 0) {
															// output data of each row
															while($row = $result->fetch_assoc()) {
																
																echo "<tr>";
																echo "<td>";
																echo"<table border='1' width='100%' cellpadding='10'>";
																	echo"<tr>";
																		echo"<td style='width:20%;' valign='top'>";
																			echo"<img src='" . $row["image"] . "' style='width:200px; border: 1px solid #AAAAAA; border-radius: 10px;'/>";
																		echo"</td>";
																		echo"<td style='width:80%;' valign='top'>";
																			echo "<h5 style='color:#black;'><a href='productdetails.php?id=" . $row['product_id'] . "'>" . $row["name"] . " </a></h5>";
																			echo "<p> " . $row["description"]. "</p>";
																			echo "<p style='font-weight:bold; color: #FF6F00; font-size:25px;'> RM " . $row["price"] . "</p>";
																			echo "<a class='btn btn-warning btn-s text-uppercase js-scroll-trigger' href='cart.php?id=" . $row['product_id'] . "' >Add to cart</a>";
																		echo"</td>";
																	echo"</tr>";

									
																echo"</table>";
																echo "</td>";
																echo "</tr>";
																	// echo "id: " . $row["product_id"]. " - Name: " . $row["name"]. " " . $row["price"].  " " . $row["description"].  " " . $row["image"]."<br>";
															}
													} else {
															echo "0 results";
													}
													$conn->close();
												}
												?>
												</table>
											</div>
								</td>
							</tr>
						</table>

				
					
	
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

.jarvis {
	border: 1px solid #ccc;
    width: 125px;
    border-radius: 3px;
	background-color: white;
	padding: 5px 5px;
}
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