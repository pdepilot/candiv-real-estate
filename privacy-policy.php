<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="description"
    content="CANDIV Real Estate privacy policy explaining how personal information is collected, used, protected and managed.">
  <title>Privacy Policy | CANDIV Real Estate</title>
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
      padding: 165px 0 75px;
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
      max-width: 760px;
      color: rgba(255, 255, 255, .7);
      font-size: 1rem
    }

    .policy-wrap {
      padding: 80px 0 95px
    }

    .policy-layout {
      display: grid;
      grid-template-columns: 270px minmax(0, 1fr);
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

    .policy {
      background: #fff;
      border: 1px solid var(--line);
      box-shadow: var(--shadow);
      padding: 45px
    }

    .policy-section {
      scroll-margin-top: 120px;
      padding-bottom: 32px;
      margin-bottom: 32px;
      border-bottom: 1px solid var(--line)
    }

    .policy-section:last-child {
      border-bottom: 0;
      margin-bottom: 0;
      padding-bottom: 0
    }

    .policy h2 {
      font-size: 2.25rem;
      margin-bottom: 14px
    }

    .policy h3 {
      font-size: 1.5rem;
      margin: 22px 0 10px
    }

    .policy p {
      color: var(--muted);
      margin-bottom: 14px
    }

    .policy ul {
      padding-left: 22px;
      color: var(--muted);
      display: grid;
      gap: 8px;
      margin: 12px 0 18px
    }

    .highlight {
      background: var(--cream);
      border-left: 4px solid var(--gold);
      padding: 20px 22px;
      margin: 22px 0
    }

    .highlight strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 1.4rem;
      margin-bottom: 6px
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

      .policy-layout {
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

      .policy {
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
      <div class="container"><span class="eyebrow">Legal & Privacy</span>
        <h1>Privacy Policy</h1>
        <p>This policy explains how CANDIV Real Estate may collect, use, store and protect personal information when you
          use our website, contact our team or request property services.</p>
      </div>
    </section>

    <section class="policy-wrap">
      <div class="container policy-layout">
        <aside class="toc">
          <h3>Policy Contents</h3>
          <nav>
            <a href="#overview">1. Overview</a><a href="#information">2. Information We Collect</a><a href="#use">3. How
              We Use Information</a><a href="#sharing">4. Information Sharing</a><a href="#cookies">5. Cookies & Website
              Data</a><a href="#security">6. Data Security</a><a href="#retention">7. Data Retention</a><a
              href="#rights">8. Your Rights</a><a href="#children">9. Children</a><a href="#links">10. External
              Links</a><a href="#changes">11. Policy Changes</a><a href="#contact">12. Contact Us</a>
          </nav>
        </aside>

        <article class="policy">
          <section class="policy-section" id="overview">
            <h2>1. Overview</h2>
            <p>CANDIV Real Estate respects the privacy of visitors, clients, property owners, agents and other people
              who interact with our website or services. We aim to handle personal information responsibly and only for
              legitimate business and service purposes.</p>
            <p>This Privacy Policy applies to information submitted through forms, property enquiries, inspection
              requests, account features, email, telephone, WhatsApp or other communication channels connected with
              CANDIV Real Estate.</p>
          </section>

          <section class="policy-section" id="information">
            <h2>2. Information We May Collect</h2>
            <p>Depending on how you use the website, we may collect information such as:</p>
            <ul>
              <li>Name and contact details, including telephone number and email address.</li>
              <li>Property preferences, budget, preferred location and property type.</li>
              <li>Inspection requests, enquiry details and communication history.</li>
              <li>Information provided when listing a property for sale or rent.</li>
              <li>Saved properties, favourites or account preferences.</li>
              <li>Basic technical information such as browser type, device type and website usage data.</li>
            </ul>
            <p>We do not intentionally request information that is unnecessary for the property service being provided.
            </p>
          </section>

          <section class="policy-section" id="use">
            <h2>3. How We Use Personal Information</h2>
            <p>Information may be used to provide and improve CANDIV services, including:</p>
            <ul>
              <li>Responding to property enquiries.</li>
              <li>Arranging physical or virtual inspections.</li>
              <li>Helping clients find suitable properties or land.</li>
              <li>Communicating with property owners, agents or authorised representatives.</li>
              <li>Managing saved properties and client dashboard features.</li>
              <li>Sending relevant property updates where permission has been given.</li>
              <li>Maintaining website security and improving user experience.</li>
              <li>Meeting legal, regulatory or administrative obligations where applicable.</li>
            </ul>
          </section>

          <section class="policy-section" id="sharing">
            <h2>4. When Information May Be Shared</h2>
            <p>CANDIV does not sell personal information. Information may be shared only when reasonably necessary to
              provide a requested service or meet a legal obligation.</p>
            <p>This may include sharing relevant details with property owners, authorised agents, service providers,
              lawyers, surveyors, valuers, technical professionals or other parties involved in a property transaction,
              where appropriate.</p>
            <div class="highlight"><strong>Service-related sharing</strong><span>Only information reasonably required
                for the relevant property enquiry, inspection or transaction should be shared.</span></div>
          </section>

          <section class="policy-section" id="cookies">
            <h2>5. Cookies and Website Data</h2>
            <p>The website may use cookies, local browser storage or similar technologies to remember preferences, saved
              listings, form activity or other website settings. Some demonstration features currently use browser
              storage to keep information on the user's device.</p>
            <p>You may control or delete browser storage and cookies through your browser settings, although doing so
              may affect certain website features.</p>
          </section>

          <section class="policy-section" id="security">
            <h2>6. Data Security</h2>
            <p>CANDIV takes reasonable organisational and technical steps to protect personal information against
              unauthorised access, misuse, alteration or loss. However, no internet-based system can guarantee absolute
              security.</p>
            <p>Users should avoid sending sensitive financial credentials, passwords or confidential documents through
              unsecured communication channels.</p>
          </section>

          <section class="policy-section" id="retention">
            <h2>7. Data Retention</h2>
            <p>Personal information should be retained only for as long as reasonably necessary for the purpose for
              which it was collected, including service delivery, record keeping, dispute resolution and legal
              obligations.</p>
            <p>Information that is no longer needed may be deleted, anonymised or securely archived as appropriate.</p>
          </section>

          <section class="policy-section" id="rights">
            <h2>8. Your Privacy Rights</h2>
            <p>Subject to applicable law, you may request access to personal information held about you or ask for
              inaccurate information to be corrected. You may also request deletion or restriction of certain
              information where appropriate.</p>
            <p>You may unsubscribe from optional marketing communications at any time.</p>
          </section>

          <section class="policy-section" id="children">
            <h2>9. Children's Privacy</h2>
            <p>CANDIV Real Estate services are intended for people who are legally able to enter property-related
              transactions or act through an authorised adult or representative. We do not knowingly collect personal
              information from children for property transactions.</p>
          </section>

          <section class="policy-section" id="links">
            <h2>10. External Links and Third-Party Services</h2>
            <p>The website may contain links to external websites or services, including maps, social media, WhatsApp,
              payment services or other platforms. CANDIV is not responsible for the privacy practices of third-party
              websites.</p>
            <p>Users should review the privacy policies of those services before submitting information to them.</p>
          </section>

          <section class="policy-section" id="changes">
            <h2>11. Changes to This Privacy Policy</h2>
            <p>CANDIV may update this Privacy Policy when website features, services, business practices or legal
              requirements change. The version published on this website will apply from the time it is made available
              unless otherwise stated.</p>
          </section>

          <section class="policy-section" id="contact">
            <h2>12. Contact Us</h2>
            <p>If you have questions about this Privacy Policy or how your information is handled, contact CANDIV Real
              Estate.</p>
            <div class="contact-box">
              <h3>CANDIV Real Estate</h3>
              <p>Owerri, Imo State, Nigeria</p>
              <p>Telephone: <a href="tel:+2347071460320">+234 707 146 0320</a></p>
              <p>Email: <a href="mailto:candivgroup@gmail.com">candivgroup@gmail.com</a></p>
              <p>Website contact: <a href="contact">Contact CANDIV</a></p>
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
          <li><a href="terms">Terms of Use</a></li>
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
    menuToggle?.addEventListener('click', () => { const open = navLinks.classList.toggle('open'); menuToggle.textContent = open ? '✕' : '☰' });
    window.addEventListener('scroll', () => { document.getElementById('header')?.classList.toggle('scrolled', window.scrollY > 55); backTop.classList.toggle('visible', window.scrollY > 650) });
    backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>

</html>