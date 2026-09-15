<?php require "../assets/php/config.php";?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Privacy Policy · ZWIA</title>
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
    font-family:'Fraunces',serif; font-style:italic; font-weight:600; font-size:20px; color:var(--gold);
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

  /* ---------- side nav ---------- */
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

  /* ---------- data table (what we collect) ---------- */
  .data-grid{
    display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-top:16px;
  }
  .data-card{
    background:var(--paper); border:1px solid var(--line); border-radius:14px; padding:14px 16px;
  }
  .data-card .d-title{
    font-family:'Fraunces',serif; font-weight:600; font-size:13.5px; color:var(--moss-deep); margin-bottom:4px;
  }
  .data-card .d-why{ font-size:12px; color:rgba(43,38,32,0.55); }

  .callout{
    background:var(--moss-deep); color:var(--cream); border-radius:16px;
    padding:16px 20px; margin-top:16px; font-size:13.5px; display:flex; gap:12px; align-items:flex-start;
  }
  .callout .mark{
    font-family:'Fraunces',serif; font-style:italic; font-weight:700; color:var(--gold); font-size:16px; flex-shrink:0;
  }
  .callout b{ color:var(--gold); }

  .rust-callout{ background:var(--rust); }
  .rust-callout .mark{ color:var(--blush); }
  .rust-callout b{ color:var(--blush); }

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
    .data-grid{ grid-template-columns:1fr; }
  }
</style>
</head>
<body>

<div class="progress-track"><div class="progress-fill" id="progressFill"></div></div>

<header class="hero">
  <div class="hero-inner">
    <div class="ring">Z</div>
    <div class="eyebrow">Zambia Wedding Industry Awards</div>
    <h1>Privacy <em>Policy</em></h1>
    <div class="sub">What we collect, why, and how it's kept safe</div>
    <div class="meta">
      <span>Effective <b>24 July, 2026</b></span>
      <span>Organizer <b><?=APP_NAME?></b></span>
      <span><b><?=APP_LINK?></b></span>
    </div>
  </div>
</header>

<nav class="toc-mobile" id="tocMobile">
  <a href="#s1">Intro</a>
  <a href="#s2">What We Collect</a>
  <a href="#s3">How We Use It</a>
  <a href="#s4">Payments</a>
  <a href="#s5">Voting &amp; Results</a>
  <a href="#s6">Sessions</a>
  <a href="#s7">Abuse Prevention</a>
  <a href="#s8">Security</a>
  <a href="#s9">Retention</a>
  <a href="#s10">Sharing</a>
  <a href="#s11">Your Rights</a>
  <a href="#s12">Children</a>
  <a href="#s13">Changes</a>
  <a href="#s14">Contact</a>
</nav>

<div class="wrap">
  <aside class="toc" id="toc">
    <div class="toc-label">Policy Index</div>
    <div class="toc-sub">14 sections</div>
    <ol>
      <li><a href="#s1"><span class="num">1</span> Introduction</a></li>
      <li><a href="#s2"><span class="num">2</span> Information We Collect</a></li>
      <li><a href="#s3"><span class="num">3</span> How We Use It</a></li>
      <li><a href="#s4"><span class="num">4</span> Payment Processing</a></li>
      <li><a href="#s5"><span class="num">5</span> Voting &amp; Results</a></li>
      <li><a href="#s6"><span class="num">6</span> Sessions &amp; Cookies</a></li>
      <li><a href="#s7"><span class="num">7</span> Abuse Prevention</a></li>
      <li><a href="#s8"><span class="num">8</span> Data Security</a></li>
      <li><a href="#s9"><span class="num">9</span> Data Retention</a></li>
      <li><a href="#s10"><span class="num">10</span> Sharing Your Data</a></li>
      <li><a href="#s11"><span class="num">11</span> Your Rights</a></li>
      <li><a href="#s12"><span class="num">12</span> Children's Privacy</a></li>
      <li><a href="#s13"><span class="num">13</span> Changes to This Policy</a></li>
      <li><a href="#s14"><span class="num">14</span> Contact</a></li>
    </ol>
  </aside>

  <main>

    <section class="section" id="s1">
      <div class="section-head"><div class="num">1</div><h2>Introduction</h2></div>
      <p>This Privacy Policy explains how the Zambia Wedding Industry Awards ("ZWIA," "we," "us," or "our") collects, uses, stores, and protects information when you create an account, vote, or make a payment through our voting platform. By using the platform, you agree to the collection and use of information as described here.</p>
    </section>

    <section class="section" id="s2">
      <div class="section-head"><div class="num">2</div><h2>Information We Collect</h2></div>
      <p>To create an account and take part in voting, we collect the following directly from you:</p>
      <div class="data-grid">
        <div class="data-card">
          <div class="d-title">Name</div>
          <div class="d-why">Shown on payment receipts and used to identify your account.</div>
        </div>
        <div class="data-card">
          <div class="d-title">Email address</div>
          <div class="d-why">Used as your account login and for confirmations. This is also how your votes are recorded against your account.</div>
        </div>
        <div class="data-card">
          <div class="d-title">Phone number</div>
          <div class="d-why">Used for account verification and payment confirmation.</div>
        </div>
        <div class="data-card">
          <div class="d-title">Password</div>
          <div class="d-why">Stored in encrypted (hashed) form only. We never store or have access to your plain-text password.</div>
        </div>
        <div class="data-card">
          <div class="d-title">Payment details</div>
          <div class="d-why">Handled by our payment processor (see Section 4) — we store a payment reference and status, not your card or mobile money details.</div>
        </div>
        <div class="data-card">
          <div class="d-title">Voting activity</div>
          <div class="d-why">Which nominees you've voted for, tied to your account email, so duplicate votes for the same nominee can be prevented.</div>
        </div>
      </div>
    </section>

    <section class="section" id="s3">
      <div class="section-head"><div class="num">3</div><h2>How We Use Your Information</h2></div>
      <ul>
        <li><strong>Account access:</strong> To create, verify, and let you log into your voting account.</li>
        <li><strong>Voting integrity:</strong> To confirm you have a valid, paid account, and to prevent the same person from voting for the same nominee more than once.</li>
        <li><strong>Communication:</strong> To send confirmations, updates about the awards, or respond to your enquiries.</li>
        <li><strong>Platform security:</strong> To detect and prevent fraud, abuse, and excessive automated requests (see Section 7).</li>
        <li><strong>Legal compliance:</strong> Where required by Zambian law or a valid legal request.</li>
      </ul>
    </section>

    <section class="section" id="s4">
      <div class="section-head"><div class="num">4</div><h2>Payment Processing</h2></div>
      <p>Account creation on ZWIA requires a one-time payment, processed through our third-party payment partner, Lenco. When you pay:</p>
      <ul>
        <li>You are redirected to Lenco's secure checkout — we do not see or store your card number, mobile money PIN, or other sensitive payment credentials.</li>
        <li>Lenco confirms the outcome of your payment back to us. We record the payment reference, amount, currency, and status (successful, failed, or pending) to activate your account and keep a record for support purposes.</li>
        <li>Any disputes about a charge itself (e.g. being billed incorrectly) should be raised with Lenco or your bank/mobile money provider directly, in addition to contacting us.</li>
      </ul>
    </section>

    <section class="section" id="s5">
      <div class="section-head"><div class="num">5</div><h2>Voting &amp; Public Results</h2></div>
      <ul>
        <li>Individual votes are tied to your account email internally, but <strong>your identity is not displayed publicly</strong> next to any nominee's vote count.</li>
        <li>Aggregate results (total votes per nominee, category leaderboards) are visible to event organizers and may be published publicly as part of the awards.</li>
        <li>Organizers and administrators of the platform can view voter activity (who voted, and for whom) for audit and anti-fraud purposes, as described in Section 7 of our Terms &amp; Conditions.</li>
      </ul>
    </section>

    <section class="section" id="s6">
      <div class="section-head"><div class="num">6</div><h2>Sessions &amp; Cookies</h2></div>
      <p>We use a session cookie to keep you logged in while you use the platform. This cookie is strictly functional — it does not track you across other websites, and it's cleared when you log out or your session expires. We do not currently use third-party advertising or analytics cookies.</p>
    </section>

    <section class="section" id="s7">
      <div class="section-head"><div class="num">7</div><h2>Abuse Prevention &amp; Rate Limiting</h2></div>
      <p>To keep the voting platform available and reliable for everyone, we automatically monitor request activity per account and, where no account is yet identified, per IP address. If an unusually high number of requests is detected in a short period, that account or connection may be temporarily blocked from the platform.</p>
      <div class="callout">
        <span class="mark">!</span>
        <span>Request metadata used for this purpose (timestamps and counts) is kept only long enough to enforce these limits, and is not used for any other purpose.</span>
      </div>
    </section>

    <section class="section" id="s8">
      <div class="section-head"><div class="num">8</div><h2>Data Security</h2></div>
      <ul>
        <li>Passwords are stored using industry-standard one-way hashing — they cannot be reversed or read, even by us.</li>
        <li>All database queries are built using parameterized statements to protect against common attacks such as SQL injection.</li>
        <li>Access to administrative views of voter and payment data is restricted to a specific list of authorized organizer accounts.</li>
        <li>While we take reasonable technical measures to protect your information, no online system can be guaranteed 100% secure, and we cannot guarantee absolute security of data transmitted to us.</li>
      </ul>
    </section>

    <section class="section" id="s9">
      <div class="section-head"><div class="num">9</div><h2>Data Retention</h2></div>
      <p>We retain your account, voting, and payment records for as long as your account remains active and for a reasonable period afterward, to resolve disputes, maintain the accuracy of award results, and comply with applicable financial record-keeping obligations. You may request deletion of your account as described in Section 11, subject to those obligations.</p>
    </section>

    <section class="section" id="s10">
      <div class="section-head"><div class="num">10</div><h2>Sharing Your Data</h2></div>
      <ul>
        <li>We do not sell your personal information to third parties.</li>
        <li>Information is shared with our payment processor (Lenco) solely to process your account payment.</li>
        <li>Aggregate, anonymized voting statistics may be shared publicly or with sponsors as part of promoting the awards.</li>
        <li>We may disclose information where required by law, or to protect the rights, safety, and integrity of the platform and its users.</li>
      </ul>
    </section>

    <section class="section" id="s11">
      <div class="section-head"><div class="num">11</div><h2>Your Rights</h2></div>
      <p>You may contact us at any time (Section 14) to:</p>
      <ul>
        <li>Request a copy of the personal information we hold about you.</li>
        <li>Correct inaccurate details on your account, such as your name or phone number.</li>
        <li>Request that your account be deactivated or your personal information deleted, subject to our retention obligations under Section 9.</li>
      </ul>
      <div class="callout rust-callout">
        <span class="mark">!</span>
        <span>Deleting your account does not remove or alter the outcome of votes already cast, since this would compromise the integrity of the awards' results. Your identifying details will be removed from those records where technically possible.</span>
      </div>
    </section>

    <section class="section" id="s12">
      <div class="section-head"><div class="num">12</div><h2>Children's Privacy</h2></div>
      <p>The voting platform is not directed at children, and we do not knowingly collect personal information from anyone under the age of 16. If we become aware that we have inadvertently collected such information, we will take steps to delete it.</p>
    </section>

    <section class="section" id="s13">
      <div class="section-head"><div class="num">13</div><h2>Changes to This Policy</h2></div>
      <p>We may update this Privacy Policy from time to time to reflect changes in our practices or for legal reasons. Material changes will be communicated via email or posted on the platform. Continued use of the platform after changes take effect constitutes acceptance of the revised policy.</p>
    </section>

    <section class="section" id="s14">
      <div class="section-head"><div class="num">14</div><h2>Contact Us</h2></div>
      <p>If you have questions about this Privacy Policy or wish to exercise any of the rights described above, please contact us at:</p>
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