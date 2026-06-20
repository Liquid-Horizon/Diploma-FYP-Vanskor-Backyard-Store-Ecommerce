<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>Vanskor Sales Page</title>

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
            <form action="sales_controller.php" method="post">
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

              $sql = "SELECT * FROM purchases ORDER BY order_id DESC";
              $result = $conn->query($sql);

              // if ($result->num_rows > 0) {
              //     // output data of each row
              //     while($row = $result->fetch_assoc()) {
              //         echo "id: " . $row["order_id"]. " - Name: " . $row["user_id"]. " " . $row["total_price"]. "<br>";
              //     }
              // } else {
              //     echo "0 results";
              // }
              // $conn->close();
            ?>
                    <table style='width:100%; border-radius: 4px; background: #1E88E5; color:white;' class='table' border=0>
                    &nbsp&nbsp&nbsp
                        <th style='width:24%;'>Order ID</th>
                        <th style='width:%'>Purchases by</th>
                        <th style='width:20%'>Product id _ Quantity;</th>
                        <th style='width:%'>Price Total</th>
                        <th style='width:%'>Status</th>
                        
                    </table>
                    <?php
                               if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<table style='width:100%' class='table' border=0> ";
                                        echo"<tr>";
                                            echo"<td style='width:20%'>";
                                                echo"<p>" . $row['order_id'] . "</p>";
                                            echo"</td>";

                                            echo"<td style='width:20%'>";
                                                echo"<p>" . $row['username'] . "</p>";
                                            echo"</td>";

                                            echo"<td style='width:18%'>";
                                                echo"<p>" . $row['item'] . "</p>";
                                            echo"</td>";

                                            echo"<td style='width:13%'>";
                                              echo"<p style= font-weight:bold;>RM " . $row['total_price'] . "</p>";
                                            echo"</td>";

                                            echo"<td style='width:16%'>";
											echo "<p>Delivery Status: <b style= font-size:18px;>". $row['status'] . "</b> </p>";
											echo "<p style='font-size:13px;'> Date Purchased: <b>". $row['purchasedate'] ."</b></p>";
											echo"</td>";
                                        echo"</tr>";
                                echo "</table>";
                                }
                            } else {
                                echo "0 results";
                            }
                        
                        $conn->close();
                    ?>
                    
            </form>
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