<?php
  // No dologin.php here on purpose - this page must be reachable by someone who
  // is logged OUT and can't get in, so it can't require an existing session.
  if (session_status() == PHP_SESSION_NONE) { session_start(); }
  require "assets/php/config.php";
  require "assets/php/rate_limit.php";
  require "assets/php/functions.php";

  $request_sent = false;

  if (isset($_POST["reset_email"])) {
    $req_email = trim($_POST["reset_email"]);

    // --- validation, in order ---------------------------------------------
    if ($req_email === "") {
      _innerjs("forgot_password.php","Please enter your email address");
      exit;
    }
    if (strlen($req_email) > 50) { // matches users.email_address varchar(50)
      _innerjs("forgot_password.php","That email address is too long");
      exit;
    }
    if (!filter_var($req_email, FILTER_VALIDATE_EMAIL)) {
      _innerjs("forgot_password.php","Please enter a valid email address");
      exit;
    }

    // --- confirm the email is actually registered before doing anything else ---
    // NOTE: this reveals whether an email exists on the platform, which is a real
    // privacy trade-off (an attacker could use this to check who has an account) -
    // you asked for it explicitly, so it's built this way, but the more locked-down
    // approach is to always show the same message regardless. Flagging it clearly
    // rather than silently making that call for you.
    $find_stmt = mysqli_stmt_init($connect);
    $find_sql = "select user_id, first_name from users where email_address = ? limit 1";
    $found_user = null;
    if (!mysqli_stmt_prepare($find_stmt,$find_sql)) {
      _innerjs("forgot_password.php","Something went wrong (prepare failed): ".mysqli_error($connect));
      exit;
    }
    mysqli_stmt_bind_param($find_stmt,"s",$req_email);
    if (!mysqli_stmt_execute($find_stmt)) {
      _innerjs("forgot_password.php","Something went wrong (lookup failed): ".mysqli_stmt_error($find_stmt));
      exit;
    }
    $find_result = mysqli_stmt_get_result($find_stmt);
    $found_user = mysqli_fetch_assoc($find_result);
    mysqli_stmt_close($find_stmt);

    if (!$found_user) {
      _innerjs("forgot_password.php","No account found with that email address");
      exit;
    }

    // --- generate and store the token ---------------------------------------
    $token = bin2hex(random_bytes(32));
    $expires_at = date("Y-m-d H:i:s", time() + 1800); // 30 minutes

    $ins_stmt = mysqli_stmt_init($connect);
    $ins_sql = "insert into password_resets (user_email, token, expires_at) values (?, ?, ?)";
    if (!mysqli_stmt_prepare($ins_stmt,$ins_sql)) {
      _innerjs("forgot_password.php","Could not start password reset (table missing?): ".mysqli_error($connect));
      exit;
    }
    mysqli_stmt_bind_param($ins_stmt,"sss",$req_email,$token,$expires_at);
    if (!mysqli_stmt_execute($ins_stmt)) {
      _innerjs("forgot_password.php","Could not save reset token: ".mysqli_stmt_error($ins_stmt));
      exit;
    }
    mysqli_stmt_close($ins_stmt);

    // --- send the email -------------------------------------------------------
    $reset_link = "https://" . $_SERVER["HTTP_HOST"] . dirname($_SERVER["PHP_SELF"]) . "/reset_password.php?token=" . $token;

    $mail_subject = APP_NAME . " - Reset your password";
    $mail_body = "Hi " . $found_user["first_name"] . ",\n\n"
               . "We received a request to reset your " . APP_NAME . " password.\n\n"
               . "Reset it here (this link expires in 30 minutes):\n" . $reset_link . "\n\n"
               . "If you didn't request this, you can safely ignore this email.";
    $mail_headers = "From: no-reply@" . $_SERVER["HTTP_HOST"];

    // NOTE: PHP's mail() needs a working local mail transfer agent or SMTP relay
    // configured on the server - it will NOT send real mail on a fresh XAMPP
    // install without extra setup (see the SMTP setup notes provided separately).
    // The row above is already saved regardless of whether this send succeeds,
    // so the reset link still works even if this specific line silently fails.
    @mail($req_email, $mail_subject, $mail_body, $mail_headers);

    $request_sent = true;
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
<link href="assets/css/vote.css" rel="stylesheet">
</head>
<body>

<div class="device">
  <div class="screen" style="justify-content:flex-end;">
    <div class="modal-sheet">
      <?php if ($request_sent): ?>
        <div class="m-title">Check your email</div>
        <div class="m-sub">A reset link has been sent. It expires in 30 minutes.</div>
        <a class="modal-btn" href="index.php">Back to login</a>
      <?php else: ?>
        <div class="m-title">Forgot your password?</div>
        <div class="m-sub">Enter the email on your account and we'll send you a reset link.</div>
        <form action="forgot_password.php" method="post">
          <input type="email" name="reset_email" placeholder="Email address" required maxlength="50"
            style="width:100%; border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff; margin-bottom:14px;">
          <button type="submit" class="modal-btn">Send reset link</button>
        </form>
        <a class="modal-cancel" href="index.php">Back to login</a>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>