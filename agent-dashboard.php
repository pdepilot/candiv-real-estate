<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description"
    content="CANDIV Real Estate agent dashboard for managing leads, listings, clients, inspections, messages and commissions." />
  <title>Agent Dashboard | CANDIV Real Estate</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Cormorant+Garamond:wght@500;600;700&display=swap"
    rel="stylesheet">
  <style>
    :root {
      --primary: #071722;
      --primary-2: #0b2735;
      --accent: #d6b46a;
      --accent-2: #f1d69a;
      --paper: #f5f6f6;
      --white: #fff;
      --ink: #17242d;
      --muted: #6d7a82;
      --line: rgba(9, 35, 48, .13);
      --success: #2f7d4a;
      --warning: #a46d18;
      --danger: #a54040;
      --shadow: 0 18px 50px rgba(7, 23, 34, .10);
      --container: min(1400px, calc(100% - 36px));
      --transition: 260ms ease;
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
      line-height: 1.55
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

    .container {
      width: var(--container);
      margin: auto
    }

    .header {
      position: fixed;
      inset: 0 0 auto;
      z-index: 1000;
      background: rgba(7, 23, 34, .98);
      backdrop-filter: blur(18px);
      border-bottom: 1px solid rgba(255, 255, 255, .12);
      box-shadow: 0 12px 35px rgba(0, 0, 0, .14)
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
      color: white
    }

    .brand-name {
      font-family: "Cormorant Garamond", serif;
      font-size: 1.8rem;
      line-height: .9;
      letter-spacing: .15em;
      font-weight: 700
    }

    .brand-subtitle {
      color: var(--accent-2);
      font-size: .61rem;
      letter-spacing: .32em;
      text-transform: uppercase;
      margin-top: 8px
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 28px;
      list-style: none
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

    .nav-links a::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: 23px;
      width: 0;
      height: 1px;
      background: var(--accent);
      transition: var(--transition)
    }

    .nav-links a:hover::after {
      width: 100%
    }

    .nav-actions {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      gap: 14px
    }

    .saved-link {
      color: white;
      font-size: .78rem
    }

    .nav-cta {
      border: 1px solid var(--accent);
      color: white;
      padding: 12px 18px;
      text-transform: uppercase;
      font-size: .68rem;
      letter-spacing: .12em
    }

    .menu-toggle {
      display: none;
      color: white;
      background: transparent;
      border: 0;
      font-size: 1.65rem
    }

    .shell {
      display: grid;
      grid-template-columns: 280px 1fr;
      min-height: 100vh;
      padding-top: 88px
    }

    .sidebar {
      background: var(--primary);
      color: white;
      padding: 28px 18px;
      position: sticky;
      top: 88px;
      height: calc(100vh - 88px);
      overflow: auto
    }

    .agent-mini {
      display: flex;
      align-items: center;
      gap: 13px;
      padding: 0 8px 24px;
      border-bottom: 1px solid rgba(255, 255, 255, .12)
    }

    .avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      background: var(--accent);
      color: var(--primary);
      font-weight: 800
    }

    .agent-mini strong {
      display: block
    }

    .agent-mini span {
      font-size: .73rem;
      color: rgba(255, 255, 255, .6)
    }

    .side-nav {
      list-style: none;
      display: grid;
      gap: 6px;
      margin-top: 22px
    }

    .side-nav button,
    .side-nav .side-upload {
      width: 100%;
      border: 0;
      background: transparent;
      color: rgba(255, 255, 255, .72);
      padding: 13px 14px;
      text-align: left;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: space-between
    }

    .side-nav button:hover,
    .side-nav button.active {
      background: rgba(255, 255, 255, .1);
      color: white
    }

    .side-nav small {
      background: var(--accent);
      color: var(--primary);
      min-width: 22px;
      height: 22px;
      border-radius: 11px;
      display: grid;
      place-items: center;
      font-weight: 800
    }

    .logout {
      margin-top: 26px;
      width: 100%;
      height: 44px;
      border: 1px solid rgba(255, 255, 255, .18);
      background: transparent;
      color: white;
      text-transform: uppercase;
      letter-spacing: .1em;
      font-size: .68rem
    }

    .main {
      padding: 36px
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      gap: 20px;
      align-items: center;
      margin-bottom: 28px
    }

    .welcome h1 {
      font-family: "Cormorant Garamond", serif;
      font-size: 2.8rem;
      line-height: 1
    }

    .welcome p {
      color: var(--muted);
      margin-top: 7px
    }

    .top-actions {
      display: flex;
      gap: 10px;
      flex-wrap: wrap
    }

    .btn {
      height: 44px;
      padding: 0 16px;
      border: 1px solid var(--line);
      background: white;
      display: inline-flex;
      align-items: center;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-size: .67rem;
      font-weight: 700
    }

    .btn.primary {
      background: var(--primary);
      color: white;
      border-color: var(--primary)
    }

    .panel {
      display: none
    }

    .panel.active {
      display: block
    }

    .stats {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
      margin-bottom: 24px
    }

    .stat {
      background: white;
      border: 1px solid var(--line);
      padding: 21px;
      box-shadow: var(--shadow)
    }

    .stat span {
      display: block;
      color: var(--muted);
      font-size: .7rem;
      text-transform: uppercase;
      letter-spacing: .08em
    }

    .stat strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 2.35rem;
      line-height: 1.1;
      margin-top: 8px
    }

    .stat small {
      font-size: .75rem;
      color: var(--success)
    }

    .grid {
      display: grid;
      grid-template-columns: 1.35fr .85fr;
      gap: 22px
    }

    .card {
      background: white;
      border: 1px solid var(--line);
      box-shadow: 0 8px 30px rgba(7, 23, 34, .05)
    }

    .card-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20px 22px;
      border-bottom: 1px solid var(--line)
    }

    .card-head h2 {
      font-family: "Cormorant Garamond", serif;
      font-size: 1.7rem
    }

    .card-head button,
    .card-head a {
      border: 0;
      background: transparent;
      color: #8d672d;
      font-size: .7rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 700
    }

    .table-wrap {
      overflow: auto
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 760px
    }

    th,
    td {
      padding: 14px 17px;
      text-align: left;
      border-bottom: 1px solid var(--line);
      font-size: .81rem
    }

    th {
      background: #f7f4ed;
      font-size: .66rem;
      text-transform: uppercase;
      letter-spacing: .08em
    }

    .status {
      display: inline-flex;
      padding: 6px 9px;
      border-radius: 20px;
      font-size: .66rem;
      font-weight: 700
    }

    .status.new {
      background: #edf6ff;
      color: #27638c
    }

    .status.warm {
      background: #fff4df;
      color: var(--warning)
    }

    .status.closed {
      background: #eef0f1;
      color: var(--muted)
    }

    .status.confirmed {
      background: #e9f6ed;
      color: var(--success)
    }

    .activity {
      list-style: none;
      padding: 6px 20px
    }

    .activity li {
      padding: 15px 0;
      border-bottom: 1px solid var(--line);
      display: grid;
      grid-template-columns: 11px 1fr;
      gap: 11px
    }

    .activity li:last-child {
      border-bottom: 0
    }

    .dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--accent);
      margin-top: 7px
    }

    .activity strong {
      display: block;
      font-size: .84rem
    }

    .activity span {
      color: var(--muted);
      font-size: .74rem
    }

    .listing-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 18px;
      padding: 22px
    }

    .listing {
      border: 1px solid var(--line);
      background: white;
      overflow: hidden
    }

    .listing img {
      height: 180px;
      object-fit: cover
    }

    .listing-body {
      padding: 16px
    }

    .listing-body h3 {
      font-family: "Cormorant Garamond", serif;
      font-size: 1.35rem
    }

    .listing-body p {
      font-size: .76rem;
      color: var(--muted);
      margin: 5px 0 12px
    }

    .listing-meta {
      display: flex;
      justify-content: space-between;
      gap: 10px;
      font-size: .72rem
    }

    .listing-meta strong {
      color: #8d672d
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      padding: 22px
    }

    .field.full {
      grid-column: 1/-1
    }

    .field label {
      display: block;
      font-size: .65rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 700;
      margin-bottom: 7px
    }

    .field input,
    .field select,
    .field textarea {
      width: 100%;
      border: 1px solid var(--line);
      background: #fbfbf8;
      padding: 12px
    }

    .field textarea {
      min-height: 120px;
      resize: vertical
    }

    .save-btn {
      grid-column: 1/-1;
      height: 48px;
      border: 0;
      background: var(--primary);
      color: white;
      text-transform: uppercase;
      letter-spacing: .1em;
      font-size: .68rem;
      font-weight: 700
    }

    .message-list {
      display: grid
    }

    .message-item {
      padding: 18px 20px;
      border-bottom: 1px solid var(--line);
      display: grid;
      grid-template-columns: 46px 1fr auto;
      gap: 13px;
      align-items: center
    }

    .message-item:last-child {
      border-bottom: 0
    }

    .message-avatar {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      background: #edf0f1;
      font-weight: 700
    }

    .message-item strong {
      display: block;
      font-size: .86rem
    }

    .message-item p {
      font-size: .75rem;
      color: var(--muted)
    }

    .message-item time {
      font-size: .7rem;
      color: var(--muted)
    }

    .commission-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 18px;
      padding: 22px
    }

    .commission {
      border: 1px solid var(--line);
      padding: 22px
    }

    .commission span {
      display: block;
      font-size: .7rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      color: var(--muted)
    }

    .commission strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 2rem;
      margin-top: 7px
    }

    @media(max-width:1100px) {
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
        background: var(--primary);
        padding: 14px 20px 25px
      }

      .nav-links.open {
        display: flex;
        z-index: 1100
      }

      .nav-links a {
        display: block;
        padding: 16px 0
      }

      .nav-links a::after {
        bottom: 10px
      }

      .nav-actions > :not(.menu-toggle) {
        display: none
      }

      .menu-toggle {
        display: grid
      }

      .shell {
        grid-template-columns: 1fr
      }

      .sidebar {
        position: static;
        height: auto;
        padding: 14px 18px
      }

      .agent-mini,
      .logout {
        display: none
      }

      .side-nav {
        display: flex;
        overflow: auto;
        margin: 0;
        gap: 8px
      }

      .side-nav li {
        flex: 0 0 auto
      }

      .side-nav button,
      .side-nav .side-upload {
        white-space: nowrap
      }

      .stats {
        grid-template-columns: repeat(2, 1fr)
      }

      .grid {
        grid-template-columns: 1fr
      }

      .listing-grid {
        grid-template-columns: repeat(2, 1fr)
      }
    }

    @media(max-width:700px) {
      :root {
        --container: min(100% - 24px, 1400px)
      }

      .main {
        padding: 24px 14px
      }

      .topbar {
        align-items: flex-start;
        flex-direction: column
      }

      .stats {
        grid-template-columns: 1fr
      }

      .listing-grid,
      .commission-grid {
        grid-template-columns: 1fr
      }

      .form-grid {
        grid-template-columns: 1fr
      }

      .field.full,
      .save-btn {
        grid-column: auto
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

  <div class="shell">
    <aside class="sidebar">
      <div class="agent-mini">
        <div class="avatar">DO</div>
        <div><strong>Daniel Okafor</strong><span>Senior Property Consultant</span></div>
      </div>
      <ul class="side-nav">
        <li><button class="active" data-panel="overview">Overview</button></li>
        <li><button data-panel="leads">Leads <small>12</small></button></li>
        <li><button data-panel="listings">My Listings <small>8</small></button></li>
        <li><a href="admin/upload-property" class="side-upload">Upload Property</a></li>
        <li><button data-panel="clients">Clients <small>24</small></button></li>
        <li><button data-panel="inspections">Inspections <small>5</small></button></li>
        <li><button data-panel="messages">Messages <small>4</small></button></li>
        <li><button data-panel="commissions">Commissions</button></li>
        <li><button data-panel="profile">Agent Profile</button></li>
      </ul>
      <button class="logout" id="logoutBtn">Log Out</button>
    </aside>

    <main class="main">
      <div class="topbar">
        <div class="welcome">
          <h1>Good day, Daniel.</h1>
          <p>Here is the latest activity across your CANDIV portfolio.</p>
        </div>
        <div class="top-actions">
          <a class="btn" href="agent">Public Agent Page</a>
          <a class="btn primary" href="admin/upload-property">Add New Listing</a>
        </div>
      </div>

      <section class="panel active" id="overview">
        <div class="stats">
          <article class="stat"><span>Active Leads</span><strong>12</strong><small>4 added this week</small></article>
          <article class="stat"><span>Active Listings</span><strong>8</strong><small>6 verified</small></article>
          <article class="stat"><span>Upcoming Inspections</span><strong>5</strong><small>Next: 10:00 AM</small>
          </article>
          <article class="stat"><span>Pending Commission</span><strong>₦2.45M</strong><small>Across 3
              transactions</small></article>
        </div>
        <div class="grid">
          <div class="card">
            <div class="card-head">
              <h2>Recent Leads</h2><button data-panel-open="leads">View All</button>
            </div>
            <div class="table-wrap">
              <table>
                <thead>
                  <tr>
                    <th>Client</th>
                    <th>Interest</th>
                    <th>Budget</th>
                    <th>Location</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Chika N.</td>
                    <td>5-Bedroom Duplex</td>
                    <td>₦180M</td>
                    <td>Owerri</td>
                    <td><span class="status new">New</span></td>
                  </tr>
                  <tr>
                    <td>Emeka O.</td>
                    <td>Residential Land</td>
                    <td>₦25M</td>
                    <td>New Owerri</td>
                    <td><span class="status warm">Follow-up</span></td>
                  </tr>
                  <tr>
                    <td>Aisha Bello</td>
                    <td>1-Bedroom Rental</td>
                    <td>₦4M/yr</td>
                    <td>Abuja</td>
                    <td><span class="status confirmed">Qualified</span></td>
                  </tr>
                  <tr>
                    <td>Jude E.</td>
                    <td>Commercial Space</td>
                    <td>₦12M/yr</td>
                    <td>Port Harcourt</td>
                    <td><span class="status closed">Closed</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="card">
            <div class="card-head">
              <h2>Recent Activity</h2>
            </div>
            <ul class="activity">
              <li><span class="dot"></span>
                <div><strong>Inspection confirmed</strong><span>Contemporary duplex · 10:00 AM</span></div>
              </li>
              <li><span class="dot"></span>
                <div><strong>New client message</strong><span>Question about title documentation</span></div>
              </li>
              <li><span class="dot"></span>
                <div><strong>Listing approved</strong><span>Premium 1-bedroom apartment</span></div>
              </li>
              <li><span class="dot"></span>
                <div><strong>Commission updated</strong><span>₦850,000 marked pending</span></div>
              </li>
            </ul>
          </div>
        </div>
      </section>

      <section class="panel" id="leads">
        <div class="card">
          <div class="card-head">
            <h2>Lead Management</h2><button>Add Lead</button>
          </div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Lead</th>
                  <th>Contact</th>
                  <th>Property Need</th>
                  <th>Budget</th>
                  <th>Next Action</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Chika N.</td>
                  <td>+234 803 555 0144</td>
                  <td>5-Bedroom Duplex</td>
                  <td>₦180M</td>
                  <td>Send shortlist</td>
                  <td><span class="status new">New</span></td>
                </tr>
                <tr>
                  <td>Emeka O.</td>
                  <td>emeka@example.com</td>
                  <td>Residential Land</td>
                  <td>₦25M</td>
                  <td>Call Friday</td>
                  <td><span class="status warm">Follow-up</span></td>
                </tr>
                <tr>
                  <td>Aisha Bello</td>
                  <td>+234 806 442 7281</td>
                  <td>1-Bedroom Rental</td>
                  <td>₦4M/yr</td>
                  <td>Inspection</td>
                  <td><span class="status confirmed">Qualified</span></td>
                </tr>
                <tr>
                  <td>Ngozi A.</td>
                  <td>ngozi@example.com</td>
                  <td>Self-Con Apartment</td>
                  <td>₦1.2M/yr</td>
                  <td>Share options</td>
                  <td><span class="status new">New</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <section class="panel" id="listings">
        <div class="card">
          <div class="card-head">
            <h2>My Property Listings</h2><button data-panel-open="profile">Add Listing</button>
          </div>
          <div class="listing-grid">
            <article class="listing"><img
                src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=700&q=82"
                alt="">
              <div class="listing-body">
                <h3>Contemporary Duplex</h3>
                <p>New Owerri · For Sale</p>
                <div class="listing-meta"><strong>₦165M</strong><span>32 enquiries</span></div>
              </div>
            </article>
            <article class="listing"><img
                src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=700&q=82"
                alt="">
              <div class="listing-body">
                <h3>Premium 1-Bedroom</h3>
                <p>Wuse 2 · For Rent</p>
                <div class="listing-meta"><strong>₦3.8M/yr</strong><span>18 enquiries</span></div>
              </div>
            </article>
            <article class="listing"><img
                src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=700&q=82"
                alt="">
              <div class="listing-body">
                <h3>Residential Plot</h3>
                <p>New Owerri · Land</p>
                <div class="listing-meta"><strong>₦18.5M</strong><span>11 enquiries</span></div>
              </div>
            </article>
          </div>
        </div>
      </section>

      <section class="panel" id="clients">
        <div class="card">
          <div class="card-head">
            <h2>Assigned Clients</h2><button>Export Contacts</button>
          </div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Client</th>
                  <th>Email</th>
                  <th>Interest</th>
                  <th>Last Contact</th>
                  <th>Stage</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Aisha Bello</td>
                  <td>aisha@example.com</td>
                  <td>Rental</td>
                  <td>Today</td>
                  <td><span class="status confirmed">Inspection</span></td>
                </tr>
                <tr>
                  <td>Emeka O.</td>
                  <td>emeka@example.com</td>
                  <td>Land</td>
                  <td>Yesterday</td>
                  <td><span class="status warm">Negotiation</span></td>
                </tr>
                <tr>
                  <td>Chika N.</td>
                  <td>chika@example.com</td>
                  <td>Purchase</td>
                  <td>2 days ago</td>
                  <td><span class="status new">Sourcing</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <section class="panel" id="inspections">
        <div class="card">
          <div class="card-head">
            <h2>Inspection Schedule</h2><a href="book-inspection">Open Booking Page</a>
          </div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Client</th>
                  <th>Property</th>
                  <th>Date</th>
                  <th>Viewing Type</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Aisha Bello</td>
                  <td>Premium 1-Bedroom Apartment</td>
                  <td>Today, 10:00 AM</td>
                  <td>Physical</td>
                  <td><span class="status confirmed">Confirmed</span></td>
                </tr>
                <tr>
                  <td>Chika N.</td>
                  <td>Contemporary Duplex</td>
                  <td>Saturday, 12:30 PM</td>
                  <td>Physical</td>
                  <td><span class="status warm">Pending</span></td>
                </tr>
                <tr>
                  <td>Ngozi A.</td>
                  <td>Modern Self-Con</td>
                  <td>Monday, 3:00 PM</td>
                  <td>Video Tour</td>
                  <td><span class="status confirmed">Confirmed</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <section class="panel" id="messages">
        <div class="card">
          <div class="card-head">
            <h2>Client Messages</h2><button>Compose Message</button>
          </div>
          <div class="message-list">
            <article class="message-item">
              <div class="message-avatar">AB</div>
              <div><strong>Aisha Bello</strong>
                <p>Can we move the inspection to 11:00 AM?</p>
              </div><time>10 min</time>
            </article>
            <article class="message-item">
              <div class="message-avatar">EO</div>
              <div><strong>Emeka O.</strong>
                <p>Please send the survey plan and payment terms.</p>
              </div><time>1 hr</time>
            </article>
            <article class="message-item">
              <div class="message-avatar">CN</div>
              <div><strong>Chika N.</strong>
                <p>I would like two more duplex options in New Owerri.</p>
              </div><time>Yesterday</time>
            </article>
          </div>
        </div>
      </section>

      <section class="panel" id="commissions">
        <div class="card">
          <div class="card-head">
            <h2>Commission Summary</h2><button>Download Statement</button>
          </div>
          <div class="commission-grid">
            <article class="commission"><span>Earned This Month</span><strong>₦1,250,000</strong></article>
            <article class="commission"><span>Pending</span><strong>₦2,450,000</strong></article>
            <article class="commission"><span>Paid Year-to-Date</span><strong>₦8,600,000</strong></article>
          </div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Transaction</th>
                  <th>Client</th>
                  <th>Property</th>
                  <th>Amount</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>CND-C204</td>
                  <td>Jude E.</td>
                  <td>Commercial Space</td>
                  <td>₦850,000</td>
                  <td><span class="status warm">Pending</span></td>
                </tr>
                <tr>
                  <td>CND-C198</td>
                  <td>Rose M.</td>
                  <td>Residential Plot</td>
                  <td>₦600,000</td>
                  <td><span class="status confirmed">Paid</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <section class="panel" id="profile">
        <div class="card">
          <div class="card-head">
            <h2>Agent Profile and Listing Form</h2>
          </div>
          <form class="form-grid" id="agentForm">
            <div class="field"><label>Full Name</label><input type="text" value="Daniel Okafor"></div>
            <div class="field"><label>Professional Title</label><input type="text" value="Senior Property Consultant">
            </div>
            <div class="field"><label>Email</label><input type="email" value="daniel@candivrealestate.com"></div>
            <div class="field"><label>Phone</label><input type="tel" value="+234 707 146 0320"></div>
            <div class="field"><label>Primary Specialty</label><select>
                <option>Residential Sales</option>
                <option>Rentals</option>
                <option>Land</option>
                <option>Commercial</option>
              </select></div>
            <div class="field"><label>Service Location</label><input type="text" value="Owerri, Imo State"></div>
            <div class="field full"><label>Professional
                Bio</label><textarea>Property consultant supporting residential buyers, investors and premium property clients.</textarea>
            </div>
            <button class="save-btn" type="submit">Save Agent Profile</button>
          </form>
        </div>
      </section>
    </main>
  </div>

  <script>
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');
    menuToggle?.addEventListener('click', () => {
      const open = navLinks.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', String(open));
      menuToggle.textContent = open ? '✕' : '☰';
    });

    const sideButtons = [...document.querySelectorAll('.side-nav button[data-panel]')];
    const panels = [...document.querySelectorAll('.panel')];
    function openPanel(id) {
      sideButtons.forEach(btn => btn.classList.toggle('active', btn.dataset.panel === id));
      panels.forEach(panel => panel.classList.toggle('active', panel.id === id));
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    sideButtons.forEach(btn => btn.addEventListener('click', () => openPanel(btn.dataset.panel)));
    document.querySelectorAll('[data-panel-open]').forEach(btn => btn.addEventListener('click', () => openPanel(btn.dataset.panelOpen)));

    document.getElementById('agentForm').addEventListener('submit', e => {
      e.preventDefault();
      alert('Agent profile changes have been saved in this demonstration.');
    });

    document.getElementById('logoutBtn').addEventListener('click', () => {
      localStorage.removeItem('candivLoggedIn');
      window.location.href = 'login.php';
    });
  </script>
</body>

</html>