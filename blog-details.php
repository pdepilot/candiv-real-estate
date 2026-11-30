<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';

if (!function_exists('h')) {
    function h($v): string {
        return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$pdo = db();
$post = null;
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$slug = trim($_GET['slug'] ?? '');

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ? AND status = 'published' LIMIT 1");
    $stmt->execute([$id]);
    $post = $stmt->fetch();
} elseif ($slug !== '') {
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE slug = ? AND status = 'published' LIMIT 1");
    $stmt->execute([$slug]);
    $post = $stmt->fetch();
}

if (!$post) {
    // Fallback to the latest published post
    $stmt = $pdo->query("SELECT * FROM blog_posts WHERE status = 'published' ORDER BY id DESC LIMIT 1");
    $post = $stmt->fetch();
}

if ($post) {
    // Increment view count
    try {
        $up = $pdo->prepare("UPDATE blog_posts SET views_count = views_count + 1 WHERE id = ?");
        $up->execute([$post['id']]);
    } catch (Throwable $e) {}

    // Fetch related posts
    $relStmt = $pdo->prepare("SELECT * FROM blog_posts WHERE status = 'published' AND id != ? ORDER BY (category = ?) DESC, created_at DESC LIMIT 3");
    $relStmt->execute([$post['id'], $post['category']]);
    $relatedPosts = $relStmt->fetchAll();
} else {
    $relatedPosts = [];
}

// Fallback defaults if no post found at all
if (!$post) {
    $post = [
        'id' => 0,
        'title' => 'Property Due Diligence & Investment Guide',
        'category' => 'Buying',
        'excerpt' => 'A practical guide to property verification, deeds, surveys, and transactions in Nigeria.',
        'content' => "Property purchases require thorough due diligence. Ensure title documents, registered surveys, and ownership identities are verified before transactions.",
        'featured_image' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=88',
        'author_name' => 'CANDIV Editorial',
        'read_time' => '6 min read',
        'created_at' => date('Y-m-d H:i:s')
    ];
}

$heroImg = !empty($post['featured_image']) ? $post['featured_image'] : 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1900&q=88';

// Helper to format content with basic markdown support
function format_blog_body(string $raw): string {
    if (strpos($raw, '<p>') !== false || strpos($raw, '<h2') !== false || strpos($raw, '<div') !== false) {
        return $raw;
    }
    $blocks = preg_split("/\n\s*\n/", trim($raw));
    $out = '';
    foreach ($blocks as $block) {
        $block = trim($block);
        if ($block === '') continue;
        
        // Check for headers
        if (preg_match('/^###\s+(.+)$/m', $block, $m)) {
            $hText = htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8');
            $blockRem = trim(preg_replace('/^###\s+.+$/m', '', $block));
            $out .= '<h3>' . $hText . '</h3>';
            if ($blockRem !== '') {
                $out .= '<p>' . nl2br(parse_inline_formatting($blockRem)) . '</p>';
            }
        } elseif (preg_match('/^##\s+(.+)$/m', $block, $m)) {
            $hText = htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8');
            $blockRem = trim(preg_replace('/^##\s+.+$/m', '', $block));
            $out .= '<h2>' . $hText . '</h2>';
            if ($blockRem !== '') {
                $out .= '<p>' . nl2br(parse_inline_formatting($blockRem)) . '</p>';
            }
        } elseif (preg_match('/^[-*]\s+/m', $block)) {
            // Bullet list
            $lines = explode("\n", $block);
            $out .= '<ul>';
            foreach ($lines as $line) {
                $line = trim($line);
                if (preg_match('/^[-*]\s+(.+)$/', $line, $lm)) {
                    $out .= '<li>' . parse_inline_formatting($lm[1]) . '</li>';
                } elseif ($line !== '') {
                    $out .= '<li>' . parse_inline_formatting($line) . '</li>';
                }
            }
            $out .= '</ul>';
        } elseif (preg_match('/^\d+\.\s+/m', $block)) {
            // Numbered list
            $lines = explode("\n", $block);
            $out .= '<ol>';
            foreach ($lines as $line) {
                $line = trim($line);
                if (preg_match('/^\d+\.\s+(.+)$/', $line, $lm)) {
                    $out .= '<li>' . parse_inline_formatting($lm[1]) . '</li>';
                } elseif ($line !== '') {
                    $out .= '<li>' . parse_inline_formatting($line) . '</li>';
                }
            }
            $out .= '</ol>';
        } else {
            $out .= '<p>' . nl2br(parse_inline_formatting($block)) . '</p>';
        }
    }
    return $out;
}

function parse_inline_formatting(string $text): string {
    $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    // Convert **bold** to <strong>bold</strong>
    $text = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text);
    // Convert *italic* to <em>italic</em>
    $text = preg_replace('/\*([^\*]+?)\*/', '<em>$1</em>', $text);
    return $text;
}

// Author initials
$authorInitials = 'CE';
$aParts = explode(' ', trim($post['author_name'] ?? ''));
if (!empty($aParts[0])) {
    $authorInitials = strtoupper(substr($aParts[0], 0, 1));
    if (isset($aParts[1])) $authorInitials .= strtoupper(substr($aParts[1], 0, 1));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="<?= h($post['excerpt'] ?: $post['title']) ?>">
  <meta name="author" content="<?= h($post['author_name']) ?>">
  <meta name="theme-color" content="#071722">
  <title><?= h($post['title']) ?> | CANDIV Real Estate</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Cormorant+Garamond:wght@500;600;700&display=swap"
    rel="stylesheet">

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
      --article: min(820px, calc(100% - 40px));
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
      line-height: 1.75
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
    input {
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
      line-height: 1.08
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

    .article-hero {
      min-height: 72vh;
      display: flex;
      align-items: flex-end;
      color: white;
      background:
        linear-gradient(90deg, rgba(4, 16, 24, .96), rgba(4, 16, 24, .66) 58%, rgba(4, 16, 24, .24)),
        url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1900&q=88') center/cover
    }

    .hero-content {
      padding: 165px 0 78px;
      max-width: 930px
    }

    .breadcrumb {
      display: flex;
      gap: 9px;
      align-items: center;
      flex-wrap: wrap;
      color: rgba(255, 255, 255, .62);
      font-size: .72rem;
      margin-bottom: 20px
    }

    .breadcrumb a:hover {
      color: var(--gold-light)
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

    .article-hero h1 {
      font-size: clamp(3.2rem, 6.5vw, 6.5rem);
      font-weight: 600
    }

    .article-hero p {
      max-width: 760px;
      color: rgba(255, 255, 255, .76);
      font-size: 1.04rem;
      margin-top: 21px
    }

    .hero-meta {
      display: flex;
      gap: 18px;
      flex-wrap: wrap;
      margin-top: 25px;
      color: rgba(255, 255, 255, .68);
      font-size: .75rem
    }

    .hero-meta strong {
      color: var(--gold-light)
    }

    .reading-progress {
      position: fixed;
      left: 0;
      top: 0;
      height: 3px;
      width: 0;
      background: var(--gold);
      z-index: 1500
    }

    .article-layout {
      width: var(--container);
      margin: 0 auto;
      padding: 85px 0 100px;
      display: grid;
      grid-template-columns: minmax(0, 1fr) 310px;
      gap: 58px;
      align-items: start
    }

    .article-body {
      background: white;
      border: 1px solid var(--line);
      padding: 50px;
      box-shadow: var(--shadow)
    }

    .lead {
      font-family: "Cormorant Garamond", serif;
      font-size: 1.65rem;
      color: var(--navy);
      line-height: 1.45;
      margin-bottom: 30px
    }

    .article-body h2 {
      font-size: 2.45rem;
      margin: 42px 0 16px;
      scroll-margin-top: 120px
    }

    .article-body h3 {
      font-size: 1.7rem;
      margin: 30px 0 12px
    }

    .article-body p {
      color: var(--muted);
      margin-bottom: 18px
    }

    .article-body ul,
    .article-body ol {
      padding-left: 22px;
      color: var(--muted);
      display: grid;
      gap: 10px;
      margin: 15px 0 22px
    }

    .article-image {
      margin: 30px 0
    }

    .article-image img {
      height: 430px;
      object-fit: cover
    }

    .article-image figcaption {
      font-size: .72rem;
      color: var(--muted);
      margin-top: 9px
    }

    .highlight-box {
      background: var(--cream);
      border-left: 4px solid var(--gold);
      padding: 22px 24px;
      margin: 28px 0
    }

    .highlight-box strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 1.45rem;
      color: var(--navy);
      margin-bottom: 6px
    }

    .checklist {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin: 22px 0
    }

    .check-item {
      border: 1px solid var(--line);
      background: #fbfbf8;
      padding: 16px
    }

    .check-item strong {
      display: block;
      color: var(--navy);
      margin-bottom: 5px
    }

    .check-item span {
      color: var(--muted);
      font-size: .82rem
    }

    .article-tags {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      margin-top: 35px;
      padding-top: 24px;
      border-top: 1px solid var(--line)
    }

    .article-tags a {
      padding: 8px 10px;
      background: var(--cream);
      font-size: .65rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 700
    }

    .share-row {
      display: flex;
      justify-content: space-between;
      gap: 20px;
      align-items: center;
      margin-top: 25px
    }

    .share-buttons {
      display: flex;
      gap: 8px;
      flex-wrap: wrap
    }

    .share-buttons button {
      border: 1px solid var(--line);
      background: white;
      padding: 9px 12px;
      font-size: .66rem;
      text-transform: uppercase;
      letter-spacing: .07em;
      font-weight: 700
    }

    .share-buttons button:hover {
      background: var(--navy);
      color: white
    }

    .sidebar {
      position: sticky;
      top: 112px;
      display: grid;
      gap: 20px
    }

    .side-card {
      background: white;
      border: 1px solid var(--line);
      padding: 23px
    }

    .side-card h3 {
      font-size: 1.65rem;
      margin-bottom: 14px
    }

    .toc {
      list-style: none;
      display: grid;
      gap: 5px
    }

    .toc a {
      display: block;
      padding: 9px 0;
      border-bottom: 1px solid var(--line);
      font-size: .78rem;
      color: var(--muted)
    }

    .toc a:hover,
    .toc a.active {
      color: #8b672e;
      padding-left: 5px
    }

    .author-card {
      text-align: center
    }

    .author-avatar {
      width: 76px;
      height: 76px;
      border-radius: 50%;
      margin: 0 auto 13px;
      display: grid;
      place-items: center;
      background: var(--gold);
      color: var(--navy);
      font-family: "Cormorant Garamond", serif;
      font-size: 1.7rem;
      font-weight: 700
    }

    .author-card p {
      color: var(--muted);
      font-size: .8rem;
      margin-top: 8px
    }

    .side-newsletter input {
      width: 100%;
      height: 46px;
      border: 1px solid var(--line);
      padding: 0 11px;
      margin-bottom: 9px
    }

    .side-newsletter button {
      width: 100%;
      height: 46px;
      border: 0;
      background: var(--navy);
      color: white;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-size: .66rem;
      font-weight: 700
    }

    .side-status {
      font-size: .7rem;
      color: #8b672e;
      margin-top: 8px;
      min-height: 17px
    }

    .related {
      padding: 90px 0;
      background: var(--cream)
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
      font-size: clamp(2.5rem, 4.5vw, 4.5rem);
      margin: 12px 0 35px
    }

    .related-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px
    }

    .related-card {
      background: white;
      border: 1px solid var(--line);
      overflow: hidden;
      transition: var(--transition)
    }

    .related-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow)
    }

    .related-card img {
      height: 230px;
      object-fit: cover
    }

    .related-body {
      padding: 20px
    }

    .related-body span {
      color: #9d7434;
      font-size: .65rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 700
    }

    .related-body h3 {
      font-size: 1.55rem;
      margin: 8px 0
    }

    .related-body p {
      color: var(--muted);
      font-size: .8rem
    }

    .related-body a {
      display: inline-flex;
      margin-top: 14px;
      font-size: .67rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 700
    }

    .cta {
      padding: 85px 0;
      background: var(--navy);
      color: white
    }

    .cta-inner {
      display: flex;
      justify-content: space-between;
      gap: 35px;
      align-items: center
    }

    .cta h2 {
      font-size: clamp(2.5rem, 4vw, 4.2rem)
    }

    .cta p {
      color: rgba(255, 255, 255, .67);
      max-width: 650px;
      margin-top: 12px
    }

    .cta-button {
      min-height: 50px;
      padding: 0 22px;
      display: inline-flex;
      align-items: center;
      background: var(--gold);
      color: var(--navy);
      text-transform: uppercase;
      letter-spacing: .09em;
      font-size: .68rem;
      font-weight: 700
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

      .article-layout {
        grid-template-columns: 1fr
      }

      .sidebar {
        position: static;
        grid-template-columns: 1fr 1fr
      }

      .related-grid {
        grid-template-columns: repeat(2, 1fr)
      }
    }

    @media(max-width:700px) {
      :root {
        --container: min(100% - 26px, 1240px)
      }

      .article-hero {
        min-height: 680px
      }

      .article-hero h1 {
        font-size: clamp(3rem, 14vw, 4.7rem)
      }

      .article-body {
        padding: 30px 22px
      }

      .article-image img {
        height: 280px
      }

      .checklist,
      .sidebar,
      .related-grid {
        grid-template-columns: 1fr
      }

      .share-row,
      .cta-inner {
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

    @media(max-width:500px) {
      .footer-grid {
        grid-template-columns: 1fr
      }
    }
  </style>
</head>

<body>
  <div class="reading-progress" id="readingProgress"></div>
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
    <section class="article-hero" style="background: linear-gradient(90deg, rgba(4, 16, 24, .96), rgba(4, 16, 24, .66) 58%, rgba(4, 16, 24, .24)), url('<?= h($heroImg) ?>') center/cover;">
      <div class="container hero-content">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="index">Home</a><span>›</span>
          <a href="blog">Blog</a><span>›</span>
          <span><?= h($post['category']) ?></span>
        </nav>
        <span class="eyebrow"><?= h($post['category']) ?></span>
        <h1><?= h($post['title']) ?></h1>
        <?php if (!empty($post['excerpt'])): ?>
          <p><?= h($post['excerpt']) ?></p>
        <?php endif; ?>
        <div class="hero-meta">
          <span>By <strong><?= h($post['author_name'] ?: 'CANDIV Editorial') ?></strong></span>
          <span><?= date('F j, Y', strtotime($post['created_at'])) ?></span>
          <span><?= h($post['read_time'] ?: '5 min read') ?></span>
          <?php if (!empty($post['views_count'])): ?>
            <span><?= number_format((int)$post['views_count']) ?> views</span>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section class="article-layout">
      <article class="article-body" id="articleBody">
        <?= format_blog_body($post['content']) ?>

        <div class="article-tags" style="margin-top: 40px;">
          <a href="blog"><?= h($post['category']) ?></a>
          <a href="blog">Property Guide</a>
          <a href="blog">Nigeria Real Estate</a>
          <a href="blog">CANDIV Journal</a>
        </div>

        <div class="share-row">
          <strong>Share this guide</strong>
          <div class="share-buttons">
            <button type="button" data-share="whatsapp">WhatsApp</button>
            <button type="button" data-share="facebook">Facebook</button>
            <button type="button" data-share="x">X</button>
            <button type="button" data-share="copy">Copy Link</button>
          </div>
        </div>
      </article>

      <aside class="sidebar">
        <div class="side-card author-card">
          <div class="author-avatar"><?= h($authorInitials) ?></div>
          <h3><?= h($post['author_name'] ?: 'CANDIV Editorial') ?></h3>
          <p>Professional property education, legal insights, and investment advisory prepared for discerning Nigerian real estate investors.</p>
        </div>

        <div class="side-card">
          <h3>Need Property Assistance?</h3>
          <p style="color:var(--muted);font-size:.85rem;margin-bottom:14px">Looking to purchase verified land, rent an executive apartment, or sell your property?</p>
          <a href="list-property" class="btn btn-primary" style="display:block;text-align:center;padding:12px;background:var(--gold);color:var(--navy);font-weight:700;border-radius:4px;margin-bottom:8px;">List Your Property</a>
          <a href="contact" style="display:block;text-align:center;padding:10px;border:1px solid var(--line);border-radius:4px;font-size:0.85rem;font-weight:600;">Speak with an Advisor</a>
        </div>

        <form class="side-card side-newsletter" id="articleSubscribe">
          <h3>Property Updates</h3>
          <p style="color:var(--muted);font-size:.8rem;margin-bottom:12px">Receive new property guides and selected listing updates directly to your inbox.</p>
          <input id="articleEmail" type="email" placeholder="Your email address" required>
          <button type="submit">Subscribe</button>
          <div class="side-status" id="articleStatus"></div>
        </form>
      </aside>
    </section>

    <?php if (!empty($relatedPosts)): ?>
    <section class="related">
      <div class="container">
        <span class="section-label">Continue Reading</span>
        <h2 class="section-title">Related property guides.</h2>
        <div class="related-grid">
          <?php foreach ($relatedPosts as $rel): 
            $relImg = !empty($rel['featured_image']) ? $rel['featured_image'] : 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=900&q=84';
            $relExc = !empty($rel['excerpt']) ? $rel['excerpt'] : substr(strip_tags($rel['content']), 0, 100) . '...';
          ?>
          <article class="related-card">
            <img src="<?= h($relImg) ?>" alt="<?= h($rel['title']) ?>">
            <div class="related-body">
              <span><?= h($rel['category']) ?></span>
              <h3><?= h($rel['title']) ?></h3>
              <p><?= h($relExc) ?></p>
              <a href="blog-details?id=<?= (int)$rel['id'] ?>">Read Article →</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <section class="cta">
      <div class="container cta-inner">
        <div>
          <h2>Need help finding or inspecting a property?</h2>
          <p>Speak with the CANDIV team about land, apartments, buildings, property inspections and real-estate
            advisory.</p>
        </div>
        <a class="cta-button" href="contact">Contact CANDIV</a>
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
    const progress = document.getElementById('readingProgress');
    const articleBody = document.getElementById('articleBody');

    window.addEventListener('scroll', () => {
      header.classList.toggle('scrolled', window.scrollY > 55);
      backTop.classList.toggle('visible', window.scrollY > 650);

      const articleTop = articleBody.offsetTop;
      const articleHeight = articleBody.offsetHeight - window.innerHeight;
      const read = Math.max(0, Math.min(1, (window.scrollY - articleTop + 100) / articleHeight));
      progress.style.width = `${read * 100}%`;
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

    const tocLinks = [...document.querySelectorAll('#articleToc a')];
    const articleSections = tocLinks.map(link => document.querySelector(link.getAttribute('href')));

    const sectionObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        tocLinks.forEach(link => link.classList.toggle('active', link.getAttribute('href') === `#${entry.target.id}`));
      });
    }, { rootMargin: '-25% 0px -65% 0px' });

    articleSections.forEach(section => section && sectionObserver.observe(section));

    document.querySelectorAll('[data-share]').forEach(button => {
      button.addEventListener('click', async () => {
        const pageUrl = window.location.href;
        const title = document.title;
        const type = button.dataset.share;

        if (type === 'copy') {
          try {
            await navigator.clipboard.writeText(pageUrl);
            button.textContent = 'Copied';
            setTimeout(() => button.textContent = 'Copy Link', 1500);
          } catch {
            alert('Copy the address from your browser bar.');
          }
          return;
        }

        const shareUrls = {
          whatsapp: `https://wa.me/?text=${encodeURIComponent(title + ' ' + pageUrl)}`,
          facebook: `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(pageUrl)}`,
          x: `https://twitter.com/intent/tweet?text=${encodeURIComponent(title)}&url=${encodeURIComponent(pageUrl)}`
        };

        window.open(shareUrls[type], '_blank', 'noopener,noreferrer,width=720,height=620');
      });
    });

    document.getElementById('articleSubscribe').addEventListener('submit', event => {
      event.preventDefault();
      const email = document.getElementById('articleEmail').value.trim();
      localStorage.setItem('candivArticleSubscriber', email);
      document.getElementById('articleStatus').textContent = 'Subscription recorded in this demonstration.';
      event.target.reset();
    });

    backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>

</html>