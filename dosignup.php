<?php
require "assets/php/functions.php";
require "assets/php/db.php";

if (isset($_POST["createaccount"])) {
    $fname = trim($_POST["fname"]);
    $lname = trim($_POST["lname"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $pass = trim($_POST["password"]);
    $isAgreed = (isset($_POST["isAgreed"])) ? true : ((false || 0) ? 0 : false);

    if ($isAgreed == true) {
        if (!empty($fname) && !empty($lname) && !empty($email) && !empty($phone) && !empty($pass)) {
            if (strlen($fname) <= 30 && strlen($lname) <= 30) {
                if (strlen($email) <= 50 && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    if (strlen($phone) <= 10) {
                        if (strlen($pass) >= 8) {
                            $stmt_check = mysqli_stmt_init($connect);
                            $sql_check = "select email_address, phone_number from users where phone_number = ? or email_address = ?";
                            if (mysqli_stmt_prepare($stmt_check,$sql_check)) {
                                if (mysqli_stmt_bind_param($stmt_check,"ss",$phone,$email)) {
                                    if (mysqli_stmt_execute($stmt_check)) {
                                        $stmt_result = mysqli_stmt_get_result($stmt_check);
                                        if (mysqli_num_rows($stmt_result) == 0) {
                                            $create_stmt = mysqli_stmt_init($connect);
                                            $create_sql = "insert into users (`first_name`,`last_name`,`email_address`,`phone_number`,`password`,`isAgreed`) value (?,?,?,?,?,?)";
                                            $newpass = password_hash($pass,PASSWORD_DEFAULT);
                                            if (mysqli_stmt_prepare($create_stmt,$create_sql)) {
                                                $isAgreed="1";
                                                if (mysqli_stmt_bind_param($create_stmt,"ssssss", $fname,$lname,$email,$phone,$newpass,$isAgreed)) {
                                                    if (mysqli_stmt_execute($create_stmt)) {
                                                        mysqli_stmt_close($stmt_check);
                                                        mysqli_stmt_close($create_stmt);
                                                        _innerhtml("Account Created Successfully for <b>$fname</b>","index.php");
                                                    } else {_http_res(0,"signup.php");}
                                                } else {_http_res(0,"signup.php");}
                                            } else {_http_res(0,"signup.php");}
                                        } else {_innerjs("signup.php","This user already exists with maybe the email or phone number you provided please contact <a href='tel:0973077465'>admin</a> to get help");}
                                    } else {_http_res(0,"signup.php");}
                                } else {_http_res(0,"signup.php");}
                            } else {_http_res(0,"signup.php");}
                        } else {_innerjs("signup.php","Your Password is too short");}
                    } else {_innerjs("signup.php","Phone Number is invalid, please use a valid personal phone number");}
                } else {_innerjs("signup.php","Your email might be invalid or it has more than 50 characters, please use a valid working email");}
            } else {_innerjs("signup.php","First Name and Last Name should have 30 or less than characters");}
        } else {_innerjs("signup.php","No field should be empty to continue");}
    } else {_innerjs("signup.php","You have to Agree to the T's and C's first");}

}
