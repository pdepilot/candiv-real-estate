<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';

function h($v): string {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

$pdo = db();
$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE status='published' ORDER BY featured DESC, created_at DESC");
$stmt->execute();
$allPosts = $stmt->fetchAll();

$featuredPost = null;
if (!empty($allPosts)) {
    foreach ($allPosts as $p) {
        if (!empty($p['featured'])) {
            $featuredPost = $p;
            break;
        }
    }
    if (!$featuredPost) {
        $featuredPost = $allPosts[0];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description"
    content="CANDIV Real Estate blog featuring property guides, investment insights, land documentation tips, rental advice and Nigerian real-estate market updates." />
  <meta name="author" content="CANDIV Real Estate" />
  <meta name="theme-color" content="#071722" />
  <title>Property Blog | CANDIV Real Estate</title>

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
      min-height: 68vh;
      display: flex;
      align-items: flex-end;
      color: white;
      background:
        linear-gradient(90deg, rgba(4, 16, 24, .95), rgba(4, 16, 24, .62) 58%, rgba(4, 16, 24, .2)),
        url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1900&q=88') center/cover
    }

    .hero-content {
      padding: 165px 0 80px;
      max-width: 870px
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
      max-width: 720px;
      color: rgba(255, 255, 255, .77);
      font-size: 1.05rem;
      margin-top: 22px
    }

    .hero-search {
      display: flex;
      max-width: 720px;
      margin-top: 30px;
      background: white;
      padding: 7px
    }

    .hero-search input {
      flex: 1;
      min-width: 0;
      border: 0;
      outline: none;
      padding: 0 14px;
      color: var(--ink)
    }

    .hero-search button {
      height: 48px;
      border: 0;
      background: var(--gold);
      color: var(--navy);
      padding: 0 22px;
      text-transform: uppercase;
      letter-spacing: .09em;
      font-size: .68rem;
      font-weight: 700
    }

    .featured {
      padding: 95px 0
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

    .featured-card {
      display: grid;
      grid-template-columns: 1.15fr .85fr;
      background: white;
      border: 1px solid var(--line);
      box-shadow: var(--shadow);
      overflow: hidden;
      margin-top: 38px
    }

    .featured-card img {
      height: 520px;
      object-fit: cover
    }

    .featured-copy {
      padding: 50px;
      display: flex;
      flex-direction: column;
      justify-content: center
    }

    .article-meta {
      display: flex;
      gap: 14px;
      flex-wrap: wrap;
      color: #9d7434;
      font-size: .68rem;
      text-transform: uppercase;
      letter-spacing: .1em;
      font-weight: 700
    }

    .featured-copy h2 {
      font-size: clamp(2.5rem, 4vw, 4.2rem);
      margin: 15px 0
    }

    .featured-copy p {
      color: var(--muted);
      margin-bottom: 24px
    }

    .read-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: var(--navy);
      font-size: .72rem;
      text-transform: uppercase;
      letter-spacing: .09em;
      font-weight: 700
    }

    .blog-area {
      padding: 0 0 100px
    }

    .toolbar {
      display: flex;
      justify-content: space-between;
      gap: 20px;
      align-items: center;
      margin-bottom: 28px
    }

    .filters {
      display: flex;
      gap: 9px;
      flex-wrap: wrap
    }

    .filter-btn {
      border: 1px solid var(--line);
      background: white;
      padding: 10px 14px;
      font-size: .68rem;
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

    .blog-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px
    }

    .post-card {
      background: white;
      border: 1px solid var(--line);
      overflow: hidden;
      transition: var(--transition)
    }

    .post-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow)
    }

    .post-image {
      height: 250px;
      overflow: hidden;
      position: relative
    }

    .post-image img {
      height: 100%;
      object-fit: cover;
      transition: .6s
    }

    .post-card:hover .post-image img {
      transform: scale(1.05)
    }

    .category-badge {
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

    .post-body {
      padding: 22px
    }

    .post-body h3 {
      font-size: 1.65rem;
      margin: 10px 0
    }

    .post-body p {
      color: var(--muted);
      font-size: .84rem
    }

    .post-footer {
      display: flex;
      justify-content: space-between;
      gap: 12px;
      align-items: center;
      margin-top: 18px;
      padding-top: 16px;
      border-top: 1px solid var(--line)
    }

    .post-footer span {
      font-size: .68rem;
      color: var(--muted)
    }

    .post-footer a {
      font-size: .68rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 700;
      color: #8b672e
    }

    .newsletter {
      background: var(--navy);
      color: white;
      padding: 80px 0
    }

    .newsletter-inner {
      display: grid;
      grid-template-columns: 1fr .85fr;
      gap: 55px;
      align-items: center
    }

    .newsletter h2 {
      font-size: clamp(2.5rem, 4vw, 4.4rem)
    }

    .newsletter p {
      color: rgba(255, 255, 255, .67);
      margin-top: 14px;
      max-width: 650px
    }

    .subscribe-form {
      display: flex;
      background: white;
      padding: 7px
    }

    .subscribe-form input {
      flex: 1;
      min-width: 0;
      border: 0;
      outline: none;
      padding: 0 13px
    }

    .subscribe-form button {
      height: 47px;
      border: 0;
      background: var(--gold);
      color: var(--navy);
      padding: 0 18px;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-size: .66rem;
      font-weight: 700
    }

    .subscribe-status {
      font-size: .75rem;
      color: var(--gold-light);
      margin-top: 10px;
      min-height: 18px
    }

    .topics {
      padding: 90px 0;
      background: var(--cream)
    }

    .topic-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
      margin-top: 35px
    }

    .topic-card {
      background: white;
      border: 1px solid var(--line);
      padding: 28px;
      transition: var(--transition)
    }

    .topic-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow)
    }

    .topic-card strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 2rem;
      color: #9d7434
    }

    .topic-card h3 {
      font-size: 1.45rem;
      margin: 8px 0
    }

    .topic-card p {
      color: var(--muted);
      font-size: .82rem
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

      .featured-card {
        grid-template-columns: 1fr
      }

      .featured-card img {
        height: 420px
      }

      .blog-grid {
        grid-template-columns: repeat(2, 1fr)
      }

      .newsletter-inner {
        grid-template-columns: 1fr
      }

      .topic-grid {
        grid-template-columns: repeat(2, 1fr)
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

      .hero-search {
        flex-direction: column;
        background: transparent;
        padding: 0;
        gap: 8px
      }

      .hero-search input {
        height: 50px;
        background: white;
        padding: 0 14px
      }

      .toolbar {
        align-items: flex-start;
        flex-direction: column
      }

      .blog-grid,
      .topic-grid {
        grid-template-columns: 1fr
      }

      .featured-copy {
        padding: 30px 22px
      }

      .featured-card img {
        height: 300px
      }

      .subscribe-form {
        flex-direction: column;
        background: transparent;
        padding: 0;
        gap: 8px
      }

      .subscribe-form input {
        height: 50px;
        background: white;
        padding: 0 13px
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
        <a href="blog" class="active">Blog</a>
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
        <span class="eyebrow">CANDIV Property Journal</span>
        <h1>Practical insight for smarter property decisions.</h1>
        <p>Explore professional guides on buying property, renting apartments, acquiring land, checking documents and
          understanding real-estate investment in Nigeria.</p>
        <form class="hero-search" id="blogSearchForm">
          <input id="blogSearch" type="search" placeholder="Search the CANDIV property journal..."
            aria-label="Search blog">
          <button type="submit">Search Articles</button>
        </form>
      </div>
    </section>

    <?php if ($featuredPost): ?>
    <section class="featured">
      <div class="container">
        <span class="section-label">Featured Insight</span>
        <div class="featured-card reveal">
          <img src="<?= h(!empty($featuredPost['featured_image']) ? $featuredPost['featured_image'] : 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=86') ?>"
            alt="<?= h($featuredPost['title']) ?>">
          <div class="featured-copy">
            <div class="article-meta">
              <span><?= h($featuredPost['category']) ?></span>
              <span><?= h($featuredPost['read_time'] ?: '5 min read') ?></span>
            </div>
            <h2><?= h($featuredPost['title']) ?></h2>
            <p><?= h($featuredPost['excerpt'] ?: substr(strip_tags($featuredPost['content']), 0, 160) . '...') ?></p>
            <a class="read-link" href="blog-details?id=<?= (int)$featuredPost['id'] ?>">Read Featured Article →</a>
          </div>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <section class="blog-area">
      <div class="container">
        <div class="toolbar">
          <div class="filters" id="blogFilters">
            <button class="filter-btn active" data-category="all">All Articles</button>
            <button class="filter-btn" data-category="buying">Buying</button>
            <button class="filter-btn" data-category="renting">Renting</button>
            <button class="filter-btn" data-category="land">Land</button>
            <button class="filter-btn" data-category="investment">Investment</button>
            <button class="filter-btn" data-category="documents">Documentation</button>
          </div>
          <select class="sort-select" id="blogSort" aria-label="Sort articles">
            <option value="latest">Latest Articles</option>
            <option value="oldest">Oldest Articles</option>
            <option value="title">Title A–Z</option>
          </select>
        </div>

        <div class="blog-grid" id="blogGrid">
        <?php if (!empty($allPosts)): ?>
          <?php foreach ($allPosts as $p): 
            $catLower = strtolower($p['category']);
            $dateFormatted = date('F j, Y', strtotime($p['created_at']));
            $dateAttr = date('Y-m-d', strtotime($p['created_at']));
            $img = !empty($p['featured_image']) ? $p['featured_image'] : 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=84';
            $pExcerpt = !empty($p['excerpt']) ? $p['excerpt'] : substr(strip_tags($p['content']), 0, 140) . '...';
            $author = !empty($p['author_name']) ? $p['author_name'] : 'CANDIV Editorial';
            $readTime = !empty($p['read_time']) ? $p['read_time'] : '5 min read';
          ?>
          <article class="post-card reveal" data-category="<?= h($catLower) ?>" data-date="<?= $dateAttr ?>"
            data-title="<?= h($p['title']) ?>">
            <div class="post-image">
              <img src="<?= h($img) ?>" alt="<?= h($p['title']) ?>">
              <span class="category-badge"><?= h($p['category']) ?></span>
            </div>
            <div class="post-body">
              <div class="article-meta"><span><?= $dateFormatted ?></span><span><?= h($readTime) ?></span></div>
              <h3><?= h($p['title']) ?></h3>
              <p><?= h($pExcerpt) ?></p>
              <div class="post-footer"><span><?= h($author) ?></span><a href="blog-details?id=<?= (int)$p['id'] ?>">Read Article →</a></div>
            </div>
          </article>
          <?php endforeach; ?>
        <?php endif; ?>
        </div>

        <div class="no-results" id="noResults">
          No articles matched your current search or category.
        </div>
      </div>
    </section>

    <section class="topics">
      <div class="container">
        <span class="section-label">Explore by Interest</span>
        <h2 class="section-title">Property knowledge for every stage of the journey.</h2>
        <div class="topic-grid">
          <a class="topic-card reveal" href="#" data-topic-filter="buying"><strong>01</strong>
            <h3>Buying Guides</h3>
            <p>Prepare for property selection, inspection, verification and negotiation.</p>
          </a>
          <a class="topic-card reveal" href="#" data-topic-filter="renting"><strong>02</strong>
            <h3>Rental Advice</h3>
            <p>Understand apartments, tenancy terms, costs, inspections and renewals.</p>
          </a>
          <a class="topic-card reveal" href="#" data-topic-filter="land"><strong>03</strong>
            <h3>Land Insights</h3>
            <p>Learn about location, land use, surveys, access and development potential.</p>
          </a>
          <a class="topic-card reveal" href="#" data-topic-filter="investment"><strong>04</strong>
            <h3>Investment Education</h3>
            <p>Explore yield, appreciation, risk, demand and long-term value.</p>
          </a>
        </div>
      </div>
    </section>

    <section class="newsletter">
      <div class="container newsletter-inner">
        <div>
          <span class="eyebrow">CANDIV Property Updates</span>
          <h2>Receive useful property guides and selected opportunities.</h2>
          <p>Subscribe for practical real-estate education, new listing highlights and CANDIV company updates.</p>
        </div>
        <form id="subscribeForm">
          <div class="subscribe-form">
            <input id="subscribeEmail" type="email" placeholder="Enter your email address" required>
            <button type="submit">Subscribe</button>
          </div>
          <div class="subscribe-status" id="subscribeStatus"></div>
        </form>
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
    const blogGrid = document.getElementById('blogGrid');
    const posts = [...document.querySelectorAll('.post-card')];
    const noResults = document.getElementById('noResults');
    let activeCategory = 'all';
    let searchTerm = '';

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
      if (link.getAttribute('href') === 'blog.php') link.classList.add('active');
      link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        if (menuToggle) menuToggle.textContent = '☰';
      });
    });

    function applyBlogFilters() {
      let visible = 0;
      posts.forEach(post => {
        const categories = post.dataset.category.split(' ');
        const matchesCategory = activeCategory === 'all' || categories.includes(activeCategory);
        const matchesSearch = post.innerText.toLowerCase().includes(searchTerm);
        const show = matchesCategory && matchesSearch;
        post.style.display = show ? '' : 'none';
        if (show) visible++;
      });
      noResults.classList.toggle('active', visible === 0);
    }

    document.querySelectorAll('.filter-btn').forEach(button => {
      button.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        activeCategory = button.dataset.category;
        applyBlogFilters();
      });
    });

    document.getElementById('blogSearchForm').addEventListener('submit', event => {
      event.preventDefault();
      searchTerm = document.getElementById('blogSearch').value.trim().toLowerCase();
      applyBlogFilters();
      document.querySelector('.blog-area').scrollIntoView({ behavior: 'smooth' });
    });

    document.getElementById('blogSearch').addEventListener('input', event => {
      searchTerm = event.target.value.trim().toLowerCase();
      applyBlogFilters();
    });

    document.getElementById('blogSort').addEventListener('change', event => {
      const sorted = [...posts].sort((a, b) => {
        if (event.target.value === 'oldest') return new Date(a.dataset.date) - new Date(b.dataset.date);
        if (event.target.value === 'title') return a.dataset.title.localeCompare(b.dataset.title);
        return new Date(b.dataset.date) - new Date(a.dataset.date);
      });
      sorted.forEach(post => blogGrid.appendChild(post));
    });

    document.querySelectorAll('[data-topic-filter]').forEach(card => {
      card.addEventListener('click', event => {
        event.preventDefault();
        const target = card.dataset.topicFilter;
        const filterButton = document.querySelector(`.filter-btn[data-category="${target}"]`);
        filterButton?.click();
        document.querySelector('.blog-area').scrollIntoView({ behavior: 'smooth' });
      });
    });

    document.getElementById('subscribeForm').addEventListener('submit', event => {
      event.preventDefault();
      const email = document.getElementById('subscribeEmail').value.trim();
      localStorage.setItem('candivBlogSubscriber', email);
      document.getElementById('subscribeStatus').textContent = 'Thank you. Your subscription has been recorded in this demonstration.';
      event.target.reset();
    });

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) entry.target.classList.add('visible');
      });
    }, { threshold: .12 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>

</html>