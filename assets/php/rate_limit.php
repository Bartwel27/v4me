<?php
  // Rate limiter - require this AFTER config.php (needs $connect) on any page you
  // want protected. Two tiers, both tracked per identity in the rate_limits table:
  //   - burst:     catches a fast flood (script/bot) before it can exhaust shared
  //                hosting's usually-low concurrent MySQL connection / process cap
  //   - sustained: catches slower, steady abuse over a longer window
  // Exactly one SELECT + one UPDATE/INSERT runs per request - kept deliberately
  // cheap since shared hosting often has tight DB connection limits.
  // define("RATE_LIMIT_MAX_REQUESTS", 120);        // sustained ceiling per window, per identity
  // define("RATE_LIMIT_WINDOW_SECONDS", 60);       // sustained window length, in seconds
  // define("RATE_LIMIT_BURST_MAX_REQUESTS", 15);   // burst ceiling per burst window, per identity
  // define("RATE_LIMIT_BURST_WINDOW_SECONDS", 10); // burst window length, in seconds
  // define("RATE_LIMIT_BLOCK_SECONDS", 300);       // how long an identity stays blocked once either tier is exceeded
  // Usage, at the top of any page:
  //   require "../dologin.php";
  //   require "../assets/php/config.php";
  //   require "../assets/php/rate_limit.php";

  define("RATE_LIMIT_MAX_REQUESTS", 120);        // sustained ceiling per window, per identity
  define("RATE_LIMIT_WINDOW_SECONDS", 60);       // sustained window length, in seconds
  define("RATE_LIMIT_BURST_MAX_REQUESTS", 15);   // burst ceiling per burst window, per identity
  define("RATE_LIMIT_BURST_WINDOW_SECONDS", 10); // burst window length, in seconds
  define("RATE_LIMIT_BLOCK_SECONDS", 300);       // how long an identity stays blocked once either tier is exceeded

  // include "db.php";
  function _rate_limit_block_response() {
    http_response_code(429);
    header("Retry-After: " . RATE_LIMIT_BLOCK_SECONDS);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Too many requests</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  *{box-sizing:border-box;margin:0;padding:0;}
  body{
    font-family:'Inter',sans-serif; background:#f7f1e8; color:#2b2620;
    height:100vh; display:flex; align-items:center; justify-content:center; text-align:center; padding:20px;
  }
  h1{ font-family:'Fraunces',serif; font-size:22px; margin-bottom:8px; }
  p{ font-size:13.5px; color:rgba(43,38,32,0.6); max-width:320px; }
</style>
</head>
<body>
  <div>
    <h1>Slow down a little</h1>
    <p>Too many requests from this connection. Please wait a few minutes and try again.</p>
  </div>
</body>
</html>
<?php
    exit;
  }

  $rl_is_allowed_user = isset($_SESSION["email"]) && isset($allowedUsers) && in_array($_SESSION["email"], $allowedUsers);

  if (!$rl_is_allowed_user) :

    // Prefer the logged-in user's email as the rate-limit identity - IP alone isn't
    // reliable since many guests could share one public IP via NAT, which would lump
    // unrelated people into a single bucket. Only fall back to raw IP for the rare
    // case where there's no session yet.
    $rl_identity = !empty($_SESSION["email"]) ? "user:".$_SESSION["email"] : "ip:".$_SERVER["REMOTE_ADDR"];
    $rl_now_ts = time();
    $rl_now = date("Y-m-d H:i:s", $rl_now_ts);

    $rl_get_stmt = mysqli_stmt_init($connect);
    $rl_get_sql = "select id, request_count, window_start, burst_count, burst_window_start, blocked_until from rate_limits where ip_address = ? limit 1";
    if (mysqli_stmt_prepare($rl_get_stmt,$rl_get_sql)):
      if (mysqli_stmt_bind_param($rl_get_stmt,"s",$rl_identity)):
        if (mysqli_stmt_execute($rl_get_stmt)):
          $rl_result = mysqli_stmt_get_result($rl_get_stmt);
          $rl_row = mysqli_fetch_assoc($rl_result);

          if (!$rl_row) {
            // first time seeing this identity - start fresh on both tiers
            $rl_ins_stmt = mysqli_stmt_init($connect);
            $rl_ins_sql = "insert into rate_limits (ip_address, request_count, window_start, burst_count, burst_window_start) values (?, 1, ?, 1, ?)";
            if (mysqli_stmt_prepare($rl_ins_stmt,$rl_ins_sql)):
              mysqli_stmt_bind_param($rl_ins_stmt,"sss",$rl_identity,$rl_now,$rl_now);
              mysqli_stmt_execute($rl_ins_stmt);
              mysqli_stmt_close($rl_ins_stmt);
            endif;
          } else {
            // already blocked from a previous request
            if (!empty($rl_row["blocked_until"]) && strtotime($rl_row["blocked_until"]) > $rl_now_ts) {
              _rate_limit_block_response();
            }

            // resolve both tiers in PHP, then write the result in a single UPDATE
            $burst_age = $rl_now_ts - strtotime($rl_row["burst_window_start"]);
            $new_burst_count = ($burst_age > RATE_LIMIT_BURST_WINDOW_SECONDS) ? 1 : ((int)$rl_row["burst_count"] + 1);
            $new_burst_window_start = ($burst_age > RATE_LIMIT_BURST_WINDOW_SECONDS) ? $rl_now : $rl_row["burst_window_start"];

            $window_age = $rl_now_ts - strtotime($rl_row["window_start"]);
            $new_request_count = ($window_age > RATE_LIMIT_WINDOW_SECONDS) ? 1 : ((int)$rl_row["request_count"] + 1);
            $new_window_start = ($window_age > RATE_LIMIT_WINDOW_SECONDS) ? $rl_now : $rl_row["window_start"];

            $should_block = ($new_burst_count > RATE_LIMIT_BURST_MAX_REQUESTS) || ($new_request_count > RATE_LIMIT_MAX_REQUESTS);
            $new_blocked_until = $should_block ? date("Y-m-d H:i:s", $rl_now_ts + RATE_LIMIT_BLOCK_SECONDS) : null;

            $rl_upd_stmt = mysqli_stmt_init($connect);
            $rl_upd_sql = "update rate_limits set request_count = ?, window_start = ?, burst_count = ?, burst_window_start = ?, blocked_until = ? where id = ?";
            if (mysqli_stmt_prepare($rl_upd_stmt,$rl_upd_sql)):
              mysqli_stmt_bind_param($rl_upd_stmt,"isissi",$new_request_count,$new_window_start,$new_burst_count,$new_burst_window_start,$new_blocked_until,$rl_row["id"]);
              mysqli_stmt_execute($rl_upd_stmt);
              mysqli_stmt_close($rl_upd_stmt);
            endif;

            if ($should_block) {
              _rate_limit_block_response();
            }
          }
        endif;
      endif;
    endif;
    mysqli_stmt_close($rl_get_stmt);

  endif;
?>