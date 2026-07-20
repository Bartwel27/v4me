<?php
  require "../dologin.php";
  require "../assets/php/config.php";

  if($_SESSION["email"] != "beedebugger000@gmail.com"){
    header("Location: index.php");
    exit;
  }

  // $_GET["id"] tells you which category to load and confirm-delete below.
  // $cat_id = (int)$_GET["id"];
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
      <div class="m-title">Delete this category?</div>
      <!-- Swap "Best Dressed" for the real category name matching ?id= -->
      <div class="m-sub">This removes "Best Dressed" and every nominee and vote inside it. This can't be undone.</div>

      <!-- Point this form's action at your real delete handler -->
      <form action="manage.php" method="post">
        <input type="hidden" name="category_id" value="">
        <button type="submit" name="delete_category" class="modal-btn" style="background:var(--rust);">Delete category</button>
      </form>
      <a class="modal-cancel" href="manage.php">Cancel</a>
    </div>
  </div>
</div>

</body>
</html>
