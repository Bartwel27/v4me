<?php
require "assets/php/functions.php";
require "assets/php/db.php";
session_start();

if (isset($_POST["login"])) {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (!empty($email) && !empty($password)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $stmt_check = mysqli_stmt_init($connect);
            $sql_check = "select email_address, password from users where email_address = ?";
            if (mysqli_stmt_prepare($stmt_check,$sql_check)) {
                if (mysqli_stmt_bind_param($stmt_check,"s",$email)) {
                    if (mysqli_stmt_execute($stmt_check)) {
                        $stmt_results = mysqli_stmt_get_result($stmt_check);
                        $fetchdt = mysqli_fetch_assoc($stmt_results);
                        if (mysqli_num_rows($stmt_results) == 1) {
                            $dbpass = $fetchdt["password"];
                            if (password_verify($password,$dbpass)) {
                                $_SESSION["email"] = $email;
                                header("LOCATION: public/?LoggedInSuccessully");
                            } else {_innerjs("index.php","Wrong Password or Email Address");}
                        } else {_innerjs("index.php","Result not found for $email");}
                    } else {_http_res(0,"index.php");}
                } else {_http_res(0,"index.php");}
            } else {_http_res(0,"index.php");}
        } else {_innerjs("index.php","This email is not valid please use a personal valid email");}
    } else {_innerjs("index.php","No field should be empty to continue");}

}