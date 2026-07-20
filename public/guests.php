<?php
  require "../dologin.php";
  require "../assets/php/config.php";

  if (empty($_SESSION["email"])) {
    _innerhtml("Your Session expired, Login again", "../");
    exit;
  }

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
  <div class="screen">
    <div class="topbar">
      <div class="eyebrow">22 invited</div>
      <h1>Who's <em>voted</em></h1>
      <div class="sub">Nudge anyone still on the fence.</div>
    </div>
    <a class="invite-btn" href="#">Copy invite link</a>
    <div class="scroll">
      <!-- One .guest-row per guest. Duplicate this block per row, or loop it with PHP. -->
      <div class="guest-row">
        <div class="g-av">MC</div>
        <div>
          <div class="g-name">Maya Chen</div>
          <div class="g-sub">Maid of Honor</div>
        </div>
        <div class="g-status voted">Voted</div>
      </div>
      <div class="guest-row">
        <div class="g-av">DO</div>
        <div>
          <div class="g-name">David Okafor</div>
          <div class="g-sub">Best Man</div>
        </div>
        <div class="g-status voted">Voted</div>
      </div>
      <div class="guest-row">
        <div class="g-av">TW</div>
        <div>
          <div class="g-name">Tom Whitfield</div>
          <div class="g-sub">College friend</div>
        </div>
        <div class="g-status pending">Pending</div>
      </div>
      <div class="guest-row">
        <div class="g-av">SM</div>
        <div>
          <div class="g-name">Sofia Marquez</div>
          <div class="g-sub">Aunt</div>
        </div>
        <div class="g-status pending">Pending</div>
      </div>
    </div>

    <div class="tabbar">
      <a class="tab" href="index.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-9.5-9C.5 7.5 3 3.5 7 3.5c2 0 3.5 1 5 2.5 1.5-1.5 3-2.5 5-2.5 4 0 6.5 4 4.5 8.5C19 16.5 12 21 12 21z"/></svg>
        <span>Vote</span><div class="dot"></div>
      </a>
      <?php if($_SESSION["email"] == "beedebugger000@gmail.com"): ?>
      <a class="tab" href="results.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12l1.5-7.5h15L21 12M3 12v7a1 1 0 001 1h16a1 1 0 001-1v-7M3 12h18"/></svg>
        <span>Results</span><div class="dot"></div>
      </a>
      <a class="tab active" href="guests.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>
        <span>Guests</span><div class="dot"></div>
      </a>
      <a class="tab" href="manage.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
        <span>Manage</span><div class="dot"></div>
      </a>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
