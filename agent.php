<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <meta name="description"
    content="Meet CANDIV Real Estate agents and property consultants serving buyers, tenants, landlords and investors.">
  <title>Our Agents | CANDIV Real Estate</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Cormorant+Garamond:wght@500;600;700&display=swap"
    rel="stylesheet">
  <style>
    :root {
      --primary: #071722;
      --primary2: #0b2735;
      --gold: #d6b46a;
      --gold2: #f1d69a;
      --cream: #f7f4ed;
      --paper: #fcfbf8;
      --ink: #17242d;
      --muted: #6d7a82;
      --line: rgba(9, 35, 48, .13);
      --shadow: 0 24px 70px rgba(7, 23, 34, .14);
      --container: min(1240px, calc(100% - 40px));
      --tr: 260ms ease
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
      font-family: 'DM Sans', sans-serif;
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

    .container {
      width: var(--container);
      margin: auto
    }

    .section {
      padding: 105px 0
    }

    h1,
    h2,
    h3 {
      font-family: 'Cormorant Garamond', serif;
      line-height: 1.05
    }

    h2 {
      font-size: clamp(2.3rem, 4vw, 4.2rem)
    }

    .eyebrow {
      display: inline-block;
      color: #9d7434;
      text-transform: uppercase;
      letter-spacing: .19em;
      font-size: .72rem;
      font-weight: 700;
      margin-bottom: 14px
    }

    .header {
      position: fixed;
      inset: 0 0 auto;
      z-index: 1000;
      transition: var(--tr);
      border-bottom: 1px solid rgba(255, 255, 255, .13)
    }

    .header.scrolled {
      background: rgba(7, 23, 34, .96);
      backdrop-filter: blur(18px);
      box-shadow: 0 12px 35px rgba(0, 0, 0, .15)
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
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.8rem;
      line-height: .9;
      letter-spacing: .15em;
      font-weight: 700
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

    .nav-links a:after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 23px;
      width: 0;
      height: 1px;
      background: var(--gold);
      transition: var(--tr)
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

    .saved-link {
      color: #fff;
      font-size: .78rem
    }

    .nav-cta {
      border: 1px solid var(--gold);
      color: #fff;
      padding: 12px 18px;
      text-transform: uppercase;
      font-size: .68rem;
      letter-spacing: .12em
    }

    .menu-toggle {
      display: none;
      color: #fff;
      background: transparent;
      border: 0;
      font-size: 1.65rem
    }

    .hero {
      min-height: 76vh;
      display: flex;
      align-items: center;
      color: #fff;
      background: linear-gradient(90deg, rgba(4, 16, 24, .93), rgba(4, 16, 24, .58), rgba(4, 16, 24, .22)), url('https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1900&q=88') center/cover
    }

    .hero-copy {
      max-width: 820px;
      padding-top: 105px
    }

    .hero h1 {
      font-size: clamp(3.4rem, 7vw, 6.7rem)
    }

    .hero p {
      max-width: 700px;
      color: rgba(255, 255, 255, .78);
      font-size: 1.05rem;
      margin: 24px 0 32px
    }

    .actions {
      display: flex;
      gap: 14px;
      flex-wrap: wrap
    }

    .btn {
      min-height: 50px;
      padding: 0 24px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-transform: uppercase;
      letter-spacing: .11em;
      font-size: .7rem;
      font-weight: 700;
      border: 0
    }

    .primary {
      background: var(--gold);
      color: var(--primary)
    }

    .outline {
      border: 1px solid rgba(255, 255, 255, .6);
      color: #fff
    }

    .heading {
      max-width: 760px;
      margin-bottom: 46px
    }

    .heading p {
      color: var(--muted);
      margin-top: 16px
    }

    .agents {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 26px
    }

    .card {
      background: #fff;
      border: 1px solid var(--line);
      overflow: hidden;
      transition: var(--tr)
    }

    .card:hover {
      transform: translateY(-7px);
      box-shadow: var(--shadow)
    }

    .photo {
      height: 390px;
      object-fit: cover
    }

    .body {
      padding: 26px
    }

    .body h3 {
      font-size: 2rem
    }

    .role {
      color: #9d7434;
      font-size: .69rem;
      font-weight: 700;
      letter-spacing: .11em;
      text-transform: uppercase
    }

    .body p {
      color: var(--muted);
      font-size: .9rem;
      margin: 15px 0
    }

    .tags {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      margin-bottom: 18px
    }

    .tags span {
      background: var(--cream);
      padding: 7px 10px;
      font-size: .72rem
    }

    .contact {
      border-top: 1px solid var(--line);
      padding-top: 16px;
      display: flex;
      justify-content: space-between;
      gap: 12px
    }

    .contact a {
      font-size: .72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .08em
    }

    .feature {
      background: var(--primary);
      color: #fff
    }

    .feature-grid {
      display: grid;
      grid-template-columns: .9fr 1.1fr;
      gap: 70px;
      align-items: center
    }

    .feature-grid img {
      min-height: 560px;
      object-fit: cover
    }

    .feature p {
      color: rgba(255, 255, 255, .7);
      margin: 18px 0
    }

    .facts {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 14px;
      margin: 28px 0
    }

    .fact {
      border: 1px solid rgba(255, 255, 255, .15);
      padding: 18px
    }

    .fact strong {
      display: block;
      color: var(--gold2);
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.4rem
    }

    .special {
      background: var(--cream)
    }

    .special-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 22px
    }

    .special-card {
      background: #fff;
      border: 1px solid var(--line);
      padding: 28px
    }

    .special-card h3 {
      font-size: 1.55rem;
      margin: 10px 0
    }

    .special-card p {
      color: var(--muted);
      font-size: .88rem
    }

    .form-wrap {
      display: grid;
      grid-template-columns: .9fr 1.1fr;
      background: #fff;
      box-shadow: var(--shadow)
    }

    .form-copy {
      background: var(--primary2);
      color: #fff;
      padding: 52px
    }

    .form-copy p {
      color: rgba(255, 255, 255, .7);
      margin-top: 18px
    }

    form {
      padding: 52px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px
    }

    .full {
      grid-column: 1/-1
    }

    label {
      display: block;
      text-transform: uppercase;
      letter-spacing: .09em;
      font-size: .63rem;
      font-weight: 700;
      margin-bottom: 7px
    }

    input,
    select,
    textarea {
      width: 100%;
      border: 1px solid var(--line);
      background: var(--paper);
      padding: 13px
    }

    textarea {
      min-height: 130px;
      resize: vertical
    }

    .submit {
      grid-column: 1/-1;
      background: var(--primary);
      color: #fff;
      border: 0;
      min-height: 52px;
      text-transform: uppercase;
      letter-spacing: .1em;
      font-size: .7rem;
      font-weight: 700
    }

    .footer {
      background: #041018;
      color: #fff;
      padding: 78px 0 24px
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.4fr repeat(3, 1fr);
      gap: 45px
    }

    .footer-logo {
      width: 190px;
      margin-bottom: 20px
    }

    .footer p,
    .footer li,
    .footer a {
      color: rgba(255, 255, 255, .67);
      font-size: .88rem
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

    .newsletter {
      display: flex;
      margin-top: 17px
    }

    .newsletter input {
      height: 45px;
      background: transparent;
      color: #fff
    }

    .newsletter button {
      width: 46px;
      border: 0;
      background: var(--gold)
    }

    .bottom {
      border-top: 1px solid rgba(255, 255, 255, .1);
      margin-top: 55px;
      padding-top: 22px;
      display: flex;
      justify-content: space-between;
      color: rgba(255, 255, 255, .52);
      font-size: .78rem
    }

    .wa {
      position: fixed;
      right: 22px;
      bottom: 22px;
      width: 52px;
      height: 52px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      background: #25d366;
      color: #fff;
      font-weight: 800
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
        background: var(--primary);
        padding: 14px 20px 25px
      }

      .nav-links.open {
        display: flex;
        z-index: 1100
      }

      .nav-links a {
        padding: 16px 0
      }

      .nav-actions > :not(.menu-toggle) {
        display: none
      }

      .menu-toggle {
        display: grid
      }

      .agents {
        grid-template-columns: repeat(2, 1fr)
      }

      .special-grid {
        grid-template-columns: repeat(2, 1fr)
      }

      .feature-grid,
      .form-wrap {
        grid-template-columns: 1fr
      }
    }

    @media(max-width:760px) {
      :root {
        --container: min(100% - 26px, 1240px)
      }

      .section {
        padding: 75px 0
      }

      .hero {
        min-height: 700px
      }

      .hero h1 {
        font-size: clamp(2.8rem, 14vw, 4.5rem)
      }

      .agents,
      .special-grid {
        grid-template-columns: 1fr
      }

      .facts {
        grid-template-columns: 1fr
      }

      form {
        grid-template-columns: 1fr;
        padding: 30px
      }

      .full,
      .submit {
        grid-column: auto
      }

      .footer-grid {
        grid-template-columns: 1fr 1fr
      }

      .bottom {
        flex-direction: column;
        gap: 12px
      }
    }

    @media(max-width:520px) {
      .footer-grid {
        grid-template-columns: 1fr
      }
    }

    .agent-toolbar {
      margin: 35px 0 30px;
      background: #fff;
      border: 1px solid var(--line);
      box-shadow: var(--shadow);
      padding: 16px;
      display: grid;
      grid-template-columns: 1.4fr 1fr 1fr auto;
      gap: 12px
    }

    .agent-toolbar input,
    .agent-toolbar select {
      height: 48px;
      border: 1px solid var(--line);
      background: #fbfbf8;
      padding: 0 12px;
      outline: none
    }

    .agent-toolbar input:focus,
    .agent-toolbar select:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(214, 180, 106, .12)
    }

    .agent-toolbar button {
      border: 0;
      background: var(--navy);
      color: #fff;
      padding: 0 18px;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-size: .66rem;
      font-weight: 700
    }

    .team-stats {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 14px;
      margin-top: 30px
    }

    .team-stat {
      background: #fff;
      border: 1px solid var(--line);
      padding: 22px;
      text-align: center
    }

    .team-stat strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 2.3rem;
      color: var(--navy)
    }

    .team-stat span {
      font-size: .66rem;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: .08em
    }

    .agent-card-upgrade {
      position: relative
    }

    .availability {
      position: absolute;
      top: 14px;
      left: 14px;
      background: var(--gold);
      color: var(--navy);
      padding: 7px 9px;
      font-size: .59rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 800;
      z-index: 2
    }

    .agent-metrics {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 7px;
      padding: 14px 0;
      margin: 14px 0;
      border-top: 1px solid var(--line);
      border-bottom: 1px solid var(--line)
    }

    .agent-metrics div {
      text-align: center
    }

    .agent-metrics strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 1.35rem
    }

    .agent-metrics span {
      font-size: .58rem;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: .06em
    }

    .no-agent-results {
      display: none;
      text-align: center;
      background: #fff;
      border: 1px solid var(--line);
      padding: 45px;
      color: var(--muted)
    }

    .no-agent-results.show {
      display: block
    }

    .agent-portal-card {
      margin-top: 28px;
      background: linear-gradient(120deg, var(--navy), var(--navy2));
      color: #fff;
      padding: 34px;
      display: flex;
      justify-content: space-between;
      gap: 25px;
      align-items: center
    }

    .agent-portal-card p {
      color: rgba(255, 255, 255, .68);
      max-width: 680px
    }

    .agent-portal-card .btn {
      white-space: nowrap
    }

    @media(max-width:1000px) {
      .agent-toolbar {
        grid-template-columns: 1fr 1fr
      }

      .team-stats {
        grid-template-columns: repeat(2, 1fr)
      }
    }

    @media(max-width:700px) {

      .agent-toolbar,
      .team-stats {
        grid-template-columns: 1fr
      }

      .agent-portal-card {
        align-items: flex-start;
        flex-direction: column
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
      <div class="container hero-copy"><span class="eyebrow" style="color:var(--gold2)">Meet our property
          consultants</span>
        <h1>Professional guidance from people who understand property.</h1>
        <p>Our agents support buyers, tenants, landlords, landowners and investors with property sourcing, inspections,
          communication and transaction coordination.</p>
        <div class="actions"><a href="agent" class="btn primary">Meet the Team</a><a href="contact"
            class="btn outline">Speak With an Agent</a></div>
      </div>
    </section>
    <section class="section" id="agents">
      <div class="container">
        <div class="heading"><span class="eyebrow">Our team</span>
          <h2>Agents with different areas of property expertise.</h2>
          <p>Each consultant focuses on understanding the client's objective and coordinating the most suitable property
            service.</p>
        </div>
        <div class="agent-toolbar">
          <input id="agentSearch" type="search" placeholder="Search agent by name or expertise">
          <select id="agentSpecialty">
            <option value="all">All Specializations</option>
            <option value="residential">Residential Sales</option>
            <option value="rentals">Rentals</option>
            <option value="land">Land Acquisition</option>
            <option value="management">Property Management</option>
            <option value="commercial">Commercial</option>
            <option value="documentation">Documentation</option>
          </select>
          <select id="agentLocation">
            <option value="all">All Locations</option>
            <option value="owerri">Owerri</option>
            <option value="lagos">Lagos</option>
            <option value="abuja">Abuja</option>
          </select>
          <button id="agentSearchBtn" type="button">Search Agents</button>
        </div>
        <div class="team-stats">
          <div class="team-stat"><strong>6+</strong><span>Property Specialists</span></div>
          <div class="team-stat"><strong>120+</strong><span>Client Enquiries</span></div>
          <div class="team-stat"><strong>85+</strong><span>Inspections Coordinated</span></div>
          <div class="team-stat"><strong>6</strong><span>Core Expertise Areas</span></div>
        </div>
        <div class="agents">
          <article class="card agent-card-upgrade" data-name="Daniel Okafor" data-specialty="residential"
            data-location="owerri"><span class="availability">Available</span><img class="photo"
              src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=900&q=86"
              alt="Daniel Okafor, CANDIV property consultant">
            <div class="body">
              <h3>Daniel Okafor</h3>
              <div class="role">Senior Property Consultant</div>
              <p>Supports residential purchases, premium property sourcing and investment-focused clients.</p>
              <div class="tags"><span>Residential Sales</span><span>Investment</span><span>Luxury Homes</span></div>
              <div class="agent-metrics">
                <div><strong>48+</strong><span>Listings</span></div>
                <div><strong>32+</strong><span>Deals / Cases</span></div>
                <div><strong>5 yrs</strong><span>Experience</span></div>
              </div>
              <div class="contact"><a href="tel:+2347071460320">Call Agent →</a><a href="contact">Message</a></div>
            </div>
          </article>
          <article class="card agent-card-upgrade" data-name="Amaka Nwosu" data-specialty="rentals"
            data-location="owerri"><span class="availability">Available</span><img class="photo"
              src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=900&q=86"
              alt="Amaka Nwosu, CANDIV property consultant">
            <div class="body">
              <h3>Amaka Nwosu</h3>
              <div class="role">Rental and Tenant Consultant</div>
              <p>Helps clients locate self-con apartments, 1-bedroom homes, family rentals and short-let accommodation.
              </p>
              <div class="tags"><span>Self-Con</span><span>1 Bedroom</span><span>Family Rentals</span></div>
              <div class="agent-metrics">
                <div><strong>60+</strong><span>Listings</span></div>
                <div><strong>90+</strong><span>Deals / Cases</span></div>
                <div><strong>4 yrs</strong><span>Experience</span></div>
              </div>
              <div class="contact"><a href="tel:+2347071460320">Call Agent →</a><a href="contact">Message</a></div>
            </div>
          </article>
          <article class="card agent-card-upgrade" data-name="Chinedu Eze" data-specialty="land" data-location="owerri">
            <span class="availability">Available</span><img class="photo"
              src="https://images.unsplash.com/photo-1564564321837-a57b7070ac4f?auto=format&fit=crop&w=900&q=86"
              alt="Chinedu Eze, CANDIV property consultant">
            <div class="body">
              <h3>Chinedu Eze</h3>
              <div class="role">Land Acquisition Consultant</div>
              <p>Coordinates land searches, inspections and acquisition support for residential and commercial clients.
              </p>
              <div class="tags"><span>Residential Land</span><span>Commercial Land</span><span>Inspection</span></div>
              <div class="agent-metrics">
                <div><strong>35+</strong><span>Listings</span></div>
                <div><strong>70+</strong><span>Deals / Cases</span></div>
                <div><strong>6 yrs</strong><span>Experience</span></div>
              </div>
              <div class="contact"><a href="tel:+2347071460320">Call Agent →</a><a href="contact">Message</a></div>
            </div>
          </article>
          <article class="card agent-card-upgrade" data-name="Precious Ibe" data-specialty="management"
            data-location="owerri"><span class="availability">Available</span><img class="photo"
              src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=900&q=86"
              alt="Precious Ibe, CANDIV property consultant">
            <div class="body">
              <h3>Precious Ibe</h3>
              <div class="role">Property Management Consultant</div>
              <p>Supports landlords with tenant communication, rent administration and property oversight.</p>
              <div class="tags"><span>Landlords</span><span>Tenant Relations</span><span>Property Care</span></div>
              <div class="agent-metrics">
                <div><strong>42+</strong><span>Listings</span></div>
                <div><strong>28+</strong><span>Deals / Cases</span></div>
                <div><strong>5 yrs</strong><span>Experience</span></div>
              </div>
              <div class="contact"><a href="tel:+2347071460320">Call Agent →</a><a href="contact">Message</a></div>
            </div>
          </article>
          <article class="card agent-card-upgrade" data-name="Michael Adeyemi" data-specialty="commercial"
            data-location="lagos"><span class="availability">Available</span><img class="photo"
              src="https://images.unsplash.com/photo-1556157382-97eda2d62296?auto=format&fit=crop&w=900&q=86"
              alt="Michael Adeyemi, CANDIV property consultant">
            <div class="body">
              <h3>Michael Adeyemi</h3>
              <div class="role">Commercial Property Adviser</div>
              <p>Works with businesses seeking offices, retail outlets, warehouses and development opportunities.</p>
              <div class="tags"><span>Commercial</span><span>Corporate Clients</span><span>Warehouses</span></div>
              <div class="agent-metrics">
                <div><strong>28+</strong><span>Listings</span></div>
                <div><strong>19+</strong><span>Deals / Cases</span></div>
                <div><strong>5 yrs</strong><span>Experience</span></div>
              </div>
              <div class="contact"><a href="tel:+2347071460320">Call Agent →</a><a href="contact">Message</a></div>
            </div>
          </article>
          <article class="card agent-card-upgrade" data-name="Grace Umeh" data-specialty="documentation"
            data-location="owerri"><span class="availability">Available</span><img class="photo"
              src="https://images.unsplash.com/photo-1598550874175-4d0ef436c909?auto=format&fit=crop&w=900&q=86"
              alt="Grace Umeh, CANDIV property consultant">
            <div class="body">
              <h3>Grace Umeh</h3>
              <div class="role">Documentation Coordinator</div>
              <p>Helps clients organise transaction records and coordinate title, survey and documentation requirements.
              </p>
              <div class="tags"><span>Documentation</span><span>Transaction Support</span><span>Records</span></div>
              <div class="agent-metrics">
                <div><strong>75+</strong><span>Listings</span></div>
                <div><strong>50+</strong><span>Deals / Cases</span></div>
                <div><strong>6 yrs</strong><span>Experience</span></div>
              </div>
              <div class="contact"><a href="tel:+2347071460320">Call Agent →</a><a href="contact">Message</a></div>
            </div>
          </article>
        </div>
        <div class="no-agent-results" id="noAgentResults">No agents matched your current search.</div>
      </div>
    </section>
    <section class="section feature">
      <div class="container feature-grid"><img
          src="https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1300&q=86"
          alt="CANDIV real estate team consultation">
        <div><span class="eyebrow" style="color:var(--gold2)">Coordinated expertise</span>
          <h2>A team approach for better property support.</h2>
          <p>CANDIV agents work across sales, rentals, land, management and investment support, helping clients receive
            relevant guidance through one consistent service experience.</p>
          <div class="facts">
            <div class="fact"><strong>Residential</strong><span>Buying and rental support</span></div>
            <div class="fact"><strong>Commercial</strong><span>Business property sourcing</span></div>
            <div class="fact"><strong>Land</strong><span>Inspection and acquisition</span></div>
            <div class="fact"><strong>Management</strong><span>Landlord coordination</span></div>
          </div><a class="btn primary" href="contact">Request an Agent</a>
        </div>
      </div>
    </section>
    <section class="section special">
      <div class="container">
        <div class="heading"><span class="eyebrow">Areas of expertise</span>
          <h2>Find support for your specific property need.</h2>
        </div>
        <div class="special-grid">
          <article class="special-card">
            <h3>Home Buying</h3>
            <p>Apartments, duplexes, terraces and detached homes.</p>
          </article>
          <article class="special-card">
            <h3>Rental Search</h3>
            <p>Self-con, 1-bedroom, family, commercial and short-let rentals.</p>
          </article>
          <article class="special-card">
            <h3>Land Acquisition</h3>
            <p>Residential, commercial, agricultural and investment land.</p>
          </article>
          <article class="special-card">
            <h3>Property Investment</h3>
            <p>Opportunity comparison and portfolio support.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="agent-portal-card">
          <div>
            <span class="eyebrow" style="color:var(--gold2)">CANDIV Agent Portal</span>
            <h2 style="font-size:2.6rem;margin:10px 0">Are you a registered CANDIV agent?</h2>
            <p>Open the professional agent dashboard to manage listings, leads, inspections, messages, clients and
              commissions.</p>
          </div>
          <a class="btn primary" href="agent-dashboard">Open Agent Dashboard</a>
        </div>
      </div>
    </section>

    <section class="section" id="contactAgent">
      <div class="container form-wrap">
        <div class="form-copy"><span class="eyebrow" style="color:var(--gold2)">Speak with an agent</span>
          <h2>Tell us what property support you need.</h2>
          <p>Complete the form and the most suitable CANDIV consultant will follow up.</p>
          <p style="margin-top:28px"><strong>Phone</strong><br>+234 707 146 0320</p>
          <p><strong>Location</strong><br>Owerri, Imo State, Nigeria</p>
        </div>
        <form id="agentForm">
          <div><label for="name">Full name</label><input id="name" required></div>
          <div><label for="phone">Phone number</label><input id="phone" type="tel" required></div>
          <div><label for="email">Email</label><input id="email" type="email"></div>
          <div><label for="need">Property need</label><select id="need" required>
              <option value="">Select</option>
              <option>Buy a Property</option>
              <option>Rent a Property</option>
              <option>Buy Land</option>
              <option>List a Property</option>
              <option>Property Management</option>
              <option>Investment Advisory</option>
            </select></div>
          <div class="full"><label for="message">Additional details</label><textarea id="message"
              placeholder="Location, budget, property type and timeline"></textarea></div><button class="submit"
            type="submit">Request an Agent</button>
        </form>
      </div>
    </section>
  </main>
  <footer class="footer">
    <div class="container footer-grid"><div>
      <div class="brand">CANDIV<small>REAL ESTATE</small></div>
        <p>Professional property sales, rentals, land acquisition, management and advisory services.</p>
      </div>
      <div>
        <h4>Explore</h4>
        <ul>
          <li><a href="properties">Properties</a></li>
          <li><a href="properties">Buy</a></li>
          <li><a href="rent">Rent</a></li>
          <li><a href="land">Land</a></li>
        </ul>
      </div>
      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="about">About</a></li>
          <li><a href="services">Services</a></li>
          <li><a href="agent">Agents</a></li>
          <li><a href="#contactAgent">Contact Agent</a></li>
        </ul>
      </div>
      <div>
        <h4>Stay Updated</h4>
        <form class="newsletter" id="newsletter"><input type="email" placeholder="Email address"
            required><button>→</button></form>
      </div>
    </div>
    <div class="container bottom"><span>© <span id="year"></span> CANDIV Real Estate.</span><span>Owerri, Imo State ·
        +234 707 146 0320</span></div>
  </footer><a class="wa" href="https://wa.me/2347071460320" target="_blank" rel="noopener">WA</a>
  <script>const h = document.getElementById('header'), m = document.getElementById('menuToggle'), n = document.getElementById('navLinks'); addEventListener('scroll', () => h.classList.toggle('scrolled', scrollY > 55)); m?.addEventListener('click', () => { const o = n.classList.toggle('open'); m.textContent = o ? '✕' : '☰' }); document.getElementById('agentForm').addEventListener('submit', e => { e.preventDefault(); alert('Thank you. A CANDIV agent will contact you shortly.'); e.target.reset() }); document.getElementById('newsletter').addEventListener('submit', e => { e.preventDefault(); alert('Thank you for joining the CANDIV property update list.'); e.target.reset() });
    const agentCards = [...document.querySelectorAll('.agent-card-upgrade')];
    const agentNoResults = document.getElementById('noAgentResults');
    function filterAgents() {
      const q = (document.getElementById('agentSearch')?.value || '').trim().toLowerCase();
      const specialty = document.getElementById('agentSpecialty')?.value || 'all';
      const location = document.getElementById('agentLocation')?.value || 'all';
      let visible = 0;
      agentCards.forEach(card => {
        const matchText = !q || (card.dataset.name + ' ' + card.innerText).toLowerCase().includes(q);
        const matchSpecialty = specialty === 'all' || card.dataset.specialty === specialty;
        const matchLocation = location === 'all' || card.dataset.location === location;
        const show = matchText && matchSpecialty && matchLocation;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
      });
      if (agentNoResults) agentNoResults.classList.toggle('show', visible === 0);
    }
    ['agentSearch', 'agentSpecialty', 'agentLocation'].forEach(id => {
      const el = document.getElementById(id);
      el?.addEventListener('input', filterAgents);
      el?.addEventListener('change', filterAgents);
    });
    document.getElementById('agentSearchBtn')?.addEventListener('click', filterAgents);

    document.getElementById('year').textContent = new Date().getFullYear();</script>
</body>

</html>