<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';

if (!function_exists('h')) {
    function h($v): string {
        return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$pdo = db();
$stmt = $pdo->prepare("SELECT * FROM properties WHERE status='active' ORDER BY featured DESC, created_at DESC");
$stmt->execute();
$catalogProperties = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description"
    content="Explore premium CANDIV Real Estate listings including lands, apartments, houses and commercial properties across Nigeria." />
  <meta name="author" content="CANDIV Real Estate" />
  <meta name="theme-color" content="#071722" />
  <title>Properties | CANDIV Real Estate</title>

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

     .icon-btn {
      width: 44px;
      height: 44px;
      display: grid;
      place-items: center;
      border-radius: 50%;
      color: var(--white);
      border: 1px solid rgba(255, 255, 255, .2);
      background: rgba(255, 255, 255, .06);
      transition: var(--transition);
    }

    
    .icon-btn:hover {
      border-color: var(--accent);
      color: var(--accent);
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
      max-width: 890px;
      position: relative;
      z-index: 2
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
      place-items: center;
      backdrop-filter: blur(8px)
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

    .search-panel {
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
      grid-template-columns: 1.2fr 1fr 1fr 1.35fr auto;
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

    .search-box input:focus,
    .search-box select:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(214, 180, 106, .12)
    }

    .price-range {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px
    }

    .price-range input {
      width: 100%;
      min-width: 0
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

    .listing-section {
      padding: 90px 0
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

    .toolbar {
      display: flex;
      justify-content: space-between;
      gap: 20px;
      align-items: center;
      margin: 30px 0
    }

    .filter-buttons {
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

    .property-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px
    }

    .property-card {
      background: white;
      border: 1px solid var(--line);
      overflow: hidden;
      transition: var(--transition)
    }

    .property-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow)
    }

    .property-media {
      position: relative;
      height: 270px;
      overflow: hidden
    }

    .property-media img {
      height: 100%;
      object-fit: cover;
      transition: .6s
    }

    .property-card:hover .property-media img {
      transform: scale(1.05)
    }

    .property-badge {
      position: absolute;
      top: 14px;
      left: 14px;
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
      background: var(--gold);
      color: var(--navy)
    }

    .property-body {
      padding: 22px
    }

    .property-meta {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      color: #9d7434;
      font-size: .65rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 700
    }

    .property-body h3 {
      font-size: 1.75rem;
      margin: 10px 0 7px
    }

    .property-location {
      color: var(--muted);
      font-size: .82rem
    }

    .property-features {
      display: flex;
      gap: 14px;
      flex-wrap: wrap;
      margin: 16px 0;
      padding: 14px 0;
      border-top: 1px solid var(--line);
      border-bottom: 1px solid var(--line)
    }

    .property-features span {
      font-size: .75rem;
      color: var(--muted)
    }

    .property-footer {
      display: flex;
      justify-content: space-between;
      gap: 14px;
      align-items: center
    }

    .price {
      font-weight: 700;
      color: #8b672e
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
      margin-top: 22px
    }

    .no-results.active {
      display: block
    }

    .featured-strip {
      padding: 90px 0;
      background: var(--navy);
      color: white
    }

    .featured-grid {
      display: grid;
      grid-template-columns: 1.1fr .9fr;
      gap: 55px;
      align-items: center
    }

    .featured-image img {
      height: 520px;
      object-fit: cover
    }

    .featured-copy p {
      color: rgba(255, 255, 255, .68);
      margin-bottom: 15px
    }

    .featured-points {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-top: 25px
    }

    .featured-point {
      border: 1px solid rgba(255, 255, 255, .14);
      padding: 17px
    }

    .featured-point strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 1.4rem;
      color: var(--gold-light)
    }

    .featured-point span {
      font-size: .75rem;
      color: rgba(255, 255, 255, .63)
    }

    .cta {
      padding: 90px 0;
      background: var(--cream)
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

      .property-grid {
        grid-template-columns: repeat(2, 1fr)
      }

      .featured-grid {
        grid-template-columns: 1fr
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

      .price-range {
        grid-template-columns: 1fr
      }

      .toolbar {
        align-items: flex-start;
        flex-direction: column
      }

      .property-grid {
        grid-template-columns: 1fr
      }

      .featured-points {
        grid-template-columns: 1fr
      }

      .featured-image img {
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
        <a href="properties" class="active">Properties</a>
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
    <section class="hero-carousel" id="propertyHero">
      <div class="hero-slide active"
        style="background-image:linear-gradient(90deg,rgba(4,16,24,.96),rgba(4,16,24,.62) 58%,rgba(4,16,24,.18)),url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1900&q=88')">
        <div class="container hero-content">
          <span class="eyebrow">Luxury Buildings for Sale</span>
          <h1>Exceptional homes in carefully selected locations.</h1>
          <p>Explore duplexes, detached houses and premium residential buildings designed for comfort, ownership and
            long-term value.</p>
          <div class="hero-actions"><a class="btn gold" href="#listings">Browse Buildings</a><a class="btn outline"
              href="book-inspection">Book Inspection</a></div>
        </div>
      </div>

      <div class="hero-slide"
        style="background-image:linear-gradient(90deg,rgba(4,16,24,.96),rgba(4,16,24,.62) 58%,rgba(4,16,24,.18)),url('https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1900&q=88')">
        <div class="container hero-content">
          <span class="eyebrow">Apartments for Rent</span>
          <h1>Modern rental spaces for comfortable living.</h1>
          <p>Discover self-contained apartments, one-bedroom units and family apartments across desirable
            neighbourhoods.</p>
          <div class="hero-actions"><a class="btn gold" href="#listings">Browse Apartments</a><a class="btn outline"
              href="contact">Speak With an Agent</a></div>
        </div>
      </div>

      <div class="hero-slide"
        style="background-image:linear-gradient(90deg,rgba(4,16,24,.96),rgba(4,16,24,.62) 58%,rgba(4,16,24,.18)),url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1900&q=88')">
        <div class="container hero-content">
          <span class="eyebrow">Land Opportunities</span>
          <h1>Strategic plots positioned for future growth.</h1>
          <p>Explore residential, commercial and investment land in expanding areas and developing communities.</p>
          <div class="hero-actions"><a class="btn gold" href="land">Explore Land</a><a class="btn outline"
              href="services">View Advisory Services</a></div>
        </div>
      </div>

      <div class="hero-slide"
        style="background-image:linear-gradient(90deg,rgba(4,16,24,.96),rgba(4,16,24,.62) 58%,rgba(4,16,24,.18)),url('https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1900&q=88')">
        <div class="container hero-content">
          <span class="eyebrow">Luxury Apartments</span>
          <h1>Refined interiors and premium lifestyle spaces.</h1>
          <p>Find elegantly finished apartments with thoughtful layouts, amenities and access to major city districts.
          </p>
          <div class="hero-actions"><a class="btn gold" href="#listings">Explore Luxury Listings</a><a
              class="btn outline" href="agent">Meet Our Agents</a></div>
        </div>
      </div>

      <div class="hero-slide"
        style="background-image:linear-gradient(90deg,rgba(4,16,24,.96),rgba(4,16,24,.62) 58%,rgba(4,16,24,.18)),url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1900&q=88')">
        <div class="container hero-content">
          <span class="eyebrow">Commercial Properties</span>
          <h1>Spaces designed for business, income and expansion.</h1>
          <p>Explore offices, shops, mixed-use buildings and selected commercial investment opportunities.</p>
          <div class="hero-actions"><a class="btn gold" href="#listings">Browse Commercial</a><a class="btn outline"
              href="contact">Request Details</a></div>
        </div>
      </div>

      <button class="hero-arrow hero-prev" id="heroPrev" aria-label="Previous slide">‹</button>
      <button class="hero-arrow hero-next" id="heroNext" aria-label="Next slide">›</button>
      <div class="hero-dots" id="heroDots">
        <button class="active" aria-label="Slide 1"></button>
        <button aria-label="Slide 2"></button>
        <button aria-label="Slide 3"></button>
        <button aria-label="Slide 4"></button>
        <button aria-label="Slide 5"></button>
      </div>
    </section>

    <div class="container search-panel">
      <form class="search-box" id="propertySearchForm">
        <input id="searchText" type="search" placeholder="Search location or property name">
        <select id="searchType">
          <option value="all">All Property Types</option>
          <option value="building">Buildings</option>
          <option value="apartment">Apartments</option>
          <option value="land">Land</option>
          <option value="commercial">Commercial</option>
        </select>
        <select id="searchBedrooms">
          <option value="all">Any Bedrooms</option>
          <option value="self-con">Self-Con</option>
          <option value="1">1 Bedroom</option>
          <option value="2">2 Bedrooms</option>
          <option value="3">3 Bedrooms</option>
          <option value="4">4 Bedrooms</option>
          <option value="5">5+ Bedrooms</option>
        </select>
        <div class="price-range">
          <input id="minPrice" type="number" min="0" step="100000" placeholder="Minimum Price (₦)">
          <input id="maxPrice" type="number" min="0" step="100000" placeholder="Maximum Price (₦)">
        </div>
        <button type="submit">Search</button>
      </form>
    </div>

    <section class="listing-section" id="listings">
      <div class="container">
        <span class="section-label">Available Properties</span>
        <h2 class="section-title">Discover properties that fit your goals.</h2>

        <div class="toolbar">
          <div class="filter-buttons">
            <button class="filter-btn active" data-category="all">All</button>
            <button class="filter-btn" data-category="building">Buildings</button>
            <button class="filter-btn" data-category="apartment">Apartments</button>
            <button class="filter-btn" data-category="land">Land</button>
            <button class="filter-btn" data-category="commercial">Commercial</button>
          </div>
          <select class="sort-select" id="propertySort">
            <option value="featured">Featured First</option>
            <option value="low">Price: Low to High</option>
            <option value="high">Price: High to Low</option>
            <option value="title">Title A–Z</option>
          </select>
        </div>

        <div class="property-grid" id="propertyGrid">
          <?php if (!empty($catalogProperties)): ?>
            <?php foreach ($catalogProperties as $p): ?>
              <?php
                $category = $p['property_type'];
                $priceNum = (float)$p['price'];
                $bedsVal = strtolower((string)($p['bedrooms'] ?? 'none'));
                $locFull = trim(($p['location'] ?? '') . ' ' . ($p['state'] ?? ''));

                $features = [];
                if (!empty($p['bedrooms'])) $features[] = h($p['bedrooms']) . ' Beds';
                if (!empty($p['bathrooms'])) $features[] = (int)$p['bathrooms'] . ' Baths';
                if (!empty($p['plots'])) $features[] = (float)$p['plots'] . ' Plots';
                if (!empty($p['title_document'])) $features[] = h($p['title_document']);
                if (empty($features)) $features[] = 'Verified Property';
              ?>
              <article class="property-card reveal visible"
                data-category="<?= h($category) ?>"
                data-title="<?= h($p['title']) ?>"
                data-location="<?= h($locFull) ?>"
                data-price="<?= $priceNum ?>"
                data-bedrooms="<?= h($bedsVal) ?>">
                <div class="property-media">
                  <img src="<?= h($p['cover_image'] ?: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=84') ?>"
                       alt="<?= h($p['title']) ?>"
                       loading="lazy"
                       onerror="this.src='https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=84'">
                  <span class="property-badge"><?= $p['listing_type'] === 'rent' ? 'For Rent' : ($p['property_type'] === 'land' ? 'Land' : 'For Sale') ?></span>
                  <button class="fav-btn" type="button" aria-label="Save property" data-ref="<?= h($p['reference_no']) ?>" data-id="<?= (int)$p['id'] ?>">♡</button>
                </div>
                <div class="property-body">
                  <div class="property-meta">
                    <span><?= h(ucfirst($p['property_type'])) ?></span>
                    <?php if (!empty($p['featured'])): ?>
                      <span style="color:var(--gold);font-weight:700;">★ Featured</span>
                    <?php else: ?>
                      <span>Verified</span>
                    <?php endif; ?>
                  </div>
                  <h3><?= h($p['title']) ?></h3>
                  <p class="property-location"><i class="bi bi-geo-alt"></i> <?= h($p['location']) ?><?= !empty($p['state']) ? ', ' . h($p['state']) : '' ?></p>
                  <div class="property-features">
                    <?php foreach ($features as $f): ?>
                      <span><?= $f ?></span>
                    <?php endforeach; ?>
                  </div>
                  <div class="property-footer">
                    <span class="price">₦<?= number_format($priceNum) ?><?= $p['listing_type'] === 'rent' ? ' / yr' : '' ?></span>
                    <a class="details-link" href="property-details?id=<?= (int)$p['id'] ?>">View Details &rarr;</a>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <div class="no-results <?= empty($catalogProperties) ? 'active' : '' ?>" id="noResults">
          No properties matched your current filters.
        </div>
      </div>
    </section>

    <section class="featured-strip">
      <div class="container featured-grid">
        <div class="featured-image reveal">
          <img src="https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1100&q=86"
            alt="Featured luxury family home">
        </div>
        <div class="featured-copy reveal">
          <span class="eyebrow">CANDIV Featured Collection</span>
          <h2 class="section-title">Premium properties selected for quality and opportunity.</h2>
          <p>Our featured collection highlights listings with strong location, professional presentation and clear
            market appeal.</p>
          <div class="featured-points">
            <div class="featured-point"><strong>Quality Listings</strong><span>Professional media and property
                information.</span></div>
            <div class="featured-point"><strong>Inspection Support</strong><span>Structured appointments with
                agents.</span></div>
            <div class="featured-point"><strong>Market Guidance</strong><span>Practical assistance for informed
                decisions.</span></div>
            <div class="featured-point"><strong>Verification Culture</strong><span>Legal, survey and technical checks
                encouraged.</span></div>
          </div>
        </div>
      </div>
    </section>

    <section class="cta">
      <div class="container">
        <div class="cta-card reveal">
          <div>
            <span class="section-label">Need Help Choosing?</span>
            <h2>Tell us the kind of property you are looking for.</h2>
            <p>Share your preferred location, budget, property type and timeline, and the CANDIV team will help identify
              suitable options.</p>
          </div>
          <a class="btn gold" href="contact">Request Property Support</a>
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
    let cards = [...document.querySelectorAll('.property-card')];
    const grid = document.getElementById('propertyGrid');
    const noResults = document.getElementById('noResults');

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
      if (link.getAttribute('href') === 'properties.php') link.classList.add('active');
      link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        if (menuToggle) menuToggle.textContent = '☰';
      });
    });

    const slides = [...document.querySelectorAll('.hero-slide')];
    const dots = [...document.querySelectorAll('#heroDots button')];
    let slideIndex = 0;
    let slideTimer;

    function showSlide(index) {
      slideIndex = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => slide.classList.toggle('active', i === slideIndex));
      dots.forEach((dot, i) => dot.classList.toggle('active', i === slideIndex));
    }

    function restartSlides() {
      clearInterval(slideTimer);
      slideTimer = setInterval(() => showSlide(slideIndex + 1), 6000);
    }

    document.getElementById('heroPrev').addEventListener('click', () => { showSlide(slideIndex - 1); restartSlides(); });
    document.getElementById('heroNext').addEventListener('click', () => { showSlide(slideIndex + 1); restartSlides(); });
    dots.forEach((dot, index) => dot.addEventListener('click', () => { showSlide(index); restartSlides(); }));
    restartSlides();

    let activeCategory = 'all';

    function applyFilters() {
      const text = document.getElementById('searchText').value.trim().toLowerCase();
      const type = document.getElementById('searchType').value;
      const bedrooms = document.getElementById('searchBedrooms').value;
      const minPrice = Number(document.getElementById('minPrice').value) || 0;
      const maxPriceValue = document.getElementById('maxPrice').value.trim();
      const maxPrice = maxPriceValue ? Number(maxPriceValue) : Number.MAX_SAFE_INTEGER;
      let visible = 0;

      cards.forEach(card => {
        const category = card.dataset.category;
        const titleLocation = `${card.dataset.title} ${card.dataset.location}`.toLowerCase();
        const price = Number(card.dataset.price);
        const cardBedrooms = card.dataset.bedrooms;

        const matchCategory = activeCategory === 'all' || category === activeCategory;
        const matchType = type === 'all' || category === type;
        const matchBedrooms = bedrooms === 'all' || cardBedrooms === bedrooms || (bedrooms === '5' && Number(cardBedrooms) >= 5);
        const matchText = !text || titleLocation.includes(text);
        const matchPrice = price >= minPrice && price <= maxPrice;

        const show = matchCategory && matchType && matchBedrooms && matchText && matchPrice;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
      });

      noResults.classList.toggle('active', visible === 0);
    }

    document.querySelectorAll('.filter-btn').forEach(button => {
      button.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        activeCategory = button.dataset.category;
        applyFilters();
      });
    });

    document.getElementById('propertySearchForm').addEventListener('submit', event => {
      event.preventDefault();

      const minimum = Number(document.getElementById('minPrice').value) || 0;
      const maximumValue = document.getElementById('maxPrice').value.trim();
      const maximum = maximumValue ? Number(maximumValue) : Number.MAX_SAFE_INTEGER;

      if (minimum > maximum) {
        alert('The minimum price cannot be greater than the maximum price.');
        return;
      }

      applyFilters();
      document.getElementById('listings').scrollIntoView({ behavior: 'smooth' });
    });

    ['searchText', 'searchType', 'searchBedrooms', 'minPrice', 'maxPrice'].forEach(id => {
      document.getElementById(id).addEventListener('input', applyFilters);
      document.getElementById(id).addEventListener('change', applyFilters);
    });

    document.getElementById('propertySort').addEventListener('change', event => {
      const sorted = [...cards].sort((a, b) => {
        if (event.target.value === 'low') return Number(a.dataset.price) - Number(b.dataset.price);
        if (event.target.value === 'high') return Number(b.dataset.price) - Number(a.dataset.price);
        if (event.target.value === 'title') return a.dataset.title.localeCompare(b.dataset.title);
        return 0;
      });
      sorted.forEach(card => grid.appendChild(card));
    });

    function escapeHtml(value) { return String(value ?? '').replace(/[&<>"']/g, ch => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[ch])); }
    function bindFavs(scope = document) {
      const savedRefs = JSON.parse(localStorage.getItem('candivSavedPropertyRefs') || '[]');
      scope.querySelectorAll('.fav-btn').forEach(b => {
        const ref = b.dataset.ref;
        if (ref && savedRefs.includes(ref)) {
          b.classList.add('active');
          b.textContent = '♥';
        } else {
          b.classList.remove('active');
          b.textContent = '♡';
        }
        if (b.dataset.bound) return;
        b.dataset.bound = '1';
        b.addEventListener('click', (e) => {
          e.stopPropagation();
          const r = b.dataset.ref;
          if (r) {
            const idx = savedRefs.indexOf(r);
            if (idx >= 0) savedRefs.splice(idx, 1);
            else savedRefs.push(r);
            localStorage.setItem('candivSavedPropertyRefs', JSON.stringify(savedRefs));
          }
          b.classList.toggle('active');
          b.textContent = b.classList.contains('active') ? '♥' : '♡';
        });
      });
    }

    async function loadDatabaseProperties() {
      try {
        const r = await fetch('api/properties.php', { headers: { Accept: 'application/json' } }); if (!r.ok) throw new Error('fetch failed');
        const data = await r.json(); if (!data.ok || !Array.isArray(data.properties)) throw new Error('bad response');
        if (data.properties.length > 0) {
          const g = document.getElementById('propertyGrid'); g.innerHTML = '';
          data.properties.forEach(p => {
            const a = document.createElement('article'); a.className = 'property-card reveal visible';
            a.dataset.category = p.property_type || ''; a.dataset.title = p.title || ''; a.dataset.location = [p.location, p.state].filter(Boolean).join(' '); a.dataset.price = Number(p.price || 0); a.dataset.bedrooms = p.bedrooms || 'none';
            const img = escapeHtml(p.cover_image || 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=84');
            const f = []; if (p.bedrooms) f.push(`${escapeHtml(p.bedrooms)} Beds`); if (p.bathrooms) f.push(`${Number(p.bathrooms)} Baths`); if (p.plots) f.push(`${Number(p.plots)} Plots`); if (p.title_document) f.push(escapeHtml(p.title_document)); if (!f.length) f.push('Verified Property');
            a.innerHTML = `<div class="property-media"><img src="${img}" alt="${escapeHtml(p.title)}" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=84'"><span class="property-badge">${p.listing_type === 'rent' ? 'For Rent' : (p.property_type === 'land' ? 'Land' : 'For Sale')}</span><button class="fav-btn" type="button" aria-label="Save property" data-ref="${escapeHtml(p.reference_no)}" data-id="${p.id}">♡</button></div><div class="property-body"><div class="property-meta"><span>${escapeHtml(p.property_type)}</span>${Number(p.featured) === 1 ? '<span style="color:var(--gold);font-weight:700;">★ Featured</span>' : '<span>Verified</span>'}</div><h3>${escapeHtml(p.title)}</h3><p class="property-location"><i class="bi bi-geo-alt"></i> ${escapeHtml(p.location)}${p.state ? ', ' + escapeHtml(p.state) : ''}</p><div class="property-features">${f.map(x => `<span>${x}</span>`).join('')}</div><div class="property-footer"><span class="price">₦${Number(p.price).toLocaleString('en-NG')}${p.listing_type === 'rent' ? ' / yr' : ''}</span><a class="details-link" href="property-details?id=${encodeURIComponent(p.id)}">View Details →</a></div></div>`; g.appendChild(a);
          });
          cards = [...g.querySelectorAll('.property-card')]; bindFavs(g); applyFilters();
        }
      } catch (e) { console.warn('Real-time database sync:', e); cards = [...document.querySelectorAll('.property-card')]; }
    }
    bindFavs(document); loadDatabaseProperties();

  </script>
</body>

</html>