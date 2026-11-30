<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';

if (!function_exists('h')) {
    function h($v): string {
        return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$pdo = db();
$stmt = $pdo->prepare("SELECT * FROM properties WHERE status='active' ORDER BY featured DESC, created_at DESC LIMIT 6");
$stmt->execute();
$homepageProperties = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description"
    content="CANDIV Real Estate helps clients buy, sell, rent and invest in verified residential, commercial and land properties across Nigeria." />
  <meta name="keywords"
    content="CANDIV Real Estate, properties in Nigeria, houses for sale, land for sale, property investment, Owerri real estate" />
  <meta name="author" content="CANDIV Real Estate" />
  <meta name="theme-color" content="#071722" />
  <title>CANDIV Real Estate | Exceptional Properties. Extraordinary Living.</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&family=Cormorant+Garamond:wght@500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap"
    rel="stylesheet" />

  <style>
    :root {
      --primary: #071722;
      --primary-2: #0b2735;
      --primary-3: #123747;
      --accent: #d6b46a;
      --accent-2: #f1d69a;
      --gold: #c8a96b;
      --gold-dark: #9d7434;
      --cream: #f7f4ed;
      --paper: #fcfbf8;
      --white: #ffffff;
      --ink: #17242d;
      --muted: #6d7a82;
      --line: rgba(9, 35, 48, 0.13);
      --shadow: 0 24px 70px rgba(7, 23, 34, 0.14);
      --container: min(1240px, calc(100% - 40px));
      --radius: 22px;
      --transition: 260ms ease;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: "DM Sans", sans-serif;
      color: var(--ink);
      background: var(--paper);
      line-height: 1.65;
      overflow-x: hidden;
    }

    img {
      display: block;
      width: 100%;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    button,
    input,
    select,
    textarea {
      font: inherit;
    }

    button {
      cursor: pointer;
    }

    ul {
      list-style: none;
    }

    .container {
      width: var(--container);
      margin-inline: auto;
    }

    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      text-transform: uppercase;
      letter-spacing: .18em;
      font-size: .74rem;
      font-weight: 800;
      color: var(--accent);
    }

    .eyebrow::before {
      content: "";
      width: 32px;
      height: 1px;
      background: currentColor;
    }

    .section {
      padding: 100px 0;
    }

    .section-heading {
      max-width: 700px;
      margin-bottom: 42px;
    }

    .section-heading.center {
      text-align: center;
      margin-inline: auto;
    }

    .section-heading h2 {
      font-family: "Playfair Display", serif;
      font-size: clamp(2.25rem, 4vw, 4rem);
      line-height: 1.08;
      margin: 14px 0 18px;
      color: var(--primary);
    }

    .section-heading p {
      color: var(--muted);
      font-size: 1.02rem;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      min-height: 52px;
      padding: 0 24px;
      border-radius: 999px;
      border: 1px solid transparent;
      font-weight: 700;
      transition: var(--transition);
      white-space: nowrap;
    }

    .btn-primary {
      color: var(--primary);
      background: linear-gradient(135deg, var(--accent), var(--accent-2));
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 15px 35px rgba(24, 200, 223, .27);
    }

    .btn-outline {
      color: var(--white);
      border-color: rgba(255, 255, 255, .46);
      background: rgba(255, 255, 255, .06);
    }

    .btn-outline:hover {
      background: var(--white);
      color: var(--primary);
    }

    .btn-dark {
      background: var(--primary);
      color: var(--white);
    }

    .btn-dark:hover {
      background: var(--primary-3);
      transform: translateY(-2px);
    }

    .topbar {
      background: #031019;
      color: rgba(255, 255, 255, .72);
      font-size: .82rem;
      border-bottom: 1px solid rgba(255, 255, 255, .08);
    }

    .topbar-inner {
      min-height: 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }

    .topbar-group {
      display: flex;
      gap: 22px;
      flex-wrap: wrap;
    }

    .topbar a:hover {
      color: var(--accent);
    }

    .header {
      position: fixed;
      top: 40px;
      left: 0;
      width: 100%;
      z-index: 1000;
      transition: var(--transition);
    }

    .header.scrolled {
      top: 0;
      background: rgba(5, 20, 30, .94);
      backdrop-filter: blur(18px);
      box-shadow: 0 15px 45px rgba(0, 0, 0, .18);
    }

    .nav {
      min-height: 88px;
      display: grid;
      grid-template-columns: 230px 1fr auto;
      align-items: center;
      gap: 26px;
    }

    .brand {
      display: inline-flex;
      align-items: center;
      gap: 13px;
      color: var(--white);
      min-width: 235px;
    }

    .brand-mark-wrap {
      width: 66px;
      height: 66px;
      display: grid;
      place-items: center;
      border: 1px solid rgba(214, 180, 106, .34);
      background: linear-gradient(145deg, rgba(255, 255, 255, .06), rgba(214, 180, 106, .04));
      box-shadow: inset 0 0 28px rgba(214, 180, 106, .07), 0 10px 35px rgba(0, 0, 0, .22);
      overflow: hidden;
      position: relative;
    }

    .brand-mark-wrap::after {
      content: "";
      position: absolute;
      inset: 6px;
      border: 1px solid rgba(214, 180, 106, .16);
      pointer-events: none;
    }

    .brand-logo {
      width: 58px;
      height: 58px;
      object-fit: cover;
      object-position: center;
      filter: saturate(1.08) contrast(1.03);
      transform: scale(1.12);
    }

    .brand-wordmark {
      line-height: 1;
    }

    .brand-name {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 2rem;
      font-weight: 600;
      letter-spacing: .16em;
      color: #efd592;
      text-shadow: 0 2px 18px rgba(214, 180, 106, .15);
    }

    .brand-subtitle {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-top: 7px;
      font-family: "Manrope", sans-serif;
      font-size: .56rem;
      font-weight: 700;
      letter-spacing: .32em;
      color: rgba(255, 255, 255, .74);
    }

    .brand-subtitle::before,
    .brand-subtitle::after {
      content: "";
      height: 1px;
      width: 18px;
      background: linear-gradient(90deg, transparent, var(--gold));
    }

    .brand-subtitle::after {
      background: linear-gradient(90deg, var(--gold), transparent);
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
      justify-content: center;
      gap: 28px;
    }

    .nav-links a {
      color: rgba(255, 255, 255, .88);
      font-size: .9rem;
      font-weight: 600;
      position: relative;
      padding: 31px 0;
    }

    .nav-links a::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: 24px;
      width: 0;
      height: 2px;
      background: var(--accent);
      transition: var(--transition);
    }

    .nav-links a:hover::after,
    .nav-links a.active::after {
      width: 100%;
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 12px;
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

    .menu-toggle {
      display: none;
    }

    .hero {
      min-height: 100vh;
      position: relative;
      overflow: hidden;
      color: var(--white);
      background: #031019;
    }

    .hero-slides {
      position: absolute;
      inset: 0;
    }

    .hero-slide {
      position: absolute;
      inset: 0;
      display: flex;
      align-items: center;
      opacity: 0;
      visibility: hidden;
      transform: scale(1.025);
      transition: opacity 1s ease, visibility 1s ease, transform 7s ease;
      background-position: center;
      background-size: cover;
      background-repeat: no-repeat;
    }

    .hero-slide::before {
      content: "";
      position: absolute;
      inset: 0;
      background:
        linear-gradient(90deg, rgba(2, 14, 22, .91) 0%, rgba(5, 21, 31, .67) 47%, rgba(5, 21, 31, .22) 100%),
        linear-gradient(0deg, rgba(3, 16, 25, .70) 0%, transparent 42%);
    }

    .hero-slide.active {
      opacity: 1;
      visibility: visible;
      transform: scale(1.08);
      z-index: 1;
    }

    .hero-slide:nth-child(1) {
      background-image: url("https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=2200&q=90");
    }

    .hero-slide:nth-child(2) {
      background-image: url("https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=2200&q=90");
    }

    .hero-slide:nth-child(3) {
      background-image: url("https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=2200&q=90");
    }

    .hero-slide:nth-child(4) {
      background-image: url("https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=2200&q=90");
    }

    .hero::after {
      content: "";
      position: absolute;
      z-index: 2;
      inset: auto 0 0;
      height: 150px;
      background: linear-gradient(transparent, rgba(4, 16, 24, .58));
      pointer-events: none;
    }

    .hero-content {
      position: relative;
      z-index: 3;
      padding-top: 120px;
      max-width: 790px;
    }

    .hero-slide .eyebrow,
    .hero-slide h1,
    .hero-slide .hero-copy,
    .hero-slide .hero-actions,
    .hero-slide .hero-meta {
      opacity: 0;
      transform: translateY(30px);
      transition: opacity .75s ease, transform .75s ease;
    }

    .hero-slide.active .eyebrow {
      transition-delay: .18s;
    }

    .hero-slide.active h1 {
      transition-delay: .30s;
    }

    .hero-slide.active .hero-copy {
      transition-delay: .42s;
    }

    .hero-slide.active .hero-actions {
      transition-delay: .54s;
    }

    .hero-slide.active .hero-meta {
      transition-delay: .66s;
    }

    .hero-slide.active .eyebrow,
    .hero-slide.active h1,
    .hero-slide.active .hero-copy,
    .hero-slide.active .hero-actions,
    .hero-slide.active .hero-meta {
      opacity: 1;
      transform: translateY(0);
    }

    .hero h1 {
      font-family: "Playfair Display", serif;
      font-size: clamp(3.6rem, 7vw, 7.3rem);
      line-height: .96;
      letter-spacing: -.04em;
      margin: 18px 0 24px;
    }

    .hero h1 span {
      color: var(--accent);
      font-style: italic;
    }

    .hero-copy {
      max-width: 650px;
      color: rgba(255, 255, 255, .80);
      font-size: 1.08rem;
    }

    .hero-actions {
      display: flex;
      gap: 14px;
      flex-wrap: wrap;
      margin-top: 34px;
    }

    .hero-meta {
      margin-top: 62px;
      display: flex;
      gap: 44px;
      flex-wrap: wrap;
    }

    .hero-meta strong {
      font-size: 1.7rem;
      display: block;
      color: var(--white);
    }

    .hero-meta span {
      color: rgba(255, 255, 255, .62);
      font-size: .84rem;
    }

    .hero-controls {
      position: absolute;
      z-index: 6;
      right: max(24px, calc((100vw - 1240px) / 2));
      bottom: 95px;
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .hero-arrow {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      border: 1px solid rgba(255, 255, 255, .34);
      color: var(--white);
      background: rgba(3, 16, 25, .36);
      backdrop-filter: blur(10px);
      transition: var(--transition);
    }

    .hero-arrow:hover {
      color: var(--primary);
      background: var(--accent);
      border-color: var(--accent);
      transform: translateY(-2px);
    }

    .hero-dots {
      display: flex;
      gap: 9px;
    }

    .hero-dot {
      position: relative;
      width: 34px;
      height: 3px;
      border: 0;
      background: rgba(255, 255, 255, .34);
      overflow: hidden;
    }

    .hero-dot::after {
      content: "";
      position: absolute;
      inset: 0;
      background: var(--accent);
      transform: scaleX(0);
      transform-origin: left;
    }

    .hero-dot.active::after {
      animation: heroProgress 6s linear forwards;
    }

    @keyframes heroProgress {
      to {
        transform: scaleX(1);
      }
    }

    .search-panel-wrap {
      position: relative;
      z-index: 20;
      margin-top: -58px;
    }

    .search-panel {
      background: var(--white);
      border-radius: 20px;
      box-shadow: var(--shadow);
      padding: 18px;
      display: grid;
      grid-template-columns: 1.15fr 1fr .9fr 1fr 1fr auto;
      gap: 10px;
    }

    .field {
      padding: 10px 16px;
      border-right: 1px solid var(--line);
    }

    .field:last-of-type {
      border-right: 0;
    }

    .field label {
      display: block;
      text-transform: uppercase;
      letter-spacing: .12em;
      font-size: .65rem;
      color: var(--muted);
      font-weight: 800;
      margin-bottom: 5px;
    }

    .field select,
    .field input {
      width: 100%;
      border: 0;
      outline: 0;
      background: transparent;
      color: var(--primary);
      font-weight: 700;
    }

    .search-btn {
      border: 0;
      border-radius: 14px;
      padding: 0 28px;
      background: var(--primary);
      color: var(--white);
      font-weight: 800;
    }

    .search-btn:hover {
      background: var(--primary-3);
    }

    .trust-strip {
      padding: 48px 0 20px;
    }

    .trust-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
    }

    .trust-item {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 18px;
    }

    .trust-icon {
      width: 48px;
      height: 48px;
      border-radius: 15px;
      display: grid;
      place-items: center;
      background: #e9fbfd;
      color: #0799ad;
      font-weight: 900;
    }

    .trust-item strong {
      display: block;
      color: var(--primary);
    }

    .trust-item span {
      color: var(--muted);
      font-size: .86rem;
    }

    .properties-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 26px;
    }

    .property-card {
      background: var(--white);
      border-radius: var(--radius);
      overflow: hidden;
      border: 1px solid var(--line);
      transition: var(--transition);
    }

    .property-card:hover {
      transform: translateY(-8px);
      box-shadow: var(--shadow);
    }

    .property-media {
      height: 280px;
      position: relative;
      overflow: hidden;
    }

    .property-media img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: 700ms ease;
    }

    .property-card:hover .property-media img {
      transform: scale(1.07);
    }

    .badge {
      position: absolute;
      top: 18px;
      left: 18px;
      padding: 7px 12px;
      border-radius: 999px;
      background: rgba(5, 23, 34, .88);
      color: var(--white);
      font-size: .72rem;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .08em;
    }

    .save-btn {
      position: absolute;
      top: 16px;
      right: 16px;
      width: 42px;
      height: 42px;
      border-radius: 50%;
      border: 0;
      background: rgba(255, 255, 255, .92);
      color: var(--primary);
      font-size: 1.15rem;
    }

    .save-btn.saved {
      background: var(--accent);
      color: var(--primary);
    }

    .property-body {
      padding: 24px;
    }

    .property-price {
      color: #069eb4;
      font-size: 1.32rem;
      font-weight: 800;
    }

    .property-card h3 {
      font-family: "Manrope", sans-serif;
      font-size: 1.2rem;
      margin: 8px 0 5px;
      color: var(--primary);
    }

    .property-location {
      color: var(--muted);
      font-size: .9rem;
    }

    .property-features {
      display: flex;
      gap: 18px;
      margin: 18px 0;
      padding: 16px 0;
      border-block: 1px solid var(--line);
      color: #4c5b64;
      font-size: .85rem;
    }

    .property-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
    }

    .property-footer a {
      font-weight: 800;
      color: var(--primary);
    }

    .property-footer a:hover {
      color: #0799ad;
    }

    .categories {
      background: var(--cream);
    }

    .category-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      grid-auto-rows: 250px;
      gap: 20px;
    }

    .category-card {
      position: relative;
      overflow: hidden;
      border-radius: 24px;
      color: var(--white);
    }

    .category-card.large {
      grid-column: span 2;
      grid-row: span 2;
    }

    .category-card img {
      height: 100%;
      object-fit: cover;
      transition: 700ms ease;
    }

    .category-card::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(transparent 35%, rgba(3, 17, 25, .88));
    }

    .category-card:hover img {
      transform: scale(1.07);
    }

    .category-content {
      position: absolute;
      left: 24px;
      right: 24px;
      bottom: 22px;
      z-index: 2;
    }

    .category-content h3 {
      font-size: 1.3rem;
    }

    .category-content span {
      color: rgba(255, 255, 255, .7);
      font-size: .85rem;
    }

    .about-grid {
      display: grid;
      grid-template-columns: 1.05fr .95fr;
      gap: 80px;
      align-items: center;
    }

    .about-media {
      position: relative;
    }

    .about-media .main-image {
      height: 610px;
      object-fit: cover;
      border-radius: 28px;
    }

    .about-badge {
      position: absolute;
      right: -24px;
      bottom: 44px;
      width: 190px;
      height: 190px;
      border-radius: 50%;
      background: var(--primary);
      color: var(--white);
      display: grid;
      place-items: center;
      text-align: center;
      border: 10px solid var(--paper);
    }

    .about-badge strong {
      display: block;
      font-size: 2.5rem;
      color: var(--accent);
    }

    .about-content h2 {
      font-family: "Playfair Display", serif;
      font-size: clamp(2.4rem, 4vw, 4.2rem);
      line-height: 1.08;
      margin: 14px 0 22px;
      color: var(--primary);
    }

    .about-content p {
      color: var(--muted);
      margin-bottom: 18px;
    }

    .check-list {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin: 28px 0 34px;
    }

    .check-list li {
      display: flex;
      gap: 10px;
      font-weight: 700;
      color: var(--primary);
    }

    .check-list li::before {
      content: "✓";
      color: #0799ad;
    }

    .showcase {
      background:
        linear-gradient(90deg, rgba(3, 15, 23, .91), rgba(3, 15, 23, .35)),
        url("https://images.unsplash.com/photo-1600607688969-a5bfcd646154?auto=format&fit=crop&w=2200&q=88") center/cover fixed;
      color: var(--white);
      min-height: 650px;
      display: flex;
      align-items: center;
    }

    .showcase-content {
      max-width: 650px;
    }

    .showcase h2 {
      font-family: "Playfair Display", serif;
      font-size: clamp(2.8rem, 5vw, 5.3rem);
      line-height: 1.02;
      margin: 16px 0 22px;
    }

    .showcase p {
      color: rgba(255, 255, 255, .74);
      max-width: 570px;
    }

    .showcase-price {
      margin: 30px 0;
      font-size: 2rem;
      font-weight: 800;
      color: var(--accent);
    }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
    }

    .service-card {
      padding: 34px;
      border-radius: 22px;
      background: var(--white);
      border: 1px solid var(--line);
      transition: var(--transition);
    }

    .service-card:hover {
      background: var(--primary);
      color: var(--white);
      transform: translateY(-6px);
    }

    .service-icon {
      width: 58px;
      height: 58px;
      border-radius: 17px;
      background: #e9fbfd;
      color: #0799ad;
      display: grid;
      place-items: center;
      font-size: 1.35rem;
      margin-bottom: 22px;
    }

    .service-card h3 {
      font-family: "Manrope", sans-serif;
      margin-bottom: 10px;
      font-size: 1.18rem;
    }

    .service-card p {
      color: var(--muted);
      font-size: .94rem;
    }

    .service-card:hover p {
      color: rgba(255, 255, 255, .68);
    }

    .stats {
      background: var(--primary);
      color: var(--white);
      padding: 70px 0;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }

    .stat {
      text-align: center;
      padding: 10px;
    }

    .stat strong {
      display: block;
      font-family: "Playfair Display", serif;
      font-size: 3.7rem;
      line-height: 1;
      color: var(--accent);
    }

    .stat span {
      color: rgba(255, 255, 255, .62);
    }

    .locations-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
    }

    .location-card {
      position: relative;
      height: 340px;
      border-radius: 24px;
      overflow: hidden;
      color: var(--white);
    }

    .location-card img {
      height: 100%;
      object-fit: cover;
      transition: 650ms ease;
    }

    .location-card:hover img {
      transform: scale(1.06);
    }

    .location-card::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(transparent, rgba(3, 16, 24, .9));
    }

    .location-info {
      position: absolute;
      z-index: 2;
      left: 24px;
      right: 24px;
      bottom: 22px;
      display: flex;
      justify-content: space-between;
      align-items: end;
    }

    .location-info h3 {
      font-size: 1.45rem;
    }

    .location-info span {
      color: rgba(255, 255, 255, .68);
    }

    .testimonial-wrap {
      display: grid;
      grid-template-columns: .9fr 1.1fr;
      gap: 70px;
      align-items: center;
    }

    .testimonial-image {
      height: 560px;
      border-radius: 28px;
      object-fit: cover;
    }

    .quote-card {
      background: var(--white);
      padding: 42px;
      border-radius: 24px;
      box-shadow: var(--shadow);
    }

    .quote-mark {
      font-family: "Playfair Display", serif;
      font-size: 5rem;
      color: var(--accent);
      line-height: .6;
    }

    .quote-text {
      font-family: "Playfair Display", serif;
      font-size: 1.55rem;
      line-height: 1.45;
      margin: 20px 0 28px;
      color: var(--primary);
    }

    .quote-author strong {
      display: block;
    }

    .quote-author span {
      color: var(--muted);
      font-size: .9rem;
    }

    .slider-controls {
      display: flex;
      gap: 10px;
      margin-top: 26px;
    }

    .slider-controls button {
      width: 46px;
      height: 46px;
      border-radius: 50%;
      border: 1px solid var(--line);
      background: var(--white);
    }

    .cta {
      padding: 0 0 100px;
    }

    .cta-box {
      background:
        linear-gradient(90deg, rgba(5, 21, 31, .92), rgba(5, 21, 31, .58)),
        url("https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1800&q=88") center/cover;
      border-radius: 32px;
      padding: 72px;
      color: var(--white);
      display: flex;
      justify-content: space-between;
      gap: 40px;
      align-items: center;
    }

    .cta-box h2 {
      font-family: "Playfair Display", serif;
      font-size: clamp(2.3rem, 4vw, 4rem);
      line-height: 1.08;
      max-width: 690px;
    }

    .footer {
      background: #031019;
      color: rgba(255, 255, 255, .65);
      padding: 78px 0 24px;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.3fr repeat(3, 1fr);
      gap: 50px;
    }

    .footer-logo {
      width: min(280px, 100%);
      height: auto;
      object-fit: contain;
      margin-bottom: 24px;
      border: 1px solid rgba(214, 180, 106, .2);
      box-shadow: 0 18px 45px rgba(0, 0, 0, .22);
    }

    .footer h4 {
      color: var(--white);
      margin-bottom: 18px;
      font-family: "Manrope", sans-serif;
    }

    .footer li {
      margin-bottom: 10px;
    }

    .footer a:hover {
      color: var(--accent);
    }

    .newsletter {
      display: flex;
      margin-top: 16px;
    }

    .newsletter input {
      flex: 1;
      min-width: 0;
      border: 1px solid rgba(255, 255, 255, .15);
      border-right: 0;
      background: rgba(255, 255, 255, .06);
      color: var(--white);
      padding: 13px 14px;
      border-radius: 10px 0 0 10px;
      outline: 0;
    }

    .newsletter button {
      width: 52px;
      border: 0;
      background: var(--accent);
      color: var(--primary);
      border-radius: 0 10px 10px 0;
      font-weight: 900;
    }

    .footer-bottom {
      margin-top: 56px;
      padding-top: 22px;
      border-top: 1px solid rgba(255, 255, 255, .09);
      display: flex;
      justify-content: space-between;
      gap: 20px;
      font-size: .84rem;
    }

    .whatsapp {
      position: fixed;
      right: 22px;
      bottom: 22px;
      z-index: 800;
      width: 56px;
      height: 56px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      background: #25D366;
      color: var(--white);
      box-shadow: 0 12px 30px rgba(0, 0, 0, .25);
      font-weight: 900;
    }

    .back-top {
      position: fixed;
      right: 24px;
      bottom: 90px;
      z-index: 800;
      width: 44px;
      height: 44px;
      border: 0;
      border-radius: 50%;
      background: var(--primary);
      color: var(--white);
      opacity: 0;
      visibility: hidden;
      transition: var(--transition);
    }

    .back-top.visible {
      opacity: 1;
      visibility: visible;
    }

    .reveal {
      opacity: 0;
      transform: translateY(24px);
      transition: 700ms ease;
    }

    .reveal.visible {
      opacity: 1;
      transform: none;
    }

    @media (max-width: 1060px) {
      .nav {
        grid-template-columns: 190px 1fr auto;
      }

      .nav-links {
        gap: 17px;
      }

      .nav-actions .btn {
        display: none;
      }

      .search-panel {
        grid-template-columns: repeat(2, 1fr);
      }

      .search-btn {
        min-height: 58px;
      }

      .properties-grid,
      .services-grid,
      .locations-grid,
      .blog-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .auth-shell {
        grid-template-columns: 1fr;
      }

      .about-grid,
      .testimonial-wrap {
        grid-template-columns: 1fr;
      }

      .about-media {
        max-width: 700px;
      }

      .footer-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 820px) {
      .topbar {
        display: none;
      }

      .header {
        top: 0;
      }

      .nav {
        min-height: 76px;
        grid-template-columns: 1fr auto;
      }

      .brand-logo {
        width: 150px;
        height: 60px;
      }

      .nav-links {
        position: fixed;
        inset: 76px 0 auto;
        background: rgba(3, 16, 25, .98);
        padding: 28px 24px 38px;
        flex-direction: column;
        align-items: flex-start;
        transform: translateY(-140%);
        transition: 320ms ease;
      }

      .nav-links.open {
        transform: none;
      }

      .nav-links a {
        padding: 8px 0;
        width: 100%;
      }

      .nav-links a::after {
        bottom: 0;
      }

      .menu-toggle {
        display: grid;
      }

      .nav-actions .icon-btn:not(.menu-toggle) {
        display: none;
      }

      .hero {
        min-height: 920px;
      }

      .hero-content {
        padding-top: 90px;
      }

      .search-panel-wrap {
        margin-top: -95px;
      }

      .trust-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .category-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .category-card.large {
        grid-column: span 2;
        grid-row: span 1;
      }

      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .cta-box {
        padding: 52px 34px;
        flex-direction: column;
        align-items: flex-start;
      }
    }

    @media (max-width: 620px) {
      :root {
        --container: min(100% - 28px, 1240px);
      }

      .section {
        padding: 76px 0;
      }

      .hero h1 {
        font-size: 3.35rem;
      }

      .hero-meta {
        gap: 22px;
      }

      .search-panel {
        grid-template-columns: 1fr;
        border-radius: 16px;
      }

      .field {
        border-right: 0;
        border-bottom: 1px solid var(--line);
      }

      .trust-grid,
      .properties-grid,
      .services-grid,
      .locations-grid,
      .blog-grid,
      .footer-grid {
        grid-template-columns: 1fr;
      }

      .auth-cards {
        grid-template-columns: 1fr;
      }

      .category-grid {
        grid-template-columns: 1fr;
        grid-auto-rows: 270px;
      }

      .category-card.large {
        grid-column: auto;
      }

      .check-list {
        grid-template-columns: 1fr;
      }

      .about-media .main-image,
      .testimonial-image {
        height: 450px;
      }

      .about-badge {
        width: 145px;
        height: 145px;
        right: -4px;
      }

      .about-badge strong {
        font-size: 2rem;
      }

      .cta-box {
        padding: 44px 24px;
      }

      .footer-bottom {
        flex-direction: column;
      }

      .property-media {
        height: 240px;
      }
    }

    @media (max-width: 760px) {
      .hero-controls {
        right: 20px;
        bottom: 82px;
        gap: 10px;
      }

      .hero-arrow {
        width: 42px;
        height: 42px;
      }

      .hero-dot {
        width: 22px;
      }

      .hero-slide::before {
        background: linear-gradient(90deg, rgba(2, 14, 22, .91), rgba(5, 21, 31, .69)), linear-gradient(0deg, rgba(3, 16, 25, .72), transparent 48%);
      }

      .hero-meta {
        margin-top: 38px;
        gap: 20px;
      }
    }
  </style>
</head>

<body>
  <div class="topbar">
    <div class="container topbar-inner">
      <div class="topbar-group">
        <a href="tel:+2347071460320">Call: +234 707 146 0320</a>
        <a href="mailto:candivgroup@gmail.com">candivgroup@gmail.com</a>
      </div>
      <div class="topbar-group">
        <span>Owerri, Imo State, Nigeria</span>
        <span>Mon–Sat: 8:00 AM–6:00 PM</span>
      </div>
    </div>
  </div>

  <header class="header" id="header">
    <div class="container nav">
      <a href="index" class="brand" aria-label="CANDIV Real Estate homepage">
        <span class="brand-wordmark">
          <span class="brand-name">CANDIV</span>
          <span class="brand-subtitle">REAL ESTATE</span>
        </span>
      </a>

      <nav class="nav-links" id="navLinks" aria-label="Main navigation">
        <a href="index" class="active">Home</a>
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
    <section class="hero" id="home" aria-label="CANDIV featured property highlights">
      <div class="hero-slides" id="heroSlides">
        <article class="hero-slide active" aria-hidden="false">
          <div class="container hero-content">
            <h1>Exceptional properties. <span>Extraordinary living.</span></h1>
            <p class="hero-copy">Discover verified homes, premium lands and profitable real-estate opportunities
              selected to protect your investment and elevate your lifestyle.</p>
            <div class="hero-actions"><a href="properties" class="btn btn-primary">Explore Properties
                <span>→</span></a><a href="contact" class="btn btn-outline">Book an Inspection</a></div>
            <div class="hero-meta">
              <div><strong>250+</strong><span>Verified listings</span></div>
              <div><strong>180+</strong><span>Closed transactions</span></div>
              <div><strong>98%</strong><span>Client satisfaction</span></div>
            </div>
          </div>
        </article>
        <article class="hero-slide" aria-hidden="true">
          <div class="container hero-content">
            <span class="eyebrow">High-value investment opportunities</span>
            <h1>Invest in premium <span>real estate.</span></h1>
            <p class="hero-copy">Build lasting wealth through carefully selected residential, commercial and mixed-use
              properties in Nigeria's strongest growth markets.</p>
            <div class="hero-actions"><a href="properties" class="btn btn-primary">Browse Investments
                <span>→</span></a><a href="contact" class="btn btn-outline">Talk to an Expert</a></div>
            <div class="hero-meta">
              <div><strong>₦8B+</strong><span>Property value advised</span></div>
              <div><strong>18+</strong><span>Strategic locations</span></div>
              <div><strong>10+</strong><span>Years of expertise</span></div>
            </div>
          </div>
        </article>
        <article class="hero-slide" aria-hidden="true">
          <div class="container hero-content">
            <span class="eyebrow">Refined homes for modern living</span>
            <h1>Own the home <span>you imagined.</span></h1>
            <p class="hero-copy">Explore elegant duplexes, contemporary apartments and private residences in Owerri,
              Lagos, Abuja and Port Harcourt.</p>
            <div class="hero-actions"><a href="properties" class="btn btn-primary">Find Your Home
                <span>→</span></a><a href="contact" class="btn btn-outline">Schedule a Viewing</a></div>
            <div class="hero-meta">
              <div><strong>75+</strong><span>Luxury residences</span></div>
              <div><strong>24/7</strong><span>Client assistance</span></div>
              <div><strong>100%</strong><span>Verified documentation</span></div>
            </div>
          </div>
        </article>
        <article class="hero-slide" aria-hidden="true">
          <div class="container hero-content">
            <span class="eyebrow">Commercial property excellence</span>
            <h1>Spaces created for <span>business growth.</span></h1>
            <p class="hero-copy">Secure premium offices, retail spaces and commercial developments positioned for
              visibility, accessibility and long-term value.</p>
            <div class="hero-actions"><a href="properties" class="btn btn-primary">View Commercial
                <span>→</span></a><a href="contact" class="btn btn-outline">Request Consultation</a></div>
            <div class="hero-meta">
              <div><strong>40+</strong><span>Commercial listings</span></div>
              <div><strong>12</strong><span>Business districts</span></div>
              <div><strong>360°</strong><span>Transaction support</span></div>
            </div>
          </div>
        </article>
      </div>
      <div class="hero-controls" aria-label="Hero carousel controls">
        <button class="hero-arrow" id="heroPrev" type="button" aria-label="Previous slide">←</button>
        <div class="hero-dots" id="heroDots">
          <button class="hero-dot active" type="button" aria-label="Show slide 1"></button>
          <button class="hero-dot" type="button" aria-label="Show slide 2"></button>
          <button class="hero-dot" type="button" aria-label="Show slide 3"></button>
          <button class="hero-dot" type="button" aria-label="Show slide 4"></button>
        </div>
        <button class="hero-arrow" id="heroNext" type="button" aria-label="Next slide">→</button>
      </div>
    </section>

    <div class="search-panel-wrap">
      <form class="container search-panel" id="propertySearch">
        <div class="field"><label for="location">Location</label><select id="location">
            <option value="all">All locations</option>
            <option>Owerri</option>
            <option>Abuja</option>
            <option>Lagos</option>
            <option>Port Harcourt</option>
          </select></div>
        <div class="field"><label for="propertyType">Property type</label><select id="propertyType">
            <option value="all">All types</option>
            <option>Duplex</option>
            <option>Apartment</option>
            <option>Land</option>
            <option>Commercial</option>
          </select></div>
        <div class="field"><label for="bedrooms">Bedrooms</label><select id="bedrooms">
            <option value="all">Any bedrooms</option>
            <option value="selfcon">Self-Con</option>
            <option value="1">1 Bedroom</option>
            <option value="2">2+ Bedrooms</option>
            <option value="3">3+ Bedrooms</option>
            <option value="4">4+ Bedrooms</option>
            <option value="5">5+ Bedrooms</option>
          </select></div>
        <div class="field"><label for="status">Purpose</label><select id="status">
            <option value="all">Buy or rent</option>
            <option>For Sale</option>
            <option>For Rent</option>
          </select></div>
        <div class="field"><label for="budget">Maximum budget</label><select id="budget">
            <option value="all">Any budget</option>
            <option value="50000000">₦50 million</option>
            <option value="100000000">₦100 million</option>
            <option value="250000000">₦250 million</option>
          </select></div>
        <button type="submit" class="search-btn">Search Properties</button>
      </form>
    </div>

    <section class="trust-strip">
      <div class="container trust-grid">
        <div class="trust-item">
          <div class="trust-icon">✓</div>
          <div><strong>Verified Listings</strong><span>Carefully checked properties</span></div>
        </div>
        <div class="trust-item">
          <div class="trust-icon">⌂</div>
          <div><strong>Prime Locations</strong><span>High-value communities</span></div>
        </div>
        <div class="trust-item">
          <div class="trust-icon">◇</div>
          <div><strong>Secure Transactions</strong><span>Professional guidance</span></div>
        </div>
        <div class="trust-item">
          <div class="trust-icon">24</div>
          <div><strong>Dedicated Support</strong><span>Before and after purchase</span></div>
        </div>
      </div>
    </section>

    <section class="section" id="properties">
      <div class="container">
        <div class="section-heading reveal">
          <span class="eyebrow">Handpicked opportunities</span>
          <h2>Featured properties selected for value and distinction.</h2>
          <p>Explore a premium collection of residential, commercial and land opportunities in strategic Nigerian
            locations.</p>
        </div>

        <div class="properties-grid" id="propertiesGrid">
          <?php if (!empty($homepageProperties)): ?>
            <?php foreach ($homepageProperties as $p): ?>
              <?php
                $locTag = !empty($p['state']) ? $p['state'] : $p['location'];
                if (stripos($p['location'] . ' ' . $p['state'], 'owerri') !== false) $locTag = 'Owerri';
                elseif (stripos($p['location'] . ' ' . $p['state'], 'abuja') !== false) $locTag = 'Abuja';
                elseif (stripos($p['location'] . ' ' . $p['state'], 'lagos') !== false) $locTag = 'Lagos';
                elseif (stripos($p['location'] . ' ' . $p['state'], 'port harcourt') !== false || stripos($p['location'] . ' ' . $p['state'], 'rivers') !== false) $locTag = 'Port Harcourt';

                $typeTag = ucfirst($p['property_type']);
                if ($p['property_type'] === 'building') $typeTag = 'Duplex';

                $bedsVal = strtolower((string)($p['bedrooms'] ?? '0'));
                $bedsData = ($bedsVal === 'self-con' || $bedsVal === 'selfcon') ? 'selfcon' : (int)$bedsVal;

                $features = [];
                if (!empty($p['bedrooms'])) $features[] = h($p['bedrooms']) . ' Beds';
                if (!empty($p['bathrooms'])) $features[] = (int)$p['bathrooms'] . ' Baths';
                if (!empty($p['plots'])) $features[] = (float)$p['plots'] . ' Plots';
                if (!empty($p['title_document'])) $features[] = h($p['title_document']);
                if (empty($features)) $features[] = 'Verified Property';
              ?>
              <article class="property-card reveal visible"
                data-location="<?= h($locTag) ?>"
                data-type="<?= h($typeTag) ?>"
                data-status="<?= $p['listing_type'] === 'rent' ? 'For Rent' : 'For Sale' ?>"
                data-price="<?= (float)$p['price'] ?>"
                data-beds="<?= h($bedsData) ?>">
                <div class="property-media">
                  <img src="<?= h($p['cover_image'] ?: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=86') ?>"
                       alt="<?= h($p['title']) ?>"
                       loading="lazy"
                       onerror="this.src='https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=86'" />
                  <span class="badge"><?= $p['listing_type'] === 'rent' ? 'For Rent' : ($p['property_type'] === 'land' ? 'Land' : 'For Sale') ?></span>
                  <?php if (!empty($p['featured'])): ?>
                    <span class="badge" style="left:auto;right:14px;background:var(--accent);color:var(--primary);font-weight:700;">★ Featured</span>
                  <?php endif; ?>
                  <button class="save-btn" aria-label="Save property" data-ref="<?= h($p['reference_no']) ?>" data-id="<?= (int)$p['id'] ?>">♡</button>
                </div>
                <div class="property-body">
                  <div class="property-price">₦<?= number_format((float)$p['price']) ?><?= $p['listing_type'] === 'rent' ? ' / yr' : '' ?></div>
                  <h3><?= h($p['title']) ?></h3>
                  <div class="property-location"><i class="bi bi-geo-alt"></i> <?= h($p['location']) ?><?= !empty($p['state']) ? ', ' . h($p['state']) : '' ?></div>
                  <div class="property-features">
                    <?php foreach ($features as $feat): ?>
                      <span><?= $feat ?></span>
                    <?php endforeach; ?>
                  </div>
                  <div class="property-footer">
                    <a href="property-details?id=<?= (int)$p['id'] ?>">View Details &rarr;</a>
                    <span>Ref: <?= h($p['reference_no']) ?></span>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="text-center py-5 w-100" style="grid-column: 1 / -1; padding: 50px 20px; background:var(--paper); border: 1px dashed var(--line); border-radius:12px; text-align:center;">
              <h3 style="font-family:'Cormorant Garamond',serif; font-size:1.6rem; color:var(--primary); margin-bottom:8px;">No Properties Currently Listed</h3>
              <p style="color:var(--muted); font-size:14px;">Our portfolio is actively updating. Browse full inventory or check back shortly.</p>
              <a href="properties" class="btn btn-primary" style="display:inline-block; margin-top:14px;">Browse Catalog</a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section class="section categories" id="categories">
      <div class="container">
        <div class="section-heading center reveal"><span class="eyebrow">Find your ideal property</span>
          <h2>Explore property categories.</h2>
          <p>From modern family homes to strategic commercial investments, find the right property for your next
            chapter.</p>
        </div>
        <div class="category-grid">
          <a href="properties" class="category-card large reveal"><img
              src="https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1400&q=86"
              alt="Luxury homes" />
            <div class="category-content">
              <h3>Luxury Homes</h3><span>Exclusive residences in prime locations</span>
            </div>
          </a>
          <a href="properties" class="category-card reveal"><img
              src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=900&q=86"
              alt="Apartments" />
            <div class="category-content">
              <h3>Apartments</h3><span>Modern urban living</span>
            </div>
          </a>
          <a href="properties" class="category-card reveal"><img
              src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=86"
              alt="Land" />
            <div class="category-content">
              <h3>Land</h3><span>Build and invest strategically</span>
            </div>
          </a>
          <a href="properties" class="category-card reveal"><img
              src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=900&q=86"
              alt="Commercial property" />
            <div class="category-content">
              <h3>Commercial</h3><span>Spaces designed for growth</span>
            </div>
          </a>
          <a href="properties" class="category-card reveal"><img
              src="https://images.unsplash.com/photo-1600566753051-f0b89df2dd90?auto=format&fit=crop&w=900&q=86"
              alt="Short let apartments" />
            <div class="category-content">
              <h3>Short Lets</h3><span>Comfort for every stay</span>
            </div>
          </a>
        </div>
      </div>
    </section>

    <section class="section" id="about">
      <div class="container about-grid">
        <div class="about-media reveal"><img class="main-image"
            src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1300&q=86"
            alt="CANDIV real estate consultation" />
          <div class="about-badge">
            <div><strong>10+</strong>Years of trusted property guidance</div>
          </div>
        </div>
        <div class="about-content reveal"><span class="eyebrow">About CANDIV</span>
          <h2>Real-estate decisions built on trust, knowledge and value.</h2>
          <p>CANDIV Real Estate connects individuals, families and investors with carefully selected properties across
            Nigeria. We combine local market knowledge with transparent processes to make every transaction clearer and
            more secure.</p>
          <p>Whether you are buying your first home, acquiring land, renting a premium apartment or expanding an
            investment portfolio, our team provides dependable support from enquiry to completion.</p>
          <ul class="check-list">
            <li>Verified property documentation</li>
            <li>Professional inspections</li>
            <li>Investment-focused guidance</li>
            <li>Transparent negotiations</li>
          </ul><a href="#contact" class="btn btn-dark">Speak with a Consultant</a>
        </div>
      </div>
    </section>

    <section class="section showcase">
      <div class="container showcase-content reveal"><span class="eyebrow">Exclusive development</span>
        <h2>The Residence at New Owerri.</h2>
        <p>A limited collection of refined contemporary homes combining intelligent space planning, premium finishes,
          secure living and exceptional access.</p>
        <div class="showcase-price">Starting from ₦165,000,000</div><a href="contact"
          class="btn btn-primary">Request Full Brochure</a>
      </div>
    </section>

    <section class="section" id="services">
      <div class="container">
        <div class="section-heading center reveal"><span class="eyebrow">Complete real-estate solutions</span>
          <h2>Professional service at every stage.</h2>
          <p>We bring structure, market intelligence and accountability to every property decision.</p>
        </div>
        <div class="services-grid">
          <article class="service-card reveal">
            <div class="service-icon">⌂</div>
            <h3>Property Sales</h3>
            <p>Carefully marketed and verified residential, commercial and land opportunities for serious buyers.</p>
          </article>
          <article class="service-card reveal">
            <div class="service-icon">↔</div>
            <h3>Property Rentals</h3>
            <p>Quality apartments, houses, offices and short-let spaces matched to your needs and budget.</p>
          </article>
          <article class="service-card reveal">
            <div class="service-icon">◇</div>
            <h3>Land Acquisition</h3>
            <p>Professional support with location assessment, documentation review and purchase coordination.</p>
          </article>
          <article class="service-card reveal">
            <div class="service-icon">▦</div>
            <h3>Property Management</h3>
            <p>Reliable tenant, maintenance and performance management designed to protect property value.</p>
          </article>
          <article class="service-card reveal">
            <div class="service-icon">↗</div>
            <h3>Investment Advisory</h3>
            <p>Market-led insights for investors seeking long-term growth, rental returns and portfolio expansion.</p>
          </article>
          <article class="service-card reveal">
            <div class="service-icon">✓</div>
            <h3>Inspection & Verification</h3>
            <p>Structured property inspections and due-diligence support before financial commitments are made.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="stats">
      <div class="container stats-grid">
        <div class="stat"><strong data-count="250">0</strong><span>Verified listings</span></div>
        <div class="stat"><strong data-count="180">0</strong><span>Completed transactions</span></div>
        <div class="stat"><strong data-count="120">0</strong><span>Satisfied clients</span></div>
        <div class="stat"><strong data-count="10">0</strong><span>Strategic locations</span></div>
      </div>
    </section>

    <section class="section blog-section" id="blog">
      <div class="container">
        <div class="section-heading reveal">
          <span class="eyebrow">Property knowledge</span>
          <h2>Insights for smarter real-estate decisions.</h2>
          <p>Explore practical guidance on buying, renting, land acquisition, property documentation and investment in
            Nigeria.</p>
        </div>
        <div class="blog-grid">
          <article class="blog-card reveal">
            <a class="blog-image" href="blog"><img
                src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1100&q=86"
                alt="Real estate consultation and property buying guide" /><span>Buying Guide</span></a>
            <div class="blog-body">
              <div class="blog-meta">Property Education · 7 min read</div>
              <h3>What to verify before buying property in Nigeria</h3>
              <p>A practical checklist covering ownership, survey plans, title documents, inspections and professional
                review.</p><a href="blog">Read article →</a>
            </div>
          </article>
          <article class="blog-card reveal">
            <a class="blog-image" href="blog"><img
                src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1100&q=86"
                alt="Land investment opportunity" /><span>Land Investment</span></a>
            <div class="blog-body">
              <div class="blog-meta">Investment · 6 min read</div>
              <h3>How to identify land with long-term growth potential</h3>
              <p>Learn how access roads, development plans, documentation and neighbourhood growth affect land value.
              </p><a href="blog">Read article →</a>
            </div>
          </article>
          <article class="blog-card reveal">
            <a class="blog-image" href="blog"><img
                src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1100&q=86"
                alt="Modern apartment rental" /><span>Renting Guide</span></a>
            <div class="blog-body">
              <div class="blog-meta">Rentals · 5 min read</div>
              <h3>Questions to ask before renting an apartment</h3>
              <p>Understand rent terms, service charges, utilities, maintenance, access and inspection requirements.</p>
              <a href="blog">Read article →</a>
            </div>
          </article>
        </div>
        <div class="blog-actions reveal"><a class="btn btn-dark" href="blog">Visit the CANDIV Blog</a></div>
      </div>
    </section>

    <section class="section categories">
      <div class="container testimonial-wrap">
        <img class="testimonial-image reveal"
          src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=86"
          alt="Satisfied CANDIV real estate client" />
        <div class="reveal">
          <span class="eyebrow">Client experiences</span>
          <div class="quote-card" id="quoteCard">
            <div class="quote-mark">“</div>
            <p class="quote-text" id="quoteText">CANDIV made the entire process clear and professional. Every document
              was explained, the inspection was well coordinated and we found a home that truly suited our family.</p>
            <div class="quote-author"><strong id="quoteName">Chinedu N.</strong><span id="quoteRole">Homebuyer,
                Owerri</span></div>
          </div>
          <div class="slider-controls"><button id="prevQuote" aria-label="Previous testimonial">←</button><button
              id="nextQuote" aria-label="Next testimonial">→</button></div>
        </div>
      </div>
    </section>

    <section class="cta" id="contact">
      <div class="container cta-box reveal">
        <h2>Ready to find a property worth calling home?</h2>
        <div><a href="./contact.php" class="btn btn-primary">Call CANDIV Today</a></div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-grid"><div>
      <div class="brand">CANDIV<small>REAL ESTATE</small></div>
        
        <p>Professional real-estate sales, rentals, land acquisition, property management and investment guidance across
          Nigeria.</p>
      </div>
      <div>
        <h4>Explore</h4>
        <ul>
          <li><a href="properties">Featured Properties</a></li>
          <li><a href="blog">Blog</a></li>
        </ul>
      </div>
      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="about">About CANDIV</a></li>
          <li><a href="services">Our Services</a></li>
          <li><a href="contact">Book Inspection</a></li>
          <li><a href="list-property">List Your Property</a></li>
        </ul>
      </div>
      <div>
        <h4>Stay Updated</h4>
        <p>Receive new listings and investment opportunities.</p>
        <form class="newsletter" id="newsletter"><input type="email" placeholder="Email address" required /><button
            type="submit">→</button></form>
      </div>
    </div>
    <div class="container footer-bottom"><span>© <span id="year"></span> CANDIV Real Estate. All rights
        reserved.</span><span>Owerri, Imo State, Nigeria · +234 707 146 0320</span></div>
  </footer>

  <a class="whatsapp" href="https://wa.me/2347071460320" target="_blank" rel="noopener"
    aria-label="Chat with CANDIV on WhatsApp">WA</a>
  <button class="back-top" id="backTop" aria-label="Back to top">↑</button>

  <script>
    const header = document.getElementById('header');
    const backTop = document.getElementById('backTop');
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    const heroSlides = [...document.querySelectorAll('.hero-slide')];
    const heroDots = [...document.querySelectorAll('.hero-dot')];
    const hero = document.querySelector('.hero');
    let heroIndex = 0;
    let heroTimer;

    function showHeroSlide(index, restart = true) {
      heroIndex = (index + heroSlides.length) % heroSlides.length;
      heroSlides.forEach((slide, i) => {
        const active = i === heroIndex;
        slide.classList.toggle('active', active);
        slide.setAttribute('aria-hidden', String(!active));
      });
      heroDots.forEach((dot, i) => {
        dot.classList.remove('active');
        void dot.offsetWidth;
        dot.classList.toggle('active', i === heroIndex);
        dot.setAttribute('aria-current', i === heroIndex ? 'true' : 'false');
      });
      if (restart) startHeroCarousel();
    }

    function startHeroCarousel() {
      clearInterval(heroTimer);
      heroTimer = setInterval(() => showHeroSlide(heroIndex + 1, false), 6000);
    }

    document.getElementById('heroNext').addEventListener('click', () => showHeroSlide(heroIndex + 1));
    document.getElementById('heroPrev').addEventListener('click', () => showHeroSlide(heroIndex - 1));
    heroDots.forEach((dot, index) => dot.addEventListener('click', () => showHeroSlide(index)));
    hero.addEventListener('mouseenter', () => clearInterval(heroTimer));
    hero.addEventListener('mouseleave', startHeroCarousel);
    hero.addEventListener('keydown', event => {
      if (event.key === 'ArrowRight') showHeroSlide(heroIndex + 1);
      if (event.key === 'ArrowLeft') showHeroSlide(heroIndex - 1);
    });
    let touchStartX = 0;
    hero.addEventListener('touchstart', event => { touchStartX = event.changedTouches[0].clientX; }, { passive: true });
    hero.addEventListener('touchend', event => {
      const distance = event.changedTouches[0].clientX - touchStartX;
      if (Math.abs(distance) > 55) showHeroSlide(distance < 0 ? heroIndex + 1 : heroIndex - 1);
    }, { passive: true });
    startHeroCarousel();

    window.addEventListener('scroll', () => {
      const scrolled = window.scrollY > 55;
      header.classList.toggle('scrolled', scrolled);
      backTop.classList.toggle('visible', window.scrollY > 650);
    });

    menuToggle.addEventListener('click', () => {
      const open = navLinks.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', String(open));
      menuToggle.textContent = open ? '✕' : '☰';
    });

    document.querySelectorAll('.nav-links a').forEach(link => {
      link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.textContent = '☰';
      });
    });

    backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    const revealObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

    function initSaveButtons(container = document) {
      const savedRefs = JSON.parse(localStorage.getItem('candivSavedPropertyRefs') || '[]');
      container.querySelectorAll('.save-btn').forEach(button => {
        const ref = button.dataset.ref;
        if (!ref) return;
        if (savedRefs.includes(ref)) {
          button.classList.add('saved');
          button.textContent = '♥';
        } else {
          button.classList.remove('saved');
          button.textContent = '♡';
        }
        if (!button.dataset.bound) {
          button.dataset.bound = '1';
          button.addEventListener('click', (e) => {
            e.stopPropagation();
            const idx = savedRefs.indexOf(ref);
            if (idx >= 0) {
              savedRefs.splice(idx, 1);
              button.classList.remove('saved');
              button.textContent = '♡';
            } else {
              savedRefs.push(ref);
              button.classList.add('saved');
              button.textContent = '♥';
            }
            localStorage.setItem('candivSavedPropertyRefs', JSON.stringify(savedRefs));
          });
        }
      });
    }
    initSaveButtons(document);

    document.getElementById('propertySearch').addEventListener('submit', event => {
      event.preventDefault();
      const location = document.getElementById('location').value;
      const type = document.getElementById('propertyType').value;
      const bedrooms = document.getElementById('bedrooms').value;
      const status = document.getElementById('status').value;
      const budget = document.getElementById('budget').value;
      let visible = 0;

      document.querySelectorAll('.property-card').forEach(card => {
        const matchLocation = location === 'all' || card.dataset.location === location;
        const matchType = type === 'all' || card.dataset.type === type;
        const matchBeds = bedrooms === 'all' || (bedrooms === 'selfcon' ? card.dataset.beds === 'selfcon' : bedrooms === '1' ? card.dataset.beds === '1' : Number(card.dataset.beds) >= Number(bedrooms));
        const matchStatus = status === 'all' || card.dataset.status === status;
        const matchBudget = budget === 'all' || Number(card.dataset.price) <= Number(budget);
        const match = matchLocation && matchType && matchBeds && matchStatus && matchBudget;
        card.style.display = match ? '' : 'none';
        if (match) visible++;
      });

      document.getElementById('properties').scrollIntoView({ behavior: 'smooth' });
      setTimeout(() => {
        if (!visible) alert('No matching properties are currently displayed. Try expanding your search criteria.');
      }, 500);
    });

    const stats = document.querySelectorAll('[data-count]');
    const statsObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const target = Number(el.dataset.count);
        let current = 0;
        const step = Math.max(1, Math.ceil(target / 45));
        const timer = setInterval(() => {
          current += step;
          if (current >= target) {
            current = target;
            clearInterval(timer);
          }
          el.textContent = current + (target >= 98 ? '+' : '');
        }, 30);
        statsObserver.unobserve(el);
      });
    }, { threshold: .55 });
    stats.forEach(stat => statsObserver.observe(stat));

    const testimonials = [
      { text: 'CANDIV made the entire process clear and professional. Every document was explained, the inspection was well coordinated and we found a home that truly suited our family.', name: 'Chinedu N.', role: 'Homebuyer, Owerri' },
      { text: 'Their investment advice helped me choose a location with stronger rental potential. I appreciated the honesty, attention to detail and regular communication.', name: 'Amaka O.', role: 'Property Investor, Abuja' },
      { text: 'From the first enquiry to receiving the keys, the service was organised and reassuring. I would confidently recommend CANDIV to anyone looking for verified property.', name: 'Ifeanyi K.', role: 'Land Buyer, Imo State' }
    ];
    let quoteIndex = 0;
    const quoteText = document.getElementById('quoteText');
    const quoteName = document.getElementById('quoteName');
    const quoteRole = document.getElementById('quoteRole');
    function showQuote(index) {
      const item = testimonials[index];
      quoteText.style.opacity = 0;
      setTimeout(() => {
        quoteText.textContent = item.text;
        quoteName.textContent = item.name;
        quoteRole.textContent = item.role;
        quoteText.style.opacity = 1;
      }, 180);
    }
    document.getElementById('nextQuote').addEventListener('click', () => { quoteIndex = (quoteIndex + 1) % testimonials.length; showQuote(quoteIndex); });
    document.getElementById('prevQuote').addEventListener('click', () => { quoteIndex = (quoteIndex - 1 + testimonials.length) % testimonials.length; showQuote(quoteIndex); });

    function candivEscape(v){return String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));}
    function dbLocation(p){const h=`${p.location||''} ${p.state||''}`.toLowerCase();if(h.includes('owerri'))return'Owerri';if(h.includes('abuja'))return'Abuja';if(h.includes('lagos'))return'Lagos';if(h.includes('port harcourt')||h.includes('rivers'))return'Port Harcourt';return p.location||'';}
    function dbType(p){return p.property_type==='apartment'?'Apartment':p.property_type==='land'?'Land':p.property_type==='commercial'?'Commercial':'Duplex';}
    async function loadAllDatabaseProperties(){
      try{
        const r=await fetch('api/properties.php',{headers:{Accept:'application/json'}});if(!r.ok)throw new Error('fetch failed');
        const d=await r.json();if(!d.ok||!Array.isArray(d.properties))throw new Error('bad response');
        if (d.properties.length > 0) {
          const g=document.getElementById('propertiesGrid');g.innerHTML='';
          d.properties.slice(0, 6).forEach(p=>{
            const c=document.createElement('article');c.className='property-card reveal visible';c.dataset.location=dbLocation(p);c.dataset.type=dbType(p);c.dataset.status=p.listing_type==='rent'?'For Rent':'For Sale';c.dataset.price=Number(p.price||0);
            const b=String(p.bedrooms||'0').toLowerCase();c.dataset.beds=(b==='self-con'||b==='selfcon')?'selfcon':(parseInt(b,10)||0);
            const f=[];if(p.bedrooms)f.push(`${candivEscape(p.bedrooms)} Beds`);if(p.bathrooms)f.push(`${Number(p.bathrooms)} Baths`);if(p.plots)f.push(`${Number(p.plots)} Plots`);if(p.title_document)f.push(candivEscape(p.title_document));if(!f.length)f.push('Verified Property');
            c.innerHTML=`<div class="property-media"><img src="${candivEscape(p.cover_image||'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=86')}" alt="${candivEscape(p.title)}" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=86'"><span class="badge">${p.listing_type==='rent'?'For Rent':(p.property_type==='land'?'Land':'For Sale')}</span>${Number(p.featured)===1?'<span class="badge" style="left:auto;right:14px;background:var(--accent);color:var(--primary);font-weight:700;">★ Featured</span>':''}<button class="save-btn" type="button" aria-label="Save property" data-ref="${candivEscape(p.reference_no)}" data-id="${Number(p.id)}">♡</button></div><div class="property-body"><div class="property-price">₦${Number(p.price).toLocaleString('en-NG')}${p.listing_type==='rent'?' / yr':''}</div><h3>${candivEscape(p.title)}</h3><div class="property-location"><i class="bi bi-geo-alt"></i> ${candivEscape(p.location)}${p.state?', '+candivEscape(p.state):''}</div><div class="property-features">${f.map(x=>`<span>${x}</span>`).join('')}</div><div class="property-footer"><a href="property-details?id=${encodeURIComponent(p.id)}">View Details →</a><span>Ref: ${candivEscape(p.reference_no)}</span></div></div>`;
            g.appendChild(c);
          });
          initSaveButtons(g);
        }
      }catch(e){console.warn('Real-time database sync:',e);}
    }
    loadAllDatabaseProperties();

    document.getElementById('newsletter').addEventListener('submit', event => {
      event.preventDefault();
      alert('Thank you for subscribing to CANDIV property updates.');
      event.target.reset();
    });

    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>

</html>