<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description"
    content="Learn about CANDIV Real Estate, founded by Amamasi E.C Emmanuel, a young entrepreneur and economist. CANDIV Real Estate is officially registered with Nigeria’s Corporate Affairs Commission." />
  <meta name="author" content="CANDIV Real Estate" />
  <meta name="theme-color" content="#071722" />
  <title>About Us | CANDIV Real Estate</title>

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
      --white: #ffffff;
      --ink: #17242d;
      --muted: #6d7a82;
      --line: rgba(9, 35, 48, .13);
      --shadow: 0 24px 70px rgba(7, 23, 34, .14);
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

    button {
      font: inherit;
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

    .hero-carousel {
      position: relative;
      min-height: 76vh;
      overflow: hidden;
      background: var(--navy)
    }

    .hero-slide {
      position: absolute;
      inset: 0;
      min-height: 76vh;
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
      padding: 165px 0 80px;
      max-width: 870px;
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
      max-width: 720px;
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
      backdrop-filter: blur(8px);
      transition: var(--transition)
    }

    .hero-arrow:hover {
      background: var(--gold);
      color: var(--navy);
      border-color: var(--gold)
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
      bottom: 32px;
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
      background: rgba(255, 255, 255, .45);
      transition: var(--transition)
    }

    .hero-dots button.active {
      width: 28px;
      border-radius: 10px;
      background: var(--gold)
    }

    .hero-progress {
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      height: 3px;
      background: rgba(255, 255, 255, .14);
      z-index: 5
    }

    .hero-progress span {
      display: block;
      height: 100%;
      width: 0;
      background: var(--gold)
    }

    .btn {
      min-height: 50px;
      padding: 0 23px;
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
      padding: 100px 0
    }

    .hero-content {
      width: var(--container);
      max-width: none;
      display: grid;
      grid-template-columns: minmax(0, 1.15fr) minmax(300px, .75fr);
      gap: 55px;
      align-items: end;
    }

    .hero-copy {
      max-width: 820px
    }

    .hero-property-image {
      align-self: end;
      border: 1px solid rgba(255, 255, 255, .24);
      padding: 10px;
      background: rgba(255, 255, 255, .08);
      backdrop-filter: blur(12px);
      box-shadow: 0 28px 70px rgba(0, 0, 0, .3);
    }

    .hero-property-image img {
      width: 100%;
      height: 360px;
      object-fit: cover;
    }

    .owner-profile {
      padding: 100px 0;
      background: var(--paper)
    }

    .owner-grid {
      display: grid;
      grid-template-columns: .85fr 1.15fr;
      gap: 70px;
      align-items: center
    }

    .owner-photo img {
      height: 560px;
      object-fit: cover;
      box-shadow: var(--shadow)
    }

    .owner-copy p {
      color: var(--muted);
      margin-bottom: 16px
    }

    .registration-badge {
      margin-top: 28px;
      padding: 22px;
      border-left: 4px solid var(--gold);
      background: var(--cream);
    }

    .registration-badge strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 1.55rem;
      color: var(--navy);
      margin-bottom: 6px;
    }

    .registration-badge span {
      color: var(--muted);
      font-size: .87rem
    }

    .intro-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 70px;
      align-items: center
    }

    .intro-images {
      position: relative;
      min-height: 560px
    }

    .intro-images img:first-child {
      width: 78%;
      height: 500px;
      object-fit: cover
    }

    .intro-images img:last-child {
      position: absolute;
      right: 0;
      bottom: 0;
      width: 52%;
      height: 270px;
      object-fit: cover;
      border: 12px solid var(--paper)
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

    .signature {
      margin-top: 30px;
      padding-top: 24px;
      border-top: 1px solid var(--line)
    }

    .signature strong {
      font-family: "Cormorant Garamond", serif;
      font-size: 1.5rem
    }

    .signature span {
      display: block;
      color: var(--muted);
      font-size: .78rem
    }

    .values {
      background: var(--navy);
      color: white;
      padding: 95px 0
    }

    .values .section-title {
      max-width: 760px
    }

    .values-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 18px;
      margin-top: 42px
    }

    .value-card {
      border: 1px solid rgba(255, 255, 255, .13);
      padding: 31px;
      background: rgba(255, 255, 255, .035)
    }

    .value-number {
      color: var(--gold);
      font-family: "Cormorant Garamond", serif;
      font-size: 2rem
    }

    .value-card h3 {
      font-size: 1.8rem;
      margin: 16px 0 10px
    }

    .value-card p {
      color: rgba(255, 255, 255, .67);
      font-size: .9rem
    }

    .mission {
      padding: 100px 0;
      background: var(--cream)
    }

    .mission-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 22px
    }

    .mission-card {
      background: white;
      border: 1px solid var(--line);
      padding: 42px;
      box-shadow: 0 12px 35px rgba(7, 23, 34, .05)
    }

    .mission-card h3 {
      font-size: 2.35rem;
      margin: 12px 0
    }

    .mission-card p {
      color: var(--muted)
    }

    .timeline {
      padding: 100px 0
    }

    .timeline-wrap {
      margin-top: 45px;
      border-left: 1px solid var(--gold);
      padding-left: 34px
    }

    .timeline-item {
      position: relative;
      padding: 0 0 42px 24px
    }

    .timeline-item::before {
      content: "";
      position: absolute;
      left: -42px;
      top: 7px;
      width: 15px;
      height: 15px;
      border-radius: 50%;
      background: var(--gold);
      border: 4px solid var(--paper)
    }

    .timeline-year {
      color: #9d7434;
      font-weight: 700;
      letter-spacing: .08em;
      font-size: .75rem
    }

    .timeline-item h3 {
      font-size: 1.85rem;
      margin: 6px 0
    }

    .timeline-item p {
      color: var(--muted);
      max-width: 850px
    }

    .stats {
      background:
        linear-gradient(rgba(4, 16, 24, .9), rgba(4, 16, 24, .9)),
        url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1800&q=85') center/cover;
      color: white;
      padding: 85px 0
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
      font-size: 3.6rem;
      color: var(--gold-light)
    }

    .stat span {
      font-size: .74rem;
      text-transform: uppercase;
      letter-spacing: .12em;
      color: rgba(255, 255, 255, .64)
    }

    .team {
      padding: 100px 0;
      background: var(--cream)
    }

    .team-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      margin-top: 42px
    }

    .team-card {
      background: white;
      border: 1px solid var(--line);
      overflow: hidden
    }

    .team-card img {
      height: 390px;
      object-fit: cover
    }

    .team-body {
      padding: 22px
    }

    .team-body h3 {
      font-size: 1.75rem
    }

    .team-body span {
      color: #9d7434;
      font-size: .7rem;
      text-transform: uppercase;
      letter-spacing: .1em;
      font-weight: 700
    }

    .team-body p {
      color: var(--muted);
      font-size: .84rem;
      margin-top: 10px
    }

    .process {
      padding: 100px 0
    }

    .process-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
      margin-top: 42px
    }

    .process-card {
      padding: 28px;
      border: 1px solid var(--line);
      background: white
    }

    .process-card strong {
      display: grid;
      place-items: center;
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: var(--navy);
      color: var(--gold-light);
      font-family: "Cormorant Garamond", serif;
      font-size: 1.4rem
    }

    .process-card h3 {
      font-size: 1.55rem;
      margin: 17px 0 9px
    }

    .process-card p {
      color: var(--muted);
      font-size: .84rem
    }

    .testimonial {
      padding: 100px 0;
      background: var(--navy);
      color: white
    }

    .quote-card {
      max-width: 900px;
      margin: 40px auto 0;
      text-align: center
    }

    .quote-mark {
      font-family: "Cormorant Garamond", serif;
      font-size: 6rem;
      color: var(--gold);
      line-height: .5
    }

    .quote-card blockquote {
      font-family: "Cormorant Garamond", serif;
      font-size: clamp(1.8rem, 4vw, 3rem);
      line-height: 1.25
    }

    .quote-card cite {
      display: block;
      margin-top: 24px;
      color: rgba(255, 255, 255, .65);
      font-style: normal;
      font-size: .8rem;
      text-transform: uppercase;
      letter-spacing: .1em
    }

    .cta {
      padding: 100px 0;
      background: var(--cream)
    }

    .cta-card {
      background: white;
      border: 1px solid var(--line);
      padding: 55px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 30px;
      box-shadow: var(--shadow)
    }

    .cta-card h2 {
      font-size: clamp(2.4rem, 4vw, 4rem)
    }

    .cta-card p {
      color: var(--muted);
      max-width: 680px;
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

      .hero-content {
        grid-template-columns: 1fr;
        gap: 28px
      }

      .hero-property-image {
        max-width: 560px
      }

      .hero-property-image img {
        height: 300px
      }

      .intro-grid {
        grid-template-columns: 1fr;
        gap: 45px
      }

      .owner-grid {
        grid-template-columns: 1fr;
        gap: 40px
      }

      .intro-images {
        min-height: 500px
      }

      .values-grid,
      .team-grid {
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
    }

    @media(max-width:700px) {
      :root {
        --container: min(100% - 26px, 1240px)
      }

      .hero-carousel,
      .hero-slide {
        min-height: 680px
      }

      .hero-content {
        padding-bottom: 75px
      }

      .hero-property-image {
        display: none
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

      .hero-dots {
        bottom: 20px
      }

      .intro-images {
        min-height: 410px
      }

      .intro-images img:first-child {
        height: 390px;
        width: 85%
      }

      .intro-images img:last-child {
        height: 210px
      }

      .values-grid,
      .mission-grid,
      .team-grid,
      .process-grid,
      .stats-grid {
        grid-template-columns: 1fr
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

      .intro-images img:first-child {
        width: 100%
      }

      .intro-images img:last-child {
        width: 62%;
        border-width: 8px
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
        <a href="about" class="active">About</a>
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

    <section class="hero-carousel" id="aboutHero">
      <div class="hero-slide active" style="background-image:
        linear-gradient(90deg,rgba(4,16,24,.94),rgba(4,16,24,.62) 55%,rgba(4,16,24,.18)),
        url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1900&q=88');">
        <div class="container hero-content">
          <div class="hero-copy">
            <div class="hero-copy">
              <div class="hero-copy">
                <div class="hero-copy">
                  <div class="hero-copy">
                    <div class="hero-copy"><span class="eyebrow">Premium Land Opportunities</span>
                      <h1>Land selected for growth, security and long-term value.</h1>
                      <p>Explore residential and investment plots in strategic locations, supported by clear property
                        information and professional guidance.</p>
                      <div class="hero-actions">
                        <a class="btn gold" href="land">Explore Land</a>
                        <a class="btn outline" href="contact">Speak With Our Team</a>
                      </div>
                      <div class="hero-property-image"><img
                          src="https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1200&q=90"
                          alt="Family home offered for sale"></div>
                    </div>
                    <div class="hero-property-image"><img
                        src="https://images.unsplash.com/photo-1473445361085-b9a07f55608b?auto=format&fit=crop&w=1200&q=90"
                        alt="Strategic investment land opportunity"></div>
                  </div>
                  <div class="hero-property-image"><img
                      src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=90"
                      alt="Premium luxury apartment interior"></div>
                </div>
                <div class="hero-property-image"><img
                    src="https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1200&q=90"
                    alt="Luxury residential building for sale"></div>
              </div>
              <div class="hero-property-image"><img
                  src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=90"
                  alt="Modern apartment available for rent"></div>
            </div>
            <div class="hero-property-image"><img
                src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=90"
                alt="Serviced investment land for sale"></div>
          </div>
        </div>
      </div>

      <div class="hero-slide" style="background-image:
        linear-gradient(90deg,rgba(4,16,24,.94),rgba(4,16,24,.62) 55%,rgba(4,16,24,.18)),
        url('https://images.unsplash.com/photo-1493809842364-78817add7ffb?auto=format&fit=crop&w=1900&q=88');">
        <div class="container hero-content">
          <span class="eyebrow">Apartments for Rent</span>
          <h1>Comfortable homes for modern living.</h1>
          <p>Discover carefully presented apartments, self-contained units and one-bedroom rentals in desirable
            neighbourhoods.</p>
          <div class="hero-actions">
            <a class="btn gold" href="properties">View Apartments</a>
            <a class="btn outline" href="book-inspection">Book Inspection</a>
          </div>
        </div>
      </div>

      <div class="hero-slide" style="background-image:
        linear-gradient(90deg,rgba(4,16,24,.94),rgba(4,16,24,.62) 55%,rgba(4,16,24,.18)),
        url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1900&q=88');">
        <div class="container hero-content">
          <span class="eyebrow">Buildings for Sale</span>
          <h1>Exceptional homes designed for lasting value.</h1>
          <p>Browse premium duplexes, terraces and detached homes presented with detailed information and professional
            support.</p>
          <div class="hero-actions">
            <a class="btn gold" href="properties">View Buildings</a>
            <a class="btn outline" href="contact">Request Details</a>
          </div>
        </div>
      </div>

      <div class="hero-slide" style="background-image:
        linear-gradient(90deg,rgba(4,16,24,.94),rgba(4,16,24,.62) 55%,rgba(4,16,24,.18)),
        url('https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1900&q=88');">
        <div class="container hero-content">
          <span class="eyebrow">Luxury Apartments</span>
          <h1>Refined spaces in prime locations.</h1>
          <p>Find premium apartments with quality finishes, strong accessibility and lifestyle-focused amenities.</p>
          <div class="hero-actions">
            <a class="btn gold" href="properties">Explore Listings</a>
            <a class="btn outline" href="agent">Meet Our Agents</a>
          </div>
        </div>
      </div>

      <div class="hero-slide" style="background-image:
        linear-gradient(90deg,rgba(4,16,24,.94),rgba(4,16,24,.62) 55%,rgba(4,16,24,.18)),
        url('https://images.unsplash.com/photo-1472396961693-142e6e269027?auto=format&fit=crop&w=1900&q=88');">
        <div class="container hero-content">
          <span class="eyebrow">Investment Land</span>
          <h1>Property opportunities positioned for future growth.</h1>
          <p>Consider land with residential, commercial and mixed-use potential in expanding corridors and emerging
            communities.</p>
          <div class="hero-actions">
            <a class="btn gold" href="land">View Opportunities</a>
            <a class="btn outline" href="services">Our Advisory Services</a>
          </div>
        </div>
      </div>

      <div class="hero-slide" style="background-image:
        linear-gradient(90deg,rgba(4,16,24,.94),rgba(4,16,24,.62) 55%,rgba(4,16,24,.18)),
        url('https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1900&q=88');">
        <div class="container hero-content">
          <span class="eyebrow">Family Homes for Sale</span>
          <h1>Secure spaces for families, investors and future plans.</h1>
          <p>Explore spacious residential buildings created for comfort, ownership pride and long-term use.</p>
          <div class="hero-actions">
            <a class="btn gold" href="properties">Browse Homes</a>
            <a class="btn outline" href="contact">Contact CANDIV</a>
          </div>
        </div>
      </div>

      <button class="hero-arrow hero-prev" id="heroPrev" aria-label="Previous slide">‹</button>
      <button class="hero-arrow hero-next" id="heroNext" aria-label="Next slide">›</button>

      <div class="hero-dots" id="heroDots" aria-label="Carousel navigation">
        <button class="active" aria-label="Go to slide 1"></button>
        <button aria-label="Go to slide 2"></button>
        <button aria-label="Go to slide 3"></button>
        <button aria-label="Go to slide 4"></button>
        <button aria-label="Go to slide 5"></button>
        <button aria-label="Go to slide 6"></button>
      </div>

      <div class="hero-progress"><span id="heroProgress"></span></div>
    </section>


    <section class="intro">
      <div class="container intro-grid">
        <div class="intro-images reveal">
          <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1100&q=86"
            alt="Luxury residential interior">
          <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=800&q=86"
            alt="Premium modern house">
        </div>
        <div class="intro-copy reveal">
          <span class="section-label">Our Story</span>
          <h2 class="section-title">A modern real-estate company with a personal approach.</h2>
          <p>CANDIV Real Estate was created to make property transactions clearer, safer and more rewarding. We combine
            refined presentation with practical market intelligence, helping clients identify opportunities that align
            with their lifestyle, business and investment goals.</p>
          <p>From residential properties and rentals to land acquisition, inspections and advisory services, our
            approach is built around careful verification, responsive communication and long-term client relationships.
          </p>
          <p>We understand that property decisions involve more than buildings and land. They involve security, family,
            income, growth and legacy. That is why every client receives attentive guidance throughout the process.</p>
          <div class="signature">
            <strong>Amamasi E.C Emmanuel</strong>
            <span>Founder and Owner · Young Entrepreneur · Economist by Profession</span>
          </div>
        </div>
      </div>
    </section>


    <section class="owner-profile">
      <div class="container owner-grid">
        <div class="owner-photo reveal">
          <img src="./img/candiv picture .png" alt="Founder of CANDIV Real Estate">
        </div>
        <div class="owner-copy reveal">
          <span class="section-label">Leadership</span>
          <h2 class="section-title">Founded by Amamasi E.C Emmanuel.</h2>
          <p>Amamasi E.C Emmanuel is the owner and founder of CANDIV Real Estate. He is a young entrepreneur and an
            economist by profession, with a strong interest in property investment, business development and creating
            dependable real-estate opportunities for clients.</p>
          <p>His vision for CANDIV Real Estate is to build a professional property company known for trust, refined
            service, responsible property presentation and long-term value.</p>
          <div class="registration-badge">
            <strong>Officially Registered Company</strong>
            <span>CANDIV Real Estate is officially registered as a real-estate company with the Nigerian Corporate
              Affairs Commission.</span>
          </div>
        </div>
      </div>
    </section>

    <section class="values">
      <div class="container">
        <span class="section-label" style="color:var(--gold-light)">What defines us</span>
        <h2 class="section-title">Principles that shape every property transaction.</h2>
        <div class="values-grid">
          <article class="value-card reveal">
            <div class="value-number">01</div>
            <h3>Integrity</h3>
            <p>We communicate honestly, present property information responsibly and encourage proper verification
              before important decisions.</p>
          </article>
          <article class="value-card reveal">
            <div class="value-number">02</div>
            <h3>Excellence</h3>
            <p>Our service, presentation and client support are designed to reflect a premium professional standard.</p>
          </article>
          <article class="value-card reveal">
            <div class="value-number">03</div>
            <h3>Client Focus</h3>
            <p>We listen closely, understand each client's priorities and recommend solutions that genuinely fit their
              needs.</p>
          </article>
          <article class="value-card reveal">
            <div class="value-number">04</div>
            <h3>Market Knowledge</h3>
            <p>Local insight and careful research help us identify practical opportunities and explain market conditions
              clearly.</p>
          </article>
          <article class="value-card reveal">
            <div class="value-number">05</div>
            <h3>Accountability</h3>
            <p>We take responsibility for communication, documentation support, appointment coordination and service
              quality.</p>
          </article>
          <article class="value-card reveal">
            <div class="value-number">06</div>
            <h3>Long-Term Value</h3>
            <p>We aim to build relationships that continue beyond a single sale, rental or inspection.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="mission">
      <div class="container">
        <div class="mission-grid">
          <article class="mission-card reveal">
            <span class="section-label">Our Mission</span>
            <h3>To make property decisions more confident and transparent.</h3>
            <p>We provide professional property sales, rentals, land acquisition, inspections, management support and
              advisory services with clear communication and dependable client care.</p>
          </article>
          <article class="mission-card reveal">
            <span class="section-label">Our Vision</span>
            <h3>To become a trusted premium real-estate brand in Nigeria.</h3>
            <p>We envision a modern property company recognised for verified opportunities, ethical service, refined
              presentation and meaningful long-term value.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="timeline">
      <div class="container">
        <span class="section-label">Our Journey</span>
        <h2 class="section-title">Building a stronger real-estate platform step by step.</h2>
        <div class="timeline-wrap">
          <div class="timeline-item reveal">
            <span class="timeline-year">FOUNDATION</span>
            <h3>A commitment to trusted property services</h3>
            <p>CANDIV began with a clear purpose: to connect clients with property opportunities while improving
              communication, verification and service standards.</p>
          </div>
          <div class="timeline-item reveal">
            <span class="timeline-year">GROWTH</span>
            <h3>Expanding into land, rentals and advisory</h3>
            <p>The company broadened its focus beyond residential sales to support tenants, property owners, land buyers
              and investors.</p>
          </div>
          <div class="timeline-item reveal">
            <span class="timeline-year">DIGITAL TRANSFORMATION</span>
            <h3>Creating a professional online property experience</h3>
            <p>CANDIV developed a modern digital platform for property discovery, inspections, enquiries, media-rich
              listings and client support.</p>
          </div>
          <div class="timeline-item reveal">
            <span class="timeline-year">THE FUTURE</span>
            <h3>Growing with technology and stronger partnerships</h3>
            <p>Our next phase focuses on verified listings, improved client tools, professional agents, investment
              insights and broader market reach.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="stats">
      <div class="container stats-grid">
        <div class="stat reveal"><strong data-count="120">0</strong><span>Property Opportunities</span></div>
        <div class="stat reveal"><strong data-count="85">0</strong><span>Client Consultations</span></div>
        <div class="stat reveal"><strong data-count="18">0</strong><span>Professional Partners</span></div>
        <div class="stat reveal"><strong data-count="6">0</strong><span>Service Categories</span></div>
      </div>
    </section>

    <section class="team">
      <div class="container">
        <span class="section-label">Our People</span>
        <h2 class="section-title">Professionals committed to your property goals.</h2>
        <div class="team-grid">
          <article class="team-card reveal">
            <img src="./img/mummy.jpeg"
              alt="Property consultant">
            <div class="team-body">
              <span>Senior Property Consultant</span>
              <h3>Amamasi Nneoma</h3>
              <p>Supports residential buyers, premium-property clients and investors through sourcing, inspections and
                negotiation.</p>
            </div>
          </article>
          <article class="team-card reveal">
            <img src="./img/Chima.jpeg" alt="Rental specialist">
            <div class="team-body">
              <span>Human Resource Manager</span>
              <h3>Eke Michael</h3>
              <p>Coordinates rental searches, client communication, inspections and property-owner relationships.</p>
            </div>
          </article>
          <article class="team-card reveal">
            <img src="https://images.unsplash.com/photo-1556157382-97eda2d62296?auto=format&fit=crop&w=900&q=86"
              alt="Land specialist">
            <div class="team-body">
              <span>Land & Investment Advisory</span>
              <h3>Chidubem Miracle</h3>
              <p>Guides clients through land opportunities, documentation questions, site inspections and investment
                considerations.</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section class="process">
      <div class="container">
        <span class="section-label">How We Work</span>
        <h2 class="section-title">A clear, professional path from enquiry to completion.</h2>
        <div class="process-grid">
          <article class="process-card reveal"><strong>1</strong>
            <h3>Consultation</h3>
            <p>We discuss your needs, budget, location preference and intended property use.</p>
          </article>
          <article class="process-card reveal"><strong>2</strong>
            <h3>Property Selection</h3>
            <p>Our team identifies relevant listings and provides clear property information.</p>
          </article>
          <article class="process-card reveal"><strong>3</strong>
            <h3>Inspection & Review</h3>
            <p>We coordinate property visits and encourage legal, survey and technical verification.</p>
          </article>
          <article class="process-card reveal"><strong>4</strong>
            <h3>Transaction Support</h3>
            <p>We assist with communication, negotiation and the practical steps toward completion.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="testimonial">
      <div class="container">
        <span class="section-label" style="color:var(--gold-light)">Client Experience</span>
        <div class="quote-card reveal">
          <div class="quote-mark">“</div>
          <blockquote>CANDIV made the property search feel organised and professional. The communication was clear, the
            inspection was well coordinated and every question was taken seriously.</blockquote>
          <cite>Residential property client · Owerri</cite>
        </div>
      </div>
    </section>

    <section class="cta">
      <div class="container">
        <div class="cta-card reveal">
          <div>
            <span class="section-label">Start a conversation</span>
            <h2>Let us help you take the next property step.</h2>
            <p>Speak with the CANDIV team about buying, renting, land acquisition, property marketing, inspections or
              real-estate advisory.</p>
          </div>
          <a class="btn gold" href="contact">Contact CANDIV</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-grid">
      <div>
        <div class="brand">CANDIV<small>REAL ESTATE</small></div>
        <p>Professional property sales, rentals, land acquisition, inspections, management support and real-estate
          advisory services.</p>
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
      if (link.getAttribute('href') === 'about.php') link.classList.add('active');
      link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        if (menuToggle) menuToggle.textContent = '☰';
      });
    });

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) entry.target.classList.add('visible');
      });
    }, { threshold: .14 });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    const counters = document.querySelectorAll('[data-count]');
    const counterObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting || entry.target.dataset.done) return;
        entry.target.dataset.done = 'true';
        const target = Number(entry.target.dataset.count);
        let current = 0;
        const step = Math.max(1, Math.ceil(target / 50));
        const timer = setInterval(() => {
          current += step;
          if (current >= target) {
            current = target;
            clearInterval(timer);
          }
          entry.target.textContent = current + '+';
        }, 28);
      });
    }, { threshold: .5 });

    counters.forEach(counter => counterObserver.observe(counter));


    const heroSlides = [...document.querySelectorAll('.hero-slide')];
    const heroDots = [...document.querySelectorAll('#heroDots button')];
    const heroPrev = document.getElementById('heroPrev');
    const heroNext = document.getElementById('heroNext');
    const heroProgress = document.getElementById('heroProgress');
    let heroIndex = 0;
    let heroTimer;
    const heroDelay = 6000;

    function startHeroProgress() {
      heroProgress.style.transition = 'none';
      heroProgress.style.width = '0';
      requestAnimationFrame(() => {
        requestAnimationFrame(() => {
          heroProgress.style.transition = `width ${heroDelay}ms linear`;
          heroProgress.style.width = '100%';
        });
      });
    }

    function showHeroSlide(index) {
      heroIndex = (index + heroSlides.length) % heroSlides.length;
      heroSlides.forEach((slide, i) => slide.classList.toggle('active', i === heroIndex));
      heroDots.forEach((dot, i) => dot.classList.toggle('active', i === heroIndex));
      startHeroProgress();
    }

    function restartHeroCarousel() {
      clearInterval(heroTimer);
      heroTimer = setInterval(() => showHeroSlide(heroIndex + 1), heroDelay);
    }

    heroPrev.addEventListener('click', () => {
      showHeroSlide(heroIndex - 1);
      restartHeroCarousel();
    });

    heroNext.addEventListener('click', () => {
      showHeroSlide(heroIndex + 1);
      restartHeroCarousel();
    });

    heroDots.forEach((dot, index) => dot.addEventListener('click', () => {
      showHeroSlide(index);
      restartHeroCarousel();
    }));

    document.getElementById('aboutHero').addEventListener('mouseenter', () => clearInterval(heroTimer));
    document.getElementById('aboutHero').addEventListener('mouseleave', restartHeroCarousel);

    showHeroSlide(0);
    restartHeroCarousel();

    backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>

</html>