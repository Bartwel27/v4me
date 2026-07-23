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

  if (isset($_GET["id"])):
    if (is_numeric($_GET["id"])): 
      $nominee_id = (int)$_GET["id"];
      $qget_r_stmt = mysqli_stmt_init($connect);
      $qget_r_sql = "select * from candidates where cand_id = ?";
      if (mysqli_stmt_prepare($qget_r_stmt,$qget_r_sql)) :
        if (mysqli_stmt_bind_param($qget_r_stmt,"i",$nominee_id)) :
          if (mysqli_stmt_execute($qget_r_stmt)) :
            $qget_r_result = mysqli_stmt_get_result($qget_r_stmt);
            if (mysqli_num_rows($qget_r_result) == 0) :
              _innerjs("manage.php","No result found for id ".$nominee_id);
              mysqli_stmt_close($qget_r_stmt);
              exit;
            else:
              $qget_r_fetch = mysqli_fetch_assoc($qget_r_result);

            endif;
          endif;
        endif;
      endif;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=APP_NAME?> | Delete Nominees</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<link href="../assets/css/vote.css" rel="stylesheet">
</head>
<body>

<div class="device">
  <div class="screen" style="justify-content:flex-end;">
    <div class="modal-sheet">
      <div class="m-title">Delete this nominee?</div>
      <!-- Swap "Maya Chen" for the real nominee name matching ?id= -->
      <div class="m-sub">This removes "<?=$qget_r_fetch["cand_name"]?>" and every vote cast for them. This can't be undone.</div>

      <form action="delete_nominee.php?id=<?=$nominee_id?>" method="post">
        <input type="hidden" name="nominee_id" value="<?=$qget_r_fetch['cand_id']?>">
        <button type="submit" name="delete_nominee" class="modal-btn" style="background:var(--rust);">Delete nominee</button>
      </form>

      <?php
        if (isset($_POST["delete_nominee"])) {
          $delCand_stmt = mysqli_stmt_init($connect);
          $delCand_sql = array(
            "delete from candidates where cand_id = ?",
            "delete from votes where voted_cand_id = ?"
          );

          for ($count = 0; $count < count($delCand_sql); $count++) {
            if (mysqli_stmt_prepare($delCand_stmt,$delCand_sql[$count])) {
              if (mysqli_stmt_bind_param($delCand_stmt,"i",$qget_r_fetch["cand_id"])) {
                if (mysqli_stmt_execute($delCand_stmt)) {

                }
              }
            }
          }

          _innerjs("manage.php","deleted for ".$qget_r_fetch["cand_name"]." from ".$qget_r_fetch["cand_cat_name"]);
        }
      ?>

      <a class="modal-cancel" href="manage.php">Cancel</a>
    </div>
  </div>
</div>

</body>
</html>
<?php 
    endif;
  endif;
?>