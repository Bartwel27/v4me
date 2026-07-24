<?php
include "../../dologin.php";
include "../../assets/php/config.php";
include "../../assets/php/rate_limit.php";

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

// Secret key belongs in config.php, not hardcoded here - add this to config.php:
//   define("LENCO_SECRET_KEY", "your-real-secret-key");
$secretKey = LENCO_SECRET_KEY;
$reference = $_GET['reference'] ?? '';

if (!$reference) {
    _innerjs("index.php","Missing payment reference");
    exit;
}

$apiUrl = "https://api.lenco.co/access/v2/collections/status/$reference";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $secretKey"
]);
$response = curl_exec($ch);
$curl_error = curl_error($ch);
curl_close($ch);

if ($response === false) {
    // couldn't even reach Lenco - don't guess at a status, just report the failure
    _innerjs("index.php","Could not verify payment right now, please contact support with reference $reference");
    exit;
}

$responseData = json_decode($response, true);

if (!$responseData || !isset($responseData['status'])) {
    _innerjs("index.php","Could not verify payment right now, please contact support with reference $reference");
    exit;
}

$is_successful = ($responseData['status'] && $responseData['data']['status'] === 'successful');
$amount = $responseData['data']['amount'] ?? 0;
$currency = $responseData['data']['currency'] ?? 'ZMW';
$txnId = $responseData['data']['lencoReference'] ?? null;
$new_status = $is_successful ? 'successful' : 'failed';

// A pending row should already exist from when checkout was started (?reference=
// was generated client-side before Lenco even opened). Try to update that row first.
$upd_stmt = mysqli_stmt_init($connect);
$upd_sql = "update payments set status = ?, provider_reference = ?, amount_zmw = ?, currency = ? where reference = ?";
$affected_rows = 0;
if (mysqli_stmt_prepare($upd_stmt,$upd_sql)):
  if (mysqli_stmt_bind_param($upd_stmt,"ssdss",$new_status,$txnId,$amount,$currency,$reference)):
    if (mysqli_stmt_execute($upd_stmt)):
      $affected_rows = mysqli_stmt_affected_rows($upd_stmt);
    endif;
  endif;
endif;
mysqli_stmt_close($upd_stmt);

// No pending row found (checkout-start insert may not exist yet, or this reference
// is unknown to us) - insert a record now so nothing goes untracked.
if ($affected_rows === 0) {
  $amount_usd = CLIENT_AMOUNT_PAYMENT; // bind_param needs a real variable, not a constant

  $ins_stmt = mysqli_stmt_init($connect);
  $ins_sql = "insert into payments (reference, user_email, first_name, last_name, phone_number, amount_usd, amount_zmw, currency, status, provider_reference) values (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
  if (mysqli_stmt_prepare($ins_stmt,$ins_sql)):
    mysqli_stmt_bind_param(
      $ins_stmt,"sssssddsss",
      $reference,
      $_SESSION["email"],
      $_SESSION["first_name"],
      $_SESSION["last_name"],
      $_SESSION["phone_number"],
      $amount_usd,
      $amount,
      $currency,
      $new_status,
      $txnId
    );
    mysqli_stmt_execute($ins_stmt);
    mysqli_stmt_close($ins_stmt);
  endif;
}

if ($is_successful) {
    _innerjs("../","Payment successful! Reference: $txnId");
    exit;
} else {
    _innerjs("index.php","Payment failed or is still pending. Reference: $reference");
    exit;
}