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
<title><?=APP_NAME?> | Tickets</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<link href="../assets/css/vote.css" rel="stylesheet">
</head>
<body>

<div class="device">
  <div class="screen">
    <div class="topbar">
      <div class="back-row">
        <a class="back-btn" href="index.php">&larr;</a>
        <div class="eyebrow">Online Ticket unavailable (buy a physical <a href="https://wa.me/260774219389?text=Hello i want to buy a physical ticket, kindly asking for your assistance, thank you.">ticket</a>)</div>
      </div>
      <h1>Reserve your <em>seat</em></h1>
      <div class="sub"><?=APP_NAME?></div>
    </div>

    <div class="scroll">
      <div class="section-label">Ticket type</div>
      <form action="" method="post">
        <div class="amt-grid" style="grid-template-columns:1fr; gap:10px; padding:0 20px;">
          <input type="radio" name="ticket_type" id="tt-single" value="single" checked>
          <?php if(false): ?>
          <label class="amt-label" for="tt-single" style="display:flex; justify-content:space-between; padding:14px 16px; font-size:14px;">
            <span>Single guest</span><span>K85</span>
          </label>

          <input type="radio" name="ticket_type" id="tt-plus" value="plus_one">
          <label class="amt-label" for="tt-plus" style="display:flex; justify-content:space-between; padding:14px 16px; font-size:14px;">
            <span>Guest + one</span><span>K160</span>
          </label>

          <input type="radio" name="ticket_type" id="tt-table" value="table">
          <label class="amt-label" for="tt-table" style="display:flex; justify-content:space-between; padding:14px 16px; font-size:14px;">
            <span>Full table (8)</span><span>K600</span>
          </label>

          <?php else: ?>
            <center>
              <p style="color:grey;font-size:12px;margin-top:20px;margin-bottom:20px;">online tickets unavailable for now <a href="https://wa.me/260774219389?text=Hello i want to buy a physical ticket, kindly asking for your assistance, thank you.">check for physical ticket</a></p>
            </center>
          <?php endif ?>

        </div>

        <div class="section-label">Guest details (auto fill)</div>
        <div style="padding:0 20px; display:flex; flex-direction:column; gap:10px;">
          <input type="text" name="guest_name" placeholder="Full name" value="<?=$_SESSION["first_name"].' '.$_SESSION["last_name"]?>" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
          <input type="email" name="guest_email" placeholder="Email address" value="<?=$_SESSION["email"]?>" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
        </div>

        <div style="padding:18px 20px 6px;">
          <button type="submit" class="modal-btn">Continue to payment</button>
        </div>
      </form>
      <a class="modal-cancel" href="index.php">Not right now</a>
    </div>

    <div class="tabbar">
      <a class="tab" href="index.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-9.5-9C.5 7.5 3 3.5 7 3.5c2 0 3.5 1 5 2.5 1.5-1.5 3-2.5 5-2.5 4 0 6.5 4 4.5 8.5C19 16.5 12 21 12 21z"/></svg>
        <span>Vote</span><div class="dot"></div>
      </a>
      <?php if(in_array($_SESSION["email"],$allowedUsers)): ?>
      <a class="tab" href="results.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12l1.5-7.5h15L21 12M3 12v7a1 1 0 001 1h16a1 1 0 001-1v-7M3 12h18"/></svg>
        <span>Results</span><div class="dot"></div>
      </a>
      <a class="tab" href="guests.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>
        <span>Guests</span><div class="dot"></div>
      </a>
      <a class="tab" href="manage.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
        <span>Manage</span><div class="dot"></div>
      </a>
      <a class="tab" href="payments.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
        <span>Payments</span><div class="dot"></div>
      </a>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>