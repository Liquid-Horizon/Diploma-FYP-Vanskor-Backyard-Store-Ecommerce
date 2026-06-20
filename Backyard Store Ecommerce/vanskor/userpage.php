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
			<a class="navbar-brand js-scroll-trigger" href="" style="position: relative; left: 40%; color:#FF5722; font-family:century gothic">User Profile</a>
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

                $myusername = '';
                $gender = '';
                $birth = '';
                $address = '';
                $mypassword = '';
                $email = '';
                $phone = '';
                
                // Create connection
                $conn = new mysqli($servername, $username, $password, $dbname);
                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                } 
                
                $sql = "SELECT * FROM profile WHERE username='" . $_SESSION['username'] . "'";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    // output data of each row
                    while($row = $result->fetch_assoc()) {
                        $myfullname = $row['fullname'];
                        $myusername = $row['username'];
                        $gender = $row['gender'];
                        $birth = $row['birth'];
                        $address = $row['addresss'];
                        $mypassword = $row['passwordd'];
                        $email = $row['email'];
                        $phone = $row['phone'];
                    }
                } else {
                    echo "0 results";
                }
                $conn->close();
            ?>
            <form action="edit_profile.php" method="post">
                <table style="width:100%" border=0 cellpadding=10>
                    <tr>
                        <td style="width:30%; " valign=top >
                        <table style="width:100%" border=0 cellpadding=15>
                                        <tr>
                                            <td>
                                            <center><h4 style="border-style:solid; border-color: grey; border-radius:50px; width:60%">
                                            <?php echo $myusername?></h4></center>
                                            </td>
                                        </tr>

                                        
                                            <tr>
                                            <td>
                                                <a href="user_purchases.php">Purchase History</a>
                                            </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                <a href="allprod.php">Product Menu</a>
                                                </td>
                                            </tr>
                                            
                                            
                                            <tr>
                                                <td>
                                                <a href="http://localhost/vanskor/star-rating/">Rate Us!</a>
                                                </td>
                                            </tr>
                                        </tr>
                                            <td style="background:#EEEEEE">
                                            
                                                    <P style="font-weight:bold; ">Customer Service Hotline : </P>
                                                    <p style="font-size:0.8em;">Jack : censored</p>
                                                    <p style="font-size:0.8em;">Faris : censored</p>
                                                    <p style="font-weight:bold;">Report an issue to our company email</p>
                                                    <p style="font-size:0.8em;">Jack : censored</p>
                                                    <p style="font-size:0.8em;">Faris : censored</p>
                                            </td>
                                        </tr>
                            </table>
                        </td>

                        <td style="background:white">
                            <table style="width:100%" border=0 cellpadding=15>
                            <tr>
                                <td style="width:70%" colspan=2>
                                    <h5 style="font-family:helvetica">My Profile</h5>
                                    <p style="font-family:helvetica; font-size:0.9em; color:#777777">Manage and protect your account</p>
                                </td>

                            
                            </tr>

                            <tr>
                                <td style="width:70%">
                                    <table style="width:100%" border=0 cellpadding=15>
                                        <tr>
                                            <td>
                                            <p>Email : </p>
                                            </td>
                                            <td>
                                                <input type="email" name="email" style="width:100%" value="<?php echo $email;?>"/>
                                            </td>
                                        </tr>

                                        <tr>
                                        <td>
                                            <p>Phone Number : </p>
                                            </td>
                                            <td>
                                                <input type="phone" name="phone" style="width:100%" value="<?php echo $phone;?>"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                            <p>Gender : </p>
                                            </td>
                                            <td>
                                                <h6 style="color: #212121">Gender :
													<?php if($gender=='male'){ ?>
													<select name="gender" class="select-style" style="width:120px;">
													<option value="male" selected="selected">Male</option>
													<option value="female">Female</option>
													</select>
													<?php
													} 
													else{ ?>
													<select name="gender" class="select-style" style="width:120px;">
													<option value="male">Male</option>
													<option value="female" selected="selected">Female</option>
													</select>
													<?php } ?>
												</h6>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                            <p>Name : </p>
                                            </td>
                                            <td>
                                                <input type="text" name="fullname" style="width:100%" value="<?php echo$myfullname;?>"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                            <p>Username : </p>
                                            </td>
                                            <td>
                                            <input type="text" name="username" style="width:100%" value="<?php echo$myusername;?>"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                            <p>Address : </p>
                                            </td>
                                            <td>
                                                <input type="text" name="address" style="width:100%" value="<?php echo$address;?>"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                            <p>Password : </p>
                                            </td>
                                            <td>
                                                <input type="password" name="password" style="width:100%" value="<?php echo$mypassword;?>"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                            <p>Date of Birth : </p>
                                            </td>
                                            <td>
                                                <input type="date" name="bday" style="width: 100%; border: 1px solid #AAAAAA; padding: 3px;" value="<?php echo$birth;?>">
                                            </td>
                                        </tr>
                            </table>
                                </td> 
                                <td>
                                    <!-- <center>
                                        <img src="img/jack.jpg" style="width:150px; border-radius:150px;"/>
                                        <input style="position: relative; left: 60px;" type="file" name="fileToUpload" id="fileToUpload" class='btn btn-s text-uppercase js-scroll-trigger'><br/><br/><br/>
                                        <input type="submit" value="Upload Image" name="submit" class='btn btn-info btn-s text-uppercase js-scroll-trigger'>
                                    </center><br/> -->
                                    <!-- <center><input type="submit" name="photo" value="Upload Photo" class='btn btn-info btn-s text-uppercase js-scroll-trigger'/></center> -->
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <input type="submit" name="save" value="Save Changes" class='btn btn-warning btn-s text-uppercase js-scroll-trigger'/>
                                </td>
                            </tr>
                            </table>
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