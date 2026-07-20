<?php
  require "../dologin.php";
  require "../assets/php/config.php";

    if (empty($_SESSION["email"])) {
      _innerhtml("Your Session expired, Login again", "../");
      exit;
    }

    if(!in_array($_SESSION["email"], $allowedUsers)){
      header("Location: index.php");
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
  <div class="screen" style="justify-content:flex-end;">
    <div class="modal-sheet">
      <div class="m-title">Chip in for the honeymoon</div>
      <div class="m-sub">Every gift helps Sarah &amp; James get to Kyoto.</div>

      <!-- Amount selection, no JS: radios + labels. Replace with your own PHP form action. -->
      <form action="" method="post">
        <div class="amt-grid">
          <input type="radio" name="amt" id="amt-20" value="20" checked>
          <label class="amt-label" for="amt-20">$20</label>
          <input type="radio" name="amt" id="amt-30" value="30">
          <label class="amt-label" for="amt-30">$30</label>
          <input type="radio" name="amt" id="amt-40" value="40">
          <label class="amt-label" for="amt-40">$40</label>
        </div>
        <button type="submit" class="modal-btn">Donate</button>
      </form>
      <a class="modal-cancel" href="index.php">Not right now</a>
    </div>
  </div>
</div>

</body>
</html>
