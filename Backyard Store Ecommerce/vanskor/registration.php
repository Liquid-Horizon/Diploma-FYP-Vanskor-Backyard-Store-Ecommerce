<?php
    // echo $_POST['name'] . "<br/>";
    // echo $_POST['dob'] . "<br/>";
    // echo $_POST['gender'] . "<br/>";
    // echo $_POST['address'] . "<br/>";
    // echo $_POST['email'] . "<br/>";
    // echo $_POST['phone'] . "<br/>";
    // echo $_POST['password'] . "<br/>";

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

    $sql = "INSERT INTO profile (fullname, username, gender, birth, addresss, email, phone, passwordd)
    VALUES ('" . $_POST['fullname'] . "','" . $_POST['username'] . "', '" .$_POST['gender'] ."', '".$_POST['dob']. "', '".$_POST['address']."','".$_POST['email']."','".$_POST['phone']."','".$_POST['password']."')";

    
   
    // echo $sql;
    if ($conn->query($sql) === TRUE) {
        // echo "New record created successfully";
        session_start();
        $_SESSION['cart'] = array();
        $_SESSION['username'] = $_POST['username'];
        $_SESSION['address'] = $_POST['address'];
        
        echo "<script>
        alert('Account created!!');
        window.location.href='http://localhost/vanskor/allprod.php';
        </script>";
        
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
?>