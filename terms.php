<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="description"
    content="Terms and Conditions governing use of the CANDIV Real Estate website and property services.">
  <title>Terms & Conditions | CANDIV Real Estate</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Cormorant+Garamond:wght@500;600;700&display=swap"
    rel="stylesheet">
  <style>
    :root {
      --navy: #071722;
      --navy2: #0b2735;
      --gold: #d6b46a;
      --gold2: #f1d69a;
      --cream: #f7f4ed;
      --paper: #fcfbf8;
      --ink: #17242d;
      --muted: #6d7a82;
      --line: rgba(9, 35, 48, .13);
      --shadow: 0 20px 55px rgba(7, 23, 34, .10);
      --container: min(1240px, calc(100% - 40px));
      --ease: 250ms ease
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0
    }

    html {
      scroll-behavior: smooth
    }

    body {
      font-family: "DM Sans", sans-serif;
      background: var(--paper);
      color: var(--ink);
      line-height: 1.72
    }

    a {
      text-decoration: none;
      color: inherit
    }

    button {
      font: inherit;
      cursor: pointer
    }

    h1,
    h2,
    h3 {
      font-family: "Cormorant Garamond", serif;
      line-height: 1.08
    }

    .container {
      width: var(--container);
      margin: auto
    }

    .header {
      position: fixed;
      inset: 0 0 auto;
      z-index: 1000;
      border-bottom: 1px solid rgba(255, 255, 255, .13);
      transition: var(--ease)
    }

    .header.scrolled {
      background: rgba(7, 23, 34, .97);
      backdrop-filter: blur(18px);
      box-shadow: 0 12px 35px rgba(0, 0, 0, .16)
    }

    .nav {
      width: var(--container);
      margin: auto;
      min-height: 88px;
      display: grid;
      grid-template-columns: 1fr auto 1fr;
      align-items: center;
      gap: 30px
    }

    .brand {
      display: inline-flex;
      flex-direction: column;
      width: max-content;
      color: #fff
    }

    .brand-name {
      font-family: "Cormorant Garamond", serif;
      font-size: 1.8rem;
      letter-spacing: .15em;
      font-weight: 700;
      line-height: .9
    }

    .brand-subtitle {
      color: var(--gold2);
      font-size: .61rem;
      letter-spacing: .32em;
      text-transform: uppercase;
      margin-top: 8px
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 28px
    }

    .nav-links a {
      color: rgba(255, 255, 255, .86);
      text-transform: uppercase;
      letter-spacing: .11em;
      font-size: .72rem;
      font-weight: 600;
      padding: 34px 0;
      position: relative
    }

    .nav-links a:after {
      content: "";
      position: absolute;
      left: 0;
      bottom: 23px;
      width: 0;
      height: 1px;
      background: var(--gold);
      transition: var(--ease)
    }

    .nav-links a:hover:after {
      width: 100%
    }

    .nav-actions {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      gap: 14px
    }

    .menu-toggle {
      display: none;
      background: none;
      border: 0;
      color: #fff;
      font-size: 1.6rem
    }

    .hero {
      padding: 165px 0 78px;
      background: linear-gradient(180deg, var(--navy), var(--navy2));
      color: #fff
    }

    .eyebrow {
      display: inline-block;
      color: var(--gold2);
      font-size: .68rem;
      text-transform: uppercase;
      letter-spacing: .19em;
      font-weight: 700
    }

    .hero h1 {
      font-size: clamp(3.5rem, 7vw, 6.5rem);
      margin: 14px 0 18px
    }

    .hero p {
      max-width: 780px;
      color: rgba(255, 255, 255, .7);
      font-size: 1rem
    }

    .terms-wrap {
      padding: 80px 0 95px
    }

    .terms-layout {
      display: grid;
      grid-template-columns: 275px minmax(0, 1fr);
      gap: 35px;
      align-items: start
    }

    .toc {
      position: sticky;
      top: 115px;
      background: #fff;
      border: 1px solid var(--line);
      padding: 22px
    }

    .toc h3 {
      font-size: 1.5rem;
      margin-bottom: 14px
    }

    .toc nav {
      display: grid;
      gap: 4px
    }

    .toc a {
      padding: 9px 0;
      border-bottom: 1px solid var(--line);
      font-size: .77rem;
      color: var(--muted)
    }

    .toc a:hover {
      color: #8b672e
    }

    .terms {
      background: #fff;
      border: 1px solid var(--line);
      box-shadow: var(--shadow);
      padding: 45px
    }

    .terms-section {
      scroll-margin-top: 120px;
      padding-bottom: 32px;
      margin-bottom: 32px;
      border-bottom: 1px solid var(--line)
    }

    .terms-section:last-child {
      border-bottom: 0;
      margin-bottom: 0;
      padding-bottom: 0
    }

    .terms h2 {
      font-size: 2.25rem;
      margin-bottom: 14px
    }

    .terms h3 {
      font-size: 1.45rem;
      margin: 22px 0 10px
    }

    .terms p {
      color: var(--muted);
      margin-bottom: 14px
    }

    .terms ul {
      padding-left: 22px;
      color: var(--muted);
      display: grid;
      gap: 8px;
      margin: 12px 0 18px
    }

    .notice {
      background: var(--cream);
      border-left: 4px solid var(--gold);
      padding: 20px 22px;
      margin: 20px 0
    }

    .notice strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 1.35rem;
      margin-bottom: 5px
    }

    .contact-box {
      background: var(--navy);
      color: #fff;
      padding: 25px;
      margin-top: 18px
    }

    .contact-box h3 {
      color: var(--gold2);
      margin-top: 0
    }

    .contact-box p,
    .contact-box a {
      color: rgba(255, 255, 255, .72)
    }

    .footer {
      background: #041018;
      color: #fff;
      padding: 68px 0 24px
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.4fr repeat(3, 1fr);
      gap: 38px
    }

    .footer h4 {
      color: var(--gold2);
      text-transform: uppercase;
      letter-spacing: .12em;
      font-size: .72rem;
      margin-bottom: 18px
    }

    .footer ul {
      list-style: none;
      display: grid;
      gap: 9px
    }

    .footer p,
    .footer a {
      color: rgba(255, 255, 255, .67);
      font-size: .84rem
    }

    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, .1);
      margin-top: 45px;
      padding-top: 21px;
      display: flex;
      justify-content: space-between;
      gap: 20px;
      color: rgba(255, 255, 255, .5);
      font-size: .75rem
    }

    .back-top {
      position: fixed;
      right: 22px;
      bottom: 22px;
      width: 46px;
      height: 46px;
      border: 0;
      background: var(--navy);
      color: #fff;
      opacity: 0;
      pointer-events: none;
      transition: .25s
    }

    .back-top.visible {
      opacity: 1;
      pointer-events: auto
    }

    @media(max-width:1050px) {
      .nav {
        grid-template-columns: 1fr auto
      }

      .nav-links {
        display: none;
        position: fixed;
        top: 88px;
        left: 0;
        right: 0;
        background: var(--navy);
        padding: 15px 20px 25px;
        flex-direction: column;
        align-items: stretch
      }

      .nav-links.open {
        display: flex
      }

      .nav-links a {
        padding: 14px 0
      }

      .nav-actions>*:not(.menu-toggle) {
        display: none
      }

      .menu-toggle {
        display: block
      }

      .terms-layout {
        grid-template-columns: 1fr
      }

      .toc {
        position: static
      }
    }

    @media(max-width:700px) {
      :root {
        --container: min(100% - 26px, 1240px)
      }

      .terms {
        padding: 28px 20px
      }

      .footer-grid {
        grid-template-columns: 1fr 1fr
      }

      .footer-bottom {
        flex-direction: column
      }
    }

    @media(max-width:480px) {
      .footer-grid {
        grid-template-columns: 1fr
      }
    }
  </style>
</head>

<body>
  <header class="header" id="header">
    <div class="container nav">
      <a href="index" class="brand" aria-label="CANDIV Real Estate homepage">
        <span class="brand-wordmark">
          <span class="brand-name">CANDIV</span>
          <span class="brand-subtitle">REAL ESTATE</span>
        </span>
      </a>

      <nav class="nav-links" id="navLinks" aria-label="Main navigation">
        <a href="index">Home</a>
        <a href="properties">Properties</a>
        <a href="rent">Rent</a>
        <a href="about">About</a>
        <a href="services">Services</a>
        <a href="blog">Blog</a>
        <a href="contact">Contact</a>
      </nav>

      <div class="nav-actions">
        <button class="icon-btn" aria-label="Saved properties">♡</button>
        <a class="btn btn-primary" href="list-property">List Your Property</a>
        <button class="icon-btn menu-toggle" id="menuToggle" aria-label="Open navigation"
          aria-expanded="false">☰</button>
      </div>
    </div>
  </header>

  <main>
    <section class="hero">
      <div class="container"><span class="eyebrow">Website & Service Terms</span>
        <h1>Terms & Conditions</h1>
        <p>These terms govern access to and use of the CANDIV Real Estate website, property listings, inspection
          requests, enquiry features and related real-estate services.</p>
      </div>
    </section>

    <section class="terms-wrap">
      <div class="container terms-layout">
        <aside class="toc">
          <h3>Terms Contents</h3>
          <nav>
            <a href="#acceptance">1. Acceptance of Terms</a>
            <a href="#services">2. Our Services</a>
            <a href="#listings">3. Property Listings</a>
            <a href="#verification">4. Property Verification</a>
            <a href="#user">5. User Responsibilities</a>
            <a href="#accounts">6. Accounts & Dashboards</a>
            <a href="#inspections">7. Inspections</a>
            <a href="#payments">8. Payments & Transactions</a>
            <a href="#agents">9. Agents & Third Parties</a>
            <a href="#content">10. Website Content</a>
            <a href="#availability">11. Website Availability</a>
            <a href="#liability">12. Limitation of Liability</a>
            <a href="#privacy">13. Privacy</a>
            <a href="#law">14. Governing Law</a>
            <a href="#changes">15. Changes to Terms</a>
            <a href="#contact">16. Contact</a>
          </nav>
        </aside>

        <article class="terms">
          <section class="terms-section" id="acceptance">
            <h2>1. Acceptance of Terms</h2>
            <p>By accessing or using the CANDIV Real Estate website, submitting an enquiry, booking an inspection,
              creating an account or using any related service, you agree to comply with these Terms and Conditions.</p>
            <p>If you do not agree with these terms, you should not use the website or related services.</p>
          </section>

          <section class="terms-section" id="services">
            <h2>2. Our Services</h2>
            <p>CANDIV Real Estate may provide property marketing, property sourcing, land acquisition support,
              inspection coordination, rental enquiries, property-management support, real-estate advisory and related
              services.</p>
            <p>The exact scope of service may depend on the property, client instruction, location, transaction type and
              any separate agreement entered into with CANDIV.</p>
          </section>

          <section class="terms-section" id="listings">
            <h2>3. Property Listings</h2>
            <p>Property descriptions, prices, photographs, videos, dimensions, availability and other listing
              information are provided for general information and marketing purposes.</p>
            <ul>
              <li>Property availability may change without notice.</li>
              <li>Prices may be changed by property owners or authorised representatives.</li>
              <li>Photographs and videos may not show every part of a property.</li>
              <li>Measurements, features and descriptions should be independently confirmed before a transaction.</li>
            </ul>
            <div class="notice"><strong>Important</strong><span>A website listing should not be treated as a substitute
                for physical inspection, title verification, survey checks or independent professional advice.</span>
            </div>
          </section>

          <section class="terms-section" id="verification">
            <h2>4. Property and Document Verification</h2>
            <p>Prospective buyers, tenants and investors are strongly encouraged to conduct appropriate verification
              before making payment or entering a binding transaction.</p>
            <p>This may include confirming ownership, title documents, survey plans, boundaries, planning approvals,
              encumbrances and the identity or authority of the seller or landlord.</p>
            <p>Where appropriate, clients should engage qualified lawyers, surveyors, valuers, engineers or other
              professionals.</p>
          </section>

          <section class="terms-section" id="user">
            <h2>5. User Responsibilities</h2>
            <p>Users must provide accurate information when submitting enquiries, booking inspections or using account
              features. You must not use the website to:</p>
            <ul>
              <li>Submit false or misleading information.</li>
              <li>Attempt to access another person's account or restricted website areas.</li>
              <li>Interfere with website security or functionality.</li>
              <li>Upload unlawful, misleading or unauthorised property information.</li>
              <li>Use website content for fraud, impersonation or other unlawful activity.</li>
            </ul>
          </section>

          <section class="terms-section" id="accounts">
            <h2>6. Accounts, Dashboards and Saved Information</h2>
            <p>Client, agent or administrative dashboard features may require authentication when the production website
              is fully connected to its backend system. Users are responsible for protecting their account credentials.
            </p>
            <p>Some current front-end demonstration features may store information in browser local storage. Such
              demonstration storage is device-specific and should not be treated as secure server-side account storage.
            </p>
          </section>

          <section class="terms-section" id="inspections">
            <h2>7. Property Inspections</h2>
            <p>Inspection requests are subject to property availability, agent availability and confirmation. Submitting
              an inspection form does not guarantee that the requested date or time has been accepted.</p>
            <p>Clients should wait for confirmation before travelling to an inspection location.</p>
          </section>

          <section class="terms-section" id="payments">
            <h2>8. Payments and Property Transactions</h2>
            <p>Users should not make payment solely because a property is displayed on the website. Payment instructions
              should be independently confirmed through authorised CANDIV representatives and the relevant transaction
              parties.</p>
            <p>Property prices may exclude legal fees, agency fees, taxes, registration fees, survey costs, valuation
              costs, service charges or other transaction expenses unless expressly stated otherwise.</p>
            <p>Any payment-plan calculator or estimate displayed on the website is illustrative and does not constitute
              a loan offer, mortgage approval or financial commitment.</p>
          </section>

          <section class="terms-section" id="agents">
            <h2>9. Agents, Property Owners and Third Parties</h2>
            <p>CANDIV may work with property owners, agents, lawyers, surveyors, contractors, developers and other third
              parties. Third-party services may be subject to separate terms, professional duties and charges.</p>
            <p>Users should verify the identity and authority of any person requesting money, documents or sensitive
              information in connection with a property transaction.</p>
          </section>

          <section class="terms-section" id="content">
            <h2>10. Website Content and Intellectual Property</h2>
            <p>The CANDIV name, website design, text, branding elements and original website content may not be copied,
              reproduced, republished or commercially exploited without appropriate permission, except where permitted
              by law.</p>
            <p>Property photographs and other media may also belong to property owners, agents, photographers or other
              rights holders.</p>
          </section>

          <section class="terms-section" id="availability">
            <h2>11. Website Availability</h2>
            <p>CANDIV may modify, suspend, remove or update website features without notice. We do not guarantee
              uninterrupted access to the website or that every feature will always be available.</p>
            <p>Maintenance, hosting problems, network interruptions, third-party services or technical issues may
              temporarily affect website operation.</p>
          </section>

          <section class="terms-section" id="liability">
            <h2>12. Limitation of Liability</h2>
            <p>To the extent permitted by applicable law, CANDIV is not responsible for losses resulting solely from
              reliance on unverified listing information, changes made by property owners, unauthorised third parties or
              decisions made without appropriate independent checks.</p>
            <p>Nothing in these terms is intended to exclude obligations or liabilities that cannot lawfully be
              excluded.</p>
          </section>

          <section class="terms-section" id="privacy">
            <h2>13. Privacy and Personal Information</h2>
            <p>Use of personal information is also governed by the CANDIV Real Estate Privacy Policy.</p>
            <p><a href="privacy-policy" style="color:#8b672e;font-weight:700">Read the Privacy Policy →</a></p>
          </section>

          <section class="terms-section" id="law">
            <h2>14. Governing Law and Disputes</h2>
            <p>These terms are intended to operate in accordance with applicable laws of the Federal Republic of
              Nigeria. Where a dispute arises, the parties should first attempt to resolve the issue through good-faith
              communication before pursuing other remedies available under applicable law.</p>
          </section>

          <section class="terms-section" id="changes">
            <h2>15. Changes to These Terms</h2>
            <p>CANDIV may update these Terms and Conditions when the website, services, operational practices or legal
              requirements change. Continued use of the website after updated terms are published may constitute
              acceptance of the revised terms where permitted by law.</p>
          </section>

          <section class="terms-section" id="contact">
            <h2>16. Contact CANDIV</h2>
            <p>For questions about these Terms and Conditions or a CANDIV Real Estate service, contact us through the
              details below.</p>
            <div class="contact-box">
              <h3>CANDIV Real Estate</h3>
              <p>Owerri, Imo State, Nigeria</p>
              <p>Telephone: <a href="tel:+2347071460320">+234 707 146 0320</a></p>
              <p>Email: <a href="mailto:candivgroup@gmail.com">candivgroup@gmail.com</a></p>
              <p><a href="contact">Open Contact Page →</a></p>
            </div>
          </section>
        </article>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-grid">
      <div>
        <h3 style="font-size:2rem;letter-spacing:.12em">CANDIV</h3>
        <p>Professional property sales, land acquisition, inspections, marketing and real-estate advisory services.</p>
      </div>
      <div>
        <h4>Explore</h4>
        <ul>
          <li><a href="properties">Properties</a></li>
          <li><a href="land">Land</a></li>
          <li><a href="services">Services</a></li>
          <li><a href="book-inspection">Book Inspection</a></li>
        </ul>
      </div>
      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="about">About CANDIV</a></li>
          <li><a href="blog">Blog</a></li>
          <li><a href="contact">Contact</a></li>
          <li><a href="agent">Agents</a></li>
        </ul>
      </div>
      <div>
        <h4>Legal</h4>
        <ul>
          <li><a href="privacy-policy">Privacy Policy</a></li>
          <li><a href="terms">Terms & Conditions</a></li>
          <li><a href="favourites">Favourites</a></li>
          <li><a href="client-dashboard">Client Dashboard</a></li>
        </ul>
      </div>
    </div>
    <div class="container footer-bottom"><span>© <span id="year"></span> CANDIV Real Estate. All rights
        reserved.</span><span>Owerri, Imo State, Nigeria</span></div>
  </footer>

  <button class="back-top" id="backTop" aria-label="Back to top">↑</button>
  <script>
    const menuToggle = document.getElementById('menuToggle'), navLinks = document.getElementById('navLinks'), backTop = document.getElementById('backTop');
    menuToggle?.addEventListener('click', () => { const open = navLinks.classList.toggle('open'); menuToggle.setAttribute('aria-expanded', String(open)); menuToggle.textContent = open ? '✕' : '☰' });
    window.addEventListener('scroll', () => { document.getElementById('header')?.classList.toggle('scrolled', window.scrollY > 55); backTop.classList.toggle('visible', window.scrollY > 650) });
    backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>

</html>