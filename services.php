<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description"
    content="Explore CANDIV Real Estate services including property sales, rentals, land acquisition, inspections, property marketing, management support and investment advisory." />
  <meta name="author" content="CANDIV Real Estate" />
  <meta name="theme-color" content="#071722" />
  <title>Our Services | CANDIV Real Estate</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Cormorant+Garamond:wght@500;600;700&display=swap"
    rel="stylesheet" />

  <style>
    :root {
      --navy: #071722;
      --navy-2: #0b2735;
      --gold: #d6b46a;
      --gold-light: #f1d69a;
      --cream: #f7f4ed;
      --paper: #fcfbf8;
      --white: #fff;
      --ink: #17242d;
      --muted: #6d7a82;
      --line: rgba(9, 35, 48, .13);
      --shadow: 0 24px 70px rgba(7, 23, 34, .12);
      --container: min(1240px, calc(100% - 40px));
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

    h1,
    h2,
    h3 {
      font-family: "Cormorant Garamond", serif;
      line-height: 1.05
    }

    .header {
      position: fixed;
      inset: 0 0 auto;
      z-index: 1000;
      transition: var(--transition);
      border-bottom: 1px solid rgba(255, 255, 255, .13)
    }

    .header.scrolled {
      background: rgba(7, 23, 34, .97);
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
      color: var(--white)
    }

    .brand-name {
      font-family: "Cormorant Garamond", serif;
      font-size: 1.8rem;
      line-height: .9;
      letter-spacing: .15em;
      font-weight: 700
    }

    .brand-subtitle {
      color: var(--gold-light);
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

    .nav-links a::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: 23px;
      width: 0;
      height: 1px;
      background: var(--gold);
      transition: var(--transition)
    }

    .nav-links a:hover::after,
    .nav-links a.active::after {
      width: 100%
    }

    .nav-actions {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      gap: 14px
    }

    .saved-link {
      color: var(--white);
      font-size: .78rem
    }

    .nav-cta {
      border: 1px solid var(--gold);
      color: var(--white);
      padding: 12px 18px;
      text-transform: uppercase;
      font-size: .68rem;
      letter-spacing: .12em
    }

    .menu-toggle {
      display: none;
      color: var(--white);
      background: transparent;
      border: 0;
      font-size: 1.65rem
    }

    .hero {
      min-height: 72vh;
      display: flex;
      align-items: flex-end;
      color: white;
      background:
        linear-gradient(90deg, rgba(4, 16, 24, .96), rgba(4, 16, 24, .64) 58%, rgba(4, 16, 24, .18)),
        url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1900&q=88') center/cover
    }

    .hero-content {
      padding: 165px 0 80px;
      max-width: 880px
    }

    .eyebrow {
      display: inline-block;
      color: var(--gold-light);
      text-transform: uppercase;
      letter-spacing: .2em;
      font-size: .72rem;
      font-weight: 700;
      margin-bottom: 16px
    }

    .hero h1 {
      font-size: clamp(3.6rem, 7vw, 7rem);
      font-weight: 600
    }

    .hero p {
      max-width: 740px;
      color: rgba(255, 255, 255, .76);
      font-size: 1.05rem;
      margin-top: 22px
    }

    .hero-actions {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      margin-top: 30px
    }

    .btn {
      min-height: 50px;
      padding: 0 22px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-transform: uppercase;
      letter-spacing: .1em;
      font-size: .69rem;
      font-weight: 700;
      transition: var(--transition)
    }

    .btn.gold {
      background: var(--gold);
      color: var(--navy)
    }

    .btn.outline {
      border: 1px solid rgba(255, 255, 255, .32);
      color: white
    }

    .btn:hover {
      transform: translateY(-2px)
    }

    .intro {
      padding: 95px 0
    }

    .intro-grid {
      display: grid;
      grid-template-columns: .9fr 1.1fr;
      gap: 70px;
      align-items: center
    }

    .intro-image {
      position: relative
    }

    .intro-image img {
      height: 560px;
      object-fit: cover
    }

    .intro-badge {
      position: absolute;
      right: -20px;
      bottom: 25px;
      background: var(--navy);
      color: white;
      padding: 24px;
      width: 220px;
      box-shadow: var(--shadow)
    }

    .intro-badge strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 2.2rem;
      color: var(--gold-light)
    }

    .intro-badge span {
      font-size: .75rem;
      color: rgba(255, 255, 255, .65)
    }

    .section-label {
      display: inline-block;
      color: #9d7434;
      text-transform: uppercase;
      letter-spacing: .19em;
      font-size: .71rem;
      font-weight: 700
    }

    .section-title {
      font-size: clamp(2.6rem, 5vw, 5rem);
      margin: 14px 0 20px
    }

    .intro-copy p {
      color: var(--muted);
      margin-bottom: 16px
    }

    .services {
      padding: 95px 0;
      background: var(--cream)
    }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
      margin-top: 40px
    }

    .service-card {
      background: white;
      border: 1px solid var(--line);
      overflow: hidden;
      transition: var(--transition)
    }

    .service-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow)
    }

    .service-card img {
      height: 250px;
      object-fit: cover
    }

    .service-body {
      padding: 26px
    }

    .service-number {
      color: #9d7434;
      font-family: "Cormorant Garamond", serif;
      font-size: 1.7rem
    }

    .service-body h3 {
      font-size: 1.85rem;
      margin: 10px 0
    }

    .service-body p {
      color: var(--muted);
      font-size: .86rem
    }

    .service-body ul {
      list-style: none;
      display: grid;
      gap: 8px;
      margin: 16px 0
    }

    .service-body li {
      font-size: .78rem;
      color: var(--muted);
      padding-left: 18px;
      position: relative
    }

    .service-body li::before {
      content: "";
      position: absolute;
      left: 0;
      top: .65em;
      width: 7px;
      height: 7px;
      background: var(--gold);
      border-radius: 50%
    }

    .service-link {
      display: inline-flex;
      margin-top: 12px;
      color: #8b672e;
      font-size: .68rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 700
    }

    .process {
      padding: 95px 0;
      background: var(--navy);
      color: white
    }

    .process-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
      margin-top: 42px
    }

    .process-card {
      border: 1px solid rgba(255, 255, 255, .13);
      padding: 30px;
      background: rgba(255, 255, 255, .035)
    }

    .process-card strong {
      display: grid;
      place-items: center;
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: var(--gold);
      color: var(--navy);
      font-family: "Cormorant Garamond", serif;
      font-size: 1.5rem
    }

    .process-card h3 {
      font-size: 1.55rem;
      margin: 18px 0 9px
    }

    .process-card p {
      color: rgba(255, 255, 255, .65);
      font-size: .83rem
    }

    .advisory {
      padding: 95px 0
    }

    .advisory-grid {
      display: grid;
      grid-template-columns: 1.1fr .9fr;
      gap: 65px;
      align-items: center
    }

    .advisory-copy p {
      color: var(--muted);
      margin-bottom: 15px
    }

    .advisory-points {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-top: 26px
    }

    .advisory-point {
      border: 1px solid var(--line);
      background: white;
      padding: 18px
    }

    .advisory-point strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 1.35rem;
      margin-bottom: 4px
    }

    .advisory-point span {
      font-size: .78rem;
      color: var(--muted)
    }

    .advisory-image img {
      height: 520px;
      object-fit: cover
    }

    .stats {
      padding: 80px 0;
      background:
        linear-gradient(rgba(4, 16, 24, .9), rgba(4, 16, 24, .9)),
        url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1800&q=85') center/cover;
      color: white
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px
    }

    .stat {
      text-align: center;
      padding: 22px;
      border-right: 1px solid rgba(255, 255, 255, .14)
    }

    .stat:last-child {
      border-right: 0
    }

    .stat strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 3.5rem;
      color: var(--gold-light)
    }

    .stat span {
      font-size: .72rem;
      text-transform: uppercase;
      letter-spacing: .11em;
      color: rgba(255, 255, 255, .63)
    }

    .faq {
      padding: 95px 0;
      background: var(--cream)
    }

    .faq-layout {
      display: grid;
      grid-template-columns: .8fr 1.2fr;
      gap: 60px;
      align-items: start
    }

    .faq-list {
      display: grid;
      gap: 12px
    }

    .faq-item {
      background: white;
      border: 1px solid var(--line)
    }

    .faq-question {
      width: 100%;
      border: 0;
      background: white;
      padding: 18px 20px;
      display: flex;
      justify-content: space-between;
      gap: 15px;
      text-align: left;
      font-weight: 700;
      color: var(--navy)
    }

    .faq-answer {
      max-height: 0;
      overflow: hidden;
      transition: max-height .35s ease
    }

    .faq-answer p {
      padding: 0 20px 18px;
      color: var(--muted);
      font-size: .84rem
    }

    .faq-item.open .faq-answer {
      max-height: 220px
    }

    .faq-item.open .faq-question span {
      transform: rotate(45deg)
    }

    .faq-question span {
      transition: var(--transition)
    }

    .cta {
      padding: 90px 0;
      background: var(--paper)
    }

    .cta-card {
      background: var(--navy);
      color: white;
      padding: 58px;
      display: flex;
      justify-content: space-between;
      gap: 35px;
      align-items: center;
      box-shadow: var(--shadow)
    }

    .cta-card h2 {
      font-size: clamp(2.5rem, 4vw, 4.2rem)
    }

    .cta-card p {
      color: rgba(255, 255, 255, .67);
      max-width: 650px;
      margin-top: 12px
    }

    .footer {
      background: #041018;
      color: white;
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
      color: var(--gold-light);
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

    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, .1);
      margin-top: 55px;
      padding-top: 22px;
      display: flex;
      justify-content: space-between;
      gap: 20px;
      color: rgba(255, 255, 255, .52);
      font-size: .78rem
    }

    .back-top {
      position: fixed;
      right: 22px;
      bottom: 22px;
      width: 46px;
      height: 46px;
      border: 0;
      background: var(--navy);
      color: white;
      opacity: 0;
      pointer-events: none;
      transition: .25s;
      z-index: 50
    }

    .back-top.visible {
      opacity: 1;
      pointer-events: auto
    }

    .reveal {
      opacity: 0;
      transform: translateY(24px);
      transition: 700ms ease
    }

    .reveal.visible {
      opacity: 1;
      transform: none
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
        display: flex;
        z-index: 1100
      }

      .nav-links a {
        display: block;
        padding: 16px 0
      }

      .nav-actions > :not(.menu-toggle) {
        display: none
      }

      .menu-toggle {
        display: grid
      }

      .intro-grid,
      .advisory-grid,
      .faq-layout {
        grid-template-columns: 1fr
      }

      .services-grid {
        grid-template-columns: repeat(2, 1fr)
      }

      .process-grid {
        grid-template-columns: repeat(2, 1fr)
      }

      .stats-grid {
        grid-template-columns: repeat(2, 1fr)
      }

      .stat:nth-child(2) {
        border-right: 0
      }

      .intro-badge {
        right: 15px
      }
    }

    @media(max-width:700px) {
      :root {
        --container: min(100% - 26px, 1240px)
      }

      .hero {
        min-height: 680px
      }

      .hero h1 {
        font-size: clamp(3rem, 15vw, 4.8rem)
      }

      .services-grid,
      .process-grid,
      .stats-grid,
      .advisory-points {
        grid-template-columns: 1fr
      }

      .intro-image img,
      .advisory-image img {
        height: 390px
      }

      .intro-badge {
        position: static;
        width: 100%;
        margin-top: 12px
      }

      .stat {
        border-right: 0;
        border-bottom: 1px solid rgba(255, 255, 255, .13)
      }

      .stat:last-child {
        border-bottom: 0
      }

      .cta-card {
        align-items: flex-start;
        flex-direction: column;
        padding: 38px 24px
      }

      .footer-grid {
        grid-template-columns: 1fr 1fr
      }

      .footer-bottom {
        flex-direction: column
      }
    }

    @media(max-width:500px) {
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
        <a href="services" class="active">Services</a>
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
      <div class="container hero-content">
        <span class="eyebrow">Professional Real Estate Services</span>
        <h1>Property solutions built around trust, clarity and long-term value.</h1>
        <p>CANDIV Real Estate supports buyers, tenants, owners and investors through property sales, rentals, land
          acquisition, inspections, marketing and practical advisory services.</p>
        <div class="hero-actions">
          <a class="btn gold" href="contact">Request a Consultation</a>
          <a class="btn outline" href="properties">Explore Properties</a>
        </div>
      </div>
    </section>

    <section class="intro">
      <div class="container intro-grid">
        <div class="intro-image reveal">
          <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1100&q=86"
            alt="Luxury residential property">
          <div class="intro-badge">
            <strong>End-to-End</strong>
            <span>Property support from initial enquiry to transaction coordination.</span>
          </div>
        </div>
        <div class="intro-copy reveal">
          <span class="section-label">What We Do</span>
          <h2 class="section-title">A refined service experience for every property journey.</h2>
          <p>Our services are structured to make property decisions easier to understand and more professionally
            coordinated. We help clients identify suitable opportunities, arrange inspections, communicate with owners
            and agents, and organise the practical steps required for property transactions.</p>
          <p>Whether you are searching for land, a family home, a rental apartment, a commercial property or an
            investment opportunity, our team provides attentive guidance and encourages proper legal, survey and
            technical verification.</p>
        </div>
      </div>
    </section>

    <section class="services">
      <div class="container">
        <span class="section-label">Our Core Services</span>
        <h2 class="section-title">Professional support across the property market.</h2>

        <div class="services-grid">
          <article class="service-card reveal">
            <img src="https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=900&q=84"
              alt="Residential building for sale">
            <div class="service-body">
              <div class="service-number">01</div>
              <h3>Property Sales</h3>
              <p>We connect buyers with residential and commercial properties presented with clear information and
                professional coordination.</p>
              <ul>
                <li>Residential homes</li>
                <li>Commercial buildings</li>
                <li>Luxury property opportunities</li>
              </ul>
              <a class="service-link" href="properties">View Properties →</a>
            </div>
          </article>

          <article class="service-card reveal">
            <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=900&q=84"
              alt="Apartment for rent">
            <div class="service-body">
              <div class="service-number">02</div>
              <h3>Rental Services</h3>
              <p>We help clients discover apartments, self-contained units and family homes that match their preferred
                location and budget.</p>
              <ul>
                <li>Apartment searches</li>
                <li>Inspection coordination</li>
                <li>Tenancy guidance</li>
              </ul>
              <a class="service-link" href="properties">Explore Rentals →</a>
            </div>
          </article>

          <article class="service-card reveal">
            <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=84"
              alt="Land acquisition opportunity">
            <div class="service-body">
              <div class="service-number">03</div>
              <h3>Land Acquisition</h3>
              <p>We support clients searching for residential, commercial and investment land in strategic locations.
              </p>
              <ul>
                <li>Site sourcing</li>
                <li>Physical inspection</li>
                <li>Documentation coordination</li>
              </ul>
              <a class="service-link" href="land">Explore Land →</a>
            </div>
          </article>

          <article class="service-card reveal">
            <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=900&q=84"
              alt="Property inspection">
            <div class="service-body">
              <div class="service-number">04</div>
              <h3>Property Inspections</h3>
              <p>Our team arranges structured property visits so clients can evaluate access, condition, environment and
                suitability.</p>
              <ul>
                <li>Physical inspections</li>
                <li>Virtual viewing coordination</li>
                <li>Agent-supported visits</li>
              </ul>
              <a class="service-link" href="book-inspection">Book Inspection →</a>
            </div>
          </article>

          <article class="service-card reveal">
            <img src="https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=900&q=84"
              alt="Property marketing consultation">
            <div class="service-body">
              <div class="service-number">05</div>
              <h3>Property Marketing</h3>
              <p>We help owners and developers present properties professionally through quality media, listing
                information and targeted promotion.</p>
              <ul>
                <li>Photo and video listings</li>
                <li>Property copywriting</li>
                <li>Lead and enquiry handling</li>
              </ul>
              <a class="service-link" href="contact">Market Your Property →</a>
            </div>
          </article>

          <article class="service-card reveal">
            <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=900&q=84"
              alt="Real estate advisory">
            <div class="service-body">
              <div class="service-number">06</div>
              <h3>Investment Advisory</h3>
              <p>We provide practical market guidance to help clients compare property opportunities, locations and
                potential uses.</p>
              <ul>
                <li>Opportunity comparison</li>
                <li>Location analysis</li>
                <li>Transaction planning</li>
              </ul>
              <a class="service-link" href="contact">Request Advisory →</a>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section class="process">
      <div class="container">
        <span class="section-label" style="color:var(--gold-light)">Our Process</span>
        <h2 class="section-title">A clear path from enquiry to property decision.</h2>
        <div class="process-grid">
          <article class="process-card reveal"><strong>1</strong>
            <h3>Consultation</h3>
            <p>We discuss your needs, location, budget, timeline and intended property use.</p>
          </article>
          <article class="process-card reveal"><strong>2</strong>
            <h3>Property Selection</h3>
            <p>Our team identifies relevant opportunities and presents suitable options.</p>
          </article>
          <article class="process-card reveal"><strong>3</strong>
            <h3>Inspection & Verification</h3>
            <p>We arrange viewings and encourage legal, survey and technical checks.</p>
          </article>
          <article class="process-card reveal"><strong>4</strong>
            <h3>Transaction Support</h3>
            <p>We assist with communication, negotiation and practical completion steps.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="advisory">
      <div class="container advisory-grid">
        <div class="advisory-copy reveal">
          <span class="section-label">Advisory & Support</span>
          <h2 class="section-title">Property decisions deserve professional attention.</h2>
          <p>Our advisory approach focuses on helping clients understand the practical features of each opportunity. We
            explain available information, coordinate viewings and encourage independent professional checks where
            required.</p>
          <p>CANDIV Real Estate does not replace lawyers, surveyors, valuers, architects or engineers. Instead, we help
            clients organise the property journey and connect each stage more effectively.</p>
          <div class="advisory-points">
            <div class="advisory-point"><strong>Market Guidance</strong><span>Clear comparison of available property
                opportunities.</span></div>
            <div class="advisory-point"><strong>Inspection Support</strong><span>Structured visits and practical
                property observations.</span></div>
            <div class="advisory-point"><strong>Owner Coordination</strong><span>Professional communication with sellers
                and landlords.</span></div>
            <div class="advisory-point"><strong>Verification Culture</strong><span>Encouraging legal, survey and
                technical due diligence.</span></div>
          </div>
        </div>
        <div class="advisory-image reveal">
          <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1100&q=86"
            alt="Real estate advisory meeting">
        </div>
      </div>
    </section>

    <section class="stats">
      <div class="container stats-grid">
        <div class="stat reveal"><strong data-count="120">0</strong><span>Property Opportunities</span></div>
        <div class="stat reveal"><strong data-count="85">0</strong><span>Client Consultations</span></div>
        <div class="stat reveal"><strong data-count="40">0</strong><span>Inspection Requests</span></div>
        <div class="stat reveal"><strong data-count="6">0</strong><span>Core Service Areas</span></div>
      </div>
    </section>

    <section class="faq">
      <div class="container faq-layout">
        <div>
          <span class="section-label">Frequently Asked Questions</span>
          <h2 class="section-title">Understanding our service process.</h2>
        </div>
        <div class="faq-list">
          <div class="faq-item open">
            <button class="faq-question" type="button">Does CANDIV verify every property
              document?<span>+</span></button>
            <div class="faq-answer">
              <p>CANDIV may perform preliminary checks and coordinate documentation, but clients should engage qualified
                legal and survey professionals for independent verification.</p>
            </div>
          </div>
          <div class="faq-item">
            <button class="faq-question" type="button">Can I book an inspection before making
              payment?<span>+</span></button>
            <div class="faq-answer">
              <p>Yes. Inspection requests are arranged subject to property availability, owner approval and agent
                scheduling.</p>
            </div>
          </div>
          <div class="faq-item">
            <button class="faq-question" type="button">Can property owners list with CANDIV?<span>+</span></button>
            <div class="faq-answer">
              <p>Yes. Owners and authorised representatives may submit properties for review, professional listing and
                marketing support.</p>
            </div>
          </div>
          <div class="faq-item">
            <button class="faq-question" type="button">Do you assist clients outside Owerri?<span>+</span></button>
            <div class="faq-answer">
              <p>CANDIV can support selected opportunities in other locations depending on available agents, partners
                and verification arrangements.</p>
            </div>
          </div>
          <div class="faq-item">
            <button class="faq-question" type="button">Do you provide investment guarantees?<span>+</span></button>
            <div class="faq-answer">
              <p>No. Property performance cannot be guaranteed. We provide practical guidance and encourage clients to
                assess risk with qualified advisers.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="cta">
      <div class="container">
        <div class="cta-card reveal">
          <div>
            <span class="eyebrow">Start Your Property Journey</span>
            <h2>Tell us what property support you need.</h2>
            <p>Speak with CANDIV about buying, renting, land acquisition, property marketing, inspections or investment
              advisory.</p>
          </div>
          <a class="btn gold" href="contact">Contact Our Team</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-grid">
      <div>
        <div class="brand">CANDIV<small>REAL ESTATE</small></div>
        <p>Professional property sales, rentals, land acquisition, inspections, marketing and real-estate advisory
          services.</p>
      </div>
      <div>
        <h4>Explore</h4>
        <ul>
          <li><a href="properties">Properties</a></li>
          <li><a href="land">Land</a></li>
          <li><a href="services">Services</a></li>
          <li><a href="agent">Agents</a></li>
        </ul>
      </div>
      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="about">About CANDIV</a></li>
          <li><a href="blog">Property Blog</a></li>
          <li><a href="contact">Contact Us</a></li>
          <li><a href="book-inspection">Book Inspection</a></li>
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
    <div class="container footer-bottom">
      <span>© <span id="year"></span> CANDIV Real Estate. All rights reserved.</span>
      <span>Owerri, Imo State, Nigeria · +234 707 146 0320</span>
    </div>
  </footer>

  <button class="back-top" id="backTop" aria-label="Back to top">↑</button>

  <script>
    const header = document.getElementById('header');
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');
    const backTop = document.getElementById('backTop');

    window.addEventListener('scroll', () => {
      header.classList.toggle('scrolled', window.scrollY > 55);
      backTop.classList.toggle('visible', window.scrollY > 650);
    });

    menuToggle?.addEventListener('click', () => {
      const open = navLinks.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', String(open));
      menuToggle.textContent = open ? '✕' : '☰';
    });

    document.querySelectorAll('.nav-links a').forEach(link => {
      if (link.getAttribute('href') === 'services.php') link.classList.add('active');
      link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        if (menuToggle) menuToggle.textContent = '☰';
      });
    });

    document.querySelectorAll('.faq-question').forEach(button => {
      button.addEventListener('click', () => {
        const item = button.closest('.faq-item');
        document.querySelectorAll('.faq-item').forEach(faq => {
          if (faq !== item) faq.classList.remove('open');
        });
        item.classList.toggle('open');
      });
    });

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) entry.target.classList.add('visible');
      });
    }, { threshold: .12 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    const counters = document.querySelectorAll('[data-count]');
    const counterObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting || entry.target.dataset.done) return;
        entry.target.dataset.done = 'true';
        const target = Number(entry.target.dataset.count);
        let current = 0;
        const step = Math.max(1, Math.ceil(target / 45));
        const timer = setInterval(() => {
          current += step;
          if (current >= target) {
            current = target;
            clearInterval(timer);
          }
          entry.target.textContent = current + '+';
        }, 30);
      });
    }, { threshold: .5 });
    counters.forEach(counter => counterObserver.observe(counter));

    backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>

</html>