<?php
    echo $_POST['total_price'] . "<br/>";
    echo $_POST['item_list'] . "<br/>";
    echo $_POST['username'];
    echo $_POST['paymentopt'];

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

    $sql = "SELECT * FROM purchases (user_id, total_price, item, payment, purchasedate)
    VALUES ('" .$_POST['username'] . "', '".$_POST['total_price'] ."', '".$_POST['item_list'] ."', '".$_POST['paymentopt'] ."', '".$_POST['datee'] ."') ";
 
    if ($conn->query($sql) == TRUE){
        header('Location: http://localhost/vanskor/payment_option.php');
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
?>