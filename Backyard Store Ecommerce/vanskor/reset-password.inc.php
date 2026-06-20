<?php

    // if(isset($_POST["reset-password-submit"])){
    //     $selector = $_POST["selector"];
    //     $validator = $_POST["validator"];
    //     $password = $_POST["pwd"];
    //     $passwordRepeat = $_POST["pwd-repeat"];

    //     if(empty($password) || empty($passwordRepeat)){
    //         header("Location: create-new-password.php?newpwd=empty");
    //         exit();
    //     }else if($password !== $passwordRepeat){
    //         header("Location: create-new-password.php?newpwd=pwdnotsame");
    //         exit();
    //     }

    //     $currentDate = date("U");

    //     require 'vanskor.php';

    //     $sql = "SELECT * FROM pwdreset WHERE pwdResetSelector=? AND pwdResetExpires >= ";
    //     $stmt = mysqli_stmt_init($conn);

    //     if(!mysqli_stmt_prepare($stmt, $sql)){
    //         echo "There was an error";
    //         exit();
    //     }
    //     else{
    //         mysqli_stsmt_bind_param(,$stmt, "s", $selector);
    //         mysqli_stmt_execute($stmt);

    //         $result = mysqli_stmt_get_results($stmt);

    //         if(!$row == mysqli_fetch_assoc($result)){
    //             echo "You need to re-submit your request.";
    //             exit();
    //         }
    //         else{
    //             $tokenBin = hex2bin($validator);
    //             $tokenCheck = password_verify($tokenBin, $row["pwdResetToken"]);

    //             if($tokenCheck == false){
    //                 echo "You need to re-submit your request.";
    //                 exit();
    //             }
    //             else if($tokenCheck == true){
    //                 $tokenEmail = $row['pwdReset_email'];

    //                 $sql = "SELECT * FROM profile WHERE email=?;";
    //                 $stmt = mysqli_stmt_init($conn);

    //             if(!mysqli_stmt_prepare($stmt, $sql)){
    //                 echo "There was an error";
    //                 exit();
    //             }
    //             else{
    //                 mysqli_stmt_bind_param($stmt, "s", $tokenEmail);
    //                 mysqli_stmt_execute($stmt);
    //                 $result = mysqli_stmt_get_results($stmt);

    //         if(!$row == mysqli_fetch_assoc($result)){
    //             echo "There was an error!";
    //             exit();
    //         }
    //         else{
    //             $sql = "UPDATE profile SET passwordd=? WHERE email=?";
    //             $stmt = mysqli_stmt_init($conn);

    //             if(!mysqli_stmt_prepare($stmt, $sql)){
    //                 echo "There was an error";
    //                 exit();
    //             }
    //             else{
    //                 $newPwdHash = password_hash($password, PASSWORD_DEFAULT);
    //                 mysqli_stmt_bind_param($stmt, "ss", $newPwdHash, $tokenEmail);
    //                 mysqli_stmt_execute($stmt);

    //                 $sql = "DELETE FROM pwdreset WHERE pwdReset_email=?";
    //                 $stmt = mysqli_stmt_init($conn);
    //                 if(!mysqli_stmt_prepare($stmt, $sql)){
    //                     echo "There was an error";
    //                     exit();
    //                 }
    //                 else{
    //                     mysqli_stsmt_bind_param(,$stmt, "s", $tokenEmail);
    //                     mysqli_stmt_execute($stmt);
    //                     header("Location: index.php#login?newpwd=passwordupdated");
    //                 }
    //             }
    //         }
    //             }
    //        }
    //     }
    // }
    
    // else{
    //     header("Location: index.php");
    // }



?>