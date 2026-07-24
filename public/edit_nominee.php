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
      $nominee_id = (int)$_GET["id"];
      $qget_r_stmt = mysqli_stmt_init($connect);
      $qget_r_sql = "select cand_id from candidates where cand_id = ?";
      if (mysqli_stmt_prepare($qget_r_stmt,$qget_r_sql)) :
        if (mysqli_stmt_bind_param($qget_r_stmt,"i",$nominee_id)) :
          if (mysqli_stmt_execute($qget_r_stmt)) :
            $qget_r_result = mysqli_stmt_get_result($qget_r_stmt);
            if (mysqli_num_rows($qget_r_result) == 0) :
              _innerjs("manage.php","No result found for id ".$nominee_id);
              mysqli_stmt_close($qget_r_stmt);
              exit;
            endif;
          endif;
        endif;
      endif;

      // Handle the update BEFORE rendering the form, so the fields below always
      // reflect the latest saved values (including the new category) on reload.
      if (isset($_POST["update_nominee"])) {
        $nc = $_POST["nominee_category"];
        $nn = $_POST["nominee_name"];
        $nr = $_POST["nominee_role"];
        if (!empty($nc) && !empty($nn) && !empty($nr)) {

          // cand_cat_name has to stay in sync with cand_cat_id whenever the category changes
          $cat_lookup_stmt = mysqli_stmt_init($connect);
          $cat_lookup_sql = "select cat_name from categories where cat_id = ?";
          $new_cat_name = "";
          if (mysqli_stmt_prepare($cat_lookup_stmt,$cat_lookup_sql)) {
            if (mysqli_stmt_bind_param($cat_lookup_stmt,"i",$nc)) {
              if (mysqli_stmt_execute($cat_lookup_stmt)) {
                $cat_lookup_result = mysqli_stmt_get_result($cat_lookup_stmt);
                $cat_lookup_fetch = mysqli_fetch_assoc($cat_lookup_result);
                $new_cat_name = $cat_lookup_fetch["cat_name"];
              }
            }
          }

          $stmt_update_cand = mysqli_stmt_init($connect);
          $sql_update_cand = "update candidates set cand_cat_id = ?, cand_cat_name = ?, cand_name = ?, cand_role = ? where cand_id = ?";
          if (mysqli_stmt_prepare($stmt_update_cand,$sql_update_cand)) {
              if (mysqli_stmt_bind_param($stmt_update_cand,"isssi",$nc,$new_cat_name,$nn,$nr,$nominee_id)) {
                if (mysqli_stmt_execute($stmt_update_cand)) {
                    mysqli_stmt_close($stmt_update_cand);

                    // voted_cand_name and voted_cand_cat_name are copies too - every past vote
                    // for this nominee needs to reflect their new name/category as well
                    $upt_votes_stmt = mysqli_stmt_init($connect);
                    $upt_votes_sql = "update votes set voted_cand_name = ?, voted_cand_cat_name = ? where voted_cand_id = ?";
                    if (mysqli_stmt_prepare($upt_votes_stmt,$upt_votes_sql)) {
                      mysqli_stmt_bind_param($upt_votes_stmt,"ssi",$nn,$new_cat_name,$nominee_id);
                      mysqli_stmt_execute($upt_votes_stmt);
                      mysqli_stmt_close($upt_votes_stmt);
                    }

                    _innerjs("edit_nominee.php?id=".$nominee_id,"updated");
                    exit;
                }
              }
          }
        } else {_innerjs("edit_nominee.php?id=".$nominee_id,"no field should be empty");}
      }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=APP_NAME?> | Edit Nominees</title>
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
      <h1>Edit <em>nominee</em></h1>
      <div class="sub">Update their name, role, or category.</div>
    </div>

    <div class="scroll">
      <form action="edit_nominee.php?id=<?=$nominee_id?>" method="post">
        <div style="padding:0 20px; display:flex; flex-direction:column; gap:10px;">
          <input type="hidden" name="nominee_id" value="<?=$nominee_id?>">

          <?php
            $stmt_getCQ = mysqli_stmt_init($connect);
            $sql_getCQ = "select cand_id, cand_cat_id, cand_name, cand_role from candidates where cand_id = ?";
            if (mysqli_stmt_prepare($stmt_getCQ,$sql_getCQ)):
              if (mysqli_stmt_bind_param($stmt_getCQ,"i", $nominee_id)):
                if (mysqli_stmt_execute($stmt_getCQ)):
                  $result_getCQ = mysqli_stmt_get_result($stmt_getCQ);
                  $fetch_getCQ = mysqli_fetch_assoc($result_getCQ);
                  $current_cat_id = $fetch_getCQ["cand_cat_id"];
          ?>
                  <select name="nominee_category" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
                  <?php
                    // ORDER BY (cat_id = current) DESC puts the nominee's current category first,
                    // without excluding or duplicating it further down the list.
                    $stmt_cats = mysqli_stmt_init($connect);
                    $sql_cats = "select cat_id, cat_name from categories order by (cat_id = ?) desc, cat_id desc";
                    if (mysqli_stmt_prepare($stmt_cats, $sql_cats)):
                      if (mysqli_stmt_bind_param($stmt_cats, "i", $current_cat_id)):
                        if (mysqli_stmt_execute($stmt_cats)):
                          $result_cats = mysqli_stmt_get_result($stmt_cats);
                          while ($fetch_cat = mysqli_fetch_assoc($result_cats)):
                            $is_current = ($fetch_cat["cat_id"] == $current_cat_id);
                  ?>
                            <option value="<?=$fetch_cat["cat_id"]?>"
                              <?php if($is_current): ?>disabled<?php endif; ?>
                            ><?=$fetch_cat["cat_name"]?><?php if($is_current): ?> (current)<?php endif; ?></option>
                  <?php
                          endwhile;
                          mysqli_stmt_close($stmt_cats);
                        endif;
                      endif;
                    endif;
                  ?>
                  </select>
                  <input type="text" name="nominee_name" value="<?=$fetch_getCQ["cand_name"]?>" placeholder="Nominee full name" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
                  <input type="text" name="nominee_role" value="<?=$fetch_getCQ["cand_role"]?>" placeholder="Relation" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
          <?php
                endif;
              endif;
            endif;
          ?>

        </div>
        <div style="padding:14px 20px 4px;">
          <button type="submit" name="update_nominee" class="modal-btn">Save changes</button>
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
      <a class="tab" href="payments.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
        <span>Payments</span><div class="dot"></div>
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