<?php

  // Confirm this account actually has a successful payment on file - paying is how
  // an account gets created outside manage.php, so being logged in isn't enough on
  // its own. Admins ($allowedUsers) skip this - they aren't paying guests.
  $is_admin_account = isset($allowedUsers) && in_array($_SESSION["email"], $allowedUsers);
  if (!$is_admin_account) {
    $haspaid_stmt = mysqli_stmt_init($connect);
    $haspaid_sql = "select payment_id from payments where user_email = ? and status = 'successful' limit 1";
    $has_paid = false;
    if (mysqli_stmt_prepare($haspaid_stmt,$haspaid_sql)):
      if (mysqli_stmt_bind_param($haspaid_stmt,"s",$_SESSION["email"])):
        if (mysqli_stmt_execute($haspaid_stmt)):
          $haspaid_result = mysqli_stmt_get_result($haspaid_stmt);
          $has_paid = mysqli_num_rows($haspaid_result) > 0;
          // $getamount = mysqli_fetch_assoc($haspaid_result);
          // if ($getamount != CLIENT_AMOUNT_PAYMENT) {
          //   _innerjs("pay/","You are required to pay a K".CLIENT_AMOUNT_PAYMENT);
          //   exit;
          // }
        endif;
      endif;
    endif;
    mysqli_stmt_close($haspaid_stmt);

    if (!$has_paid) {
      header("Location: pay/");
      exit;
    }
  }