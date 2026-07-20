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
      <div class="back-row">
        <a class="back-btn" href="index.php">&larr;</a>
        <div class="eyebrow">Best Dressed</div>
      </div>
      <h1>Choose a <em>winner</em></h1>
      <div class="sub">Tap vote next to your pick.</div>
    </div>

    <div class="scroll">
      <!-- One .nominee-row per person for this category. Duplicate this block per row, or loop it with PHP based on ?id= -->
      <div class="nominee-row">
        <div class="n-av">MC</div>
        <div class="n-info">
          <div class="n-name">Maya Chen</div>
          <div class="n-role">Maid of Honor</div>
          <div class="n-votes">3 votes</div>
        </div>
        <button class="n-vote-btn">Vote</button>
      </div>

      <div class="nominee-row voted">
        <div class="n-av">DO</div>
        <div class="n-info">
          <div class="n-name">David Okafor</div>
          <div class="n-role">Best Man</div>
          <div class="n-votes">5 votes</div>
        </div>
        <button class="n-vote-btn voted">Voted</button>
      </div>

      <div class="nominee-row">
        <div class="n-av">AP</div>
        <div class="n-info">
          <div class="n-name">Aanya Patel</div>
          <div class="n-role">Bridesmaid</div>
          <div class="n-votes">2 votes</div>
        </div>
        <button class="n-vote-btn">Vote</button>
      </div>

      <div class="nominee-row">
        <div class="n-av">LB</div>
        <div class="n-info">
          <div class="n-name">Liam Brooks</div>
          <div class="n-role">Groomsman</div>
          <div class="n-votes">1 vote</div>
        </div>
        <button class="n-vote-btn">Vote</button>
      </div>
    </div>

    <div class="tabbar">
      <a class="tab active" href="index.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-9.5-9C.5 7.5 3 3.5 7 3.5c2 0 3.5 1 5 2.5 1.5-1.5 3-2.5 5-2.5 4 0 6.5 4 4.5 8.5C19 16.5 12 21 12 21z"/></svg>
        <span>Vote</span><div class="dot"></div>
      </a>
      <?php if($_SESSION["email"] == "beedebugger000@gmail.com"): ?>
      <a class="tab" href="results.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12l1.5-7.5h15L21 12M3 12v7a1 1 0 001 1h16a1 1 0 001-1v-7M3 12h18"/></svg>
        <span>Results</span><div class="dot"></div>
      </a>
      <a class="tab" href="guests.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>
        <span>Guests</span><div class="dot"></div>
      </a>
      <a class="tab active" href="manage.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
        <span>Manage</span><div class="dot"></div>
      </a>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
