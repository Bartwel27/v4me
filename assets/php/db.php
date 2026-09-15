<?php

// database configation
define("DB_HOST","localhost");
define("DB_USER","root");
define("DB_PASS","");
define("DB_NAME","vt4me");

$db = array(
    "host"=>DB_HOST,
    "user"=>DB_USER,
    "pass"=>DB_PASS,
    "name"=>DB_NAME
);

$connect = mysqli_connect($db["host"],$db["user"],$db["pass"],$db["name"]);
if (!$connect) {
    die("connect failed");
    exit();
}