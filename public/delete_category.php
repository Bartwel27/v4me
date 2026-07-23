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

    if (isset($_GET["id"])):
    if (is_numeric($_GET["id"])): 
      $category_id = (int)$_GET["id"];
      $qget_r_stmt = mysqli_stmt_init($connect);
      $qget_r_sql = "select * from categories where cat_id = ?";
      if (mysqli_stmt_prepare($qget_r_stmt,$qget_r_sql)) :
        if (mysqli_stmt_bind_param($qget_r_stmt,"i",$category_id)) :
          if (mysqli_stmt_execute($qget_r_stmt)) :
            $qget_r_result = mysqli_stmt_get_result($qget_r_stmt);
            if (mysqli_num_rows($qget_r_result) == 0) :
              _innerjs("manage.php","No result found for id ".$category_id);
              mysqli_stmt_close($qget_r_stmt);
              exit;
            else:
              $qget_r_fetch = mysqli_fetch_assoc($qget_r_result);

            endif;
          endif;
        endif;
      endif;

      // handle the delete before the HTML - no foreign keys on this schema, so votes and
      // candidates under this category have to be cleared out manually, in that order,
      // or they'd be left pointing at a cat_id that no longer exists
      if (isset($_POST["delete_category"])) {
        $del_votes_stmt = mysqli_stmt_init($connect);
        $del_votes_sql = "delete from votes where voted_cand_id in (select cand_id from candidates where cand_cat_id = ?)";
        if (mysqli_stmt_prepare($del_votes_stmt,$del_votes_sql)) {
          mysqli_stmt_bind_param($del_votes_stmt,"i",$category_id);
          mysqli_stmt_execute($del_votes_stmt);
          mysqli_stmt_close($del_votes_stmt);
        }

        $del_cand_stmt = mysqli_stmt_init($connect);
        $del_cand_sql = "delete from candidates where cand_cat_id = ?";
        if (mysqli_stmt_prepare($del_cand_stmt,$del_cand_sql)) {
          mysqli_stmt_bind_param($del_cand_stmt,"i",$category_id);
          mysqli_stmt_execute($del_cand_stmt);
          mysqli_stmt_close($del_cand_stmt);
        }

        $del_cat_stmt = mysqli_stmt_init($connect);
        $del_cat_sql = "delete from categories where cat_id = ?";
        if (mysqli_stmt_prepare($del_cat_stmt,$del_cat_sql)) {
          if (mysqli_stmt_bind_param($del_cat_stmt,"i",$category_id)) {
            if (mysqli_stmt_execute($del_cat_stmt)) {
              mysqli_stmt_close($del_cat_stmt);
              _innerjs("manage.php","Deleted ".$qget_r_fetch["cat_name"]." and everything in it");
              exit;
            }
          }
        }
      }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=APP_NAME?> | Delete Category</title>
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
      <div class="m-sub">This removes "<?=$qget_r_fetch["cat_name"]?>" and every nominee and vote inside it. This can't be undone.</div>

      <form action="delete_category.php?id=<?=$category_id?>" method="post">
        <button type="submit" name="delete_category" class="modal-btn" style="background:var(--rust);">Delete category</button>
      </form>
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