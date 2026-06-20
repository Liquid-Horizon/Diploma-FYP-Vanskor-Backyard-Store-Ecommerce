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
 
    // sql to delete a record
	$a = $_POST['statuus'];
    $sql = "UPDATE purchases SET status = '$a' WHERE order_id=" . $_POST['order_id'];	
	
    if ($conn->query($sql) === TRUE) {
		   
        
        if ($conn->query($sql) === TRUE) {
            header('Location: http://localhost/vanskor/user_purchases.php');
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Error : " . $conn->error;
    }
    
    
    
    $conn->close();
?>