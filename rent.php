<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';

function h($v): string {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

$pdo = db();
$stmt = $pdo->prepare("SELECT * FROM properties WHERE listing_type='rent' AND status='active' ORDER BY featured DESC, created_at DESC");
$stmt->execute();
$rentals = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description"
    content="Browse verified luxury homes, apartments, duplexes, commercial properties and land from CANDIV Real Estate across Nigeria." />
  <meta name="keywords"
    content="CANDIV rentals, houses for rent Nigeria, luxury apartments Owerri, rental homes Abuja, Lagos rentals" />
  <meta name="author" content="CANDIV Real Estate" />
  <meta name="theme-color" content="#071722" />
  <title>Rent Property in Nigeria | CANDIV Real Estate</title>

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
    select {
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
      box-shadow: 0 15px 35px rgba(214, 180, 106, .24);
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
      background: rgba(5, 20, 30, .72);
      backdrop-filter: blur(12px);
    }

    .header.scrolled {
      top: 0;
      background: rgba(5, 20, 30, .96);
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
      color: var(--white);
      min-width: 235px;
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

    .property-hero {
      min-height: 700px;
      position: relative;
      overflow: hidden;
      color: var(--white);
      background: var(--primary);
    }

    .property-hero-slides {
      position: absolute;
      inset: 0;
    }

    .property-hero-slide {
      position: absolute;
      inset: 0;
      opacity: 0;
      visibility: hidden;
      transition: opacity 900ms ease, visibility 900ms ease;
      background-position: center;
      background-size: cover;
    }

    .property-hero-slide.active {
      opacity: 1;
      visibility: visible;
      z-index: 1;
    }

    .property-hero-slide::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(90deg, rgba(2, 14, 22, .94) 0%, rgba(5, 21, 31, .76) 45%, rgba(5, 21, 31, .30) 100%), linear-gradient(0deg, rgba(3, 16, 25, .76), transparent 52%);
      z-index: 1;
    }

    .property-hero-slide::after {
      content: "";
      position: absolute;
      inset: -4%;
      background: inherit;
      background-position: center;
      background-size: cover;
      transform: scale(1.04);
      transition: transform 7s ease;
      z-index: 0;
    }

    .property-hero-slide.active::after {
      transform: scale(1.11);
    }

    .property-hero-slide:nth-child(1),
    .property-hero-slide:nth-child(1)::after {
      background-image: url("https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=2200&q=90");
    }

    .property-hero-slide:nth-child(2),
    .property-hero-slide:nth-child(2)::after {
      background-image: url("https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=2200&q=90");
    }

    .property-hero-slide:nth-child(3),
    .property-hero-slide:nth-child(3)::after {
      background-image: url("https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=2200&q=90");
    }

    .property-hero-slide:nth-child(4),
    .property-hero-slide:nth-child(4)::after {
      background-image: url("https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=2200&q=90");
    }

    .property-hero-slide:nth-child(5),
    .property-hero-slide:nth-child(5)::after {
      background-image: url("https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=2200&q=90");
    }

    .property-hero-content {
      min-height: 700px;
      position: relative;
      z-index: 3;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      padding: 190px 0 118px;
      max-width: 850px;
    }

    .property-hero-content>* {
      opacity: 0;
      transform: translateY(24px);
      transition: opacity 700ms ease, transform 700ms ease;
    }

    .property-hero-slide.active .property-hero-content>* {
      opacity: 1;
      transform: none;
    }

    .property-hero-slide.active .property-hero-content .eyebrow {
      transition-delay: 150ms;
    }

    .property-hero-slide.active .property-hero-content h1 {
      transition-delay: 260ms;
    }

    .property-hero-slide.active .property-hero-content p {
      transition-delay: 360ms;
    }

    .property-hero-slide.active .property-hero-content .hero-actions {
      transition-delay: 450ms;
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

    .property-hero h1 {
      font-family: "Playfair Display", serif;
      font-size: clamp(3rem, 6vw, 5.7rem);
      line-height: 1.02;
      margin: 14px 0 20px;
      max-width: 820px;
    }

    .property-hero h1 span {
      color: var(--accent-2);
      font-style: italic;
    }

    .property-hero p {
      color: rgba(255, 255, 255, .78);
      font-size: 1.08rem;
      max-width: 680px;
    }

    .hero-actions {
      display: flex;
      gap: 14px;
      flex-wrap: wrap;
      margin-top: 30px;
    }

    .btn-outline {
      color: var(--white);
      border-color: rgba(255, 255, 255, .42);
      background: rgba(255, 255, 255, .04);
      backdrop-filter: blur(8px);
    }

    .btn-outline:hover {
      color: var(--primary);
      background: var(--white);
      border-color: var(--white);
    }

    .hero-controls {
      position: absolute;
      z-index: 8;
      right: max(24px, calc((100vw - 1240px)/2));
      bottom: 80px;
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .hero-arrow {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      border: 1px solid rgba(255, 255, 255, .30);
      color: var(--white);
      background: rgba(5, 20, 30, .46);
      backdrop-filter: blur(10px);
      transition: var(--transition);
    }

    .hero-arrow:hover {
      border-color: var(--accent);
      color: var(--accent);
      transform: translateY(-2px);
    }

    .hero-dots {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .hero-dot {
      width: 28px;
      height: 3px;
      border: 0;
      background: rgba(255, 255, 255, .30);
      position: relative;
      overflow: hidden;
      transition: width 280ms ease;
    }

    .hero-dot.active {
      width: 52px;
      background: rgba(255, 255, 255, .22);
    }

    .hero-dot.active::after {
      content: "";
      position: absolute;
      inset: 0;
      background: var(--accent);
      transform-origin: left;
      animation: heroProgress 6s linear forwards;
    }

    @keyframes heroProgress {
      from {
        transform: scaleX(0);
      }

      to {
        transform: scaleX(1);
      }
    }

    .slide-counter {
      position: absolute;
      z-index: 8;
      left: max(24px, calc((100vw - 1240px)/2));
      bottom: 80px;
      display: flex;
      align-items: baseline;
      gap: 9px;
      font-family: "Manrope", sans-serif;
      color: rgba(255, 255, 255, .62);
    }

    .slide-counter strong {
      color: var(--accent-2);
      font-size: 1.8rem;
    }

    .slide-counter span {
      font-size: .8rem;
      letter-spacing: .18em;
    }

    .search-shell {
      position: relative;
      z-index: 5;
      margin-top: -44px;
    }

    .search-bar {
      background: var(--white);
      padding: 20px;
      border: 1px solid rgba(214, 180, 106, .22);
      box-shadow: var(--shadow);
      display: grid;
      grid-template-columns: 1.4fr repeat(3, 1fr) auto;
      gap: 12px;
    }

    .field {
      border: 1px solid var(--line);
      padding: 11px 14px;
      background: #fff;
    }

    .field label {
      display: block;
      font-size: .66rem;
      letter-spacing: .14em;
      text-transform: uppercase;
      font-weight: 800;
      color: var(--gold-dark);
      margin-bottom: 3px;
    }

    .field input,
    .field select {
      width: 100%;
      border: 0;
      outline: 0;
      background: transparent;
      color: var(--ink);
    }

    .search-button {
      border: 0;
      min-width: 170px;
      background: var(--primary);
      color: var(--white);
      font-weight: 800;
      padding: 0 22px;
    }

    .search-button:hover {
      background: var(--primary-3);
    }

    .properties-section {
      padding: 80px 0 110px;
    }

    .toolbar {
      display: flex;
      justify-content: space-between;
      align-items: end;
      gap: 24px;
      margin-bottom: 34px;
    }

    .toolbar h2 {
      font-family: "Playfair Display", serif;
      font-size: clamp(2.2rem, 4vw, 3.7rem);
      color: var(--primary);
      line-height: 1.08;
    }

    .toolbar p {
      color: var(--muted);
      margin-top: 8px;
    }

    .toolbar-actions {
      display: flex;
      gap: 10px;
      align-items: center;
    }

    .sort-select {
      min-height: 46px;
      padding: 0 14px;
      border: 1px solid var(--line);
      background: var(--white);
      color: var(--ink);
    }

    .view-btn {
      width: 46px;
      height: 46px;
      border: 1px solid var(--line);
      background: var(--white);
      color: var(--primary);
    }

    .view-btn.active {
      background: var(--primary);
      color: var(--white);
    }

    .content-grid {
      display: grid;
      grid-template-columns: 280px minmax(0, 1fr);
      gap: 32px;
      align-items: start;
    }

    .filter-panel {
      position: sticky;
      top: 112px;
      padding: 25px;
      background: var(--white);
      border: 1px solid var(--line);
      box-shadow: 0 18px 55px rgba(7, 23, 34, .08);
    }

    .filter-panel h3 {
      font-family: "Playfair Display", serif;
      font-size: 1.55rem;
      margin-bottom: 20px;
      color: var(--primary);
    }

    .filter-group {
      padding: 18px 0;
      border-top: 1px solid var(--line);
    }

    .filter-group:first-of-type {
      border-top: 0;
      padding-top: 0;
    }

    .filter-group h4 {
      font-size: .76rem;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: var(--gold-dark);
      margin-bottom: 12px;
    }

    .checkbox {
      display: flex;
      align-items: center;
      gap: 10px;
      color: var(--muted);
      margin: 10px 0;
      font-size: .92rem;
    }

    .checkbox input {
      accent-color: var(--gold-dark);
      width: 16px;
      height: 16px;
    }

    .filter-panel select {
      width: 100%;
      min-height: 45px;
      border: 1px solid var(--line);
      padding: 0 11px;
      background: var(--paper);
    }

    .filter-reset {
      width: 100%;
      margin-top: 10px;
      min-height: 45px;
      border: 1px solid var(--primary);
      color: var(--primary);
      background: transparent;
      font-weight: 700;
    }

    .filter-reset:hover {
      background: var(--primary);
      color: var(--white);
    }

    .properties-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 24px;
    }

    .properties-grid.list-view {
      grid-template-columns: 1fr;
    }

    .property-card {
      background: var(--white);
      border: 1px solid var(--line);
      overflow: hidden;
      transition: var(--transition);
      box-shadow: 0 15px 45px rgba(7, 23, 34, .07);
    }

    .property-card:hover {
      transform: translateY(-7px);
      box-shadow: var(--shadow);
    }

    .property-media {
      position: relative;
      height: 260px;
      overflow: hidden;
    }

    .property-media img {
      height: 100%;
      object-fit: cover;
      transition: transform 700ms ease;
    }

    .property-card:hover .property-media img {
      transform: scale(1.06);
    }

    .badge {
      position: absolute;
      top: 18px;
      left: 18px;
      padding: 7px 12px;
      background: rgba(7, 23, 34, .92);
      color: var(--white);
      font-size: .7rem;
      text-transform: uppercase;
      letter-spacing: .12em;
      font-weight: 800;
    }

    .verified {
      position: absolute;
      left: 18px;
      bottom: 18px;
      background: rgba(255, 255, 255, .94);
      color: var(--primary);
      padding: 7px 10px;
      font-size: .72rem;
      font-weight: 800;
    }

    .save-btn {
      position: absolute;
      right: 18px;
      top: 18px;
      width: 42px;
      height: 42px;
      border: 1px solid rgba(255, 255, 255, .5);
      border-radius: 50%;
      background: rgba(7, 23, 34, .55);
      color: var(--white);
      font-size: 1.25rem;
      backdrop-filter: blur(8px);
    }

    .save-btn.saved {
      color: var(--accent-2);
      border-color: var(--accent);
    }

    .property-body {
      padding: 24px;
    }

    .property-topline {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .property-price {
      font-family: "Manrope", sans-serif;
      font-size: 1.35rem;
      font-weight: 800;
      color: var(--primary);
    }

    .property-type {
      font-size: .72rem;
      color: var(--gold-dark);
      text-transform: uppercase;
      letter-spacing: .12em;
      font-weight: 800;
    }

    .property-body h3 {
      font-family: "Playfair Display", serif;
      font-size: 1.45rem;
      line-height: 1.25;
      margin: 10px 0 7px;
      color: var(--primary);
    }

    .property-location {
      color: var(--muted);
      font-size: .9rem;
    }

    .property-features {
      display: flex;
      gap: 18px;
      flex-wrap: wrap;
      padding: 18px 0;
      margin-top: 17px;
      border-top: 1px solid var(--line);
      border-bottom: 1px solid var(--line);
      color: #53616a;
      font-size: .86rem;
    }

    .property-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 14px;
      margin-top: 18px;
    }

    .property-footer a {
      color: var(--gold-dark);
      font-weight: 800;
    }

    .property-footer span {
      color: var(--muted);
      font-size: .78rem;
    }

    .properties-grid.list-view .property-card {
      display: grid;
      grid-template-columns: 38% 1fr;
    }

    .properties-grid.list-view .property-media {
      height: 100%;
      min-height: 285px;
    }

    .empty-state {
      display: none;
      grid-column: 1/-1;
      text-align: center;
      padding: 70px 20px;
      background: var(--white);
      border: 1px solid var(--line);
    }

    .empty-state.show {
      display: block;
    }

    .empty-state h3 {
      font-family: "Playfair Display", serif;
      color: var(--primary);
      font-size: 2rem;
      margin-bottom: 8px;
    }

    .empty-state p {
      color: var(--muted);
    }

    .pagination {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-top: 42px;
    }

    .pagination button {
      width: 44px;
      height: 44px;
      border: 1px solid var(--line);
      background: var(--white);
      color: var(--primary);
    }

    .pagination button.active,
    .pagination button:hover {
      background: var(--primary);
      color: var(--white);
    }

    .cta {
      padding: 30px 0 100px;
    }

    .cta-box {
      padding: 58px;
      background: linear-gradient(120deg, rgba(7, 23, 34, .96), rgba(11, 39, 53, .94)), url("https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1800&q=85") center/cover;
      color: var(--white);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 40px;
    }

    .cta-box h2 {
      font-family: "Playfair Display", serif;
      font-size: clamp(2rem, 4vw, 3.6rem);
      line-height: 1.12;
      max-width: 720px;
    }

    .footer {
      background: #031019;
      color: rgba(255, 255, 255, .68);
      padding: 82px 0 25px;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.4fr repeat(3, 1fr);
      gap: 46px;
    }

    .footer-logo {
      width: 250px;
      max-height: 150px;
      object-fit: cover;
      object-position: center;
      margin-bottom: 18px;
    }

    .footer h4 {
      color: var(--white);
      margin-bottom: 18px;
      font-family: "Manrope", sans-serif;
    }

    .footer li {
      margin: 10px 0;
    }

    .footer a:hover {
      color: var(--accent);
    }

    .newsletter {
      display: flex;
      margin-top: 18px;
    }

    .newsletter input {
      min-width: 0;
      flex: 1;
      min-height: 46px;
      border: 1px solid rgba(255, 255, 255, .16);
      background: rgba(255, 255, 255, .06);
      color: var(--white);
      padding: 0 13px;
      outline: none;
    }

    .newsletter button {
      width: 48px;
      border: 0;
      background: var(--accent);
      color: var(--primary);
      font-weight: 800;
    }

    .footer-bottom {
      display: flex;
      justify-content: space-between;
      gap: 20px;
      border-top: 1px solid rgba(255, 255, 255, .10);
      margin-top: 55px;
      padding-top: 24px;
      font-size: .82rem;
    }

    .whatsapp,
    .back-top {
      position: fixed;
      right: 22px;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      z-index: 950;
      font-weight: 800;
    }

    .whatsapp {
      bottom: 22px;
      background: #25d366;
      color: white;
      box-shadow: 0 12px 28px rgba(0, 0, 0, .2);
    }

    .back-top {
      bottom: 82px;
      border: 0;
      background: var(--primary);
      color: var(--white);
      opacity: 0;
      pointer-events: none;
      transform: translateY(8px);
      transition: var(--transition);
    }

    .back-top.visible {
      opacity: 1;
      pointer-events: auto;
      transform: none;
    }

    @media (max-width: 1060px) {
      .nav {
        grid-template-columns: 215px 1fr auto;
      }

      .nav-links {
        gap: 17px;
      }

      .nav-actions .btn {
        display: none;
      }

      .search-bar {
        grid-template-columns: repeat(2, 1fr);
      }

      .search-button {
        min-height: 58px;
      }

      .content-grid {
        grid-template-columns: 240px minmax(0, 1fr);
      }

      .properties-grid {
        grid-template-columns: 1fr;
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
        min-height: 78px;
        grid-template-columns: 1fr auto;
      }

      .brand-name {
        font-size: 1.65rem;
      }

      .brand-subtitle {
        font-size: .5rem;
      }

      .nav-links {
        position: fixed;
        top: 78px;
        left: 0;
        right: 0;
        background: rgba(5, 20, 30, .98);
        padding: 28px 24px 36px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 7px;
        transform: translateY(-130%);
        transition: var(--transition);
        border-top: 1px solid rgba(255, 255, 255, .08);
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

      .property-hero,
      .property-hero-content {
        min-height: 620px;
      }

      .property-hero-content {
        padding: 145px 0 115px;
      }

      .hero-controls {
        right: 20px;
        bottom: 52px;
      }

      .slide-counter {
        left: 20px;
        bottom: 55px;
      }

      .content-grid {
        grid-template-columns: 1fr;
      }

      .filter-panel {
        position: static;
      }

      .toolbar {
        align-items: flex-start;
        flex-direction: column;
      }

      .cta-box {
        padding: 42px 30px;
        align-items: flex-start;
        flex-direction: column;
      }
    }

    @media (max-width: 620px) {
      :root {
        --container: min(100% - 28px, 1240px);
      }

      .brand {
        min-width: auto;
      }

      .brand-wordmark {
        display: none;
      }

      .search-bar {
        grid-template-columns: 1fr;
      }

      .search-button {
        min-height: 54px;
      }

      .properties-grid.list-view .property-card {
        display: block;
      }

      .properties-grid.list-view .property-media {
        min-height: auto;
        height: 260px;
      }

      .toolbar-actions {
        width: 100%;
      }

      .sort-select {
        flex: 1;
        min-width: 0;
      }

      .footer-grid {
        grid-template-columns: 1fr;
      }

      .footer-bottom {
        flex-direction: column;
      }

      .property-hero h1 {
        font-size: 3rem;
      }

      .hero-controls {
        gap: 8px;
      }

      .hero-arrow {
        width: 42px;
        height: 42px;
      }

      .hero-dot {
        width: 18px;
      }

      .hero-dot.active {
        width: 34px;
      }

      .slide-counter {
        display: none;
      }
    }

    .buy-guide {
      padding: 100px 0;
      background: #fff;
    }

    .buy-guide-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 22px;
      margin-top: 40px;
    }

    .buy-step {
      padding: 32px 26px;
      border: 1px solid var(--line);
      background: var(--paper);
      min-height: 245px;
      transition: var(--transition);
    }

    .buy-step:hover {
      transform: translateY(-7px);
      box-shadow: var(--shadow);
    }

    .buy-step .step-no {
      font-family: "Cormorant Garamond", serif;
      font-size: 2.6rem;
      color: var(--accent);
      line-height: 1;
    }

    .buy-step h3 {
      font-family: "Playfair Display", serif;
      font-size: 1.45rem;
      margin: 20px 0 12px;
      color: var(--primary);
    }

    .buy-step p {
      color: var(--muted);
    }

    .buyer-assurance {
      padding: 80px 0;
      background: var(--cream);
    }

    .assurance-grid {
      display: grid;
      grid-template-columns: 1.1fr 1fr;
      gap: 60px;
      align-items: center;
    }

    .assurance-list {
      display: grid;
      gap: 16px;
      margin-top: 25px;
    }

    .assurance-item {
      display: flex;
      gap: 14px;
      align-items: flex-start;
    }

    .assurance-item span {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      flex: 0 0 34px;
      background: var(--primary);
      color: var(--accent);
    }

    .assurance-card {
      padding: 40px;
      background: var(--primary);
      color: white;
      box-shadow: var(--shadow);
    }

    .assurance-card h3 {
      font-family: "Playfair Display", serif;
      font-size: 2rem;
      margin-bottom: 14px;
    }

    .assurance-card p {
      color: rgba(255, 255, 255, .72);
      margin-bottom: 24px;
    }

    @media(max-width:900px) {
      .buy-guide-grid {
        grid-template-columns: repeat(2, 1fr)
      }

      .assurance-grid {
        grid-template-columns: 1fr
      }
    }

    @media(max-width:560px) {
      .buy-guide-grid {
        grid-template-columns: 1fr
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
        <span class="brand-wordmark"><span class="brand-name">CANDIV</span><span class="brand-subtitle">REAL
            ESTATE</span></span>
      </a>
      <nav class="nav-links" id="navLinks" aria-label="Main navigation">
        <a href="index">Home</a>
        <a href="properties">Properties</a>
        <a href="rent" class="active">Rent</a>
        <a href="about">About</a>
        <a href="services">Services</a>
        <a href="blog">Blog</a>
        <a href="contact">Contact</a>
      </nav>
      <div class="nav-actions">
        <a class="icon-btn" id="savedCount" href="favourites" aria-label="Saved properties">♡</a>
        <a class="btn btn-primary" href="list-property">List Your Property</a>
        <button class="icon-btn menu-toggle" id="menuToggle" aria-label="Open navigation"
          aria-expanded="false">☰</button>
      </div>
    </div>
  </header>

  <main>
    <section class="property-hero" id="propertyHero" aria-label="Featured CANDIV rental collections">
      <div class="property-hero-slides" id="propertyHeroSlides">
        <article class="property-hero-slide active" aria-hidden="false">
          <div class="container property-hero-content">
            <span class="eyebrow">Premium homes for rent</span>
            <h1>Live beautifully in a home that <span>fits your lifestyle.</span></h1>
            <p>Discover verified apartments, duplexes and private residences available for long-term rent in Nigeria's
              most desirable neighbourhoods.</p>
            <div class="hero-actions"><a href="properties" class="btn btn-primary">Explore Rentals →</a><a
                href="book-inspection" class="btn btn-outline">Book an Inspection</a></div>
          </div>
        </article>
        <article class="property-hero-slide" aria-hidden="true">
          <div class="container property-hero-content">
            <span class="eyebrow">Luxury apartment living</span>
            <h1>Refined spaces for <span>modern city living.</span></h1>
            <p>Explore elegant serviced apartments with premium finishes, secure access and exceptional amenities.</p>
            <div class="hero-actions"><a href="properties" class="btn btn-primary">View Apartments →</a><a
                href="contact" class="btn btn-outline">Speak With an Agent</a></div>
          </div>
        </article>
        <article class="property-hero-slide" aria-hidden="true">
          <div class="container property-hero-content">
            <span class="eyebrow">Executive residences</span>
            <h1>Private homes designed for <span>comfort and prestige.</span></h1>
            <p>Choose from spacious duplexes and detached homes suited to families, executives and discerning tenants.
            </p>
            <div class="hero-actions"><a href="properties" class="btn btn-primary">Discover Executive Homes →</a><a
                href="contact" class="btn btn-outline">Schedule a Private Tour</a></div>
          </div>
        </article>
        <article class="property-hero-slide" aria-hidden="true">
          <div class="container property-hero-content">
            <span class="eyebrow">Commercial rentals</span>
            <h1>Strategic spaces for <span>ambitious businesses.</span></h1>
            <p>Find offices, retail spaces and commercial properties positioned for visibility, access and business
              growth.</p>
            <div class="hero-actions"><a href="properties" class="btn btn-primary">View Commercial Rentals →</a><a
                href="contact" class="btn btn-outline">Request a Consultation</a></div>
          </div>
        </article>
        <article class="property-hero-slide" aria-hidden="true">
          <div class="container property-hero-content">
            <span class="eyebrow">Short-let collection</span>
            <h1>Flexible stays with <span>hotel-level comfort.</span></h1>
            <p>Experience fully furnished short-let apartments for business travel, holidays and temporary relocation.
            </p>
            <div class="hero-actions"><a href="properties" class="btn btn-primary">Explore Short-Lets →</a><a
                href="contact" class="btn btn-outline">Check Availability</a></div>
          </div>
        </article>
      </div>
      <div class="hero-controls" aria-label="Property hero carousel controls">
        <button class="hero-arrow" id="propertyHeroPrev" type="button" aria-label="Previous slide">←</button>
        <div class="hero-dots" id="propertyHeroDots">
          <button class="hero-dot active" type="button" aria-label="Show slide 1"></button>
          <button class="hero-dot" type="button" aria-label="Show slide 2"></button>
          <button class="hero-dot" type="button" aria-label="Show slide 3"></button>
          <button class="hero-dot" type="button" aria-label="Show slide 4"></button>
          <button class="hero-dot" type="button" aria-label="Show slide 5"></button>
        </div>
        <button class="hero-arrow" id="propertyHeroNext" type="button" aria-label="Next slide">→</button>
      </div>
    </section>

    <div class="search-shell">
      <form class="container search-bar" id="quickSearch">
        <div class="field"><label for="keyword">Keyword</label><input id="keyword" type="search"
            placeholder="Property, area or reference" /></div>
        <div class="field"><label for="location">Location</label><select id="location">
            <option value="all">All locations</option>
            <option>Owerri</option>
            <option>Abuja</option>
            <option>Lagos</option>
            <option>Port Harcourt</option>
            <option>Enugu</option>
            <option>Asaba</option>
          </select></div>
        <div class="field"><label for="type">Property type</label><select id="type">
            <option value="all">All types</option>
            <option>Duplex</option>
            <option>Apartment</option>
            <option>Land</option>
            <option>Commercial</option>
            <option>Terrace</option>
            <option>Villa</option>
          </select></div>
        <div class="field"><label for="status">Purpose</label><select id="status">
            <option value="For Rent" selected>For Rent</option>
          </select></div>
        <button class="search-button" type="submit">Search Properties</button>
      </form>
    </div>

    <section class="properties-section" id="listings">
      <div class="container">
        <div class="toolbar">
          <div><span class="eyebrow">Curated opportunities</span>
            <h2>Premium properties available for rent.</h2>
            <p><span id="resultCount"><?= count($rentals) ?></span> verified rental opportunities match your search.</p>
          </div>
          <div class="toolbar-actions">
            <select class="sort-select" id="sortSelect" aria-label="Sort properties">
              <option value="featured">Sort: Featured</option>
              <option value="price-low">Price: Low to High</option>
              <option value="price-high">Price: High to Low</option>
              <option value="newest">Newest First</option>
            </select>
            <button class="view-btn active" id="gridView" aria-label="Grid view">▦</button>
            <button class="view-btn" id="listView" aria-label="List view">☷</button>
          </div>
        </div>

        <div class="content-grid">
          <aside class="filter-panel" aria-label="Property filters">
            <h3>Refine Search</h3>
            <div class="filter-group">
              <h4>Property status</h4><label class="checkbox"><input type="checkbox" name="purpose" value="For Rent"
                  checked /> For Rent</label>
            </div>
            <div class="filter-group">
              <h4>Bedrooms</h4><select id="bedrooms">
                <option value="all">Any bedrooms</option>
                <option value="selfcon">Self-Con</option>
                <option value="1">1 Bedroom</option>
                <option value="2">2+ Bedrooms</option>
                <option value="3">3+ Bedrooms</option>
                <option value="4">4+ Bedrooms</option>
                <option value="5">5+ Bedrooms</option>
              </select>
            </div>
            <div class="filter-group">
              <h4>Maximum price</h4><select id="maxPrice">
                <option value="all">Any price</option>
                <option value="5000000">₦5 million</option>
                <option value="10000000">₦10 million</option>
                <option value="20000000">₦20 million</option>
                <option value="30000000">₦30 million</option>
              </select>
            </div>
            <div class="filter-group">
              <h4>Property type</h4><label class="checkbox"><input type="checkbox" name="sideType" value="Duplex" />
                Duplex</label><label class="checkbox"><input type="checkbox" name="sideType" value="Apartment" />
                Apartment</label><label class="checkbox"><input type="checkbox" name="sideType" value="Terrace" />
                Terrace</label><label class="checkbox"><input type="checkbox" name="sideType" value="Commercial" />
                Commercial</label>
            </div>
            <button class="filter-reset" type="button" id="resetFilters">Reset Filters</button>
          </aside>

          <div>
            <div class="properties-grid" id="propertiesGrid">
              <?php if (!empty($rentals)): ?>
                <?php foreach ($rentals as $idx => $p): ?>
                  <?php
                    $order = 100 - $idx;
                    $loc = strtolower($p['location'] ?? '');
                    $locTag = 'Owerri';
                    if (str_contains($loc, 'abuja')) $locTag = 'Abuja';
                    elseif (str_contains($loc, 'lagos')) $locTag = 'Lagos';
                    elseif (str_contains($loc, 'port harcourt')) $locTag = 'Port Harcourt';
                    elseif (str_contains($loc, 'enugu')) $locTag = 'Enugu';
                    elseif (str_contains($loc, 'asaba')) $locTag = 'Asaba';

                    $typeTag = ucfirst($p['property_type'] ?? 'Apartment');
                    $bedsRaw = strtolower((string)($p['bedrooms'] ?? '0'));
                    $bedsData = ($bedsRaw === 'self-con' || $bedsRaw === 'selfcon') ? 'selfcon' : (int)$bedsRaw;

                    $features = [];
                    if (!empty($p['bedrooms'])) $features[] = h($p['bedrooms']) . ' Beds';
                    if (!empty($p['bathrooms'])) $features[] = (int)$p['bathrooms'] . ' Baths';
                    if (!empty($p['plots'])) $features[] = (float)$p['plots'] . ' Plots';
                    if (!empty($p['title_document'])) $features[] = h($p['title_document']);
                    if (empty($features)) $features[] = 'Serviced';
                  ?>
                  <article class="property-card"
                    data-title="<?= h($p['title']) ?>"
                    data-location="<?= h($locTag) ?>"
                    data-type="<?= h($typeTag) ?>"
                    data-status="For Rent"
                    data-price="<?= (float)$p['price'] ?>"
                    data-beds="<?= h($bedsData) ?>"
                    data-order="<?= $order ?>">
                    <div class="property-media">
                      <img src="<?= h($p['cover_image'] ?: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=86') ?>"
                           alt="<?= h($p['title']) ?>"
                           loading="lazy"
                           onerror="this.src='https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=86'" />
                      <span class="badge">For Rent</span>
                      <?php if (!empty($p['featured'])): ?>
                        <span class="verified" style="background:var(--gold);color:var(--navy);font-weight:700;">★ Featured</span>
                      <?php else: ?>
                        <span class="verified">✓ Verified</span>
                      <?php endif; ?>
                      <button class="save-btn" aria-label="Save property" data-ref="<?= h($p['reference_no']) ?>">♡</button>
                    </div>
                    <div class="property-body">
                      <div class="property-topline">
                        <div class="property-price">₦<?= number_format((float)$p['price']) ?> / yr</div>
                        <span class="property-type"><?= h(ucfirst($p['property_type'])) ?></span>
                      </div>
                      <h3><?= h($p['title']) ?></h3>
                      <div class="property-location"><i class="bi bi-geo-alt"></i> <?= h($p['location']) ?><?= !empty($p['state']) ? ', ' . h($p['state']) : '' ?></div>
                      <div class="property-features">
                        <?php foreach ($features as $feat): ?>
                          <span><?= $feat ?></span>
                        <?php endforeach; ?>
                      </div>
                      <div class="property-footer">
                        <a href="property-details?id=<?= $p['id'] ?>">View Details &rarr;</a>
                        <span>Ref: <?= h($p['reference_no']) ?></span>
                      </div>
                    </div>
                  </article>
                <?php endforeach; ?>
              <?php endif; ?>
              <div class="empty-state <?= empty($rentals) ? 'show' : '' ?>" id="emptyState">
                <h3>No rental properties found.</h3>
                <p>No listings currently match your criteria. Contact our advisory desk or check back soon.</p>
              </div>
            </div>
            <div class="pagination"><button class="active">1</button><button>2</button><button>3</button><button
                aria-label="Next page">→</button></div>
          </div>
        </div>
      </div>
    </section>


    <section class="buy-guide">
      <div class="container">
        <div class="section-heading center"><span class="eyebrow">A simpler rental journey</span>
          <h2>Find and secure your next home with confidence.</h2>
          <p>Our consultants guide you from property selection through inspection, tenancy review and move-in.</p>
        </div>
        <div class="guide-grid">
          <article><span>01</span>
            <h3>Share Your Requirements</h3>
            <p>Tell us your preferred location, property type, budget and move-in timeline.</p>
          </article>
          <article><span>02</span>
            <h3>Review Verified Options</h3>
            <p>Receive a focused shortlist of suitable homes with clear rental terms.</p>
          </article>
          <article><span>03</span>
            <h3>Inspect the Property</h3>
            <p>Tour selected properties with a professional CANDIV consultant.</p>
          </article>
          <article><span>04</span>
            <h3>Complete Your Tenancy</h3>
            <p>Review documentation, confirm payments and move into your new space.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="buyer-assurance">
      <div class="container assurance-grid">
        <div><span class="eyebrow">Rent with confidence</span>
          <div class="section-heading">
            <h2>Professional support before you sign.</h2>
            <p>We help tenants understand the property, neighbourhood, payment structure and tenancy requirements before
              committing.</p>
          </div>
          <div class="assurance-list">
            <div class="assurance-item"><span>✓</span>
              <div><strong>Verified rental information</strong>
                <p>Clear property details, rental terms and documentation status.</p>
              </div>
            </div>
            <div class="assurance-item"><span>✓</span>
              <div><strong>Transparent payment guidance</strong>
                <p>Understand rent, service charges, agency fees and other applicable costs.</p>
              </div>
            </div>
            <div class="assurance-item"><span>✓</span>
              <div><strong>Private inspection support</strong>
                <p>Convenient viewing arrangements with a dedicated property consultant.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="assurance-image"><img
            src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1200&q=86"
            alt="Luxury rental apartment interior" /></div>
      </div>
    </section>

    <section class="cta">
      <div class="container cta-box">
        <h2>Ready to rent your next property?</h2><a href="properties" class="btn btn-primary">Begin Your Rental
          Search</a>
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
          <li><a href="properties">Buy a Property</a></li>
          <li><a href="rent">Rent a Property</a></li>
          <li><a href="properties">Locations</a></li>
        </ul>
      </div>
      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="about">About CANDIV</a></li>
          <li><a href="services">Our Services</a></li>
          <li><a href="book-inspection">Book Inspection</a></li>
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
    const grid = document.getElementById('propertiesGrid');
    const allCards = [...document.querySelectorAll('.property-card')];
    allCards.filter(card => card.dataset.status !== 'For Rent').forEach(card => card.remove());
    let cards = [...document.querySelectorAll('.property-card')];
    const emptyState = document.getElementById('emptyState');
    const resultCount = document.getElementById('resultCount');
    const buyPageOnly = true;

    const propertyHero = document.getElementById('propertyHero');
    const heroSlides = [...document.querySelectorAll('.property-hero-slide')];
    const heroDots = [...document.querySelectorAll('.hero-dot')];
    const currentSlideLabel = document.getElementById('currentSlide');
    let heroIndex = 0;
    let heroTimer;
    let touchStartX = 0;

    function showHeroSlide(index) {
      heroIndex = (index + heroSlides.length) % heroSlides.length;
      heroSlides.forEach((slide, position) => {
        const active = position === heroIndex;
        slide.classList.toggle('active', active);
        slide.setAttribute('aria-hidden', String(!active));
      });
      heroDots.forEach((dot, position) => {
        dot.classList.toggle('active', position === heroIndex);
        if (position === heroIndex) {
          dot.style.animation = 'none';
          void dot.offsetWidth;
          dot.style.animation = '';
        }
      });
      currentSlideLabel.textContent = String(heroIndex + 1).padStart(2, '0');
    }

    function startHeroCarousel() {
      clearInterval(heroTimer);
      heroTimer = setInterval(() => showHeroSlide(heroIndex + 1), 6000);
    }

    document.getElementById('propertyHeroPrev').addEventListener('click', () => { showHeroSlide(heroIndex - 1); startHeroCarousel(); });
    document.getElementById('propertyHeroNext').addEventListener('click', () => { showHeroSlide(heroIndex + 1); startHeroCarousel(); });
    heroDots.forEach((dot, index) => dot.addEventListener('click', () => { showHeroSlide(index); startHeroCarousel(); }));
    propertyHero.addEventListener('mouseenter', () => clearInterval(heroTimer));
    propertyHero.addEventListener('mouseleave', startHeroCarousel);
    propertyHero.addEventListener('touchstart', event => { touchStartX = event.changedTouches[0].clientX; }, { passive: true });
    propertyHero.addEventListener('touchend', event => {
      const distance = event.changedTouches[0].clientX - touchStartX;
      if (Math.abs(distance) > 50) showHeroSlide(heroIndex + (distance < 0 ? 1 : -1));
      startHeroCarousel();
    }, { passive: true });
    document.addEventListener('keydown', event => {
      if (event.key === 'ArrowLeft') { showHeroSlide(heroIndex - 1); startHeroCarousel(); }
      if (event.key === 'ArrowRight') { showHeroSlide(heroIndex + 1); startHeroCarousel(); }
    });
    startHeroCarousel();

    window.addEventListener('scroll', () => {
      header.classList.toggle('scrolled', window.scrollY > 45);
      backTop.classList.toggle('visible', window.scrollY > 650);
    });

    menuToggle.addEventListener('click', () => {
      const open = navLinks.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', String(open));
      menuToggle.textContent = open ? '✕' : '☰';
    });

    document.querySelectorAll('.nav-links a').forEach(link => link.addEventListener('click', () => {
      navLinks.classList.remove('open');
      menuToggle.setAttribute('aria-expanded', 'false');
      menuToggle.textContent = '☰';
    }));

    backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    document.getElementById('year').textContent = new Date().getFullYear();

    function bindSaveButtons() {
      const saved = JSON.parse(localStorage.getItem('candivSavedPropertyRefs') || '[]');
      const savedCount = document.getElementById('savedCount');
      const updateSavedCount = () => { if (savedCount) savedCount.textContent = saved.length ? `♥ ${saved.length}` : '♡'; };
      cards.forEach(card => {
        const button = card.querySelector('.save-btn');
        const refSpan = card.querySelector('.property-footer span');
        const ref = button?.dataset.ref || (refSpan ? refSpan.textContent.replace('Ref: ', '').trim() : '');
        if (!button || !ref) return;
        if (saved.includes(ref)) { button.classList.add('saved'); button.textContent = '♥'; }
        button.onclick = (e) => {
          e.stopPropagation();
          const position = saved.indexOf(ref);
          if (position >= 0) saved.splice(position, 1); else saved.push(ref);
          localStorage.setItem('candivSavedPropertyRefs', JSON.stringify(saved));
          button.classList.toggle('saved');
          button.textContent = button.classList.contains('saved') ? '♥' : '♡';
          updateSavedCount();
        };
      });
      updateSavedCount();
    }
    bindSaveButtons();

    function applyFilters() {
      const keyword = document.getElementById('keyword').value.trim().toLowerCase();
      const location = document.getElementById('location').value;
      const type = document.getElementById('type').value;
      const status = document.getElementById('status').value;
      const bedrooms = document.getElementById('bedrooms').value;
      const maxPrice = document.getElementById('maxPrice').value;
      const selectedPurposes = [...document.querySelectorAll('input[name="purpose"]:checked')].map(input => input.value);
      const selectedTypes = [...document.querySelectorAll('input[name="sideType"]:checked')].map(input => input.value);
      let visible = 0;

      cards.forEach(card => {
        const text = `${card.dataset.title} ${card.dataset.location} ${card.dataset.type} ${card.textContent}`.toLowerCase();
        const matchKeyword = !keyword || text.includes(keyword);
        const matchLocation = location === 'all' || card.dataset.location === location;
        const matchType = type === 'all' || card.dataset.type === type;
        const matchStatus = status === 'all' || card.dataset.status === status;
        const matchBeds = bedrooms === 'all' || (bedrooms === 'selfcon' ? card.dataset.beds === 'selfcon' : bedrooms === '1' ? card.dataset.beds === '1' : Number(card.dataset.beds) >= Number(bedrooms));
        const matchPrice = maxPrice === 'all' || Number(card.dataset.price) <= Number(maxPrice);
        const matchPurposeSide = !selectedPurposes.length || selectedPurposes.includes(card.dataset.status);
        const matchTypeSide = !selectedTypes.length || selectedTypes.includes(card.dataset.type);
        const show = matchKeyword && matchLocation && matchType && matchStatus && matchBeds && matchPrice && matchPurposeSide && matchTypeSide;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
      });
      resultCount.textContent = visible;
      emptyState.classList.toggle('show', visible === 0);
    }

    document.getElementById('quickSearch').addEventListener('submit', event => { event.preventDefault(); applyFilters(); });
    document.querySelectorAll('.filter-panel input, .filter-panel select').forEach(control => control.addEventListener('change', applyFilters));
    document.getElementById('resetFilters').addEventListener('click', () => {
      document.getElementById('quickSearch').reset();
      document.querySelectorAll('.filter-panel input').forEach(input => input.checked = false);
      document.querySelectorAll('.filter-panel select').forEach(select => select.value = 'all');
      applyFilters();
    });

    document.getElementById('sortSelect').addEventListener('change', event => {
      const sorted = [...cards].sort((a, b) => {
        if (event.target.value === 'price-low') return Number(a.dataset.price) - Number(b.dataset.price);
        if (event.target.value === 'price-high') return Number(b.dataset.price) - Number(a.dataset.price);
        if (event.target.value === 'newest') return Number(b.dataset.order) - Number(a.dataset.order);
        return Number(b.dataset.order) - Number(a.dataset.order);
      });
      sorted.forEach(card => grid.insertBefore(card, emptyState));
    });

    document.getElementById('gridView').addEventListener('click', () => {
      grid.classList.remove('list-view');
      document.getElementById('gridView').classList.add('active');
      document.getElementById('listView').classList.remove('active');
    });
    document.getElementById('listView').addEventListener('click', () => {
      grid.classList.add('list-view');
      document.getElementById('listView').classList.add('active');
      document.getElementById('gridView').classList.remove('active');
    });

    document.getElementById('newsletter').addEventListener('submit', event => {
      event.preventDefault();
      const button = event.currentTarget.querySelector('button');
      button.textContent = '✓';
      event.currentTarget.reset();
      setTimeout(() => button.textContent = '→', 1800);
    });

    function escapeHtmlRent(v) { return String(v ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c])); }
    async function loadDatabaseRentals() {
      try {
        const res = await fetch('api/properties.php?listing=rent', { headers: { Accept: 'application/json' } });
        if (!res.ok) throw new Error('Fetch failed');
        const data = await res.json();
        if (data.ok && Array.isArray(data.properties)) {
          // Clear current cards to ensure pure real-time data from database
          grid.querySelectorAll('.property-card').forEach(el => el.remove());

          if (data.properties.length > 0) {
            data.properties.forEach((p, idx) => {
              const art = document.createElement('article');
              art.className = 'property-card';
              art.dataset.title = p.title || '';
              const loc = (p.location || '').toLowerCase();
              art.dataset.location = loc.includes('owerri') ? 'Owerri' : loc.includes('abuja') ? 'Abuja' : loc.includes('lagos') ? 'Lagos' : loc.includes('port harcourt') ? 'Port Harcourt' : loc.includes('enugu') ? 'Enugu' : loc.includes('asaba') ? 'Asaba' : 'Owerri';
              art.dataset.type = p.property_type === 'apartment' ? 'Apartment' : p.property_type === 'commercial' ? 'Commercial' : p.property_type === 'land' ? 'Land' : 'Duplex';
              art.dataset.status = 'For Rent';
              art.dataset.price = Number(p.price || 0);
              const b = String(p.bedrooms || '0').toLowerCase();
              art.dataset.beds = (b === 'self-con' || b === 'selfcon') ? 'selfcon' : (parseInt(b, 10) || 0);
              art.dataset.order = 100 - idx;

              const f = [];
              if (p.bedrooms) f.push(`${escapeHtmlRent(p.bedrooms)} Beds`);
              if (p.bathrooms) f.push(`${Number(p.bathrooms)} Baths`);
              if (p.plots) f.push(`${Number(p.plots)} Plots`);
              if (p.title_document) f.push(escapeHtmlRent(p.title_document));
              if (f.length === 0) f.push('Serviced');

              art.innerHTML = `
                <div class="property-media">
                  <img src="${escapeHtmlRent(p.cover_image || 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=86')}" alt="${escapeHtmlRent(p.title)}" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=86'" />
                  <span class="badge">For Rent</span>
                  ${Number(p.featured) === 1 ? '<span class="verified" style="background:var(--gold);color:var(--navy);font-weight:700;">★ Featured</span>' : '<span class="verified">✓ Verified</span>'}
                  <button class="save-btn" aria-label="Save property" data-ref="${escapeHtmlRent(p.reference_no)}">♡</button>
                </div>
                <div class="property-body">
                  <div class="property-topline">
                    <div class="property-price">₦${Number(p.price).toLocaleString('en-NG')} / yr</div>
                    <span class="property-type">${escapeHtmlRent(p.property_type)}</span>
                  </div>
                  <h3>${escapeHtmlRent(p.title)}</h3>
                  <div class="property-location"><i class="bi bi-geo-alt"></i> ${escapeHtmlRent(p.location)}${p.state ? ', ' + escapeHtmlRent(p.state) : ''}</div>
                  <div class="property-features">${f.map(x => `<span>${x}</span>`).join('')}</div>
                  <div class="property-footer">
                    <a href="property-details?id=${encodeURIComponent(p.id)}">View Details →</a>
                    <span>Ref: ${escapeHtmlRent(p.reference_no)}</span>
                  </div>
                </div>
              `;
              grid.insertBefore(art, emptyState);
            });
          }

          cards = [...grid.querySelectorAll('.property-card')];
          bindSaveButtons();
          applyFilters();
        }
      } catch (err) {
        console.warn('Could not load rentals from database:', err);
      }
    }
    loadDatabaseRentals();
  </script>
</body>

</html>