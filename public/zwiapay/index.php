<?php
include "../../dologin.php";
include "../../assets/php/config.php";
include "../../assets/php/rate_limit.php";
 
if (!isset($_SESSION["email"]) && !isset($_GET["amount"])) {
_http_res(0,"../../");
exit;
} else {
    $allowedAmount = array(
        200,
        300,
        400
    );
    $amount = $_GET["amount"];
    if (!in_array($amount,$allowedAmount)) {
        _innerjs("../donate.php","This amount is not allowed");
        exit;
    }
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
    <title>Donate</title>
    <script src="https://pay.lenco.co/js/v1/inline.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .payment-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            padding: 30px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 25px;
        }
        
        .header h1 {
            color: #2c3e50;
            margin-bottom: 5px;
            font-size: 24px;
        }
        
        .header p {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .input-group {
            margin-bottom: 20px;
        }
        
        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 14px;
        }
        
        .input-field {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        .input-field:focus {
            outline: none;
            border-color: #4CAF50;
        }
        
        .lenco-pay-button {
            background-color: #4CAF50;
            color: white;
            padding: 16px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            border-radius: 8px;
            margin-top: 10px;
            transition: background 0.3s;
        }
        
        .lenco-pay-button:hover {
            background-color: #45a049;
        }
        
        .security-note {
            text-align: center;
            margin-top: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 6px;
            font-size: 12px;
            color: #666;
        }
        
        .currency-info {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="payment-card">
        <div class="header">
            <h1>Pay with Lenco</h1>
            <p>Secure and fast payment processing</p>
        </div>
        
        <div class="input-group">
            <label for="email">Email Address</label>
            <input type="email" class="input-field" id="email" value="<?=$_SESSION["email"]?>" placeholder="Enter your email" required>
        </div>
        
        <div class="input-group">
            <label for="amount">Amount (ZMW)</label>
            <input type="number" class="input-field" id="amount" value="<?=$amount?>" placeholder="Enter amount" required>
            <!--<div class="currency-info">1 USD = 1 ZMW</div>-->
        </div>
        
        <div class="input-group">
            <label for="phone">Phone Number</label>
            <input type="tel" class="input-field" id="phone" value="<?=$_SESSION["phone_number"]?>" placeholder="Enter phone number">
        </div>
        
        <button class="lenco-pay-button" onclick="getPaidWithLenco()">Donate</button>
        
        <div class="security-note">
            Your payment is secured with Lenco's encryption
        </div>
    </div>

    <script>
        const exchangeRate = 1; // Change as needed
        const publicKey = 'pub-a0b49a3b4cdb082bc8fa5f7e2b0be7e88f217b6b63de0eaa'; // Get from Lenco
        const callbackBaseUrl = 'https://web.beecorp.site/beepay/lenco_callback.php'; // Your callback handler

        function getPaidWithLenco() {
            const email = document.getElementById("email").value;
            const amountUSD = parseFloat(document.getElementById("amount").value);
            const phone = document.getElementById("phone").value;
            const amountZMW = amountUSD * exchangeRate;
            const reference = 'ref-' + Date.now();

            // Basic validation
            if (!email || !email.includes('@')) {
                alert('Please enter a valid email address');
                return;
            }
            
            if (!amountUSD || amountUSD <= 0) {
                alert('Please enter a valid amount');
                return;
            }


            LencoPay.getPaid({
                key: publicKey,
                reference: reference,
                email: email,
                amount: amountZMW,
                currency: "ZMW",
                customer: {
                    firstName: "myname",
                    lastName: "mylastname",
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