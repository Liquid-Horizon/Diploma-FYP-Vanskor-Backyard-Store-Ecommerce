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
    $sql = "DELETE FROM product WHERE product_id=" . $_POST['id'];
    
    if ($conn->query($sql) === TRUE) {
        // echo "Record deleted successfully";
        $sql = "INSERT INTO product (name, description, price, catergory, stock, image)
        VALUES ('" . $_POST['name'] . "', '" . $_POST['description'] . "', '" . $_POST['price'] . "','" . $_POST['catergory'] . "', '" . $_POST['stock'] . "','" . $_POST['image'] . "')";
        
        if ($conn->query($sql) === TRUE) {
            header('Location: http://localhost/vanskor/allprodadmin.php');
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Error deleting record: " . $conn->error;
    }
    
    
    
    $conn->close();
?>