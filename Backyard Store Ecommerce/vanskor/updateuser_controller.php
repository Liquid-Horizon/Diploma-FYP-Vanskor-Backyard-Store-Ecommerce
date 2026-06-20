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
    $sql = "DELETE FROM profile WHERE user_id=" . $_POST['id'];
    
    if ($conn->query($sql) === TRUE) {
        // echo "Record deleted successfully";
        $sql = "INSERT INTO profile (username, gender, birth, addresss, email, phone, passwordd)
        VALUES ('" . $_POST['username'] . "','" . $_POST['gender'] . "', '" . $_POST['dob'] . "' , '" . $_POST['addresss'] . "', '" . $_POST['email'] . "', '" . $_POST['phone'] . "', '" . $_POST['password'] . "')";
        
        if ($conn->query($sql) === TRUE) {
            header('Location: http://localhost/vanskor/alluseradmin.php');
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Error deleting record: " . $conn->error;
    }
    
    
    
    $conn->close();
?>