<?php
include "../../dologin.php";
 
if (!isset($_SESSION["email"])) {
   _http_res(0,"../../");
   exit;
}

  $getuserdata_stmt = mysqli_stmt_init($connect);
  $getuserdata_sql = "select * from users where email_address = ?";
  if (mysqli_stmt_prepare($getuserdata_stmt,$getuserdata_sql)):
    if (mysqli_stmt_bind_param($getuserdata_stmt,"s",$_SESSION["email"])):
      if (mysqli_stmt_execute($getuserdata_stmt)):
        $getuserdata_result = mysqli_stmt_get_result($getuserdata_stmt);
        $getuserdata_fetch = mysqli_fetch_assoc($getuserdata_result);
        if (mysqli_num_rows($getuserdata_result) == 0):
          session_destroy();
          _innerjs("index.php","Your account has been reseted or deleted, try again");
          exit;
        endif;
        $_SESSION["user_id"] = $getuserdata_fetch["user_id"];
        $_SESSION["first_name"] = $getuserdata_fetch["first_name"];
        $_SESSION["last_name"] = $getuserdata_fetch["last_name"];
        $_SESSION["email"];
        $_SESSION["phone_number"] = $getuserdata_fetch["phone_number"];
        $_SESSION["isAgreed"] = $getuserdata_fetch["isAgreed"];
        if ($_SESSION["isAgreed"] != "1"):
          session_destroy();
          _innerjs("index.php","You did not agree to the T's and C's, your session will be erased now");
          exit;
        endif;
      endif;
    endif;
  endif;
// lenco_callback.php

$secretKey = 'fdd03039cdec3dd8f995fd0928a9a125d4db35da64544a7db9b98281ff3b7cc9';
$reference = $_GET['reference'] ?? '';

if (!$reference) {
    die("Missing reference.");
    echo "missing reference";
}

$apiUrl = "https://api.lenco.co/access/v2/collections/status/$reference";//https://api.lenco.co/access/v2

// Call Lenco API
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $secretKey"
]);
$response = curl_exec($ch);
curl_close($ch);

$responseData = json_decode($response, true);

if ($responseData['status'] && $responseData['data']['status'] === 'successful') {
    // Payment succeeded
    $amount = $responseData['data']['amount'];
    $txnId = $responseData['data']['lencoReference'];

    // Do something: save to DB, send email, etc.
    echo "Payment successful. Ref: $txnId, Amount: $amount";
    
    // send notification
    $notification = "You have succesfully purchased a music permission using the Lenco payment getway, please we advice you dont delete this notification, thank you.";
	$isread = "unread";
	$time = date("d M, Y - G:i");
	mysqli_query($connect, "insert into user_notifications (username, phone, notification, time, status) values ('$username','$phone','$notification','$time','$isread')");
	//mysqli_close($connect);
	
	// add one permission
	$val_stmt = mysqli_stmt_init($connect);
	mysqli_stmt_prepare($val_stmt, "insert into music_perm (phone_number) values (?)");
	mysqli_stmt_bind_param($val_stmt, "s", $phone);
	mysqli_stmt_execute($val_stmt);
	//mysqli_stmt_close($val_stmt);
	_http_res(0,"../profile.php");
	
} else {
    // Payment failed
    echo "Payment failed or pending.";
}


