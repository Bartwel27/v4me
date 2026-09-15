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

  // --- Add a payment manually (e.g. cash, bank transfer, or any payment taken
  // --- outside the Lenco checkout flow) ------------------------------------
  if (isset($_POST["add_payment"])) {
    $m_email = trim($_POST["payment_email"]);
    $m_fname = trim($_POST["payment_first_name"]);
    $m_lname = trim($_POST["payment_last_name"]);
    $m_phone = trim($_POST["payment_phone"]);
    $m_amount_usd = trim($_POST["payment_amount_usd"]);
    $m_amount_zmw = trim($_POST["payment_amount_zmw"]);
    $m_status = $_POST["payment_status"];

    $valid_statuses = array("successful", "pending", "failed");

    if (!empty($m_email) && !empty($m_fname) && !empty($m_lname) && !empty($m_phone) && !empty($m_amount_usd) && !empty($m_amount_zmw) && in_array($m_status,$valid_statuses)) {
      $m_reference = "manual-" . time() . "-" . mt_rand(1000,9999);
      $m_provider = "manual";

      $add_pay_stmt = mysqli_stmt_init($connect);
      $add_pay_sql = "insert into payments (reference, user_email, first_name, last_name, phone_number, amount_usd, amount_zmw, currency, status, provider) values (?, ?, ?, ?, ?, ?, ?, 'ZMW', ?, ?)";
      if (mysqli_stmt_prepare($add_pay_stmt,$add_pay_sql)):
        if (mysqli_stmt_bind_param($add_pay_stmt,"sssssddss",$m_reference,$m_email,$m_fname,$m_lname,$m_phone,$m_amount_usd,$m_amount_zmw,$m_status,$m_provider)):
          if (mysqli_stmt_execute($add_pay_stmt)):
            mysqli_stmt_close($add_pay_stmt);
            _innerjs("payments.php","Payment record added for ".$m_fname." ".$m_lname);
            exit;
          endif;
        endif;
      endif;
    } else {
      _innerjs("payments.php","No field should be empty, and status must be successful, pending, or failed");
      exit;
    }
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=APP_NAME?> | Payments</title>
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
      <h1>Payment <em>records</em></h1>
      <div class="sub">Every payment attempt started through checkout.</div>
    </div>

    <div class="scroll">
      <details class="add-payment-toggle">
        <summary>+ Add a payment manually</summary>
        <form action="payments.php" method="post">
          <div style="padding:14px 20px 0; display:flex; flex-direction:column; gap:10px;">
            <input type="email" name="payment_email" placeholder="Payer email" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
            <input type="text" name="payment_first_name" placeholder="First name" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
            <input type="text" name="payment_last_name" placeholder="Last name" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
            <input type="text" name="payment_phone" placeholder="Phone number" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
            <input type="number" step="0.01" name="payment_amount_usd" placeholder="Amount (USD)" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
            <input type="number" step="0.01" name="payment_amount_zmw" placeholder="Amount (ZMW)" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
            <select name="payment_status" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
              <option value="successful">Successful</option>
              <option value="pending">Pending</option>
              <option value="failed">Failed</option>
            </select>
          </div>
          <div style="padding:14px 20px 4px;">
            <button type="submit" name="add_payment" class="modal-btn">Add payment</button>
          </div>
        </form>
      </details>

      <div class="cat-divider" style="margin:16px 20px;"></div>

      <div class="section-label">All payments</div>
      <form action="payments.php" method="get" style="padding:0 20px 10px; display:flex; gap:8px;">
        <input type="text" name="search_email" value="<?=isset($_GET["search_email"]) ? htmlspecialchars($_GET["search_email"]) : ""?>" placeholder="Search by email" style="flex:1; border:1px solid var(--line); border-radius:12px; padding:10px 14px; font-family:inherit; font-size:13px; background:#fff;">
        <button type="submit" class="modal-btn" style="width:auto; padding:10px 18px; margin:0;">Search</button>
      </form>

      <table class="data-table">
        <thead>
          <tr>
            <th>Payer</th>
            <th>Amount</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $p_search_email = isset($_GET["search_email"]) ? trim($_GET["search_email"]) : "";

            $p_stmt = mysqli_stmt_init($connect);
            if ($p_search_email !== "") :
              $p_sql = "select * from payments where user_email like ? order by created_at desc";
              $p_like = "%".$p_search_email."%";
              mysqli_stmt_prepare($p_stmt,$p_sql);
              mysqli_stmt_bind_param($p_stmt,"s",$p_like);
            else :
              $p_sql = "select * from payments order by created_at desc";
              mysqli_stmt_prepare($p_stmt,$p_sql);
            endif;

            mysqli_stmt_execute($p_stmt);
            $p_result = mysqli_stmt_get_result($p_stmt);

            if ($p_result && mysqli_num_rows($p_result) > 0):
              while ($p_row = mysqli_fetch_assoc($p_result)):
          ?>
          <tr>
            <td class="dt-category">
              <?=$p_row["first_name"]." ".$p_row["last_name"]?>
              <span style="display:block; font-size:11px; font-weight:400; color:rgba(43,38,32,0.5);"><?=$p_row["user_email"]?></span>
              <span style="display:block; font-size:10px; font-weight:400; color:rgba(43,38,32,0.4);"><?=date("M j, Y - g:ia", strtotime($p_row["created_at"]))?></span>
            </td>
            <td>
              <?=$p_row["currency"]?> <?=number_format($p_row["amount_zmw"],2)?>
              <span style="display:block; font-size:11px; color:rgba(43,38,32,0.5);">$<?=number_format($p_row["amount_usd"],2)?> USD</span>
              <span style="display:block; font-size:10px; color:rgba(43,38,32,0.4);"><?=$p_row["reference"]?></span>
            </td>
            <td>
              <?php if($p_row["status"] == "successful"): ?>
                <span class="g-status voted">Successful</span>
              <?php elseif($p_row["status"] == "failed"): ?>
                <span class="g-status pending">Failed</span>
              <?php else: ?>
                <span class="g-status pending">Pending</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php
              endwhile;
            else:
          ?>
          <tr><td colspan="3" style="text-align:center; color:rgba(43,38,32,0.4);"><?=$p_search_email !== "" ? "No payments match that email" : "No payments recorded yet"?></td></tr>
          <?php endif; ?>
        </tbody>
      </table>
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
      <a class="tab" href="manage.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
        <span>Manage</span><div class="dot"></div>
      </a>
      <a class="tab active" href="payments.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
        <span>Payments</span><div class="dot"></div>
      </a>
    </div>
  </div>
</div>

</body>
</html>