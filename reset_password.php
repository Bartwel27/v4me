<?php
  // Also no dologin.php here - the whole point is this works while logged out.
  if (session_status() == PHP_SESSION_NONE) { session_start(); }
  require "assets/php/config.php";
  require "assets/php/rate_limit.php";

  $token = isset($_GET["token"]) ? trim($_GET["token"]) : "";
  $token_valid = false;
  $reset_row = null;

  // a real token is always 64 lowercase hex characters (bin2hex of 32 random
  // bytes) - reject anything else before it ever touches the database
  if (!empty($token) && preg_match('/^[a-f0-9]{64}$/', $token)) {
    $check_stmt = mysqli_stmt_init($connect);
    $check_sql = "select reset_id, user_email, expires_at, used from password_resets where token = ? limit 1";
    if (!mysqli_stmt_prepare($check_stmt,$check_sql)) {
      _innerjs("forgot_password.php","Something went wrong checking your link: ".mysqli_error($connect));
      exit;
    }
    mysqli_stmt_bind_param($check_stmt,"s",$token);
    if (!mysqli_stmt_execute($check_stmt)) {
      _innerjs("forgot_password.php","Something went wrong checking your link: ".mysqli_stmt_error($check_stmt));
      exit;
    }
    $check_result = mysqli_stmt_get_result($check_stmt);
    $reset_row = mysqli_fetch_assoc($check_result);
    mysqli_stmt_close($check_stmt);

    if ($reset_row && $reset_row["used"] == "0" && strtotime($reset_row["expires_at"]) > time()) {
      $token_valid = true;
    }
  }

  $password_updated = false;

  if ($token_valid && isset($_POST["new_password"])) {
    $new_password = $_POST["new_password"];
    $confirm_password = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";

    // --- password validation, in order --------------------------------------
    if ($new_password === "" || $confirm_password === "") {
      _innerjs("reset_password.php?token=".$token,"No field should be empty");
      exit;
    }
    if (strlen($new_password) < 8) {
      _innerjs("reset_password.php?token=".$token,"Password must be at least 8 characters");
      exit;
    }
    if (strlen($new_password) > 200) { // matches users.password varchar(200)
      _innerjs("reset_password.php?token=".$token,"Password is too long");
      exit;
    }
    if ($new_password !== $confirm_password) {
      _innerjs("reset_password.php?token=".$token,"Passwords do not match");
      exit;
    }
    if (!preg_match('/[A-Za-z]/', $new_password) || !preg_match('/[0-9]/', $new_password)) {
      _innerjs("reset_password.php?token=".$token,"Password must include at least one letter and one number");
      exit;
    }

    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);

    $upd_stmt = mysqli_stmt_init($connect);
    $upd_sql = "update users set password = ? where email_address = ?";
    if (!mysqli_stmt_prepare($upd_stmt,$upd_sql)) {
      _innerjs("reset_password.php?token=".$token,"Could not update password: ".mysqli_error($connect));
      exit;
    }
    mysqli_stmt_bind_param($upd_stmt,"ss",$new_hash,$reset_row["user_email"]);
    if (!mysqli_stmt_execute($upd_stmt)) {
      _innerjs("reset_password.php?token=".$token,"Could not update password: ".mysqli_stmt_error($upd_stmt));
      exit;
    }
    mysqli_stmt_close($upd_stmt);

    // burn the token immediately so it can never be reused, even if someone
    // finds the link again later
    $burn_stmt = mysqli_stmt_init($connect);
    $burn_sql = "update password_resets set used = '1' where reset_id = ?";
    if (mysqli_stmt_prepare($burn_stmt,$burn_sql)) :
      mysqli_stmt_bind_param($burn_stmt,"i",$reset_row["reset_id"]);
      mysqli_stmt_execute($burn_stmt);
    endif;
    mysqli_stmt_close($burn_stmt);

    $password_updated = true;
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=APP_NAME?> | Reset password</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<link href="../assets/css/vote.css" rel="stylesheet">
</head>
<body>

<div class="device">
  <div class="screen" style="justify-content:flex-end;">
    <div class="modal-sheet">
      <?php if ($password_updated): ?>
        <div class="m-title">Password updated</div>
        <div class="m-sub">You can now log in with your new password.</div>
        <a class="modal-btn" href="../">Go to login</a>
      <?php elseif ($token_valid): ?>
        <div class="m-title">Choose a new password</div>
        <div class="m-sub">At least 8 characters, with at least one letter and one number.</div>
        <form action="reset_password.php?token=<?=htmlspecialchars($token)?>" method="post">
          <input type="password" name="new_password" placeholder="New password" required minlength="8"
            style="width:100%; border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff; margin-bottom:10px;">
          <input type="password" name="confirm_password" placeholder="Confirm new password" required minlength="8"
            style="width:100%; border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff; margin-bottom:14px;">
          <button type="submit" class="modal-btn">Update password</button>
        </form>
      <?php else: ?>
        <div class="m-title">Link expired or invalid</div>
        <div class="m-sub">This reset link is no longer valid - it may have already been used, or it's older than 30 minutes.</div>
        <a class="modal-btn" href="forgot_password.php">Request a new link</a>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>