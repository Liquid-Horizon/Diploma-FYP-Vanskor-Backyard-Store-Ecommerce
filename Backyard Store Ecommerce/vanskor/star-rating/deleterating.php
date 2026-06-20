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
    $sql = "DELETE FROM item_rating WHERE ratingId=" . $_GET['id'];
    
    if ($conn->query($sql) === TRUE) {
        // echo "Record deleted successfully";
        header('Location: http://localhost/vanskor/star-rating/indexadmin.php');
    } else {
        echo "Error deleting record: " . $conn->error;
    }
    
    $conn->close();
?>