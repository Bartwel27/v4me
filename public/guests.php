<?php
  require "../dologin.php";
  require "../assets/php/config.php";

  if (empty($_SESSION["email"])) {
    _innerhtml("Your Session expired, Login again", "../");
    exit;
  }

  if (!in_array($_SESSION["email"],$allowedUsers)):
    header("Location: index.php");
    exit;
  endif;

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

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=APP_NAME?> | Guests</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<link href="../assets/css/vote.css" rel="stylesheet">
</head>
<body>

<div class="device">
  <div class="screen">
    <div class="topbar">
      <div class="eyebrow">Guests</div>
      <h1>Who's <em>voted</em></h1>
      <div class="sub">Nudge anyone still on the fence.</div>
    </div>
    <a class="invite-btn" href="<?=APP_LINK?>">Copy invite link</a>
    <div class="scroll">
      <div class="section-label">Guest list</div>
      <?php
        $guests_result = mysqli_query($connect, "select user_id, first_name, last_name, email_address from users order by user_id desc");
        while ($guest = mysqli_fetch_assoc($guests_result)):

          $name_parts = array($guest["first_name"], $guest["last_name"]);
          $initials = "";
          foreach ($name_parts as $part) { if (trim($part) !== "") $initials .= strtoupper($part[0]); }

          $voted_stmt = mysqli_stmt_init($connect);
          $voted_sql = "select voter_id from votes where voter_id = ? limit 1";
          $has_voted = false;
          if (mysqli_stmt_prepare($voted_stmt,$voted_sql)):
            if (mysqli_stmt_bind_param($voted_stmt,"s",$guest["email_address"])):
              if (mysqli_stmt_execute($voted_stmt)):
                $voted_result = mysqli_stmt_get_result($voted_stmt);
                $has_voted = mysqli_num_rows($voted_result) > 0;
              endif;
            endif;
          endif;
      ?>
      <div class="guest-row">
        <div class="g-av"><?=$initials?></div>
        <div>
          <div class="g-name"><?=$guest["first_name"]." ".$guest["last_name"]?></div>
          <div class="g-sub"><?=$guest["email_address"]?></div>
        </div>
        <div class="g-status <?=$has_voted ? "voted" : "pending"?>"><?=$has_voted ? "Voted" : "Pending"?></div>
      </div>
      <?php endwhile; ?>

      <div class="section-label">Voting activity</div>
      <!-- every individual vote cast, most recently added first -->
      <table class="data-table">
        <thead>
          <tr>
            <th>Voter</th>
            <th>Category</th>
            <th>Voted for</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $activity_result = mysqli_query($connect, "select voter_id, voted_cand_name, voted_cand_cat_name from votes order by voter_id desc");
            if ($activity_result && mysqli_num_rows($activity_result) > 0):
              while ($vote_row = mysqli_fetch_assoc($activity_result)):

                // voter_id stores an email, so match it against email_address - not user_id
                $getname_stmt = mysqli_stmt_init($connect);
                $getname_sql = "select first_name, last_name from users where email_address = ?";
                $getnamef = array("first_name" => "", "last_name" => "");
                if (mysqli_stmt_prepare($getname_stmt,$getname_sql)):
                  if (mysqli_stmt_bind_param($getname_stmt,"s",$vote_row["voter_id"])):
                    if (mysqli_stmt_execute($getname_stmt)):
                      $getname_result = mysqli_stmt_get_result($getname_stmt);
                      $found_name = mysqli_fetch_assoc($getname_result);
                      if ($found_name) { $getnamef = $found_name; }
                    endif;
                  endif;
                endif;
          ?>
          <tr>
            <td class="dt-category"><?=$vote_row["voter_id"]?><br/>
              <span style="font-size:10px;font-weight:light;"><?php echo $getnamef["first_name"]." ".$getnamef["last_name"];?></span>
            </td>
            <td><?=$vote_row["voted_cand_cat_name"]?></td>
            <td><?=$vote_row["voted_cand_name"]?></td>
          </tr>
          <?php
              endwhile;
            else:
          ?>
          <tr><td colspan="3" style="text-align:center; color:rgba(43,38,32,0.4);">No votes cast yet</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="tabbar">
      <a class="tab" href="index.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-9.5-9C.5 7.5 3 3.5 7 3.5c2 0 3.5 1 5 2.5 1.5-1.5 3-2.5 5-2.5 4 0 6.5 4 4.5 8.5C19 16.5 12 21 12 21z"/></svg>
        <span>Vote</span><div class="dot"></div>
      </a>
      <?php if(!in_array($_SESSION["email"],$allowedUsers)): ?>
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
      <a class="tab" href="payments.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
        <span>Payments</span><div class="dot"></div>
      </a>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>