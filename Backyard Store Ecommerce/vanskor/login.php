<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@8"></script>

<?php
    // echo $_POST['username'];
    // echo $_POST['password'];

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


    $sql = "SELECT * FROM profile WHERE username='" . $_POST['username'] . "' AND passwordd='" . $_POST['password'] . "'";
    $result = $conn->query($sql);
    function phpAlert($msg) {
        echo '<script type="text/javascript">alert("' . $msg . '")</script>';
    }

    if ($result->num_rows > 0) {
        // output data of each row
        session_start();
        while($row = $result->fetch_assoc()) {
            $_SESSION['cart'] = array();
            $_SESSION['username'] = $row['username'];
            $_SESSION['address'] = $row['addresss'];
            if ($row['username'] == "admin" && $row['passwordd'] == "abc123") {
                header('Location: http://localhost/vanskor/allprodadmin.php');
            } else {
                header('Location: http://localhost/vanskor/allprod.php');
            }
            // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
            break;
        }

        
    } 
	
	else
	{
		$sql = "SELECT * FROM admin WHERE username='" . $_POST['username'] . "' AND passwordd= '" .$_POST['password']. "'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // output data of each row
        session_start();
        while($row = $result->fetch_assoc()) {
            $_SESSION['cart'] = array();
            $_SESSION['username'] = $row['username'];
            $_SESSION['address'] = $row['addresss'];
            if ($row['username'] == "admin" && $row['passwordd'] == "abc123") {
                header('Location: http://localhost/vanskor/allprodadmin.php');
            } else {
                header('Location: http://localhost/vanskor/allprod.php');
            }
            // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
            break;
        }
	}
	else {
        echo "<script>
        alert('Invalid Username or Password');
        window.location.href='http://localhost/vanskor/index.php#login';
        </script>";
    }
    $conn->close();
    }

   
?>