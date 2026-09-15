<?php
  require "../dologin.php";
  require "../assets/php/config.php";
  require "../assets/php/rate_limit.php";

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
      $user_id = (int)$_GET["id"];
      $qget_r_stmt = mysqli_stmt_init($connect);
      $qget_r_sql = "select * from users where user_id = ?";
      if (mysqli_stmt_prepare($qget_r_stmt,$qget_r_sql)) :
        if (mysqli_stmt_bind_param($qget_r_stmt,"i",$user_id)) :
          if (mysqli_stmt_execute($qget_r_stmt)) :
            $qget_r_result = mysqli_stmt_get_result($qget_r_stmt);
            if (mysqli_num_rows($qget_r_result) == 0) :
              _innerjs("manage.php","No result found for id ".$user_id);
              mysqli_stmt_close($qget_r_stmt);
              exit;
            else:
              $qget_r_fetch = mysqli_fetch_assoc($qget_r_result);

            endif;
          endif;
        endif;
      endif;

      // handle the update before the HTML, so the fields below reflect the saved values on reload
      if (isset($_POST["update_user"])) {
        $uf = trim($_POST["user_first_name"]);
        $ul = trim($_POST["user_last_name"]);
        $ue = trim($_POST["user_email"]);
        $up = trim($_POST["user_phone"]);
        $new_pw = $_POST["user_password"]; // left blank = keep the current password

        if (!empty($uf) && !empty($ul) && !empty($ue) && !empty($up)) {
          if (!empty($new_pw)) {
            $hashed_pw = password_hash($new_pw, PASSWORD_DEFAULT);
            $upt_user_stmt = mysqli_stmt_init($connect);
            $upt_user_sql = "update users set first_name = ?, last_name = ?, email_address = ?, phone_number = ?, password = ? where user_id = ?";
            if (mysqli_stmt_prepare($upt_user_stmt,$upt_user_sql)) {
              mysqli_stmt_bind_param($upt_user_stmt,"sssssi",$uf,$ul,$ue,$up,$hashed_pw,$user_id);
            }
          } else {
            $upt_user_stmt = mysqli_stmt_init($connect);
            $upt_user_sql = "update users set first_name = ?, last_name = ?, email_address = ?, phone_number = ? where user_id = ?";
            if (mysqli_stmt_prepare($upt_user_stmt,$upt_user_sql)) {
              mysqli_stmt_bind_param($upt_user_stmt,"ssssi",$uf,$ul,$ue,$up,$user_id);
            }
          }

          if (mysqli_stmt_execute($upt_user_stmt)) {
            mysqli_stmt_close($upt_user_stmt);

            $qget_r_fetch["first_name"] = $uf;
            $qget_r_fetch["last_name"] = $ul;
            $qget_r_fetch["email_address"] = $ue;
            $qget_r_fetch["phone_number"] = $up;

            _innerjs("edit_user.php?id=$user_id","Updated successfully for ".$uf." ".$ul);
            exit;
          }
        } else {_innerjs("edit_user.php?id=$user_id","No field should be empty");}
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
        <a class="back-btn" href="manage.php">&larr;</a>
        <div class="eyebrow">Admin only</div>
      </div>
      <h1>Edit <em>user</em></h1>
      <div class="sub">Update their details. Leave password blank to keep it unchanged.</div>
    </div>

    <div class="scroll">
      <form action="edit_user.php?id=<?=$user_id?>" method="post">
        <div style="padding:0 20px; display:flex; flex-direction:column; gap:10px;">
          <input type="text" name="user_first_name" value="<?=$qget_r_fetch["first_name"]?>" placeholder="First name" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
          <input type="text" name="user_last_name" value="<?=$qget_r_fetch["last_name"]?>" placeholder="Last name" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
          <input type="email" name="user_email" value="<?=$qget_r_fetch["email_address"]?>" placeholder="Email address" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
          <input type="text" name="user_phone" value="<?=$qget_r_fetch["phone_number"]?>" placeholder="Phone number" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
          <input type="password" name="user_password" placeholder="New password (leave blank to keep current)" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
        </div>
        <div style="padding:14px 20px 4px;">
          <button type="submit" name="update_user" class="modal-btn">Save changes</button>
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