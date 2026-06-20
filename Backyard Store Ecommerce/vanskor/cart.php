<?php
	$id = -1;
	if (isset($_GET['id'])) {
		$id = $_GET['id'];
	}
	if (isset($_POST['id'])) {
		$id = $_POST['id'];
	}
	$qty = 1;
	if (isset($_POST['quantity'])) {
		$qty = $_POST['quantity'];
	}
    session_start();
	if (isset($_SESSION['username'])) {
		for ($i = 0; $i < $qty; $i++) {
			array_push($_SESSION['cart'], $id);
		}
		if (isset($_POST['add_to_cart'])) {
			header('Location: ' . $_SERVER['HTTP_REFERER']);
		} else if (isset($_POST['buy_now'])) {
			header('Location: http://localhost/vanskor/cart_list.php');
		} else {
			header('Location: ' . $_SERVER['HTTP_REFERER']);
		}
		
	} else {
		header('Location: http://localhost/vanskor/index.php#login');
	}
?>