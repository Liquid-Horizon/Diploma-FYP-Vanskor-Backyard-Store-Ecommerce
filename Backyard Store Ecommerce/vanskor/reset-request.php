<?php 

// if(isset($_POST["reset-request-submit"])){

//     $to_email = 'censored';
//     $subject = 'Testing PHP Mail';
//     $message = 'This mail is somehting ';
//     $headers = 'From: censored';
//     mail($to_email, $subject, $message, $headers);

//      require 'PHPMailerAutoload.php';


//     $selector = bin2hex(random_bytes(8));
//     $token = random_bytes(32);

//     $url = "http://localhost/vanskor/index.php/create-new-password.php?selector=?" . $selector . "&validator=" . bin2hex($token);

//     $expires= date("U") + 1800;

//     require 'vanskor.php';

//     $userEmail = $_POST["email"];

//     $sql = "DELETE FROM pwdreset WHERE pwdReset_email=?";
//     $stmt = mysqli_stmt_init($conn);
//     if(!mysqli_stmt_prepare($stmt, $sql)){
//         echo "There was an error";
//         exit();
//     }
//     else{
//         mysqli_stmt_bind_param($stmt, "s", $userEmail);
//         mysqli_stmt_execute($stmt);
//     }
//     $sql = "INSERT INTO pwdreset (pwdReset_email, pwdResetSelector, pwdResetToken, pwdResetExpires) VALUES (?,?,?,?);";
//     $stmt = mysqli_stmt_init($conn);
//     if(!mysqli_stmt_prepare($stmt, $sql)){
//         echo "There was an error";
//         exit();
//     }
//     else{
//         $hashedToken = password_hash($token, PASSWORD_DEFAULT);
//         mysqli_stmt_bind_param($stmt, "ssss", $userEmail, $selector, $hashedToken, $expires);
//         mysqli_stmt_execute($stmt);

//     }

//     mysqli_stmt_close($stmt);
//     mysqli_close($conn);

//     $to = $userEmail;

//     $subject = "Reset your password for Vanskor";

//     $message = '<p>We received a password reset request. The link to reset your password is below if you made this request, 
//     if you did not make this request, you can ignore this email</p>';
//     $message .= '<p>Here is your password reset link: <br>';
//     $message .= '<a href "' . $url . '">' . $url . '</a></p>';

//     $headers = "FROM: Vankor <censored>\r\n";
//     $headers .= "Reply-To: censored \r\n";
    
//     $headers .= "Content-type: text/html\r\n";

//     mail($to, $subject, $message, $headers);

//     header("Location: forgot_password.php?reset=success");
// }
// else{
//     header("Location: index.php");
// }
?>

