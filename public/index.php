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
<title><?=APP_NAME?> | Home</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<link href="../assets/css/vote.css" rel="stylesheet">
</head>
<body>

<div class="device">
  <div class="screen">
    <div class="topbar">
      <div class="topbar-row">
        <div>
          <div class="eyebrow"><?=APP_NAME?></div>
          <h1>Cast your <em>votes</em></h1>
          <div class="sub">Pick a winner in each category. <br/> <strong><?=$_SESSION["first_name"]?>, <?=$_SESSION["last_name"]?></strong> </div>
        </div>
        <div class="topbar-actions">
          <a class="donate-btn" href="donate.php">Donate</a>
          <a class="admin-link" href="logout.php">Log Out</a>
        </div>
      </div>
    </div>

    <div class="scroll">
      <div class="section-label">Join us</div>
      <!-- Ticket purchase card. Wire the button to your PHP checkout/payment endpoint. -->
      <div class="ticket-card">
        <div class="ticket-info">
          <h3>Reception Ticket</h3>
          <p><?=APP_NAME?></p>
          <div class="ticket-price"><?=$is_admin_account ? "Admin access" : "Ticket confirmed"?></div>
        </div>
        <?php if (!$is_admin_account): ?>
        <a class="ticket-btn" href="ticket.php">View receipt</a>
        <?php endif; ?>
      </div>

      <div class="section-label">Vote a category</div>
      <!-- One .cat-card per category. Duplicate this block per row, or loop it with PHP. -->
      <?php
        $getcat_stmt = mysqli_stmt_init($connect);
        $getcat_sql = "select cat_id, cat_name, cat_desc, cat_tag from categories order by cat_id desc";
        if (mysqli_stmt_prepare($getcat_stmt,$getcat_sql)):
          if (mysqli_stmt_execute($getcat_stmt)):
            $getcat_result = mysqli_stmt_get_result($getcat_stmt);
            if (mysqli_num_rows($getcat_result) > 0):
              while($getcat_fetch = mysqli_fetch_assoc($getcat_result)):

                // has this user voted for anyone in this category yet?
                $has_voted = false;
                $hasvoted_stmt = mysqli_stmt_init($connect);
                $hasvoted_sql = "select voter_id from votes where voter_id = ? and voted_cand_cat_name = ? limit 1";
                if (mysqli_stmt_prepare($hasvoted_stmt,$hasvoted_sql)):
                  if (mysqli_stmt_bind_param($hasvoted_stmt,"ss",$_SESSION["email"],$getcat_fetch["cat_name"])):
                    if (mysqli_stmt_execute($hasvoted_stmt)):
                      $hasvoted_result = mysqli_stmt_get_result($hasvoted_stmt);
                      $has_voted = mysqli_num_rows($hasvoted_result) > 0;
                    endif;
                  endif;
                endif;
      ?>
      <a class="cat-card" href="category.php?id=<?=$getcat_fetch["cat_id"]?>">
        <div class="cat-mono"><?=strtoupper($getcat_fetch["cat_tag"])?></div>
        <div class="cat-info">
          <h3><?=$getcat_fetch["cat_name"]?></h3>
          <p><?=$getcat_fetch["cat_desc"]?></p>
          <div class="cat-status<?php if($has_voted): ?> done<?php endif; ?>"><?=$has_voted ? "You voted" : "Not voted yet"?></div>
        </div>
        <div class="chev">&rsaquo;</div>
      </a>
      <?php
              endwhile;
            endif;
          endif;
        endif;
      ?>


      <div class="section-label">Our sponsors</div>
      <!-- CSS-only moving marquee, no JS. The list below is duplicated once so the loop is seamless -->
      <!-- One sponsor-card per sponsor inside each copy. Duplicate/loop both copies together with PHP. -->
      <div class="sponsor-marquee">
        <!-- components are in the ../assets/js/components/sponsers.js -->
      </div>
    </div>

    <div class="tabbar">
      <a class="tab active" href="index.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-9.5-9C.5 7.5 3 3.5 7 3.5c2 0 3.5 1 5 2.5 1.5-1.5 3-2.5 5-2.5 4 0 6.5 4 4.5 8.5C19 16.5 12 21 12 21z"/></svg>
        <span>Vote</span><div class="dot"></div>
      </a>
      <?php if(in_array($_SESSION["email"], $allowedUsers)): ?>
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

<script src="../assets/js/lib/react.js"></script>
<script src="../assets/js/lib/react-dom.js"></script>
<script src="../assets/js/lib/babel.js"></script>
<script src="../assets/js/components/sponsers.js" type="text/babel"></script>
</body>
</html>
<?php
  mysqli_stmt_close($getuserdata_stmt);
?>