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
    
    $sql = "INSERT INTO profile (username, gender, birth, addresss, email, phone, passwordd)
    VALUES ('" . $_POST['username'] . "', '" . $_POST['gender'] . "', '" . $_POST['birth'] . "', '" . $_POST['addresss'] . "', '" . $_POST['email'] . "',
     '" . $_POST['phone'] . "', '" . $_POST['passwordd'] . "')";
    
    if ($conn->query($sql) === TRUE) {
        header('Location: http://localhost/vanskor/allprodadmin.php');
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    
    $conn->close();
?>