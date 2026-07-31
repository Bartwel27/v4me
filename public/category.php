<?php
  require "../dologin.php";
  require "../assets/php/config.php";
  require "../assets/php/rate_limit.php";

  if (empty($_SESSION["email"])) {
      _innerhtml("Your Session expired, Login again", "../");
    exit;
  }

  if (isset($_GET["id"])):
    if (is_numeric($_GET["id"])): 
      $category_and_candidate_id = (int)$_GET["id"];
      $voter_id = $_SESSION["email"];
      $is_admin = isset($allowedUsers) && in_array($voter_id, $allowedUsers);

      $qget_r_stmt = mysqli_stmt_init($connect);
      $qget_r_sql = "select * from categories where cat_id = ?";
      if (mysqli_stmt_prepare($qget_r_stmt,$qget_r_sql)) :
        if (mysqli_stmt_bind_param($qget_r_stmt,"i",$category_and_candidate_id)) :
          if (mysqli_stmt_execute($qget_r_stmt)) :
            $qget_r_result = mysqli_stmt_get_result($qget_r_stmt);
            if (mysqli_num_rows($qget_r_result) == 0) :
              _innerjs("manage.php","No result found for id ".$category_and_candidate_id);
              mysqli_stmt_close($qget_r_stmt);
              exit;
            else:
              $qget_r_fetch = mysqli_fetch_assoc($qget_r_result);
            endif;
          endif;
        endif;
      endif;

      // cast a vote - a voter can vote for the same nominee again the NEXT day,
      // but only once per nominee per day, and never more than MAX_VOTES_PER_NOMINEE
      // total for that one nominee.
      define("DAILY_VOTE_LIMIT", 10);
      define("MAX_VOTES_PER_NOMINEE", 10);

      if (isset($_POST["cast_vote"])) {
        $voted_cand_id = (int)$_POST["cand_id"];
        $voted_cand_name = $_POST["cand_name"];
        $voted_cand_cat_name = $qget_r_fetch["cat_name"];

        // overall daily vote limit - counts every vote this voter has cast today, across
        // all categories and candidates. Admins are exempt, same as elsewhere.
        if (!$is_admin) {
          $daily_stmt = mysqli_stmt_init($connect);
          $daily_sql = "select count(*) as total from votes where voter_id = ? and date(cast_at) = curdate()";
          $daily_count = 0;
          if (mysqli_stmt_prepare($daily_stmt,$daily_sql)) :
            if (mysqli_stmt_bind_param($daily_stmt,"s",$voter_id)) :
              if (mysqli_stmt_execute($daily_stmt)) :
                $daily_result = mysqli_stmt_get_result($daily_stmt);
                $daily_fetch = mysqli_fetch_assoc($daily_result);
                $daily_count = (int)$daily_fetch["total"];
              endif;
            endif;
          endif;
          mysqli_stmt_close($daily_stmt);

          if ($daily_count >= DAILY_VOTE_LIMIT) {
            header("Location: category.php?id=".$category_and_candidate_id."&dailylimit=1");
            exit;
          }
        }

        // one vote for THIS nominee per day - resets tomorrow, unlike a permanent block
        $dupe_stmt = mysqli_stmt_init($connect);
        $dupe_sql = "select voter_id from votes where voter_id = ? and voted_cand_id = ? and date(cast_at) = curdate() limit 1";
        $already_voted_for_this_cand_today = false;
        if (mysqli_stmt_prepare($dupe_stmt,$dupe_sql)) :
          if (mysqli_stmt_bind_param($dupe_stmt,"si",$voter_id,$voted_cand_id)) :
            if (mysqli_stmt_execute($dupe_stmt)) :
              $dupe_result = mysqli_stmt_get_result($dupe_stmt);
              $already_voted_for_this_cand_today = mysqli_num_rows($dupe_result) > 0;
            endif;
          endif;
        endif;
        mysqli_stmt_close($dupe_stmt);

        if ($already_voted_for_this_cand_today) {
          header("Location: category.php?id=".$category_and_candidate_id."&already=1");
          exit;
        }

        // lifetime cap - even spread across separate days, this nominee can only
        // receive MAX_VOTES_PER_NOMINEE votes total from this one voter
        $capcheck_stmt = mysqli_stmt_init($connect);
        $capcheck_sql = "select count(*) as total from votes where voter_id = ? and voted_cand_id = ?";
        $nominee_total_votes = 0;
        if (mysqli_stmt_prepare($capcheck_stmt,$capcheck_sql)) :
          if (mysqli_stmt_bind_param($capcheck_stmt,"si",$voter_id,$voted_cand_id)) :
            if (mysqli_stmt_execute($capcheck_stmt)) :
              $capcheck_result = mysqli_stmt_get_result($capcheck_stmt);
              $capcheck_fetch = mysqli_fetch_assoc($capcheck_result);
              $nominee_total_votes = (int)$capcheck_fetch["total"];
            endif;
          endif;
        endif;
        mysqli_stmt_close($capcheck_stmt);

        if ($nominee_total_votes >= MAX_VOTES_PER_NOMINEE) {
          header("Location: category.php?id=".$category_and_candidate_id."&maxreached=1");
          exit;
        }

        $vote_stmt = mysqli_stmt_init($connect);
        $vote_sql = "insert into votes (voter_id, voted_cand_id, voted_cand_name, voted_cand_cat_name) values (?, ?, ?, ?)";
        if (mysqli_stmt_prepare($vote_stmt,$vote_sql)) :
          if (mysqli_stmt_bind_param($vote_stmt,"siss",$voter_id,$voted_cand_id,$voted_cand_name,$voted_cand_cat_name)) :
            if (mysqli_stmt_execute($vote_stmt)) :
              mysqli_stmt_close($vote_stmt);
              header("Location: category.php?id=".$category_and_candidate_id."&voted=1");
              exit;
            endif;
          endif;
        endif;
      }

      // admins see every candidate (voted or not). Everyone else only sees nominees
      // they haven't already voted for TODAY, and never sees a nominee they've hit
      // the MAX_VOTES_PER_NOMINEE lifetime cap on (that one's gone for good).
      $cand_stmt = mysqli_stmt_init($connect);
      if ($is_admin) :
        $cand_sql = "select cand_id, cand_name, cand_role from candidates where cand_cat_id = ? order by cand_id asc";
        $cand_prepared = mysqli_stmt_prepare($cand_stmt,$cand_sql);
        $cand_bound = $cand_prepared && mysqli_stmt_bind_param($cand_stmt,"i",$category_and_candidate_id);
      else:
        $cand_sql = "select cand_id, cand_name, cand_role from candidates
                     where cand_cat_id = ?
                     and cand_id not in (
                       select voted_cand_id from votes where voter_id = ? and date(cast_at) = curdate()
                     )
                     and cand_id not in (
                       select voted_cand_id from votes where voter_id = ? group by voted_cand_id having count(*) >= " . (int)MAX_VOTES_PER_NOMINEE . "
                     )
                     order by cand_id asc";
        $cand_prepared = mysqli_stmt_prepare($cand_stmt,$cand_sql);
        $cand_bound = $cand_prepared && mysqli_stmt_bind_param($cand_stmt,"iss",$category_and_candidate_id,$voter_id,$voter_id);
      endif;

      $cand_rows = array();
      if ($cand_prepared && $cand_bound) :
        if (mysqli_stmt_execute($cand_stmt)) :
          $cand_result = mysqli_stmt_get_result($cand_stmt);
          while ($fetch_cand = mysqli_fetch_assoc($cand_result)) :
            $cand_rows[] = $fetch_cand;
          endwhile;
        endif;
      endif;

include "../assets/php/pay_hundler.php";
  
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
        <a class="back-btn" href="index.php">&larr;</a>
        <div class="eyebrow"><?=$qget_r_fetch["cat_name"]?></div>
      </div>
      <h1>Choose a <em>winner</em></h1>
      <div class="sub">Tap vote next to your pick.</div>
    </div>

    <div class="scroll">
      <?php if (isset($_GET["voted"])): ?>
      <div style="margin:0 20px 12px; padding:10px 14px; background:rgba(65,82,63,0.12); color:var(--moss-deep); border-radius:12px; font-size:12.5px; font-weight:600; text-align:center;">Thanks for your vote!</div>
      <?php endif; ?>
      <?php if (isset($_GET["already"])): ?>
      <div style="margin:0 20px 12px; padding:10px 14px; background:rgba(182,69,58,0.1); color:var(--rust); border-radius:12px; font-size:12.5px; font-weight:600; text-align:center;">You've already voted for this nominee today - come back tomorrow to vote for them again.</div>
      <?php endif; ?>
      <?php if (isset($_GET["dailylimit"])): ?>
      <div style="margin:0 20px 12px; padding:10px 14px; background:rgba(182,69,58,0.1); color:var(--rust); border-radius:12px; font-size:12.5px; font-weight:600; text-align:center;">You've reached your limit of <?=DAILY_VOTE_LIMIT?> votes for today. Come back tomorrow to vote again!</div>
      <?php endif; ?>
      <?php if (isset($_GET["maxreached"])): ?>
      <div style="margin:0 20px 12px; padding:10px 14px; background:rgba(182,69,58,0.1); color:var(--rust); border-radius:12px; font-size:12.5px; font-weight:600; text-align:center;">You've reached the maximum of <?=MAX_VOTES_PER_NOMINEE?> votes for this nominee.</div>
      <?php endif; ?>

      <?php if (count($cand_rows) == 0 && !$is_admin): ?>
      <div style="margin:20px; padding:24px; text-align:center; color:rgba(43,38,32,0.5); font-size:13px;">You've voted for everyone in this category today. Check back tomorrow, or explore another category.</div>
      <?php endif; ?>

      <?php foreach ($cand_rows as $fetch_cand):
        $name_parts = explode(" ", trim($fetch_cand["cand_name"]));
        $initials = "";
        foreach ($name_parts as $part) { if ($part !== "") $initials .= strtoupper($part[0]); }

        $vote_total = 0;
        $already_voted_this_one_today = false;
        if ($is_admin) :
          $vc_stmt = mysqli_stmt_init($connect);
          $vc_sql = "select count(*) as total from votes where voted_cand_id = ?";
          if (mysqli_stmt_prepare($vc_stmt,$vc_sql)) :
            if (mysqli_stmt_bind_param($vc_stmt,"i",$fetch_cand["cand_id"])) :
              if (mysqli_stmt_execute($vc_stmt)) :
                $vc_result = mysqli_stmt_get_result($vc_stmt);
                $vc_fetch = mysqli_fetch_assoc($vc_result);
                $vote_total = $vc_fetch["total"];
              endif;
            endif;
          endif;

          $mine_stmt = mysqli_stmt_init($connect);
          $mine_sql = "select voter_id from votes where voter_id = ? and voted_cand_id = ? and date(cast_at) = curdate() limit 1";
          if (mysqli_stmt_prepare($mine_stmt,$mine_sql)) :
            if (mysqli_stmt_bind_param($mine_stmt,"si",$voter_id,$fetch_cand["cand_id"])) :
              if (mysqli_stmt_execute($mine_stmt)) :
                $mine_result = mysqli_stmt_get_result($mine_stmt);
                $already_voted_this_one_today = mysqli_num_rows($mine_result) > 0;
              endif;
            endif;
          endif;
        endif;
      ?>
      <div class="nominee-row<?php if($already_voted_this_one_today): ?> voted<?php endif; ?>">
        <div class="n-av"><?=$initials?></div>
        <div class="n-info">
          <div class="n-name"><?=$fetch_cand["cand_name"]?></div>
          <div class="n-role"><?=$fetch_cand["cand_role"]?></div>
          <?php if ($is_admin): ?>
          <div class="n-votes"><?=$vote_total?> votes</div>
          <?php endif; ?>
        </div>
        <?php if ($already_voted_this_one_today): ?>
        <button type="button" class="n-vote-btn voted" disabled>Voted today</button>
        <?php else: ?>
        <form action="category.php?id=<?=$category_and_candidate_id?>" method="post">
          <input type="hidden" name="cand_id" value="<?=$fetch_cand["cand_id"]?>">
          <input type="hidden" name="cand_name" value="<?=$fetch_cand["cand_name"]?>">
          <button type="submit" name="cast_vote" class="n-vote-btn">Vote</button>
        </form>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="tabbar">
      <a class="tab active" href="index.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-9.5-9C.5 7.5 3 3.5 7 3.5c2 0 3.5 1 5 2.5 1.5-1.5 3-2.5 5-2.5 4 0 6.5 4 4.5 8.5C19 16.5 12 21 12 21z"/></svg>
        <span>Vote</span><div class="dot"></div>
      </a>
      <?php if(in_array($_SESSION["email"], $allowedUsers)): ?>
      <a class="tab" href="results.php">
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
<?php 
    endif;
  endif;
?>