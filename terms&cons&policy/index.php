<?php require "../assets/php/config.php";?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Terms &amp; Conditions · ZWIA</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500;1,9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root{
    --ink:#2b2620;
    --cream:#f7f1e8;
    --moss:#41523f;
    --moss-deep:#2c3a2a;
    --blush:#e7b9a8;
    --gold:#b9904a;
    --rust:#b6453a;
    --line:rgba(43,38,32,0.12);
    --paper:#fffdfa;
  }
  *{box-sizing:border-box;}
  html{scroll-behavior:smooth;}
  body{
    margin:0; background:var(--cream); color:var(--ink);
    font-family:'Inter',sans-serif; line-height:1.7;
    -webkit-font-smoothing:antialiased;
  }
  a{ color:inherit; }
  :focus-visible{ outline:2px solid var(--gold); outline-offset:3px; }

  /* ---------- scroll progress ribbon ---------- */
  .progress-track{
    position:fixed; top:0; left:0; right:0; height:3px; z-index:200;
    background:rgba(43,38,32,0.08);
  }
  .progress-fill{
    height:100%; width:0%; background:var(--gold);
    transition:width .08s linear;
  }

  /* ---------- header ---------- */
  .hero{
    background:var(--moss-deep); color:var(--cream);
    padding:64px 24px 56px; text-align:center; position:relative; overflow:hidden;
  }
  .hero::before{
    content:""; position:absolute; inset:0;
    background:
      radial-gradient(circle at 12% 20%, rgba(185,144,74,0.18), transparent 40%),
      radial-gradient(circle at 88% 80%, rgba(231,185,168,0.12), transparent 45%);
    pointer-events:none;
  }
  .hero-inner{ position:relative; max-width:640px; margin:0 auto; }
  .hero .ring{
    width:60px; height:60px; margin:0 auto 20px; border-radius:50%;
    border:1.5px solid rgba(242,227,216,0.4);
    display:flex; align-items:center; justify-content:center;
    font-family:'Fraunces',serif; font-style:italic; font-weight:600; font-size:22px; color:var(--gold);
  }
  .hero .eyebrow{
    font-size:11px; letter-spacing:0.16em; text-transform:uppercase;
    color:var(--blush); font-weight:600; margin-bottom:10px;
  }
  .hero h1{
    font-family:'Fraunces',serif; font-weight:600; font-size:clamp(32px,5vw,48px);
    letter-spacing:-0.01em; margin:0 0 8px;
  }
  .hero h1 em{ font-style:italic; color:var(--gold); font-weight:500; }
  .hero .sub{
    font-family:'Fraunces',serif; font-style:italic; font-size:16px; color:rgba(247,241,232,0.75);
    margin-bottom:22px;
  }
  .hero .meta{
    display:flex; flex-wrap:wrap; gap:10px; justify-content:center;
  }
  .hero .meta span{
    font-size:11.5px; background:rgba(247,241,232,0.1); border:1px solid rgba(247,241,232,0.18);
    padding:7px 14px; border-radius:100px; color:var(--cream);
  }
  .hero .meta b{ color:var(--gold); font-weight:600; }

  /* ---------- layout ---------- */
  .wrap{
    max-width:1080px; margin:0 auto; padding:0 24px;
    display:grid; grid-template-columns:240px 1fr; gap:56px;
    align-items:start;
  }

  /* ---------- side "order of terms" nav ---------- */
  .toc{
    position:sticky; top:28px; padding:36px 0 60px;
  }
  .toc .toc-label{
    font-family:'Fraunces',serif; font-style:italic; font-size:14px; color:var(--moss);
    margin-bottom:4px;
  }
  .toc .toc-sub{
    font-size:10.5px; text-transform:uppercase; letter-spacing:0.1em; color:rgba(43,38,32,0.4);
    margin-bottom:18px; padding-bottom:14px; border-bottom:1px dashed var(--line);
  }
  .toc ol{ list-style:none; margin:0; padding:0; display:flex; flex-direction:column; gap:3px; }
  .toc a{
    display:flex; align-items:center; gap:10px; text-decoration:none;
    padding:7px 8px; border-radius:10px; font-size:13px; color:rgba(43,38,32,0.55);
    transition:background .15s ease, color .15s ease;
  }
  .toc a:hover{ background:rgba(65,82,63,0.06); color:var(--ink); }
  .toc a .num{
    width:22px; height:22px; border-radius:50%; flex-shrink:0;
    border:1px solid rgba(43,38,32,0.18); display:flex; align-items:center; justify-content:center;
    font-family:'Fraunces',serif; font-size:10.5px; font-weight:600; color:rgba(43,38,32,0.45);
    transition:border-color .15s ease, color .15s ease, background .15s ease;
  }
  .toc a.active{ color:var(--moss-deep); font-weight:600; background:rgba(65,82,63,0.08); }
  .toc a.active .num{ background:var(--gold); border-color:var(--gold); color:#fff; }

  /* ---------- mobile chip nav ---------- */
  .toc-mobile{ display:none; }

  /* ---------- main content ---------- */
  main{ padding:48px 0 80px; min-width:0; }
  .section{
    margin-bottom:44px; padding-bottom:40px; border-bottom:1px dashed var(--line);
    scroll-margin-top:24px;
  }
  .section:last-child{ border-bottom:none; }
  .section-head{ display:flex; align-items:flex-start; gap:16px; margin-bottom:16px; }
  .section-head .num{
    width:38px; height:38px; border-radius:50%; flex-shrink:0;
    background:var(--paper); border:1.5px solid var(--gold);
    display:flex; align-items:center; justify-content:center;
    font-family:'Fraunces',serif; font-weight:700; font-size:15px; color:var(--gold);
  }
  .section h2{
    font-family:'Fraunces',serif; font-weight:600; font-size:22px; margin:6px 0 0; color:var(--moss-deep);
  }
  .section p{ margin:0 0 14px; font-size:15px; color:var(--ink); }
  .section p:last-child{ margin-bottom:0; }
  .section ul{ list-style:none; margin:0; padding:0; }
  .section ul li{
    position:relative; padding:0 0 0 24px; margin-bottom:11px; font-size:15px;
  }
  .section ul li::before{
    content:"◆"; color:var(--gold); font-size:8px; position:absolute; left:2px; top:8px;
  }
  .section ul li:last-child{ margin-bottom:0; }

  .callout{
    background:var(--moss-deep); color:var(--cream); border-radius:16px;
    padding:16px 20px; margin-top:16px; font-size:13.5px; display:flex; gap:12px; align-items:flex-start;
  }
  .callout .mark{
    font-family:'Fraunces',serif; font-style:italic; font-weight:700; color:var(--gold); font-size:16px; flex-shrink:0;
  }
  .callout b{ color:var(--gold); }

  /* ---------- footer ---------- */
  .contact-card{
    background:var(--paper); border:1px solid var(--line); border-radius:20px;
    padding:20px 24px; display:flex; flex-wrap:wrap; gap:14px 32px; margin-top:12px;
  }
  .contact-card span{ font-size:13.5px; display:flex; align-items:center; gap:8px; }
  .contact-card span b{ color:var(--moss-deep); }
  .contact-card .dot{
    width:6px; height:6px; border-radius:50%; background:var(--gold); flex-shrink:0;
  }

  footer{
    text-align:center; padding:40px 24px 56px; border-top:2px dashed var(--line);
    margin-top:20px;
  }
  footer .glyphs{
    font-family:'Fraunces',serif; font-style:italic; color:var(--gold); font-size:20px;
    letter-spacing:10px; margin-bottom:10px;
  }
  footer .tag{
    font-family:'Fraunces',serif; font-size:14.5px; color:var(--moss-deep); margin-bottom:8px;
  }
  footer small{ display:block; font-size:11.5px; color:rgba(43,38,32,0.45); max-width:420px; margin:0 auto; }

  /* ---------- responsive ---------- */
  @media (max-width:880px){
    .wrap{ grid-template-columns:1fr; gap:0; }
    .toc{ display:none; }
    .toc-mobile{
      display:flex; gap:8px; overflow-x:auto; padding:14px 20px;
      position:sticky; top:0; z-index:100; background:var(--cream);
      border-bottom:1px solid var(--line); -webkit-overflow-scrolling:touch;
    }
    .toc-mobile::-webkit-scrollbar{ display:none; }
    .toc-mobile a{
      flex-shrink:0; font-size:12px; padding:7px 13px; border-radius:100px;
      background:#fff; border:1px solid var(--line); text-decoration:none; color:var(--ink);
      white-space:nowrap;
    }
    .toc-mobile a.active{ background:var(--moss-deep); color:var(--cream); border-color:var(--moss-deep); }
    main{ padding:32px 20px 64px; }
    .hero{ padding:48px 20px 40px; }
  }
</style>
</head>
<body>

<div class="progress-track"><div class="progress-fill" id="progressFill"></div></div>

<header class="hero">
  <div class="hero-inner">
    <div class="ring">Z</div>
    <div class="eyebrow">Zambia Wedding Industry Awards</div>
    <h1>Terms &amp; <em>Conditions</em></h1>
    <div class="sub">The order of participation, for every voter and nominee</div>
    <div class="meta">
      <span>Effective <b>24 July, 2026</b></span>
      <span>Organizer <b><?=APP_NAME?></b></span>
      <span><b><?=APP_LINK?></b></span>
    </div>
  </div>
</header>

<nav class="toc-mobile" id="tocMobile">
  <a href="#s1">Intro</a>
  <a href="#s2">Eligibility</a>
  <a href="#s3">Account &amp; Payment</a>
  <a href="#s4">Voting Rules</a>
  <a href="#s5">Fair Play</a>
  <a href="#s6">Request Limits</a>
  <a href="#s7">Security</a>
  <a href="#s8">Promotion</a>
  <a href="#s9">Liability</a>
  <a href="#s10">Changes</a>
  <a href="#s11">IP</a>
  <a href="#s12">Law</a>
  <a href="#s13">Contact</a>
</nav>

<div class="wrap">
  <aside class="toc" id="toc">
    <div class="toc-label">Order of Terms</div>
    <div class="toc-sub">13 sections</div>
    <ol>
      <li><a href="#s1"><span class="num">1</span> Introduction</a></li>
      <li><a href="#s2"><span class="num">2</span> Voting Eligibility</a></li>
      <li><a href="#s3"><span class="num">3</span> Account &amp; Payment</a></li>
      <li><a href="#s4"><span class="num">4</span> Voting Rules &amp; Limits</a></li>
      <li><a href="#s5"><span class="num">5</span> Zero Tolerance</a></li>
      <li><a href="#s6"><span class="num">6</span> Request Limits</a></li>
      <li><a href="#s7"><span class="num">7</span> Transparency</a></li>
      <li><a href="#s8"><span class="num">8</span> Promotion</a></li>
      <li><a href="#s9"><span class="num">9</span> Disclaimer</a></li>
      <li><a href="#s10"><span class="num">10</span> Modification</a></li>
      <li><a href="#s11"><span class="num">11</span> IP Rights</a></li>
      <li><a href="#s12"><span class="num">12</span> Governing Law</a></li>
      <li><a href="#s13"><span class="num">13</span> Contact</a></li>
    </ol>
  </aside>

  <main>

    <section class="section" id="s1">
      <div class="section-head"><div class="num">1</div><h2>Introduction</h2></div>
      <p>Welcome to the Zambia Wedding Industry Awards ("ZWIA," "we," "us," or "our"). By participating in the voting process, you ("Voter," "Nominee," or "Participant") agree to be bound by these Terms and Conditions. These terms govern the voting process for the ZWIA and are designed to ensure a fair, transparent, and competitive environment for all participants.</p>
    </section>

    <section class="section" id="s2">
      <div class="section-head"><div class="num">2</div><h2>Voting Eligibility</h2></div>
      <ul>
        <li>Voting is open to <strong>everyone</strong> — the general public, clients, family, friends, and supporters of all ages.</li>
        <li>Votes are only valid if cast through the official ZWIA voting platform (website / mobile application).</li>
        <li><strong>Business owners are expressly permitted</strong> to vote for their own businesses as a legitimate form of support for their brand.</li>
      </ul>
    </section>

    <section class="section" id="s3">
      <div class="section-head"><div class="num">3</div><h2>Account Registration &amp; Payment</h2></div>
      <ul>
        <li><strong>Account Creation:</strong> To participate in voting, all voters are required to create an account on the official ZWIA voting platform.</li>
        <li><strong>Required Information:</strong> During registration, voters must provide a valid <strong>email address</strong> and <strong>phone number</strong>. This information is necessary for account verification, vote confirmation, and communication regarding the awards.</li>
        <li><strong>Account Fee:</strong> Access to the voting platform requires a <strong> <span style="color:red;">K<?=CLIENT_AMOUNT_PAYMENT?></span> non-refundable account creation fee</strong>. Details regarding the fee amount and payment methods are available on the voting platform.</li>
        <li><strong>Payment Confirmation:</strong> Your account will only be activated upon successful payment confirmation. Once payment is made, you will gain full access to vote for your preferred nominees.</li>
        <li><strong>One Account Per Person:</strong> Each individual is permitted to create only one (1) account. Duplicate accounts created by the same person will be flagged and may result in disqualification.</li>
      </ul>
    </section>

    <section class="section" id="s4">
      <div class="section-head"><div class="num">4</div><h2>Voting Rules &amp; Limits</h2></div>
      <ul>
        <li><strong>Voting Rules:</strong> Voters may cast a maximum of 10 votes per day. The vote counter resets every 24 hours.</li>
        <li><strong>Vote for Anyone:</strong> Voters may cast votes for <strong>any and all nominees</strong> within a single category. There is no restriction limiting a voter to only one nominee per category — you are free to support multiple businesses in the same category.</li>
        <li><strong>How to Vote:</strong> Each vote is cast by selecting a nominee and submitting your choice through the official voting platform.</li>
        <li><strong>Voting Period:</strong> The voting period opens on <strong>30 July, 2026</strong> at <strong>6:00 hours</strong> and closes on <strong>22 September, 2026</strong> at <strong>6:00</strong>. All times are in Central Africa Time (CAT).</li>
      </ul>
    </section>

    <section class="section" id="s5">
      <div class="section-head"><div class="num">5</div><h2>Zero Tolerance for Cheating</h2></div>
      <p>The integrity of the awards is paramount. The following actions constitute a breach of these terms and will result in immediate disqualification of the nominee and/or voiding of votes:</p>
      <ul>
        <li><strong>Automated Voting:</strong> The use of bots, scripts, macros, or any automated software to generate votes.</li>
        <li><strong>Proxy Voting:</strong> Using VPNs or proxy servers to mask IP addresses to manipulate voting.</li>
        <li><strong>Fake Accounts:</strong> Creating multiple fake email addresses or social media accounts to cast additional votes.</li>
        <li><strong>Duplicate Voting:</strong> Attempting to vote more than once for the same nominee using different accounts or methods.</li>
        <li><strong>Fraudulent Activity:</strong> Purchasing votes through third-party services or engaging in any other form of vote manipulation.</li>
        <li><strong>Harassment:</strong> Intimidating, harassing, or coercing other voters or nominees.</li>
      </ul>
    </section>

    <section class="section" id="s6">
      <div class="section-head"><div class="num">6</div><h2>Excessive Requests &amp; System Abuse</h2></div>
      <ul>
        <li><strong>Rate Limiting:</strong> To maintain the stability and performance of our voting platform, excessive or automated requests sent to our servers are strictly prohibited.</li>
        <li><strong>Account Blocking:</strong> Sending an unusually high volume of requests in a short period — even if you have paid for your account — will be considered system abuse. Such activity will result in <strong>temporary or permanent blocking of your account without refund</strong>.</li>
        <li><strong>No Refund for Abuse:</strong> If your account is blocked due to violation of this provision, <strong>no refund</strong> of the account creation fee will be issued.</li>
        <li><strong>Fair Usage:</strong> All voters are expected to use the platform reasonably and in good faith. The platform is designed for manual voting by individuals, not for automated or bulk request submissions.</li>
      </ul>
      <div class="callout">
        <span class="mark">!</span>
        <span><b>Important:</b> Sending a large number of requests may lead to account blocking regardless of payment status. No refunds will be given for abuse-related blocks.</span>
      </div>
    </section>

    <section class="section" id="s7">
      <div class="section-head"><div class="num">7</div><h2>Transparency &amp; Security</h2></div>
      <ul>
        <li><strong>Secure Recording:</strong> All votes are securely recorded and stored in our database. We utilize advanced security protocols to prevent data breaches and unauthorized access.</li>
        <li><strong>Audit Trail:</strong> ZWIA reserves the right to conduct random audits of the voting data to ensure accuracy and fairness.</li>
        <li><strong>Verification:</strong> We may employ verification processes (such as CAPTCHA or email/SMS verification) to confirm the legitimacy of votes and prevent fraudulent activity.</li>
        <li><strong>Data Privacy:</strong> Your email address and phone number will be used solely for voting-related communications and will not be shared with third parties without your consent, except as required by law.</li>
      </ul>
    </section>

    <section class="section" id="s8">
      <div class="section-head"><div class="num">8</div><h2>Promotion &amp; Marketing</h2></div>
      <p>Nominees are strongly encouraged to actively market their brand to secure support and votes. This includes, but is not limited to:</p>
      <ul>
        <li>Social media campaigns (Facebook, Instagram, Twitter, TikTok).</li>
        <li>Email newsletters to clients and supporters.</li>
        <li>In-store signage and direct client outreach.</li>
      </ul>
      <p style="font-style:italic; color:var(--moss); font-size:13.5px; margin-top:14px;">While marketing is encouraged, it must be conducted ethically and in accordance with these Terms and Conditions.</p>
    </section>

    <section class="section" id="s9">
      <div class="section-head"><div class="num">9</div><h2>Disclaimer &amp; Liability</h2></div>
      <ul>
        <li><strong>No Guarantee:</strong> Participation in the ZWIA does not guarantee a win. The winner is determined solely by the final vote tally, subject to disqualification rules.</li>
        <li><strong>Technical Errors:</strong> ZWIA is not responsible for technical malfunctions, network failures, or human errors that may result in lost or misdirected votes, provided we take reasonable steps to rectify such issues.</li>
        <li><strong>Third-Party Platforms:</strong> ZWIA is not liable for issues arising from third-party platforms (e.g., social media) used to promote the awards.</li>
        <li><strong>Payment Disputes:</strong> Any disputes regarding payment processing must be resolved directly with the payment service provider.</li>
      </ul>
    </section>

    <section class="section" id="s10">
      <div class="section-head"><div class="num">10</div><h2>Modification &amp; Cancellation</h2></div>
      <ul>
        <li>ZWIA reserves the right to modify, suspend, or cancel the voting process at any time due to technical issues, fraud, or circumstances beyond our control.</li>
        <li>If the voting process is cancelled, a notice will be posted on the official ZWIA website and social media channels.</li>
        <li>Changes to these Terms and Conditions will be communicated via email or posted on the website. Continued use of the platform constitutes acceptance of the revised terms.</li>
      </ul>
    </section>

    <section class="section" id="s11">
      <div class="section-head"><div class="num">11</div><h2>Intellectual Property</h2></div>
      <p>By submitting a nomination or voting, participants grant ZWIA the right to use their business name, logo, and images for promotional purposes related to the awards.</p>
    </section>

    <section class="section" id="s12">
      <div class="section-head"><div class="num">12</div><h2>Governing Law</h2></div>
      <p>These Terms and Conditions shall be governed by and construed in accordance with the laws of the Republic of Zambia. Any disputes arising out of or in connection with these terms shall be subject to the exclusive jurisdiction of the courts of Zambia.</p>
    </section>

    <section class="section" id="s13">
      <div class="section-head"><div class="num">13</div><h2>Contact Us</h2></div>
      <p>If you have any questions about these Terms and Conditions, please contact us at:</p>
      <div class="contact-card">
        <span><span class="dot"></span> <b>hannahaloka@gmail.com</b></span>
        <span><span class="dot"></span> <b>+260 774219389</b></span>
        <span><span class="dot"></span> <b><?=OWNER_ADDRESS?></b></span>
      </div>
    </section>

  </main>
</div>

<footer>
  <div class="glyphs">♦ ★ ♦</div>
  <div class="tag">Zambia Wedding Industry Awards</div>
  <small>Fairness · Transparency · Integrity — this document is for informational purposes. Review by a legal professional is recommended.</small>
</footer>

<script>
  // scroll progress ribbon
  const progressFill = document.getElementById('progressFill');
  function updateProgress(){
    const h = document.documentElement;
    const scrolled = (h.scrollTop) / (h.scrollHeight - h.clientHeight) * 100;
    progressFill.style.width = (isFinite(scrolled) ? scrolled : 0) + '%';
  }
  document.addEventListener('scroll', updateProgress, { passive:true });
  updateProgress();

  // active-section highlight, desktop side nav + mobile chip nav
  const sections = document.querySelectorAll('.section');
  const tocLinks = document.querySelectorAll('#toc a');
  const mobileLinks = document.querySelectorAll('#tocMobile a');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const id = entry.target.getAttribute('id');
        tocLinks.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + id));
        mobileLinks.forEach(a => {
          const active = a.getAttribute('href') === '#' + id;
          a.classList.toggle('active', active);
          if (active) a.scrollIntoView({ behavior:'smooth', inline:'center', block:'nearest' });
        });
      }
    });
  }, { rootMargin: '-20% 0px -70% 0px' });

  sections.forEach(s => observer.observe(s));
</script>

</body>
</html>