<?php
    echo $_POST['total_price'] . "<br/>";
    echo $_POST['item_list'] . "<br/>";
    echo $_POST['username'];
    echo $_POST['paymentopt'];
    echo $_POST['datee'];
    // echo $_POST['received'];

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

    $sql = "INSERT INTO purchases (username, total_price, item, purchasedate, status)
    VALUES ('" .$_POST['username'] . "', '".$_POST['total_price'] ."', '".$_POST['item_list'] ."','".$_POST['datee'] ."','Awaiting')";

    //if ($conn->query($sql) == TRUE && $_POST['paymentopt']=="cod"){
    if ($_POST['paymentopt']=="Pending"){
        $conn->query($sql);// == TRUE;
        header('Location: http://localhost/vanskor/codvanskor.php');
    }else if($_POST['paymentopt']=="Paid"){
        $conn->query($sql);// == TRUE && 
        header('Location: http://localhost/vanskor/onlinebanking.php');
    }
     else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
?>