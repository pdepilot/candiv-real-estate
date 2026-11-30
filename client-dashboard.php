<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="description"
    content="CANDIV Real Estate client dashboard for saved properties, inspections, enquiries and account activity.">
  <title>Client Dashboard | CANDIV Real Estate</title>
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
      background: #f5f5f2;
      color: var(--ink);
      line-height: 1.6
    }

    a {
      text-decoration: none;
      color: inherit
    }

    button,
    input,
    select {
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
      background: rgba(7, 23, 34, .98);
      border-bottom: 1px solid rgba(255, 255, 255, .12)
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

    .dashboard {
      padding: 128px 0 80px
    }

    .welcome {
      background: linear-gradient(115deg, var(--navy), var(--navy2));
      color: #fff;
      padding: 38px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 30px;
      margin-bottom: 25px
    }

    .eyebrow {
      color: var(--gold2);
      font-size: .67rem;
      text-transform: uppercase;
      letter-spacing: .18em;
      font-weight: 700
    }

    .welcome h1 {
      font-size: clamp(2.8rem, 5vw, 4.6rem);
      margin: 10px 0
    }

    .welcome p {
      color: rgba(255, 255, 255, .68);
      max-width: 680px
    }

    .welcome-actions {
      display: flex;
      gap: 10px;
      flex-wrap: wrap
    }

    .btn {
      min-height: 46px;
      padding: 0 18px;
      border: 0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-size: .64rem;
      font-weight: 700
    }

    .btn-gold {
      background: var(--gold);
      color: var(--navy)
    }

    .btn-outline {
      border: 1px solid rgba(255, 255, 255, .28);
      color: #fff;
      background: transparent
    }

    .layout {
      display: grid;
      grid-template-columns: 250px 1fr;
      gap: 24px
    }

    .sidebar {
      background: #fff;
      border: 1px solid var(--line);
      padding: 18px;
      height: max-content;
      position: sticky;
      top: 110px
    }

    .profile {
      padding: 12px 8px 20px;
      border-bottom: 1px solid var(--line);
      margin-bottom: 10px
    }

    .avatar {
      width: 54px;
      height: 54px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      background: var(--navy);
      color: var(--gold2);
      font-family: "Cormorant Garamond", serif;
      font-size: 1.4rem;
      margin-bottom: 10px
    }

    .profile strong {
      display: block
    }

    .profile span {
      font-size: .75rem;
      color: var(--muted)
    }

    .side-nav {
      display: grid;
      gap: 5px
    }

    .side-nav button {
      text-align: left;
      border: 0;
      background: transparent;
      padding: 12px;
      color: var(--muted);
      font-size: .8rem
    }

    .side-nav button.active,
    .side-nav button:hover {
      background: var(--cream);
      color: var(--navy);
      font-weight: 700
    }

    .content {
      min-width: 0
    }

    .panel {
      display: none
    }

    .panel.active {
      display: block
    }

    .panel-head {
      display: flex;
      justify-content: space-between;
      align-items: end;
      gap: 20px;
      margin-bottom: 20px
    }

    .panel-head h2 {
      font-size: 2.4rem
    }

    .panel-head p {
      color: var(--muted);
      font-size: .82rem
    }

    .stats {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 15px;
      margin-bottom: 24px
    }

    .stat {
      background: #fff;
      border: 1px solid var(--line);
      padding: 22px
    }

    .stat span {
      font-size: .66rem;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: .08em
    }

    .stat strong {
      display: block;
      font: 2.3rem "Cormorant Garamond", serif;
      color: var(--navy);
      margin-top: 7px
    }

    .stat small {
      color: #9d7434
    }

    .two-col {
      display: grid;
      grid-template-columns: 1.15fr .85fr;
      gap: 20px
    }

    .box {
      background: #fff;
      border: 1px solid var(--line);
      padding: 24px
    }

    .box h3 {
      font-size: 1.65rem;
      margin-bottom: 17px
    }

    .activity {
      display: grid;
      gap: 14px
    }

    .activity-item {
      display: grid;
      grid-template-columns: 12px 1fr;
      gap: 12px
    }

    .dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--gold);
      margin-top: 8px
    }

    .activity-item strong {
      display: block;
      font-size: .82rem
    }

    .activity-item span {
      font-size: .73rem;
      color: var(--muted)
    }

    .property-list {
      display: grid;
      gap: 13px
    }

    .property {
      display: grid;
      grid-template-columns: 90px 1fr auto;
      gap: 15px;
      align-items: center;
      border: 1px solid var(--line);
      padding: 10px
    }

    .property img {
      width: 90px;
      height: 70px;
      object-fit: cover
    }

    .property h4 {
      font-family: "Cormorant Garamond", serif;
      font-size: 1.2rem
    }

    .property p {
      font-size: .72rem;
      color: var(--muted)
    }

    .property strong {
      font-size: .78rem;
      color: #8b672e
    }

    .table-wrap {
      overflow: auto;
      background: #fff;
      border: 1px solid var(--line)
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 700px
    }

    th,
    td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid var(--line);
      font-size: .78rem
    }

    th {
      background: var(--cream);
      text-transform: uppercase;
      letter-spacing: .06em;
      font-size: .64rem
    }

    .badge {
      display: inline-block;
      padding: 6px 8px;
      background: #edf5ef;
      color: #327148;
      font-size: .62rem;
      font-weight: 700;
      text-transform: uppercase
    }

    .badge.pending {
      background: #fbf1db;
      color: #946b22
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      background: #fff;
      border: 1px solid var(--line);
      padding: 25px
    }

    .field {
      display: grid;
      gap: 6px
    }

    .field.full {
      grid-column: 1/-1
    }

    .field label {
      font-size: .65rem;
      text-transform: uppercase;
      letter-spacing: .07em;
      font-weight: 700
    }

    .field input,
    .field select {
      height: 48px;
      border: 1px solid var(--line);
      padding: 0 12px;
      background: #fbfbf8
    }

    .save {
      grid-column: 1/-1;
      height: 48px;
      border: 0;
      background: var(--navy);
      color: #fff;
      text-transform: uppercase;
      font-size: .67rem;
      letter-spacing: .08em;
      font-weight: 700
    }

    .status {
      grid-column: 1/-1;
      color: #34764a;
      font-size: .78rem
    }

    .footer {
      background: #041018;
      color: #fff;
      padding: 60px 0 22px
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.4fr repeat(3, 1fr);
      gap: 35px
    }

    .footer h4 {
      color: var(--gold2);
      font-size: .7rem;
      text-transform: uppercase;
      letter-spacing: .1em;
      margin-bottom: 15px
    }

    .footer ul {
      list-style: none;
      display: grid;
      gap: 8px
    }

    .footer p,
    .footer a {
      color: rgba(255, 255, 255, .65);
      font-size: .8rem
    }

    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, .1);
      margin-top: 40px;
      padding-top: 20px;
      display: flex;
      justify-content: space-between;
      color: rgba(255, 255, 255, .48);
      font-size: .72rem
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

      .layout {
        grid-template-columns: 1fr
      }

      .sidebar {
        position: static
      }

      .side-nav {
        grid-template-columns: repeat(5, 1fr)
      }

      .stats {
        grid-template-columns: repeat(2, 1fr)
      }
    }

    @media(max-width:750px) {
      :root {
        --container: min(100% - 26px, 1240px)
      }

      .welcome,
      .panel-head {
        align-items: flex-start;
        flex-direction: column
      }

      .two-col,
      .form-grid {
        grid-template-columns: 1fr
      }

      .field.full,
      .save,
      .status {
        grid-column: auto
      }

      .side-nav {
        grid-template-columns: 1fr 1fr
      }

      .footer-grid {
        grid-template-columns: 1fr 1fr
      }

      .footer-bottom {
        flex-direction: column;
        gap: 8px
      }
    }

    @media(max-width:480px) {

      .stats,
      .footer-grid {
        grid-template-columns: 1fr
      }

      .property {
        grid-template-columns: 70px 1fr
      }

      .property img {
        width: 70px;
        height: 60px
      }

      .property>strong {
        grid-column: 2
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
  <main class="dashboard">
    <div class="container">
      <section class="welcome">
        <div><span class="eyebrow">Client Portal</span>
          <h1>Welcome to your CANDIV dashboard.</h1>
          <p>Manage saved properties, inspection requests, enquiries and your client profile from one place.</p>
        </div>
        <div class="welcome-actions"><a class="btn btn-gold" href="properties">Browse Properties</a><a
            class="btn btn-outline" href="book-inspection">Book Inspection</a></div>
      </section>

      <div class="layout">
        <aside class="sidebar">
          <div class="profile">
            <div class="avatar" id="avatar">CL</div><strong id="sideName">CANDIV Client</strong><span>Property
              Client</span>
          </div>
          <nav class="side-nav"><button class="active" data-panel="overview">Overview</button><button
              data-panel="saved">Saved Properties</button><button data-panel="inspections">Inspections</button><button
              data-panel="enquiries">Enquiries</button><button data-panel="profile">My Profile</button></nav>
        </aside>

        <section class="content">
          <div class="panel active" id="overview">
            <div class="panel-head">
              <div>
                <h2>Dashboard Overview</h2>
                <p>A snapshot of your recent property activity.</p>
              </div>
            </div>
            <div class="stats">
              <div class="stat"><span>Saved Properties</span><strong>4</strong><small>View shortlist</small></div>
              <div class="stat"><span>Inspection Requests</span><strong>2</strong><small>1 upcoming</small></div>
              <div class="stat"><span>Active Enquiries</span><strong>3</strong><small>Awaiting updates</small></div>
              <div class="stat"><span>Viewed Listings</span><strong>12</strong><small>This month</small></div>
            </div>
            <div class="two-col">
              <div class="box">
                <h3>Recent Activity</h3>
                <div class="activity">
                  <div class="activity-item"><span class="dot"></span>
                    <div><strong>Inspection request submitted</strong><span>Luxury 5-Bedroom Duplex · New Owerri</span>
                    </div>
                  </div>
                  <div class="activity-item"><span class="dot"></span>
                    <div><strong>Property saved to favourites</strong><span>Estate Investment Plot · New Owerri
                        Extension</span></div>
                  </div>
                  <div class="activity-item"><span class="dot"></span>
                    <div><strong>Enquiry sent</strong><span>Commercial Office Complex · Port Harcourt Road</span></div>
                  </div>
                </div>
              </div>
              <div class="box">
                <h3>Quick Actions</h3>
                <div style="display:grid;gap:9px"><a class="btn btn-gold" href="favourites">Open Favourites</a><a
                    class="btn" style="background:var(--navy);color:#fff" href="land">Search Land</a><a class="btn"
                    style="border:1px solid var(--line)" href="contact">Contact CANDIV</a></div>
              </div>
            </div>
          </div>

          <div class="panel" id="saved">
            <div class="panel-head">
              <div>
                <h2>Saved Properties</h2>
                <p>Your current property shortlist.</p>
              </div><a class="btn btn-gold" href="favourites">View All Favourites</a>
            </div>
            <div class="box">
              <div class="property-list">
                <div class="property"><img
                    src="https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=300&q=80"
                    alt="">
                  <div>
                    <h4>Luxury 5-Bedroom Duplex</h4>
                    <p>New Owerri, Imo State</p>
                  </div><strong>₦165,000,000</strong>
                </div>
                <div class="property"><img
                    src="https://images.unsplash.com/photo-1472396961693-142e6e269027?auto=format&fit=crop&w=300&q=80"
                    alt="">
                  <div>
                    <h4>Estate Investment Plot</h4>
                    <p>New Owerri Extension · 1 Plot</p>
                  </div><strong>₦25,000,000</strong>
                </div>
                <div class="property"><img
                    src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=300&q=80"
                    alt="">
                  <div>
                    <h4>Commercial Office Complex</h4>
                    <p>Port Harcourt Road, Owerri</p>
                  </div><strong>₦220,000,000</strong>
                </div>
              </div>
            </div>
          </div>

          <div class="panel" id="inspections">
            <div class="panel-head">
              <div>
                <h2>Inspection Requests</h2>
                <p>Track requested and completed property inspections.</p>
              </div><a class="btn btn-gold" href="book-inspection">New Inspection</a>
            </div>
            <div class="table-wrap">
              <table>
                <thead>
                  <tr>
                    <th>Property</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody id="inspectionRows">
                  <tr>
                    <td>Luxury 5-Bedroom Duplex</td>
                    <td>New Owerri</td>
                    <td>Aug 24, 2026</td>
                    <td>11:00 AM</td>
                    <td><span class="badge">Confirmed</span></td>
                  </tr>
                  <tr>
                    <td>Estate Investment Plot</td>
                    <td>New Owerri Extension</td>
                    <td>Aug 28, 2026</td>
                    <td>1:00 PM</td>
                    <td><span class="badge pending">Pending</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="panel" id="enquiries">
            <div class="panel-head">
              <div>
                <h2>My Enquiries</h2>
                <p>Review your recent communications with CANDIV.</p>
              </div><a class="btn btn-gold" href="contact">New Enquiry</a>
            </div>
            <div class="table-wrap">
              <table>
                <thead>
                  <tr>
                    <th>Reference</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>CND-EQ-1042</td>
                    <td>Commercial Office Complex</td>
                    <td>Aug 16, 2026</td>
                    <td><span class="badge pending">In Review</span></td>
                  </tr>
                  <tr>
                    <td>CND-EQ-1028</td>
                    <td>Land documentation enquiry</td>
                    <td>Aug 11, 2026</td>
                    <td><span class="badge">Responded</span></td>
                  </tr>
                  <tr>
                    <td>CND-EQ-1019</td>
                    <td>Apartment availability</td>
                    <td>Aug 05, 2026</td>
                    <td><span class="badge">Responded</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="panel" id="profile">
            <div class="panel-head">
              <div>
                <h2>My Profile</h2>
                <p>Update the contact information used for your property enquiries.</p>
              </div>
            </div>
            <form class="form-grid" id="profileForm">
              <div class="field"><label>First Name</label><input id="firstName" value="CANDIV"></div>
              <div class="field"><label>Last Name</label><input id="lastName" value="Client"></div>
              <div class="field"><label>Email</label><input type="email" value="client@example.com"></div>
              <div class="field"><label>Phone Number</label><input type="tel" placeholder="+234 ..."></div>
              <div class="field"><label>Preferred Property Type</label><select>
                  <option>Residential Property</option>
                  <option>Land</option>
                  <option>Apartment</option>
                  <option>Commercial Property</option>
                </select></div>
              <div class="field"><label>Preferred Location</label><input placeholder="e.g. Owerri"></div><button
                class="save">Save Profile Changes</button>
              <div class="status" id="profileStatus"></div>
            </form>
          </div>
        </section>
      </div>
    </div>
  </main>

  <footer class="footer">
    <div class="container footer-grid">
      <div>
        <div class="brand">CANDIV<small>REAL ESTATE</small></div> <br>
       <br> <p>Professional property sales, land acquisition, inspections, marketing and real-estate advisory services.</p>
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
        </ul>
      </div>
    </div>
    <div class="container footer-bottom"><span>© <span id="year"></span> CANDIV Real Estate.</span><span>Owerri, Imo
        State, Nigeria</span></div>
  </footer>

  <script>
    const menuToggle = document.getElementById('menuToggle'), navLinks = document.getElementById('navLinks');
    menuToggle?.addEventListener('click', () => { const open = navLinks.classList.toggle('open'); menuToggle.textContent = open ? '✕' : '☰' });
    document.querySelectorAll('.side-nav button').forEach(btn => btn.addEventListener('click', () => { document.querySelectorAll('.side-nav button').forEach(b => b.classList.remove('active')); document.querySelectorAll('.panel').forEach(p => p.classList.remove('active')); btn.classList.add('active'); document.getElementById(btn.dataset.panel).classList.add('active') }));

    const stored = localStorage.getItem('candivInspectionRequest');
    if (stored) { try { const r = JSON.parse(stored); if (r.property || r.location) { const tr = document.createElement('tr'); tr.innerHTML = `<td>${r.property || r.type || 'Property inspection'}</td><td>${r.location || '-'}</td><td>${r.date || '-'}</td><td>${r.time || '-'}</td><td><span class="badge pending">Requested</span></td>`; document.getElementById('inspectionRows').prepend(tr) } } catch (e) { } }

    document.getElementById('profileForm').addEventListener('submit', e => { e.preventDefault(); const first = document.getElementById('firstName').value.trim(), last = document.getElementById('lastName').value.trim(); document.getElementById('sideName').textContent = `${first} ${last}`; document.getElementById('avatar').textContent = ((first[0] || 'C') + (last[0] || 'L')).toUpperCase(); document.getElementById('profileStatus').textContent = 'Profile changes saved in this browser demonstration.' });
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>

</html>