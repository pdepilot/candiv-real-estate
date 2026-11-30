<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="description"
    content="Book a property inspection with CANDIV Real Estate for houses, apartments, commercial properties and land.">
  <title>Book Inspection | CANDIV Real Estate</title>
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
      --shadow: 0 22px 65px rgba(7, 23, 34, .12);
      --container: min(1240px, calc(100% - 40px));
      --ease: 260ms ease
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
      line-height: 1.65
    }

    a {
      color: inherit;
      text-decoration: none
    }

    img {
      display: block;
      width: 100%
    }

    button,
    input,
    select,
    textarea {
      font: inherit
    }

    button {
      cursor: pointer
    }

    h1,
    h2,
    h3 {
      font-family: "Cormorant Garamond", serif;
      line-height: 1.05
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

      .brand {
      color: #fff;
      font-family: Georgia, serif;
      font-size: 25px;
      letter-spacing: 4px
    }

     .brand small {
      display: block;
      color: #f1d69a;
      font: 9px Arial;
      letter-spacing: 4px;
      margin-top: 4px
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
      position: relative;
      padding: 34px 0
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
      color: #fff;
      background: transparent;
      border: 0;
      font-size: 1.65rem
    }

    .hero {
      min-height: 72vh;
      display: flex;
      align-items: flex-end;
      color: #fff;
      background: linear-gradient(90deg, rgba(4, 16, 24, .96), rgba(4, 16, 24, .64) 58%, rgba(4, 16, 24, .2)), url("https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1900&q=88") center/cover
    }

    .hero-inner {
      padding: 175px 0 85px;
      max-width: 850px
    }

    .eyebrow {
      display: inline-block;
      color: var(--gold2);
      text-transform: uppercase;
      letter-spacing: .2em;
      font-size: .72rem;
      font-weight: 700
    }

    .hero h1 {
      font-size: clamp(3.6rem, 7vw, 7rem);
      margin: 15px 0
    }

    .hero p {
      max-width: 720px;
      color: rgba(255, 255, 255, .75);
      font-size: 1.04rem
    }

    .hero-actions {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      margin-top: 28px
    }

    .btn {
      min-height: 49px;
      padding: 0 21px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-transform: uppercase;
      letter-spacing: .09em;
      font-size: .68rem;
      font-weight: 700;
      border: 0
    }

    .btn.gold {
      background: var(--gold);
      color: var(--navy)
    }

    .btn.outline {
      border: 1px solid rgba(255, 255, 255, .28);
      color: #fff;
      background: transparent
    }

    .section {
      padding: 90px 0
    }

    .section.alt {
      background: var(--cream)
    }

    .label {
      color: #9d7434;
      text-transform: uppercase;
      letter-spacing: .18em;
      font-size: .7rem;
      font-weight: 700
    }

    .title {
      font-size: clamp(2.7rem, 5vw, 5rem);
      margin: 13px 0 20px
    }

    .lead {
      color: var(--muted);
      max-width: 730px
    }

    .booking-grid {
      display: grid;
      grid-template-columns: .85fr 1.15fr;
      gap: 50px;
      align-items: start
    }

    .info-panel {
      display: grid;
      gap: 15px
    }

    .info-card {
      background: #fff;
      border: 1px solid var(--line);
      padding: 22px
    }

    .info-card h3 {
      font-size: 1.65rem;
      margin-bottom: 8px
    }

    .info-card p {
      color: var(--muted);
      font-size: .84rem
    }

    .form-card {
      background: #fff;
      border: 1px solid var(--line);
      box-shadow: var(--shadow);
      padding: 36px
    }

    .form-card h2 {
      font-size: 2.6rem;
      margin-bottom: 8px
    }

    .form-card>p {
      color: var(--muted);
      margin-bottom: 24px
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px
    }

    .field {
      display: grid;
      gap: 7px
    }

    .field.full {
      grid-column: 1/-1
    }

    .field label {
      font-size: .66rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 700
    }

    .field input,
    .field select,
    .field textarea {
      width: 100%;
      border: 1px solid var(--line);
      background: #fbfbf8;
      padding: 13px;
      outline: none
    }

    .field input,
    .field select {
      height: 50px
    }

    .field textarea {
      min-height: 125px;
      resize: vertical
    }

    .field input:focus,
    .field select:focus,
    .field textarea:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(214, 180, 106, .12)
    }

    .submit {
      grid-column: 1/-1;
      height: 52px;
      border: 0;
      background: var(--navy);
      color: #fff;
      text-transform: uppercase;
      letter-spacing: .09em;
      font-size: .68rem;
      font-weight: 700
    }

    .status {
      grid-column: 1/-1;
      min-height: 20px;
      color: #2f7d4a;
      font-size: .78rem
    }

    .process-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
      margin-top: 35px
    }

    .process-card {
      background: #fff;
      border: 1px solid var(--line);
      padding: 28px
    }

    .process-card strong {
      display: grid;
      place-items: center;
      width: 46px;
      height: 46px;
      border-radius: 50%;
      background: var(--gold);
      color: var(--navy);
      font-family: "Cormorant Garamond", serif;
      font-size: 1.4rem
    }

    .process-card h3 {
      font-size: 1.5rem;
      margin: 16px 0 8px
    }

    .process-card p {
      color: var(--muted);
      font-size: .82rem
    }

    .notice {
      padding: 80px 0;
      background: var(--navy);
      color: #fff
    }

    .notice-inner {
      display: flex;
      justify-content: space-between;
      gap: 30px;
      align-items: center
    }

    .notice h2 {
      font-size: clamp(2.4rem, 4vw, 4rem)
    }

    .notice p {
      color: rgba(255, 255, 255, .67);
      max-width: 650px;
      margin-top: 10px
    }

    .footer {
      background: #041018;
      color: #fff;
      padding: 70px 0 24px
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.4fr repeat(3, 1fr);
      gap: 40px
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
      gap: 10px
    }

    .footer p,
    .footer a {
      color: rgba(255, 255, 255, .67);
      font-size: .86rem
    }

    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, .1);
      margin-top: 48px;
      padding-top: 22px;
      display: flex;
      justify-content: space-between;
      gap: 20px;
      color: rgba(255, 255, 255, .52);
      font-size: .76rem
    }

    @media(max-width:1050px) {
      .nav {
        grid-template-columns: 1fr auto
      }

      .nav-links {
        position: fixed;
        top: 88px;
        left: 0;
        right: 0;
        display: none;
        flex-direction: column;
        align-items: stretch;
        gap: 0;
        background: var(--navy);
        padding: 14px 20px 25px
      }

      .nav-links.open {
        display: flex
      }

      .nav-links a {
        padding: 16px 0
      }

      .nav-actions>*:not(.menu-toggle) {
        display: none
      }

      .menu-toggle {
        display: block
      }

      .booking-grid {
        grid-template-columns: 1fr
      }

      .process-grid {
        grid-template-columns: repeat(2, 1fr)
      }
    }

    @media(max-width:700px) {
      :root {
        --container: min(100% - 26px, 1240px)
      }

      .form-grid,
      .process-grid {
        grid-template-columns: 1fr
      }

      .field.full,
      .submit,
      .status {
        grid-column: auto
      }

      .notice-inner {
        align-items: flex-start;
        flex-direction: column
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
        <a class="icon-btn" href="favourites" aria-label="Saved properties">♡</a>
        <a class="btn btn-primary" href="list-property">List Your Property</a>
        <button class="icon-btn menu-toggle" id="menuToggle" aria-label="Open navigation"
          aria-expanded="false">☰</button>
      </div>
    </div>
  </header>

  <main>
    <section class="hero">
      <div class="container hero-inner"><span class="eyebrow">Property Inspection</span>
        <h1>See the property before you decide.</h1>
        <p>Book a professional inspection for a house, apartment, commercial property or parcel of land and arrange a
          convenient viewing with the CANDIV team.</p>
        <div class="hero-actions"><a class="btn gold" href="#inspectionForm">Book Now</a><a class="btn outline"
            href="properties">Browse Properties</a></div>
      </div>
    </section>

    <section class="section">
      <div class="container booking-grid">
        <div><span class="label">Inspection Service</span>
          <h2 class="title">Plan your property visit with confidence.</h2>
          <p class="lead">Tell us which property you want to inspect and your preferred date and time. A CANDIV
            representative can confirm availability and provide the necessary meeting details.</p>
          <div class="info-panel" style="margin-top:30px">
            <div class="info-card">
              <h3>Property Inspections</h3>
              <p>Book viewings for houses, duplexes, apartments and commercial property listings.</p>
            </div>
            <div class="info-card">
              <h3>Land Site Visits</h3>
              <p>Arrange physical site inspections for residential, commercial, agricultural or investment land.</p>
            </div>
            <div class="info-card">
              <h3>Flexible Scheduling</h3>
              <p>Select a preferred date and time. Final appointment timing is confirmed based on availability.</p>
            </div>
            <div class="info-card">
              <h3>Direct Support</h3>
              <p>Call CANDIV on +234 707 146 0320 if you need assistance before submitting your request.</p>
            </div>
          </div>
        </div>

        <div class="form-card">
          <h2>Book an Inspection</h2>
          <p>Complete the form below to request a property viewing.</p>
          <form class="form-grid" id="inspectionForm">
            <div class="field"><label for="name">Full Name</label><input id="name" type="text" required name="name">
            </div>
            <div class="field"><label for="phone">Phone Number</label><input id="phone" type="tel" required
                name="phone"></div>
            <div class="field"><label for="email">Email Address</label><input id="email" type="email" required
                name="email"></div>
            <div class="field"><label for="type">Property Type</label><select id="type" required name="property_type">
                <option value="">Select Property Type</option>
                <option>House / Duplex</option>
                <option>Apartment</option>
                <option>Land</option>
                <option>Commercial Property</option>
                <option>Other</option>
              </select></div>
            <div class="field full"><label for="property">Property Name / Reference</label><input id="property"
                placeholder="e.g. Luxury 5-Bedroom Duplex or CND-2048" name="property_reference"></div>
            <div class="field full"><label for="location">Property Location</label><input id="location"
                placeholder="e.g. New Owerri, Imo State" required name="location"></div>
            <div class="field"><label for="date">Preferred Date</label><input id="date" type="date" required
                name="date"></div>
            <div class="field"><label for="time">Preferred Time</label><select id="time" required name="time">
                <option value="">Select Time</option>
                <option>9:00 AM</option>
                <option>10:00 AM</option>
                <option>11:00 AM</option>
                <option>12:00 PM</option>
                <option>1:00 PM</option>
                <option>2:00 PM</option>
                <option>3:00 PM</option>
                <option>4:00 PM</option>
              </select></div>
            <div class="field"><label for="people">Number of Attendees</label><input id="people" type="number" min="1"
                max="10" value="1" name="attendees"></div>
            <div class="field"><label for="mode">Inspection Type</label><select id="mode" name="inspection_type">
                <option>Physical Inspection</option>
                <option>Virtual Viewing Request</option>
              </select></div>
            <div class="field full"><label for="message">Additional Message</label><textarea id="message"
                placeholder="Add any questions, directions or special requests." name="message"></textarea></div>
            <button class="submit" type="submit">Request Inspection</button>
            <div class="status" id="status"></div>
          </form>
        </div>
      </div>
    </section>

    <section class="section alt">
      <div class="container"><span class="label">How It Works</span>
        <h2 class="title">A simple inspection process.</h2>
        <div class="process-grid">
          <article class="process-card"><strong>1</strong>
            <h3>Select Property</h3>
            <p>Choose the property or land you want to inspect.</p>
          </article>
          <article class="process-card"><strong>2</strong>
            <h3>Request a Date</h3>
            <p>Submit your preferred date, time and contact information.</p>
          </article>
          <article class="process-card"><strong>3</strong>
            <h3>Receive Confirmation</h3>
            <p>CANDIV confirms availability and shares appointment details.</p>
          </article>
          <article class="process-card"><strong>4</strong>
            <h3>Attend Inspection</h3>
            <p>Meet the assigned representative and inspect the property.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="notice">
      <div class="container notice-inner">
        <div>
          <h2>Need to inspect several properties?</h2>
          <p>Contact the CANDIV team to discuss a coordinated inspection schedule for multiple listings or land sites.
          </p>
        </div><a class="btn gold" href="contact">Contact CANDIV</a>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-grid">
      <div>
        <div class="brand">CANDIV<small>REAL ESTATE</small></div>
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
    <div class="container footer-bottom"><span>© <span id="year"></span> CANDIV Real Estate.</span><span>Owerri, Imo
        State, Nigeria · +234 707 146 0320</span></div>
  </footer>

  <script>
    const menuToggle = document.getElementById('menuToggle'), navLinks = document.getElementById('navLinks');
    menuToggle?.addEventListener('click', () => { const o = navLinks.classList.toggle('open'); menuToggle.textContent = o ? '✕' : '☰' });
    window.addEventListener('scroll', () => document.getElementById('header')?.classList.toggle('scrolled', window.scrollY > 55));

    const requestedProperty = new URLSearchParams(location.search).get('property'); if (requestedProperty && document.getElementById('property')) document.getElementById('property').value = requestedProperty;
    const dateInput = document.getElementById('date');
    const today = new Date(); today.setMinutes(today.getMinutes() - today.getTimezoneOffset());
    dateInput.min = today.toISOString().split('T')[0];

    document.getElementById('inspectionForm').addEventListener('submit', async e => {
      e.preventDefault();
      const status = document.getElementById('status'); status.textContent = 'Sending...';
      try { const res = await fetch('api/inspection-submit.php', { method: 'POST', body: new FormData(e.target) }); const data = await res.json(); status.textContent = data.message || 'Unable to submit inspection request.'; if (res.ok && data.ok) e.target.reset(); }
      catch (err) { status.textContent = 'Could not reach the server. Please try again.'; }
    });
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>

</html>