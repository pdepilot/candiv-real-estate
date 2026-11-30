<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';

if (!function_exists('h')) {
    function h($v): string {
        return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$pdo = db();
$stmt = $pdo->prepare("SELECT * FROM properties WHERE property_type='land' AND status='active' ORDER BY featured DESC, created_at DESC");
$stmt->execute();
$landListings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Explore verified residential, commercial, agricultural and investment land opportunities from CANDIV Real Estate.">
  <meta name="author" content="CANDIV Real Estate">
  <meta name="theme-color" content="#071722">
  <title>Land for Sale | CANDIV Real Estate</title>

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
      --gold-light: #f1d69a;
      --cream: #f7f4ed;
      --paper: #fcfbf8;
      --white: #fff;
      --ink: #17242d;
      --muted: #6d7a82;
      --line: rgba(9, 35, 48, .13);
      --shadow: 0 22px 65px rgba(7, 23, 34, .12);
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

    .hero-carousel {
      position: relative;
      min-height: 78vh;
      overflow: hidden;
      background: var(--navy)
    }

    .hero-slide {
      position: absolute;
      inset: 0;
      min-height: 78vh;
      display: flex;
      align-items: flex-end;
      color: white;
      background-position: center;
      background-size: cover;
      opacity: 0;
      visibility: hidden;
      transform: scale(1.03);
      transition: opacity .8s ease, transform 1.2s ease, visibility .8s
    }

    .hero-slide.active {
      opacity: 1;
      visibility: visible;
      transform: scale(1)
    }

    .hero-content {
      padding: 165px 0 82px;
      max-width: 890px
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

    .hero-slide h1 {
      font-size: clamp(3.6rem, 7vw, 7rem);
      font-weight: 600
    }

    .hero-slide p {
      max-width: 730px;
      color: rgba(255, 255, 255, .77);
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
      font-weight: 700
    }

    .btn.gold {
      background: var(--gold);
      color: var(--navy)
    }

    .btn.outline {
      border: 1px solid rgba(255, 255, 255, .32);
      color: white
    }

    .hero-arrow {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      z-index: 5;
      width: 52px;
      height: 52px;
      border-radius: 50%;
      border: 1px solid rgba(255, 255, 255, .28);
      background: rgba(7, 23, 34, .4);
      color: white;
      font-size: 2rem;
      display: grid;
      place-items: center
    }

    .hero-prev {
      left: 24px
    }

    .hero-next {
      right: 24px
    }

    .hero-dots {
      position: absolute;
      left: 50%;
      bottom: 30px;
      transform: translateX(-50%);
      z-index: 5;
      display: flex;
      gap: 9px
    }

    .hero-dots button {
      width: 9px;
      height: 9px;
      border-radius: 50%;
      border: 0;
      background: rgba(255, 255, 255, .45)
    }

    .hero-dots button.active {
      width: 28px;
      border-radius: 10px;
      background: var(--gold)
    }

    .search-wrap {
      margin-top: -38px;
      position: relative;
      z-index: 20
    }

    .search-box {
      background: white;
      border: 1px solid var(--line);
      box-shadow: var(--shadow);
      padding: 20px;
      display: grid;
      grid-template-columns: 1.2fr 1fr 1fr 1.25fr auto;
      gap: 12px
    }

    .search-box input,
    .search-box select {
      height: 48px;
      border: 1px solid var(--line);
      padding: 0 12px;
      background: #fbfbf8;
      outline: none
    }

    .search-box button {
      height: 48px;
      border: 0;
      background: var(--navy);
      color: white;
      padding: 0 20px;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-size: .67rem;
      font-weight: 700
    }

    .price-range {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px
    }

    .land-size-group {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px
    }

    .plot-input-group {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px
    }

    .plot-input-group input,
    .plot-input-group select {
      width: 100%;
      min-width: 0
    }

    .land-size-group select {
      width: 100%;
      min-width: 0
    }

    .intro {
      padding: 90px 0
    }

    .intro-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 65px;
      align-items: center
    }

    .intro-image img {
      height: 520px;
      object-fit: cover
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

    .intro-points {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-top: 25px
    }

    .intro-point {
      border: 1px solid var(--line);
      background: white;
      padding: 18px
    }

    .intro-point strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 1.35rem
    }

    .intro-point span {
      font-size: .77rem;
      color: var(--muted)
    }

    .land-listings {
      padding: 90px 0;
      background: var(--cream)
    }

    .toolbar {
      display: flex;
      justify-content: space-between;
      gap: 20px;
      align-items: center;
      margin: 30px 0
    }

    .filters {
      display: flex;
      gap: 8px;
      flex-wrap: wrap
    }

    .filter-btn {
      border: 1px solid var(--line);
      background: white;
      padding: 10px 14px;
      font-size: .67rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 700
    }

    .filter-btn.active,
    .filter-btn:hover {
      background: var(--navy);
      color: white;
      border-color: var(--navy)
    }

    .sort-select {
      height: 42px;
      border: 1px solid var(--line);
      background: white;
      padding: 0 12px
    }

    .land-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px
    }

    .land-card {
      background: white;
      border: 1px solid var(--line);
      overflow: hidden;
      transition: var(--transition)
    }

    .land-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow)
    }

    .land-media {
      height: 265px;
      position: relative;
      overflow: hidden
    }

    .land-media img {
      height: 100%;
      object-fit: cover;
      transition: .5s
    }

    .land-card:hover .land-media img {
      transform: scale(1.05)
    }

    .badge {
      position: absolute;
      left: 14px;
      top: 14px;
      background: var(--gold);
      color: var(--navy);
      padding: 7px 9px;
      font-size: .6rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 800
    }

    .fav-btn {
      position: absolute;
      right: 14px;
      top: 14px;
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: 0;
      background: rgba(255, 255, 255, .92);
      font-size: 1.1rem
    }

    .fav-btn.active {
      background: var(--gold)
    }

    .land-body {
      padding: 22px
    }

    .land-meta {
      display: flex;
      gap: 12px;
      color: #9d7434;
      font-size: .65rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 700
    }

    .land-body h3 {
      font-size: 1.75rem;
      margin: 10px 0 7px
    }

    .land-location {
      font-size: .82rem;
      color: var(--muted)
    }

    .land-features {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      margin: 16px 0;
      padding: 14px 0;
      border-top: 1px solid var(--line);
      border-bottom: 1px solid var(--line)
    }

    .land-features span {
      font-size: .74rem;
      color: var(--muted)
    }

    .land-footer {
      display: flex;
      justify-content: space-between;
      gap: 12px;
      align-items: center
    }

    .price {
      color: #8b672e;
      font-weight: 700
    }

    .details-link {
      font-size: .67rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 700
    }

    .no-results {
      display: none;
      text-align: center;
      padding: 55px;
      background: white;
      border: 1px solid var(--line);
      color: var(--muted);
      margin-top: 20px
    }

    .no-results.active {
      display: block
    }

    .why-land {
      padding: 95px 0;
      background: var(--navy);
      color: white
    }

    .why-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
      margin-top: 40px
    }

    .why-card {
      border: 1px solid rgba(255, 255, 255, .13);
      padding: 28px;
      background: rgba(255, 255, 255, .035)
    }

    .why-card strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      color: var(--gold-light);
      font-size: 2rem
    }

    .why-card h3 {
      font-size: 1.5rem;
      margin: 9px 0
    }

    .why-card p {
      color: rgba(255, 255, 255, .66);
      font-size: .82rem
    }

    .cta {
      padding: 90px 0
    }

    .cta-card {
      background: white;
      border: 1px solid var(--line);
      box-shadow: var(--shadow);
      padding: 55px;
      display: flex;
      justify-content: space-between;
      gap: 30px;
      align-items: center
    }

    .cta-card h2 {
      font-size: clamp(2.5rem, 4vw, 4.2rem)
    }

    .cta-card p {
      color: var(--muted);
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

      .search-box {
        grid-template-columns: 1fr 1fr
      }

      .intro-grid {
        grid-template-columns: 1fr
      }

      .land-grid {
        grid-template-columns: repeat(2, 1fr)
      }

      .why-grid {
        grid-template-columns: repeat(2, 1fr)
      }
    }

    @media(max-width:700px) {
      :root {
        --container: min(100% - 26px, 1240px)
      }

      .hero-carousel,
      .hero-slide {
        min-height: 700px
      }

      .hero-slide h1 {
        font-size: clamp(3rem, 15vw, 4.8rem)
      }

      .hero-arrow {
        width: 44px;
        height: 44px;
        font-size: 1.6rem
      }

      .hero-prev {
        left: 10px
      }

      .hero-next {
        right: 10px
      }

      .search-box {
        grid-template-columns: 1fr
      }

      .price-range,
      .land-size-group,
      .plot-input-group {
        grid-template-columns: 1fr
      }

      .toolbar {
        align-items: flex-start;
        flex-direction: column
      }

      .land-grid,
      .why-grid,
      .intro-points {
        grid-template-columns: 1fr
      }

      .intro-image img {
        height: 390px
      }

      .cta-card {
        align-items: flex-start;
        flex-direction: column;
        padding: 35px 24px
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
    <section class="hero-carousel" id="landHero">
      <div class="hero-slide active"
        style="background-image:linear-gradient(90deg,rgba(4,16,24,.96),rgba(4,16,24,.62) 58%,rgba(4,16,24,.18)),url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1900&q=88')">
        <div class="container hero-content">
          <span class="eyebrow">Residential Land</span>
          <h1>Build your future in carefully selected locations.</h1>
          <p>Explore residential plots suited for family homes, estates and long-term property ownership.</p>
          <div class="hero-actions"><a class="btn gold" href="#landListings">Browse Residential Land</a><a
              class="btn outline" href="book-inspection">Book Site Inspection</a></div>
        </div>
      </div>
      <div class="hero-slide"
        style="background-image:linear-gradient(90deg,rgba(4,16,24,.96),rgba(4,16,24,.62) 58%,rgba(4,16,24,.18)),url('https://images.unsplash.com/photo-1472396961693-142e6e269027?auto=format&fit=crop&w=1900&q=88')">
        <div class="container hero-content">
          <span class="eyebrow">Investment Land</span>
          <h1>Strategic plots positioned for future growth.</h1>
          <p>Consider emerging corridors, serviced estates and locations with expanding infrastructure.</p>
          <div class="hero-actions"><a class="btn gold" href="#landListings">View Investment Land</a><a
              class="btn outline" href="services">Advisory Services</a></div>
        </div>
      </div>
      <div class="hero-slide"
        style="background-image:linear-gradient(90deg,rgba(4,16,24,.96),rgba(4,16,24,.62) 58%,rgba(4,16,24,.18)),url('https://images.unsplash.com/photo-1473445361085-b9a07f55608b?auto=format&fit=crop&w=1900&q=88')">
        <div class="container hero-content">
          <span class="eyebrow">Commercial Land</span>
          <h1>Prime frontage for business and development.</h1>
          <p>Explore commercial plots suited for offices, retail, mixed-use development and hospitality.</p>
          <div class="hero-actions"><a class="btn gold" href="#landListings">Browse Commercial Land</a><a
              class="btn outline" href="contact">Request Details</a></div>
        </div>
      </div>
      <button class="hero-arrow hero-prev" id="heroPrev" aria-label="Previous slide">‹</button>
      <button class="hero-arrow hero-next" id="heroNext" aria-label="Next slide">›</button>
      <div class="hero-dots" id="heroDots"><button class="active"></button><button></button><button></button></div>
    </section>

    <div class="container search-wrap">
      <form class="search-box" id="landSearchForm">
        <input id="searchText" type="search" placeholder="Search location or land name">
        <select id="landUse">
          <option value="all">All Land Uses</option>
          <option value="residential">Residential</option>
          <option value="commercial">Commercial</option>
          <option value="agricultural">Agricultural</option>
          <option value="investment">Investment</option>
        </select>
        <div class="land-size-group">
          <input id="customPlots" type="number" min="0.5" step="0.5" placeholder="Land Size (Plots) e.g. 1, 2, 3, 5, 10"
            id="customPlots" type="number" min="0.5" step="0.5" placeholder="Enter plots manually">

          <select id="landSize">
            <option value="all">Land Size (Plots)</option>
            <option value="0.5">Half Plot</option>
            <option value="1">1 Plot</option>
            <option value="2">2 Plots</option>
            <option value="3">3 Plots</option>
            <option value="4">4 Plots</option>
            <option value="5">5 Plots</option>
            <option value="6">6+ Plots</option>
          </select>
        </div>
        <div class="price-range">
          <input id="minPrice" type="number" min="0" placeholder="Min Price (₦)">
          <input id="maxPrice" type="number" min="0" placeholder="Max Price (₦)">
        </div>
        <button type="submit">Search Land</button>
      </form>
    </div>

    <section class="intro">
      <div class="container intro-grid">
        <div class="intro-image reveal"><img
            src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1100&q=86"
            alt="Land development opportunity"></div>
        <div class="intro-copy reveal">
          <span class="section-label">Land Acquisition</span>
          <h2 class="section-title">Land opportunities for homes, businesses and investment.</h2>
          <p>CANDIV Real Estate helps clients identify suitable land based on location, intended use, budget and
            development goals. We coordinate site visits and provide available property information for preliminary
            assessment.</p>
          <p>Clients should engage qualified legal and survey professionals to independently verify ownership, title,
            boundaries, planning status and transfer requirements before payment.</p>
          <div class="intro-points">
            <div class="intro-point"><strong>Site Inspection</strong><span>Physical viewing and access
                assessment.</span></div>
            <div class="intro-point"><strong>Survey Guidance</strong><span>Boundary and coordinate verification
                encouraged.</span></div>
            <div class="intro-point"><strong>Title Review</strong><span>Independent legal checks before payment.</span>
            </div>
            <div class="intro-point"><strong>Investment Support</strong><span>Compare locations and intended
                uses.</span></div>
          </div>
        </div>
      </div>
    </section>

    <section class="land-listings" id="landListings">
      <div class="container">
        <span class="section-label">Available Land</span>
        <h2 class="section-title">Find a plot that matches your plans.</h2>

        <div class="toolbar">
          <div class="filters">
            <button class="filter-btn active" data-category="all">All Land</button>
            <button class="filter-btn" data-category="residential">Residential</button>
            <button class="filter-btn" data-category="commercial">Commercial</button>
            <button class="filter-btn" data-category="investment">Investment</button>
            <button class="filter-btn" data-category="agricultural">Agricultural</button>
          </div>
          <select class="sort-select" id="landSort">
            <option value="featured">Featured First</option>
            <option value="low">Price: Low to High</option>
            <option value="high">Price: High to Low</option>
            <option value="size">Largest Size</option>
          </select>
        </div>

        <div class="land-grid" id="landGrid">
          <?php if (!empty($landListings)): ?>
            <?php foreach ($landListings as $p): ?>
              <?php
                $plotsNum = (float)($p['plots'] ?: 1);
                $sizeSqm = $plotsNum * 600;
                $catData = 'residential investment commercial';
                $priceNum = (float)$p['price'];
                $locFull = trim(($p['location'] ?? '') . ' ' . ($p['state'] ?? ''));
              ?>
              <article class="land-card reveal visible"
                data-category="<?= $catData ?>"
                data-title="<?= h($p['title']) ?>"
                data-location="<?= h($locFull) ?>"
                data-price="<?= $priceNum ?>"
                data-size="<?= $sizeSqm ?>"
                data-plots="<?= $plotsNum ?>">
                <div class="land-media">
                  <img src="<?= h($p['cover_image'] ?: 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=84') ?>"
                       alt="<?= h($p['title']) ?>"
                       loading="lazy"
                       onerror="this.src='https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=84'">
                  <span class="badge"><?= !empty($p['featured']) ? '★ Featured' : 'Verified' ?></span>
                  <button class="fav-btn" type="button" aria-label="Save property" data-ref="<?= h($p['reference_no']) ?>" data-id="<?= (int)$p['id'] ?>">♡</button>
                </div>
                <div class="land-body">
                  <div class="land-meta">
                    <span>Land</span>
                    <span>For <?= $p['listing_type'] === 'rent' ? 'Lease' : 'Sale' ?></span>
                  </div>
                  <h3><?= h($p['title']) ?></h3>
                  <p class="land-location"><i class="bi bi-geo-alt"></i> <?= h($p['location']) ?><?= !empty($p['state']) ? ', ' . h($p['state']) : '' ?></p>
                  <div class="land-features">
                    <span><?= $plotsNum ?> Plot<?= $plotsNum > 1 ? 's' : '' ?> · <?= number_format($sizeSqm) ?> sqm</span>
                    <span><?= h($p['title_document'] ?: 'Survey & Deed') ?></span>
                    <span>Good Access</span>
                  </div>
                  <div class="land-footer">
                    <span class="price">₦<?= number_format($priceNum) ?></span>
                    <a class="details-link" href="property-details?id=<?= (int)$p['id'] ?>">View Details &rarr;</a>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <div class="no-results <?= empty($landListings) ? 'active' : '' ?>" id="noResults">
          No land listings matched your current filters.
        </div>
      </div>
    </section>

    <section class="why-land">
      <div class="container">
        <span class="section-label" style="color:var(--gold-light)">Why Invest in Land?</span>
        <h2 class="section-title">A flexible foundation for future plans.</h2>
        <div class="why-grid">
          <article class="why-card reveal"><strong>01</strong>
            <h3>Long-Term Potential</h3>
            <p>Strategically located land may benefit from infrastructure and development growth.</p>
          </article>
          <article class="why-card reveal"><strong>02</strong>
            <h3>Flexible Use</h3>
            <p>Land may support residential, commercial, agricultural or mixed-use development.</p>
          </article>
          <article class="why-card reveal"><strong>03</strong>
            <h3>Lower Maintenance</h3>
            <p>Undeveloped land may require less ongoing maintenance than completed buildings.</p>
          </article>
          <article class="why-card reveal"><strong>04</strong>
            <h3>Future Development</h3>
            <p>Buyers can plan construction according to their needs, budget and approvals.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="cta">
      <div class="container">
        <div class="cta-card reveal">
          <div><span class="section-label">Need Land Support?</span>
            <h2>Tell us the location, size and purpose you need.</h2>
            <p>Share your budget and intended use, and the CANDIV team will help identify suitable land opportunities
              and arrange inspections.</p>
          </div>
          <a class="btn gold" href="contact">Request Land Consultation</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-grid">
      <div><img src="candiv-premium-logo.png" alt="CANDIV Real Estate" class="footer-logo">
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
    <div class="container footer-bottom"><span>© <span id="year"></span> CANDIV Real Estate. All rights
        reserved.</span><span>Owerri, Imo State, Nigeria · +234 707 146 0320</span></div>
  </footer>

  <button class="back-top" id="backTop">↑</button>

  <script>
    const header = document.getElementById('header'), menuToggle = document.getElementById('menuToggle'), navLinks = document.getElementById('navLinks'), backTop = document.getElementById('backTop');
    window.addEventListener('scroll', () => { header.classList.toggle('scrolled', window.scrollY > 55); backTop.classList.toggle('visible', window.scrollY > 650) });
    menuToggle?.addEventListener('click', () => { const open = navLinks.classList.toggle('open'); menuToggle.setAttribute('aria-expanded', String(open)); menuToggle.textContent = open ? '✕' : '☰' });
    document.querySelectorAll('.nav-links a').forEach(link => { link.addEventListener('click', () => { navLinks.classList.remove('open'); if (menuToggle) menuToggle.textContent = '☰' }) });

    const slides = [...document.querySelectorAll('.hero-slide')], dots = [...document.querySelectorAll('#heroDots button')]; let slideIndex = 0, timer;
    function showSlide(i) { slideIndex = (i + slides.length) % slides.length; slides.forEach((s, n) => s.classList.toggle('active', n === slideIndex)); dots.forEach((d, n) => d.classList.toggle('active', n === slideIndex)) }
    function restart() { clearInterval(timer); timer = setInterval(() => showSlide(slideIndex + 1), 6000) }
    document.getElementById('heroPrev').onclick = () => { showSlide(slideIndex - 1); restart() };
    document.getElementById('heroNext').onclick = () => { showSlide(slideIndex + 1); restart() };
    dots.forEach((d, i) => d.onclick = () => { showSlide(i); restart() }); restart();

    const cards = [...document.querySelectorAll('.land-card')], grid = document.getElementById('landGrid'), noResults = document.getElementById('noResults'); let activeCategory = 'all';
    function applyFilters() {
      const text = document.getElementById('searchText').value.trim().toLowerCase(),
        use = document.getElementById('landUse').value,
        selectedSize = document.getElementById('landSize').value,
        customPlotsValue = document.getElementById('customPlots').value.trim(),
        customPlots = customPlotsValue ? Number(customPlotsValue) : null,
        min = Number(document.getElementById('minPrice').value) || 0,
        maxVal = document.getElementById('maxPrice').value.trim(),
        max = maxVal ? Number(maxVal) : Number.MAX_SAFE_INTEGER;
      let visible = 0;
      cards.forEach(card => {
        const categories = card.dataset.category.split(' '),
          titleLocation = `${card.dataset.title} ${card.dataset.location}`.toLowerCase(),
          price = Number(card.dataset.price),
          size = Number(card.dataset.size),
          plots = card.dataset.plots;
        const matchCategory = activeCategory === 'all' || categories.includes(activeCategory),
          matchUse = use === 'all' || categories.includes(use),
          matchText = !text || titleLocation.includes(text),
          matchPrice = price >= min && price <= max,
          matchSize = selectedSize === 'all' || plots === selectedSize || (selectedSize === '6' && Number(plots) >= 6),
          matchPlots = customPlots === null || Number(plots) >= customPlots;
        const show = matchCategory && matchUse && matchText && matchPrice && matchSize && matchPlots;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
      });
      noResults.classList.toggle('active', visible === 0)
    }
    document.querySelectorAll('.filter-btn').forEach(btn => btn.onclick = () => { document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active')); btn.classList.add('active'); activeCategory = btn.dataset.category; applyFilters() });

    document.getElementById('customPlots').addEventListener('input', () => {
      if (document.getElementById('customPlots').value.trim() !== '') {
        document.getElementById('landSize').value = 'all';
      }
      applyFilters();
    });

    document.getElementById('landSearchForm').onsubmit = e => {
      e.preventDefault();
      const min = Number(document.getElementById('minPrice').value) || 0,
            maxVal = document.getElementById('maxPrice').value.trim(),
            max = maxVal ? Number(maxVal) : Number.MAX_SAFE_INTEGER;
      if (min > max) return alert('Minimum price cannot be greater than maximum price.');
      applyFilters();
      document.getElementById('landListings').scrollIntoView({ behavior: 'smooth' });
    };

    ['searchText', 'landUse', 'landSize', 'minPrice', 'maxPrice'].forEach(id => {
      document.getElementById(id).addEventListener('input', applyFilters);
      document.getElementById(id).addEventListener('change', applyFilters);
    });

    document.getElementById('landSort').onchange = e => {
      const sorted = [...cards].sort((a, b) => e.target.value === 'low' ? Number(a.dataset.price) - Number(b.dataset.price) : e.target.value === 'high' ? Number(b.dataset.price) - Number(a.dataset.price) : e.target.value === 'size' ? Number(b.dataset.size) - Number(a.dataset.size) : 0);
      sorted.forEach(c => grid.appendChild(c));
    };

    function bindLandFavs(scope = document) {
      const savedRefs = JSON.parse(localStorage.getItem('candivSavedPropertyRefs') || '[]');
      scope.querySelectorAll('.fav-btn').forEach(btn => {
        const ref = btn.dataset.ref;
        if (ref && savedRefs.includes(ref)) {
          btn.classList.add('active');
          btn.textContent = '♥';
        } else {
          btn.classList.remove('active');
          btn.textContent = '♡';
        }
        if (btn.dataset.bound) return;
        btn.dataset.bound = '1';
        btn.onclick = (e) => {
          e.stopPropagation();
          const r = btn.dataset.ref;
          if (r) {
            const idx = savedRefs.indexOf(r);
            if (idx >= 0) savedRefs.splice(idx, 1);
            else savedRefs.push(r);
            localStorage.setItem('candivSavedPropertyRefs', JSON.stringify(savedRefs));
          }
          btn.classList.toggle('active');
          btn.textContent = btn.classList.contains('active') ? '♥' : '♡';
        };
      });
    }

    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add('visible');
    }), { threshold: .12 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    backTop.onclick = () => window.scrollTo({ top: 0, behavior: 'smooth' });
    document.getElementById('year').textContent = new Date().getFullYear();

    function escapeHtmlLand(v) { return String(v ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c])); }
    async function loadDatabaseLand() {
      try {
        const res = await fetch('api/properties.php?type=land', { headers: { Accept: 'application/json' } });
        if (!res.ok) throw new Error('Fetch failed');
        const data = await res.json();
        if (data.ok && Array.isArray(data.properties) && data.properties.length > 0) {
          grid.innerHTML = '';
          data.properties.forEach(p => {
            const art = document.createElement('article');
            art.className = 'land-card reveal visible';
            art.dataset.category = 'residential investment commercial';
            art.dataset.title = p.title || '';
            art.dataset.location = p.location || '';
            art.dataset.price = Number(p.price || 0);
            const plotsNum = Number(p.plots || 1);
            art.dataset.size = plotsNum * 600;
            art.dataset.plots = String(plotsNum);

            const img = escapeHtmlLand(p.cover_image || 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=84');
            art.innerHTML = `
              <div class="land-media">
                <img src="${img}" alt="${escapeHtmlLand(p.title)}" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=84'">
                <span class="badge">${Number(p.featured) === 1 ? '★ Featured' : 'Verified'}</span>
                <button class="fav-btn" type="button" aria-label="Save property" data-ref="${escapeHtmlLand(p.reference_no)}" data-id="${p.id}">♡</button>
              </div>
              <div class="land-body">
                <div class="land-meta">
                  <span>Land</span>
                  <span>For ${p.listing_type === 'rent' ? 'Lease' : 'Sale'}</span>
                </div>
                <h3>${escapeHtmlLand(p.title)}</h3>
                <p class="land-location"><i class="bi bi-geo-alt"></i> ${escapeHtmlLand(p.location)}${p.state ? ', ' + escapeHtmlLand(p.state) : ''}</p>
                <div class="land-features">
                  <span>${plotsNum} Plot${plotsNum > 1 ? 's' : ''} · ${(plotsNum * 600).toLocaleString('en-NG')} sqm</span>
                  <span>${escapeHtmlLand(p.title_document || 'Survey & Deed')}</span>
                  <span>Good Access</span>
                </div>
                <div class="land-footer">
                  <span class="price">₦${Number(p.price).toLocaleString('en-NG')}</span>
                  <a class="details-link" href="property-details?id=${encodeURIComponent(p.id)}">View Details →</a>
                </div>
              </div>
            `;
            grid.appendChild(art);
          });
          cards = [...grid.querySelectorAll('.land-card')];
          bindLandFavs(grid);
          applyFilters();
        }
      } catch (err) {
        console.warn('Real-time database sync for land:', err);
      }
    }
    bindLandFavs(document);
    loadDatabaseLand();
  </script>
</body>

</html>