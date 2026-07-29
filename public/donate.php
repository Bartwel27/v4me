<?php
  require "../dologin.php";
  require "../assets/php/config.php";
  require "../assets/php/rate_limit.php";

    if (empty($_SESSION["email"])) {
      _innerhtml("Your Session expired, Login again", "../");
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

  include "../assets/php/pay_hundler.php";

  // print_r($_SESSION);


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=APP_NAME?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<link href="../assets/css/vote.css" rel="stylesheet">
</head>
<body>

<div class="device">
  <div class="screen" style="justify-content:flex-end;">
    <div class="modal-sheet">
      <div class="m-title">Chip in for the Support</div>
      <div class="m-sub">Every gift helps <?=APP_NAME?> pay for annual domain registration and monthly hosting fees.</div>

      <!-- Amount selection, no JS: radios + labels. Replace with your own PHP form action. -->
      <form action="zwiapay/index.php?amount=200" method="post">
        <div class="amt-grid">
          <input type="radio" name="amt" id="amt-20" value="200" checked>
          <label class="amt-label" for="amt-20">K200</label>
          <input type="radio" name="amt" id="amt-30" value="300">
          <label class="amt-label" for="amt-30">K300</label>
          <input type="radio" name="amt" id="amt-40" value="400">
          <label class="amt-label" for="amt-40">K400</label>
        </div>
        <button type="submit" class="modal-btn">Donate</button>
      </form>
      <a class="modal-cancel" href="index.php">Not right now</a>
    </div>
  </div>
</div>

</body>
</html>
