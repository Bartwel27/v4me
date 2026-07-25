<?php
  include "assets/php/config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=APP_NAME?> — Sign Up</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="assets/css/signup.css" rel="stylesheet" />
</head>
<body>

<div class="device">
  <div class="scroll">
    <div class="hero">
      <img src="assets/img/logo.jpeg" alt="">
      <div class="shade"></div>
      <div class="brand"><span class="mark">🌿</span> <?=APP_NAME?></div>
    </div>

    <div class="content">
      <div class="eyebrow">Join the celebration</div>
      <h1>Create your <em>account</em></h1>
      <div class="sub">Sign up to weigh in on the venue and follow along with the wedding plans.</div>

      <form action="dosignup.php" method="post" id="signup-form">
        <div class="row-2">
          <div class="field">
            <label for="fname">First name</label>
            <input name="fname" type="text" id="fname" placeholder="Maya" >
          </div>
          <div class="field">
            <label for="lname">Last name</label>
            <input name="lname" type="text" id="lname" placeholder="Chen" >
          </div>
        </div>

        <div class="field">
          <label for="email">Email</label>
          <input name="email" type="email" id="email" placeholder="you@email.com" >
        </div>

        <div class="field">
          <label for="phone">Phone number</label>
          <input name="phone" type="tel" id="phone" placeholder="(555) 123-4567" >
        </div>

        <div class="field">
          <label for="password">Password</label>
          <div class="input-wrap">
            <input name="password" type="password" id="password" placeholder="At least 8 characters" >
            <button type="button" class="toggle-pass" id="toggle-pass">Show</button>
          </div>
        </div>

        <label class="terms">
          <input name="isAgreed" type="checkbox" >
          <span>I agree to the <a href="terms&cons&policy/">Terms of Service</a> and <a href="terms&cons&policy/pp.php">Privacy Policy</a></span>
        </label>

        <button name="createaccount" onClick="submit" type="submit" class="btn-primary">Create Account</button>
      </form>


      <div class="switch">Already have an account? <a href="index.php">Log in</a></div>
    </div>
  </div>
</div>

<script src="assets/js/signupEvent.js"></script>

</body>
</html>