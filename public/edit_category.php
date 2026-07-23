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

      // handle the update before the HTML, so $qget_r_fetch below reflects the saved values on reload
      if (isset($_POST["update_category"])) {
        $cn = $_POST["category_name"];
        $cd = $_POST["category_desc"];
        $ct = $_POST["category_mono"];
        if (!empty($cn) && !empty($cd) && !empty($ct)) {
          $upt_cat_stmt = mysqli_stmt_init($connect);
          $upt_cat_sql = "update categories set cat_name = ?, cat_desc = ?, cat_tag = ? where cat_id = ?";
          if (mysqli_stmt_prepare($upt_cat_stmt,$upt_cat_sql)) {
            if (mysqli_stmt_bind_param($upt_cat_stmt,"sssi",$cn,$cd,$ct,$category_id)) {
              if (mysqli_stmt_execute($upt_cat_stmt)) {
                mysqli_stmt_close($upt_cat_stmt);

                // cat_name is duplicated into candidates.cand_cat_name and votes.voted_cand_cat_name -
                // both need to be updated too, or old rows keep pointing at the renamed category's old name

                $upt_cand_stmt = mysqli_stmt_init($connect);
                $upt_cand_sql = "update candidates set cand_cat_name = ? where cand_cat_id = ?";
                if (mysqli_stmt_prepare($upt_cand_stmt,$upt_cand_sql)) {
                  mysqli_stmt_bind_param($upt_cand_stmt,"si",$cn,$category_id);
                  mysqli_stmt_execute($upt_cand_stmt);
                  mysqli_stmt_close($upt_cand_stmt);
                }

                $upt_votes_stmt = mysqli_stmt_init($connect);
                $upt_votes_sql = "update votes set voted_cand_cat_name = ? where voted_cand_id in (select cand_id from candidates where cand_cat_id = ?)";
                if (mysqli_stmt_prepare($upt_votes_stmt,$upt_votes_sql)) {
                  mysqli_stmt_bind_param($upt_votes_stmt,"si",$cn,$category_id);
                  mysqli_stmt_execute($upt_votes_stmt);
                  mysqli_stmt_close($upt_votes_stmt);
                }

                // re-fetch so the form shows the freshly saved values
                $qget_r_fetch["cat_name"] = $cn;
                $qget_r_fetch["cat_desc"] = $cd;
                $qget_r_fetch["cat_tag"] = $ct;

                _innerjs("edit_category.php?id=$category_id","Updated successfully for ".$cn);
                exit;
              }
            }
          }
        } else {_innerjs("edit_category.php?id=$category_id","No field should be empty");}
      }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=APP_NAME?> | Edit Category</title>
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
        <a class="back-btn" href="manage.php">&larr;</a>
        <div class="eyebrow">Admin only</div>
      </div>
      <h1>Edit <em>category</em></h1>
      <div class="sub">Update the name, description, or tag.</div>
    </div>

    <div class="scroll">
      <form action="edit_category.php?id=<?=$category_id?>" method="post">
        <div style="padding:0 20px; display:flex; flex-direction:column; gap:10px;">
          <input type="text" name="category_name" value="<?=$qget_r_fetch["cat_name"]?>" placeholder="Category name" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
          <input type="text" name="category_desc" value="<?=$qget_r_fetch["cat_desc"]?>" placeholder="Short description" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
          <input type="text" name="category_mono" value="<?=$qget_r_fetch["cat_tag"]?>" placeholder="Two-letter tag" maxlength="2" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
        </div>
        <div style="padding:14px 20px 4px;">
          <button type="submit" name="update_category" class="modal-btn">Save changes</button>
        </div>
      </form>

      <a class="modal-cancel" href="manage.php">Cancel</a>
    </div>

    <div class="tabbar">
      <a class="tab" href="index.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-9.5-9C.5 7.5 3 3.5 7 3.5c2 0 3.5 1 5 2.5 1.5-1.5 3-2.5 5-2.5 4 0 6.5 4 4.5 8.5C19 16.5 12 21 12 21z"/></svg>
        <span>Vote</span><div class="dot"></div>
      </a>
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
    </div>
  </div>
</div>

</body>
</html>
<?php 
    endif;
  endif;
?>