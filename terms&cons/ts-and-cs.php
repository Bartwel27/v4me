<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Terms & Conditions · ZWIA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(145deg, #f7f1eb 0%, #e8ddd2 100%);
            font-family: 'Segoe UI', 'Inter', system-ui, -apple-system, sans-serif;
            padding: 2.5rem 1.5rem;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            max-width: 1100px;
            width: 100%;
            background: rgba(255, 252, 249, 0.92);
            backdrop-filter: blur(4px);
            border-radius: 48px;
            box-shadow: 0 30px 60px -20px rgba(40, 25, 15, 0.3),
                        0 8px 24px rgba(0,0,0,0.04);
            padding: 2.8rem 3.2rem;
            border: 1px solid rgba(255, 235, 220, 0.5);
            transition: 0.2s;
        }

        /* ----- header ----- */
        .header {
            text-align: center;
            padding-bottom: 2rem;
            border-bottom: 2px dashed #e5d5c6;
            margin-bottom: 2.4rem;
            position: relative;
        }

        .header .icon-ring {
            display: inline-block;
            background: #2d1f14;
            color: #f2e3d8;
            width: 70px;
            height: 70px;
            line-height: 74px;
            border-radius: 50%;
            font-size: 2rem;
            margin-bottom: 0.8rem;
            box-shadow: 0 12px 24px -8px rgba(45, 31, 20, 0.25);
        }

        .header h1 {
            font-size: 2.6rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: #1f130b;
        }

        .header h1 span {
            background: linear-gradient(135deg, #b8865b, #8f6342);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header .sub {
            font-size: 1.05rem;
            font-weight: 500;
            color: #4f3d2e;
            background: #efe5dc;
            display: inline-block;
            padding: 0.2rem 1.8rem;
            border-radius: 40px;
            margin-top: 0.3rem;
            letter-spacing: 0.4px;
        }

        .header .meta-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.2rem 2.5rem;
            margin-top: 1.2rem;
            font-size: 0.95rem;
            color: #4f3d2e;
        }

        .header .meta-grid i {
            color: #b8865b;
            width: 1.4rem;
        }

        /* ----- sections ----- */
        .section {
            margin-bottom: 2.2rem;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.35rem;
            font-weight: 600;
            color: #1f130b;
            margin-bottom: 1rem;
            padding-bottom: 0.4rem;
            border-bottom: 2px solid #efe3d9;
        }

        .section-title i {
            color: #b8865b;
            font-size: 1.3rem;
            width: 2rem;
            text-align: center;
        }

        .section p, .section li {
            font-size: 1rem;
            line-height: 1.75;
            color: #2b1f17;
        }

        .section ul {
            list-style: none;
            padding-left: 0.2rem;
        }

        .section ul li {
            position: relative;
            padding-left: 2rem;
            margin-bottom: 0.45rem;
        }

        .section ul li::before {
            content: "▹";
            color: #b8865b;
            font-size: 1.1rem;
            position: absolute;
            left: 0.2rem;
            top: 0.1rem;
        }

        .highlight {
            background: #f6ede6;
            border-radius: 20px;
            padding: 1.2rem 1.8rem;
            border-left: 6px solid #b8865b;
            margin: 0.6rem 0 0.2rem;
            font-weight: 450;
        }

        .highlight i {
            color: #b8865b;
            margin-right: 10px;
        }

        .badge-gold {
            background: #2d1f14;
            color: #f2e3d8;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 0.2rem 1rem;
            border-radius: 30px;
            letter-spacing: 0.5px;
            display: inline-block;
            margin-left: 10px;
            text-transform: uppercase;
        }

        /* ----- contact block ----- */
        .contact-block {
            background: #f2e8df;
            border-radius: 24px;
            padding: 1.2rem 2rem;
            display: inline-flex;
            flex-wrap: wrap;
            gap: 1.2rem 2.8rem;
            margin-top: 0.4rem;
            border: 1px solid #ddd0c2;
        }

        .contact-block span i {
            width: 1.8rem;
            color: #b8865b;
        }

        /* ----- footer ----- */
        .footer {
            border-top: 2px dashed #e5d5c6;
            padding-top: 2rem;
            margin-top: 2.2rem;
            text-align: center;
            color: #4f3d2e;
        }

        .footer .footer-icons {
            display: flex;
            justify-content: center;
            gap: 2rem;
            font-size: 1.2rem;
            margin-bottom: 0.6rem;
        }

        .footer .footer-icons i {
            color: #b8865b;
        }

        .footer small {
            display: block;
            margin-top: 0.6rem;
            font-size: 0.8rem;
            color: #7a6453;
        }

        /* ----- responsive ----- */
        @media (max-width: 780px) {
            .card { padding: 2rem 1.6rem; border-radius: 32px; }
            .header h1 { font-size: 2rem; }
            .header .meta-grid { gap: 0.6rem 1.6rem; }
            .section-title { font-size: 1.2rem; }
            .contact-block { flex-direction: column; gap: 0.6rem; align-items: flex-start; }
        }

        @media (max-width: 480px) {
            body { padding: 1rem 0.6rem; }
            .card { padding: 1.4rem 1rem; border-radius: 24px; }
            .header h1 { font-size: 1.6rem; }
            .header .icon-ring { width: 56px; height: 56px; line-height: 60px; font-size: 1.5rem; }
            .section ul li { padding-left: 1.6rem; }
        }

        /* print */
        @media print {
            body { background: white; padding: 0.2in; }
            .card { box-shadow: none; border: 1px solid #ccc; backdrop-filter: none; background: white; }
            .header .icon-ring { background: #222; color: white; }
        }
    </style>
</head>
<body>
<div class="card">

    <!-- HEADER -->
    <div class="header">
        <div class="icon-ring"><i class="fas fa-crown"></i></div>
        <h1><span>Terms</span> &amp; Conditions</h1>
        <div class="sub">Zambia Wedding Industry Awards</div>
        <div class="meta-grid">
            <span><i class="fas fa-calendar-alt"></i> Effective: <strong>[Insert Date]</strong></span>
            <span><i class="fas fa-user-tie"></i> Organizer: <strong>[Insert Organizer]</strong></span>
            <span><i class="fas fa-globe-africa"></i> <strong>[Insert Website]</strong></span>
        </div>
    </div>

    <!-- 1. INTRODUCTION -->
    <div class="section">
        <div class="section-title"><i class="fas fa-feather-alt"></i> 1. Introduction</div>
        <p>Welcome to the Zambia Wedding Industry Awards (“ZWIA,” “we,” “us,” or “our”). By participating in the voting process, you (“Voter,” “Nominee,” or “Participant”) agree to be bound by these Terms and Conditions. These terms govern the voting process for the ZWIA and are designed to ensure a fair, transparent, and competitive environment for all participants.</p>
    </div>

    <!-- 2. VOTING ELIGIBILITY -->
    <div class="section">
        <div class="section-title"><i class="fas fa-users"></i> 2. Voting Eligibility</div>
        <ul>
            <li>Voting is open to <strong>everyone</strong> — the general public, clients, family, friends, and supporters of all ages.</li>
            <li>Votes are only valid if cast through the official ZWIA voting platform (website / mobile application).</li>
            <li><strong>Business owners are expressly permitted</strong> to vote for their own businesses as a legitimate form of support for their brand.</li>
        </ul>
    </div>

    <!-- 3. ACCOUNT REGISTRATION & PAYMENT -->
    <div class="section">
        <div class="section-title"><i class="fas fa-id-card"></i> 3. Account Registration &amp; Payment</div>
        <ul>
            <li><strong>Account Creation:</strong> To participate in voting, all voters are required to create an account on the official ZWIA voting platform.</li>
            <li><strong>Required Information:</strong> During registration, voters must provide a valid <strong>email address</strong> and <strong>phone number</strong>. This information is necessary for account verification, vote confirmation, and communication regarding the awards.</li>
            <li><strong>Account Fee:</strong> Access to the voting platform requires a <strong>non-refundable account creation fee</strong>. Details regarding the fee amount and payment methods are available on the voting platform.</li>
            <li><strong>Payment Confirmation:</strong> Your account will only be activated upon successful payment confirmation. Once payment is made, you will gain full access to vote for your preferred nominees.</li>
            <li><strong>One Account Per Person:</strong> Each individual is permitted to create only one (1) account. Duplicate accounts created by the same person will be flagged and may result in disqualification.</li>
        </ul>
    </div>

    <!-- 4. VOTING RULES & LIMITS -->
    <div class="section">
        <div class="section-title"><i class="fas fa-check-double"></i> 4. Voting Rules &amp; Limits</div>
        <ul>
            <li><strong>Unlimited Voting:</strong> There is no daily or hourly limit on the number of votes a person can cast. Voters are encouraged to support their favorite nominees as often as they wish.</li>
            <li><strong>One Vote Per Nominee:</strong> Each voter may cast <strong>only one (1) vote per nominee</strong> throughout the entire voting period. Duplicate votes for the same nominee by the same voter will be voided.</li>
            <li><strong>Vote for Anyone:</strong> Voters may cast votes for <strong>any and all nominees</strong> within a single category. There is no restriction limiting a voter to only one nominee per category — you are free to support multiple businesses in the same category.</li>
            <li><strong>How to Vote:</strong> Each vote is cast by selecting a nominee and submitting your choice through the official voting platform.</li>
            <li><strong>Voting Period:</strong> The voting period opens on <strong>[Insert Start Date]</strong> at <strong>[Time]</strong> and closes on <strong>[Insert End Date]</strong> at <strong>[Time]</strong>. All times are in Central Africa Time (CAT).</li>
        </ul>
    </div>

    <!-- 5. ZERO TOLERANCE FOR CHEATING -->
    <div class="section">
        <div class="section-title"><i class="fas fa-shield-virus"></i> 5. Zero Tolerance for Cheating</div>
        <p>The integrity of the awards is paramount. The following actions constitute a breach of these terms and will result in immediate disqualification of the nominee and/or voiding of votes:</p>
        <ul>
            <li><strong>Automated Voting:</strong> The use of bots, scripts, macros, or any automated software to generate votes.</li>
            <li><strong>Proxy Voting:</strong> Using VPNs or proxy servers to mask IP addresses to manipulate voting.</li>
            <li><strong>Fake Accounts:</strong> Creating multiple fake email addresses or social media accounts to cast additional votes.</li>
            <li><strong>Duplicate Voting:</strong> Attempting to vote more than once for the same nominee using different accounts or methods.</li>
            <li><strong>Fraudulent Activity:</strong> Purchasing votes through third-party services or engaging in any other form of vote manipulation.</li>
            <li><strong>Harassment:</strong> Intimidating, harassing, or coercing other voters or nominees.</li>
        </ul>
    </div>

    <!-- 6. EXCESSIVE REQUESTS & SYSTEM ABUSE -->
    <div class="section">
        <div class="section-title"><i class="fas fa-exclamation-triangle"></i> 6. Excessive Requests &amp; System Abuse</div>
        <ul>
            <li><strong>Rate Limiting:</strong> To maintain the stability and performance of our voting platform, excessive or automated requests sent to our servers are strictly prohibited.</li>
            <li><strong>Account Blocking:</strong> Sending an unusually high volume of requests in a short period — even if you have paid for your account — will be considered system abuse. Such activity will result in <strong>temporary or permanent blocking of your account without refund</strong>.</li>
            <li><strong>No Refund for Abuse:</strong> If your account is blocked due to violation of this provision, <strong>no refund</strong> of the account creation fee will be issued.</li>
            <li><strong>Fair Usage:</strong> All voters are expected to use the platform reasonably and in good faith. The platform is designed for manual voting by individuals, not for automated or bulk request submissions.</li>
        </ul>
        <div class="highlight">
            <i class="fas fa-info-circle"></i> <strong>Important:</strong> Sending a large number of requests may lead to account blocking regardless of payment status. No refunds will be given for abuse-related blocks.
        </div>
    </div>

    <!-- 7. TRANSPARENCY AND SECURITY -->
    <div class="section">
        <div class="section-title"><i class="fas fa-lock"></i> 7. Transparency &amp; Security</div>
        <ul>
            <li><strong>Secure Recording:</strong> All votes are securely recorded and stored in our database. We utilize advanced security protocols to prevent data breaches and unauthorized access.</li>
            <li><strong>Audit Trail:</strong> ZWIA reserves the right to conduct random audits of the voting data to ensure accuracy and fairness.</li>
            <li><strong>Verification:</strong> We may employ verification processes (such as CAPTCHA or email/SMS verification) to confirm the legitimacy of votes and prevent fraudulent activity.</li>
            <li><strong>Data Privacy:</strong> Your email address and phone number will be used solely for voting-related communications and will not be shared with third parties without your consent, except as required by law.</li>
        </ul>
    </div>

    <!-- 8. PROMOTION AND MARKETING -->
    <div class="section">
        <div class="section-title"><i class="fas fa-bullhorn"></i> 8. Promotion &amp; Marketing</div>
        <p>Nominees are strongly encouraged to actively market their brand to secure support and votes. This includes, but is not limited to:</p>
        <ul>
            <li>Social media campaigns (Facebook, Instagram, Twitter, TikTok).</li>
            <li>Email newsletters to clients and supporters.</li>
            <li>In-store signage and direct client outreach.</li>
        </ul>
        <p style="margin-top:0.2rem; font-style:italic; color:#5f4e3e;">* While marketing is encouraged, it must be conducted ethically and in accordance with these Terms and Conditions.</p>
    </div>

    <!-- 9. DISCLAIMER AND LIABILITY -->
    <div class="section">
        <div class="section-title"><i class="fas fa-scale-balanced"></i> 9. Disclaimer &amp; Liability</div>
        <ul>
            <li><strong>No Guarantee:</strong> Participation in the ZWIA does not guarantee a win. The winner is determined solely by the final vote tally, subject to disqualification rules.</li>
            <li><strong>Technical Errors:</strong> ZWIA is not responsible for technical malfunctions, network failures, or human errors that may result in lost or misdirected votes, provided we take reasonable steps to rectify such issues.</li>
            <li><strong>Third-Party Platforms:</strong> ZWIA is not liable for issues arising from third-party platforms (e.g., social media) used to promote the awards.</li>
            <li><strong>Payment Disputes:</strong> Any disputes regarding payment processing must be resolved directly with the payment service provider.</li>
        </ul>
    </div>

    <!-- 10. MODIFICATION AND CANCELLATION -->
    <div class="section">
        <div class="section-title"><i class="fas fa-pen-fancy"></i> 10. Modification &amp; Cancellation</div>
        <ul>
            <li>ZWIA reserves the right to modify, suspend, or cancel the voting process at any time due to technical issues, fraud, or circumstances beyond our control.</li>
            <li>If the voting process is cancelled, a notice will be posted on the official ZWIA website and social media channels.</li>
            <li>Changes to these Terms and Conditions will be communicated via email or posted on the website. Continued use of the platform constitutes acceptance of the revised terms.</li>
        </ul>
    </div>

    <!-- 11. INTELLECTUAL PROPERTY -->
    <div class="section">
        <div class="section-title"><i class="far fa-copyright"></i> 11. Intellectual Property</div>
        <p>By submitting a nomination or voting, participants grant ZWIA the right to use their business name, logo, and images for promotional purposes related to the awards.</p>
    </div>

    <!-- 12. GOVERNING LAW -->
    <div class="section">
        <div class="section-title"><i class="fas fa-gavel"></i> 12. Governing Law</div>
        <p>These Terms and Conditions shall be governed by and construed in accordance with the laws of the Republic of Zambia. Any disputes arising out of or in connection with these terms shall be subject to the exclusive jurisdiction of the courts of Zambia.</p>
    </div>

    <!-- 13. CONTACT -->
    <div class="section">
        <div class="section-title"><i class="fas fa-address-card"></i> 13. Contact Us</div>
        <p>If you have any questions about these Terms and Conditions, please contact us at:</p>
        <div class="contact-block">
            <span><i class="fas fa-envelope"></i> <strong>[Insert Email Address]</strong></span>
            <span><i class="fas fa-phone-alt"></i> <strong>[Insert Phone Number]</strong></span>
            <span><i class="fas fa-map-pin"></i> <strong>[Insert Physical Address]</strong></span>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <div class="footer-icons">
            <i class="fas fa-gem"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-handshake"></i>
        </div>
        <p style="font-weight: 450; letter-spacing: 0.3px;">Zambia Wedding Industry Awards · Fairness · Transparency · Integrity</p>
        <small>
            <i class="fas fa-exclamation-circle"></i> Disclaimer: This document is for informational purposes. Review by a legal professional is recommended.
        </small>
    </div>

</div>
</body>
</html>