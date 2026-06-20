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

<!-- Navigation -->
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
            <a class="nav-link js-scroll-trigger" href="star-rating/indexadmin.php" style="color:black; font-family:century gothic; ">Manage Ratings</a>
          </li>
		<li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="salesadmin.php" style="color:black; font-family:century gothic; ">Product Sales</a>
          </li>
		  <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="add.php" style="color:black; font-family:century gothic; ">Add Product</a>
          </li>
		  <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="adduser.php" style="color:black; font-family:century gothic; ">Add User</a>
          </li>
		  <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="alluseradmin.php" style="color:black; font-family:century gothic; ">Manage Users</a>
          </li>
		  <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="allprodadmin.php" style="color:black; font-family:century gothic; ">Manage Product</a>
          </li>
		  <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="logout.php" style="color:black; font-family:century gothic;">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="bg-light page-section" id="portfolio">
		<div class="container">
			
				<div id="txt">
				
						<table style="width:100%;" border=0 cellpadding=20>
							<tr>
								<td>
									<table style="width:100%;" cellpadding=20>
										<tr>
											<form action="allprodadmin.php" method="POST">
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
												?>
												<table style="width:100%;" cellpadding=20>
												<?php
													$i = 0;
													if ($result->num_rows > 0) {
															// output data of each row
															while($row = $result->fetch_assoc()) {
																if ($i % 4 == 0) {
																	echo "<tr>";
																}
																echo "<td>";
																	echo "<table style='width:100%;' cellpadding=10 border=0>";
																		echo "<tr><td colspan='2'><img src='" . $row["image"] . "' style='width:200px; border: 1px solid #AAAAAA; border-radius: 10px;'/></td></tr>";
																		echo "<tr><td colspan='2'><a href='#" . $row['product_id'] . "'>" . $row["name"]. "</a></td></tr>";
																		echo"<tr><td colspan='2'>RM ". $row["price"]. "</td></tr>";
                                                                        echo "<tr><td><a class='btn btn-danger btn-s text-uppercase js-scroll-trigger' href='delete.php?id=" . $row['product_id'] . "'>Delete</a></td>";
                                                                        echo "<td><a class='btn btn-warning btn-s text-uppercase js-scroll-trigger' href='update.php?id=" . $row['product_id'] . "&name=" . $row['name'] . "&price=" . $row['price'] ."&desc=" . $row['description'] ."&image=".$row['image'] . "&stock=".$row['stock'] . "&catergory=".$row['catergory'] .  "'>Update</a></td></tr>";
																	echo "</table>";
																echo "</td>";
																$i++;
																	// echo "id: " . $row["product_id"]. " - Name: " . $row["name"]. " " . $row["price"].  " " . $row["description"].  " " . $row["image"]."<br>";
															}
													} else {
															echo "0 results";
													}
													$conn->close();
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