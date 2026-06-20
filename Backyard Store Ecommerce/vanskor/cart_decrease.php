<?php
    session_start();
    $ind = 0;
    for ($i = 0; $i < count($_SESSION['cart']); $i++) {
        if ($_SESSION['cart'][$i] == $_GET['id']) {
            $ind = $i;
            break;
        }
    }
    $temp = array();
    for ($i = 0; $i < count($_SESSION['cart']); $i++) {
        if ($i != $ind) {
            array_push($temp, $_SESSION['cart'][$i]);
        }
    }
    $_SESSION['cart'] = $temp;
    header('Location: http://localhost/vanskor/cart_list.php');

?>