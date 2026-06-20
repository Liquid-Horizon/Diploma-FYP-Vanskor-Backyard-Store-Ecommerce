<?php
    session_start();
    session_destroy();
    echo "<script>
        alert('You have logged out of your account');
        window.location.href='http://localhost/vanskor/index.php#login';
        </script>";
?>