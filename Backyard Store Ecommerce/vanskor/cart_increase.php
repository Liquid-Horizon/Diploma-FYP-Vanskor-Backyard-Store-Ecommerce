<?php
    session_start();
    array_push($_SESSION['cart'], $_GET['id']);
    header('Location: http://localhost/vanskor/cart_list.php');

?>