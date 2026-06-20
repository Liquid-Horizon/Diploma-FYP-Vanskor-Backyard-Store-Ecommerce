<?php
    session_start();
    $ok = true;
    while ($ok == true) {
        $ok = false;
        $ind = 0;
        for ($i = 0; $i < count($_SESSION['cart']); $i++) {
            if ($_SESSION['cart'][$i] == $_GET['id']) {
                $ind = $i;
                $ok = true;
                break;
            }
        }
        if ($ok == true) {
            $temp = array();
            for ($i = 0; $i < count($_SESSION['cart']); $i++) {
                if ($i != $ind) {
                    array_push($temp, $_SESSION['cart'][$i]);
                }
            }
            $_SESSION['cart'] = $temp;
        }
    }
    header('Location: http://localhost/vanskor/cart_list.php');
?>