<?php
include "../../dologin.php";
include "../../assets/php/config.php";
 
if (!isset($_SESSION["email"])) {
_http_res(0,"../../");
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

 
?>
<!DOCTYPE html>
<html>
<head>
    <title>ZWIA | Pay</title>
    <script src="https://pay.lenco.co/js/v1/inline.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <style>
    *{
      font-family:sans-serif;
    }
        .lenco-pay-button {
            background-color: #4CAF50;
            color: white;
            padding: 14px 20px;
            border: none;
            cursor: pointer;
            font-size: 18px;
            width: 100%;
            max-width: 300px;
            margin: 20px auto;
            display: block;
            border-radius: 5px;
        }
        center{
          margin-top:100px;
        }
        p{
          font-size:12px;
        }
    </style>
</head>
<body>

    <!-- Simple input form -->
    <center>
     <p>Payment of k<?=CLIENT_AMOUNT_PAYMENT?> will be deducted from <?=$_SESSION["phone_number"]?>. </p>
    </center>
    
    <button class="lenco-pay-button" onclick="getPaidWithLenco()">Pay Now</button>

    <script>
        const exchangeRate = 1; // Change as needed
        const publicKey = 'pub-0b95822978bb2707b82154d9506a2dc22ceb654996e2312c'; // Get from Lenco
        const callbackBaseUrl = 'lenco_callback.php'; // Your callback handler

        function getPaidWithLenco() {
            const email = '<?=$_SESSION["email"]?>';
            const amountUSD = 1;
            const phone = "<?=$_SESSION["phone_number"]?>";
            const amountZMW = (<?=CLIENT_AMOUNT_PAYMENT?> * exchangeRate);
            const reference = 'ref-' + Date.now();

            LencoPay.getPaid({
                key: publicKey,
                reference: reference,
                email: email,
                amount: amountZMW,
                currency: "ZMW",
                customer: {
                    firstName: "<?=$_SESSION["first_name"]?>",
                    lastName: "<?=$_SESSION["last_name"]?>",
                    phone: phone
                },
                onSuccess: function(response) {
                    window.location = callbackBaseUrl + "?reference=" + response.reference;
                },
                onClose: function() {
                    alert('Payment was not completed.');
                }
            });
        }
    </script>
</body>
</html>
