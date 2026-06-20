<?php

    session_start();

    // echo $_POST['email'] . "<br/>";
    // echo $_POST['phone'] . "<br/>";
    // echo $_POST['gender'] . "<br/>";
    // echo $_POST['username'] . "<br/>";
    // echo $_POST['address'] . "<br/>";
    // echo $_POST['password'] . "<br/>";
    // echo $_POST['bday'] . "<br/>";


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

    $sql = "UPDATE profile SET fullname='" . $_POST['fullname'] . "' , username='" . $_POST['username'] . "' ,gender= '" .$_POST['gender'] . "',birth = '".$_POST['bday']."', email = '".$_POST['email']."', passwordd = '".$_POST['password']."', phone ='".$_POST['phone'] . "', addresss='".$_POST['address']."' WHERE username ='" . $_SESSION['username'] . "'";

    $username = $_POST['username'];

    if ($conn->query($sql) === TRUE) {
        // echo "Record updated successfully";
        $sql2 = "UPDATE purchases SET username = '$username' WHERE username = '" . $_SESSION['username'] . "'";
        $result = mysqli_query($conn ,$sql2);
        $_SESSION['username'] = $_POST['username'];
        $_SESSION['address'] = $_POST['address'];
        echo "<script>
        alert('Saved changes');
        window.location.href='http://localhost/vanskor/userpage.php';
        </script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }

    $conn->close();
?>