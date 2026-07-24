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
<title><?=APP_NAME?> | Results</title>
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
      <?php
        $cats_stmt = mysqli_query($connect, "select cat_id, cat_name from categories order by cat_id desc");
        while ($cat = mysqli_fetch_assoc($cats_stmt)):

          // every candidate in this category, with its live vote count, highest first
          $cand_stmt = mysqli_stmt_init($connect);
          $cand_sql = "select c.cand_id, c.cand_name,
                       (select count(*) from votes v where v.voted_cand_id = c.cand_id) as vote_count
                       from candidates c where c.cand_cat_id = ?
                       order by vote_count desc, c.cand_id asc";
          $cand_rows = array();
          if (mysqli_stmt_prepare($cand_stmt,$cand_sql)):
            if (mysqli_stmt_bind_param($cand_stmt,"i",$cat["cat_id"])):
              if (mysqli_stmt_execute($cand_stmt)):
                $cand_result = mysqli_stmt_get_result($cand_stmt);
                while ($row = mysqli_fetch_assoc($cand_result)):
                  $cand_rows[] = $row;
                endwhile;
              endif;
            endif;
          endif;

          if (count($cand_rows) == 0): continue; endif;

          $total_votes = 0;
          foreach ($cand_rows as $row) { $total_votes += (int)$row["vote_count"]; }
          if ($total_votes == 0) { $total_votes = 1; }

          $top3 = array_slice($cand_rows, 0, 3);
          $podium_order = array(
            isset($top3[1]) ? $top3[1] : null,
            isset($top3[0]) ? $top3[0] : null,
            isset($top3[2]) ? $top3[2] : null,
          );
          $podium_class = array("second","first","third");
          $podium_rank = array("2nd","1st","3rd");
      ?>
      <div class="results-cat">
        <div class="rc-title"><?=$cat["cat_name"]?></div>
      </div>

      <div class="podium">
        <?php foreach ($podium_order as $i => $p_row): if ($p_row === null) continue;
          $name_parts = explode(" ", trim($p_row["cand_name"]));
          $initials = "";
          foreach ($name_parts as $part) { if ($part !== "") $initials .= strtoupper($part[0]); }
        ?>
        <div class="p-col <?=$podium_class[$i]?>">
          <div class="p-av"><?=$initials?></div>
          <div class="p-name"><?=$p_row["cand_name"]?></div>
          <div class="p-votes"><?=$p_row["vote_count"]?> votes</div>
          <div class="bar"><div class="rank"><?=$podium_rank[$i]?></div></div>
        </div>
        <?php endforeach; ?>
      </div>

      <?php foreach ($cand_rows as $row):
        $pct = round(((int)$row["vote_count"] / $total_votes) * 100);
      ?>
      <div class="result-row">
        <div class="rr-top"><b><?=$row["cand_name"]?></b><span><?=$row["vote_count"]?> votes - <?=$pct?>%</span></div>
        <div class="rr-bar"><div class="rr-fill" style="width:<?=$pct?>%"></div></div>
      </div>
      <?php endforeach; ?>

      <div class="cat-divider"></div>
      <?php endwhile; ?>
    </div>

    <div class="tabbar">
      <a class="tab" href="index.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-9.5-9C.5 7.5 3 3.5 7 3.5c2 0 3.5 1 5 2.5 1.5-1.5 3-2.5 5-2.5 4 0 6.5 4 4.5 8.5C19 16.5 12 21 12 21z"/></svg>
        <span>Vote</span><div class="dot"></div>
      </a>
      <?php if(!in_array($_SESSION["email"],$allowedUsers)): ?>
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