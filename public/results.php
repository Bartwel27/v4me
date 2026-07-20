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
      <div class="eyebrow">Live standings</div>
      <h1>Current <em>leaders</em></h1>
      <div class="sub">Updates the moment a guest votes.</div>
    </div>

    <div class="scroll">
      <!-- One block like this per category. Duplicate it, or loop it with PHP. -->
      <div class="results-cat">
        <div class="rc-title">Best Dressed</div>
      </div>
      <div class="podium">
        <div class="p-col second">
          <div class="p-av">DO</div>
          <div class="p-name">David Okafor</div>
          <div class="p-votes">5 votes</div>
          <div class="bar"><div class="rank">2nd</div></div>
        </div>
        <div class="p-col first">
          <div class="p-av">MC</div>
          <div class="p-name">Maya Chen</div>
          <div class="p-votes">8 votes</div>
          <div class="bar"><div class="rank">1st</div></div>
        </div>
        <div class="p-col third">
          <div class="p-av">AP</div>
          <div class="p-name">Aanya Patel</div>
          <div class="p-votes">2 votes</div>
          <div class="bar"><div class="rank">3rd</div></div>
        </div>
      </div>

      <div class="result-row">
        <div class="rr-top"><b>Maya Chen</b><span>8 votes - 50%</span></div>
        <div class="rr-bar"><div class="rr-fill" style="width:50%"></div></div>
      </div>
      <div class="result-row">
        <div class="rr-top"><b>David Okafor</b><span>5 votes - 31%</span></div>
        <div class="rr-bar"><div class="rr-fill" style="width:31%"></div></div>
      </div>
      <div class="result-row">
        <div class="rr-top"><b>Aanya Patel</b><span>2 votes - 13%</span></div>
        <div class="rr-bar"><div class="rr-fill" style="width:13%"></div></div>
      </div>
      <div class="result-row">
        <div class="rr-top"><b>Liam Brooks</b><span>1 vote - 6%</span></div>
        <div class="rr-bar"><div class="rr-fill" style="width:6%"></div></div>
      </div>

      <div class="cat-divider"></div>
    </div>

    <div class="tabbar">
      <a class="tab" href="index.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-9.5-9C.5 7.5 3 3.5 7 3.5c2 0 3.5 1 5 2.5 1.5-1.5 3-2.5 5-2.5 4 0 6.5 4 4.5 8.5C19 16.5 12 21 12 21z"/></svg>
        <span>Vote</span><div class="dot"></div>
      </a>
      <?php if($_SESSION["email"] == "beedebugger000@gmail.com"): ?>
      <a class="tab active" href="results.php">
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
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
