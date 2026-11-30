<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';

function h($v): string {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>List Your Property | CANDIV Real Estate</title>
  <meta name="description" content="List your house, apartment, commercial property, or land with CANDIV Real Estate. Verified listings, premium buyer reach, and secure transaction coordination in Nigeria.">
  <meta name="theme-color" content="#071722">
  <link rel="icon" type="image/png" href="img/candivlogo.png">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    :root {
      --navy: #071722;
      --navy-light: #0d2636;
      --gold: #d6b46a;
      --gold-light: #f1d69a;
      --cream: #f7f4ed;
      --paper: #fcfbf8;
      --ink: #17242d;
      --muted: #6d7a82;
      --line: #dfe3e4;
      --radius: 8px;
      --shadow: 0 16px 45px rgba(7, 23, 34, 0.08);
      --transition: all 0.25s ease;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--paper);
      color: var(--ink);
      line-height: 1.6;
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    .container {
      width: min(1200px, calc(100% - 40px));
      margin: 0 auto;
    }

    /* HEADER */
    .header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
      background: rgba(7, 23, 34, 0.98);
      backdrop-filter: blur(14px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      transition: var(--transition);
    }

    .nav {
      height: 84px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }

    .brand {
      display: flex;
      flex-direction: column;
      color: #fff;
      font-family: 'Cormorant Garamond', serif;
      font-size: 26px;
      letter-spacing: 3px;
      font-weight: 700;
      line-height: 1;
    }

    .brand small {
      color: var(--gold-light);
      font-family: 'DM Sans', sans-serif;
      font-size: 9px;
      letter-spacing: 3px;
      margin-top: 4px;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 26px;
      list-style: none;
    }

    .nav-links a {
      color: rgba(255, 255, 255, 0.82);
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      transition: var(--transition);
      position: relative;
      padding: 6px 0;
    }

    .nav-links a:hover,
    .nav-links a.active {
      color: var(--gold);
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .btn-gold {
      background: var(--gold);
      color: var(--navy);
      font-weight: 700;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 1px;
      padding: 12px 20px;
      border-radius: 4px;
      border: 1px solid var(--gold);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      transition: var(--transition);
    }

    .btn-gold:hover {
      background: #c5a359;
      color: #fff;
    }

    .menu-toggle {
      display: none;
      background: transparent;
      border: 0;
      color: #fff;
      font-size: 24px;
      cursor: pointer;
    }

    /* HERO */
    .hero {
      padding: 140px 0 60px;
      background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
      color: #fff;
      position: relative;
    }

    .hero-eyebrow {
      color: var(--gold);
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 2px;
      font-weight: 700;
      margin-bottom: 12px;
      display: block;
    }

    .hero h1 {
      font-family: 'Cormorant Garamond', serif;
      font-size: clamp(2.4rem, 4.5vw, 3.6rem);
      line-height: 1.15;
      margin-bottom: 16px;
      max-width: 820px;
    }

    .hero p {
      color: rgba(255, 255, 255, 0.78);
      font-size: 1.05rem;
      max-width: 700px;
      line-height: 1.7;
    }

    /* TRUST WORKFLOW STRIP */
    .workflow-strip {
      background: var(--cream);
      border-bottom: 1px solid var(--line);
      padding: 40px 0;
    }

    .workflow-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 30px;
    }

    .workflow-card {
      display: flex;
      align-items: flex-start;
      gap: 16px;
      background: #fff;
      padding: 24px;
      border-radius: var(--radius);
      border: 1px solid rgba(0, 0, 0, 0.05);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
    }

    .workflow-step {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: var(--navy);
      color: var(--gold);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 18px;
      font-family: 'Cormorant Garamond', serif;
      flex-shrink: 0;
    }

    .workflow-card h3 {
      font-size: 1rem;
      font-weight: 700;
      margin-bottom: 4px;
      color: var(--navy);
    }

    .workflow-card p {
      font-size: 0.85rem;
      color: var(--muted);
      line-height: 1.5;
    }

    /* MAIN FORM SECTION */
    .form-section {
      padding: 60px 0 100px;
    }

    .form-wrapper {
      background: #fff;
      border-radius: 12px;
      border: 1px solid var(--line);
      box-shadow: var(--shadow);
      padding: 45px;
      max-width: 960px;
      margin: 0 auto;
    }

    .section-title-wrap {
      margin-bottom: 35px;
      padding-bottom: 20px;
      border-bottom: 1px solid var(--line);
    }

    .section-title-wrap h2 {
      font-family: 'Cormorant Garamond', serif;
      font-size: 2rem;
      color: var(--navy);
      margin-bottom: 6px;
    }

    .section-title-wrap p {
      color: var(--muted);
      font-size: 0.95rem;
    }

    /* FORM GRID & FIELDS */
    .form-group-title {
      font-size: 1.15rem;
      font-weight: 700;
      color: var(--navy);
      margin: 32px 0 18px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .form-group-title i {
      color: var(--gold);
    }

    .field-grid-2 {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }

    .field-grid-3 {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      display: block;
      font-size: 0.88rem;
      font-weight: 600;
      color: var(--navy);
      margin-bottom: 8px;
    }

    label span.req {
      color: #c93b2b;
    }

    input[type="text"],
    input[type="number"],
    input[type="tel"],
    input[type="email"],
    select,
    textarea {
      width: 100%;
      padding: 13px 16px;
      border: 1px solid var(--line);
      border-radius: var(--radius);
      font-family: 'DM Sans', sans-serif;
      font-size: 0.95rem;
      color: var(--ink);
      background: #fff;
      transition: var(--transition);
    }

    input:focus,
    select:focus,
    textarea:focus {
      outline: none;
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(214, 180, 106, 0.2);
    }

    textarea {
      resize: vertical;
      min-height: 120px;
    }

    .field-hint {
      font-size: 0.78rem;
      color: var(--muted);
      margin-top: 5px;
      display: block;
    }

    /* ROLE / TYPE PILL SELECTORS */
    .pill-selector {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }

    .pill-radio {
      position: relative;
      cursor: pointer;
    }

    .pill-radio input {
      position: absolute;
      opacity: 0;
      pointer-events: none;
    }

    .pill-label {
      display: inline-block;
      padding: 11px 20px;
      background: var(--cream);
      border: 1px solid var(--line);
      border-radius: 6px;
      font-size: 0.9rem;
      font-weight: 600;
      color: var(--navy);
      transition: var(--transition);
      user-select: none;
    }

    .pill-radio input:checked + .pill-label {
      background: var(--navy);
      color: var(--gold);
      border-color: var(--navy);
      box-shadow: 0 4px 12px rgba(7, 23, 34, 0.15);
    }

    /* UPLOAD DROPZONES */
    .dropzone-box {
      border: 2px dashed #cbd2d5;
      border-radius: var(--radius);
      padding: 30px 20px;
      text-align: center;
      background: #fafbfc;
      cursor: pointer;
      transition: var(--transition);
      position: relative;
    }

    .dropzone-box:hover,
    .dropzone-box.dragover {
      border-color: var(--gold);
      background: #fffdf8;
    }

    .dropzone-icon {
      font-size: 36px;
      color: var(--gold);
      margin-bottom: 8px;
    }

    .dropzone-text {
      font-size: 0.9rem;
      font-weight: 600;
      color: var(--navy);
      margin-bottom: 4px;
    }

    .dropzone-hint {
      font-size: 0.78rem;
      color: var(--muted);
    }

    .dropzone-file-input {
      position: absolute;
      inset: 0;
      opacity: 0;
      cursor: pointer;
      width: 100%;
      height: 100%;
    }

    /* IMAGE PREVIEWS */
    .preview-container {
      margin-top: 15px;
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }

    .preview-thumb {
      width: 100px;
      height: 80px;
      border-radius: 6px;
      object-fit: cover;
      border: 1px solid var(--line);
    }

    /* VERIFICATION NOTICE BOX */
    .verify-notice {
      background: #fff8e6;
      border: 1px solid #fae1a0;
      border-radius: var(--radius);
      padding: 20px;
      margin: 30px 0;
      display: flex;
      gap: 16px;
      align-items: flex-start;
    }

    .verify-notice i {
      font-size: 24px;
      color: #b8860b;
      flex-shrink: 0;
      margin-top: 2px;
    }

    .verify-notice h4 {
      font-size: 0.95rem;
      font-weight: 700;
      color: #7d5b03;
      margin-bottom: 4px;
    }

    .verify-notice p {
      font-size: 0.85rem;
      color: #634a06;
      line-height: 1.5;
    }

    .checkbox-group {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      margin: 25px 0 35px;
    }

    .checkbox-group input {
      margin-top: 4px;
      width: 18px;
      height: 18px;
      accent-color: var(--navy);
      cursor: pointer;
    }

    .checkbox-group label {
      font-size: 0.88rem;
      font-weight: 500;
      color: var(--ink);
      line-height: 1.5;
      cursor: pointer;
    }

    .submit-btn-wrap {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .btn-submit {
      width: 100%;
      background: var(--navy);
      color: var(--gold);
      border: 1px solid var(--navy);
      padding: 16px;
      font-size: 1rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      border-radius: 6px;
      cursor: pointer;
      transition: var(--transition);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .btn-submit:hover:not(:disabled) {
      background: #0d2636;
      color: #fff;
    }

    .btn-submit:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }

    /* SUCCESS MODAL / CARD */
    .success-card {
      display: none;
      background: #f7faf7;
      border: 2px solid #3bb75e;
      border-radius: 12px;
      padding: 40px;
      text-align: center;
      margin-top: 25px;
    }

    .success-card.active {
      display: block;
      animation: fadeIn 0.4s ease;
    }

    .success-icon {
      width: 68px;
      height: 68px;
      background: #3bb75e;
      color: #fff;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 32px;
      margin-bottom: 20px;
    }

    .success-card h3 {
      font-family: 'Cormorant Garamond', serif;
      font-size: 2.2rem;
      color: var(--navy);
      margin-bottom: 10px;
    }

    .success-card p {
      font-size: 1rem;
      color: var(--ink);
      max-width: 650px;
      margin: 0 auto 20px;
      line-height: 1.6;
    }

    .ref-code-box {
      display: inline-block;
      background: #fff;
      border: 1px solid #c8e6cb;
      padding: 12px 24px;
      border-radius: 6px;
      font-family: monospace;
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--navy);
      letter-spacing: 2px;
      margin-bottom: 24px;
    }

    .success-actions {
      display: flex;
      justify-content: center;
      gap: 14px;
      flex-wrap: wrap;
    }

    /* FOOTER */
    .footer {
      background: var(--navy);
      color: rgba(255, 255, 255, 0.78);
      padding: 60px 0 30px;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 40px;
      margin-bottom: 40px;
    }

    .footer h4 {
      color: #fff;
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 1.2px;
      margin-bottom: 18px;
    }

    .footer ul {
      list-style: none;
    }

    .footer ul li {
      margin-bottom: 10px;
    }

    .footer ul a {
      color: rgba(255, 255, 255, 0.7);
      font-size: 0.88rem;
      transition: var(--transition);
    }

    .footer ul a:hover {
      color: var(--gold);
    }

    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding-top: 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 0.82rem;
      color: rgba(255, 255, 255, 0.5);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 900px) {
      .workflow-grid {
        grid-template-columns: 1fr;
      }
      .field-grid-2,
      .field-grid-3 {
        grid-template-columns: 1fr;
      }
      .footer-grid {
        grid-template-columns: 1fr 1fr;
      }
      .form-wrapper {
        padding: 25px;
      }
      .nav-links {
        display: none;
        position: absolute;
        top: 84px;
        left: 0;
        right: 0;
        z-index: 1100;
        flex-direction: column;
        align-items: flex-start;
        gap: 0;
        background: #071722;
        padding: 16px 22px 28px;
      }
      .nav-links.open {
        display: flex;
      }
      .nav-links a {
        display: block;
        width: 100%;
        padding: 14px 0;
      }
      .nav-actions .btn-gold {
        display: none;
      }
      .menu-toggle {
        display: block;
      }
    }
  </style>
</head>

<body>

  <!-- HEADER -->
  <header class="header">
    <div class="container nav">
      <a href="index" class="brand">
        CANDIV
        <small>REAL ESTATE</small>
      </a>

      <nav class="nav-links">
        <a href="index">Home</a>
        <a href="properties">Properties</a>
        <a href="rent">Rent</a>
        <a href="land">Land</a>
        <a href="about">About</a>
        <a href="services">Services</a>
        <a href="blog">Blog</a>
        <a href="contact">Contact</a>
      </nav>

      <div class="nav-actions">
        <a href="list-property" class="btn-gold"><i class="bi bi-plus-circle-fill"></i> List Property</a>
        <button class="menu-toggle" id="menuToggle" type="button" aria-label="Open navigation" aria-expanded="false">☰</button>
      </div>
    </div>
  </header>

  <!-- HERO -->
  <section class="hero">
    <div class="container">
      <span class="hero-eyebrow"><i class="bi bi-shield-check"></i> Verified Property Placement</span>
      <h1>List Your Property with CANDIV Real Estate</h1>
      <p>Connect your residential, commercial, or land asset directly with pre-screened investors, executive tenants, and diaspora buyers. Every listing undergoes professional legal verification before being broadcast live.</p>
    </div>
  </section>

  <!-- HOW IT WORKS STRIP -->
  <section class="workflow-strip">
    <div class="container">
      <div class="workflow-grid">
        <div class="workflow-card">
          <div class="workflow-step">1</div>
          <div>
            <h3>Submit Details & Documents</h3>
            <p>Provide specifications, pricing, clear photographs, and specify the title documents in your possession.</p>
          </div>
        </div>

        <div class="workflow-card">
          <div class="workflow-step">2</div>
          <div>
            <h3>Administrative Verification</h3>
            <p>Our legal and survey desk verifies ownership, deed legitimacy, and coordinates to prevent disputes.</p>
          </div>
        </div>

        <div class="workflow-card">
          <div class="workflow-step">3</div>
          <div>
            <h3>Live Market Broadcast</h3>
            <p>Once approved, your listing is published across our marketplace, social channels, and investor private desks.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- LISTING FORM -->
  <section class="form-section">
    <div class="container">
      <div class="form-wrapper">

        <div class="section-title-wrap">
          <h2>Property Submission Portal</h2>
          <p>Please complete the fields below accurately. Submissions remain in a private verification queue until authenticated by a CANDIV administrator.</p>
        </div>

        <!-- SUCCESS CONFIRMATION DISPLAY -->
        <div class="success-card" id="successBox">
          <div class="success-icon"><i class="bi bi-check-lg"></i></div>
          <h3>Property Submission Received!</h3>
          <p>Thank you for listing with CANDIV Real Estate. Your property has been placed into our <strong>Administrative Verification Queue</strong>.</p>
          <div>Your Tracking Reference:</div>
          <div class="ref-code-box" id="refDisplay">CND-SUB-000000</div>
          <p style="font-size:0.9rem;color:var(--muted);">Our verification officers will review your documents and contact you within 24 business hours. Once verified and approved, your listing will display publicly on the website.</p>
          <div class="success-actions">
            <a href="properties" class="btn-gold" style="background:var(--navy);color:var(--gold);border-color:var(--navy);">Browse Live Properties</a>
            <a href="https://wa.me/2347071460320?text=Hello%20CANDIV%20Real%20Estate,%20I%20just%20submitted%20my%20property%20listing." target="_blank" class="btn-gold" style="background:#25D366;border-color:#25D366;color:#fff;"><i class="bi bi-whatsapp"></i> Notify via WhatsApp</a>
          </div>
        </div>

        <!-- SUBMISSION FORM -->
        <form id="propertySubmitForm" enctype="multipart/form-data">

          <!-- 1. Owner / Submitter Type -->
          <div class="form-group-title">
            <i class="bi bi-person-badge-fill"></i> 1. Submitter Role & Information
          </div>

          <div class="form-group">
            <label>I am listing this property as a: <span class="req">*</span></label>
            <div class="pill-selector">
              <label class="pill-radio">
                <input type="radio" name="owner_type" value="owner" checked>
                <span class="pill-label">Property Owner</span>
              </label>
              <label class="pill-radio">
                <input type="radio" name="owner_type" value="agent">
                <span class="pill-label">Licensed Agent / Broker</span>
              </label>
              <label class="pill-radio">
                <input type="radio" name="owner_type" value="developer">
                <span class="pill-label">Estate Developer</span>
              </label>
            </div>
          </div>

          <div class="field-grid-3">
            <div class="form-group">
              <label for="owner_name">Your Full Name <span class="req">*</span></label>
              <input type="text" id="owner_name" name="owner_name" placeholder="e.g. Chief Emeka Okoro" required>
            </div>
            <div class="form-group">
              <label for="owner_phone">Phone / WhatsApp Number <span class="req">*</span></label>
              <input type="tel" id="owner_phone" name="owner_phone" placeholder="e.g. +234 803 123 4567" required>
              <span class="field-hint">Used for deed and owner verification.</span>
            </div>
            <div class="form-group">
              <label for="owner_email">Email Address</label>
              <input type="email" id="owner_email" name="owner_email" placeholder="e.g. emeka@example.com">
            </div>
          </div>

          <!-- 2. Property Type & Pricing -->
          <div class="form-group-title">
            <i class="bi bi-building-check"></i> 2. Property Classification & Price
          </div>

          <div class="field-grid-2">
            <div class="form-group">
              <label>Property Category <span class="req">*</span></label>
              <div class="pill-selector">
                <label class="pill-radio">
                  <input type="radio" name="property_type" value="building" checked>
                  <span class="pill-label">Building / House</span>
                </label>
                <label class="pill-radio">
                  <input type="radio" name="property_type" value="apartment">
                  <span class="pill-label">Apartment</span>
                </label>
                <label class="pill-radio">
                  <input type="radio" name="property_type" value="land">
                  <span class="pill-label">Land Parcel</span>
                </label>
                <label class="pill-radio">
                  <input type="radio" name="property_type" value="commercial">
                  <span class="pill-label">Commercial</span>
                </label>
              </div>
            </div>

            <div class="form-group">
              <label>Listing Purpose <span class="req">*</span></label>
              <div class="pill-selector">
                <label class="pill-radio">
                  <input type="radio" name="purpose" value="sale" checked>
                  <span class="pill-label">For Sale</span>
                </label>
                <label class="pill-radio">
                  <input type="radio" name="purpose" value="rent">
                  <span class="pill-label">For Rent / Lease</span>
                </label>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label for="title">Property Title / Headline <span class="req">*</span></label>
            <input type="text" id="title" name="title" placeholder="e.g. Luxury 5-Bedroom Fully Detached Duplex with Swimming Pool and BQ" required>
            <span class="field-hint">A clear headline attracts serious buyers and prospective tenants.</span>
          </div>

          <div class="field-grid-2">
            <div class="form-group">
              <label for="price">Asking Price (₦ Naira) <span class="req">*</span></label>
              <input type="number" id="price" name="price" placeholder="e.g. 120000000" min="1000" required>
              <span class="field-hint" id="priceFormatted">Enter amount in figures (e.g. 120000000 for ₦120,000,000).</span>
            </div>

            <div class="form-group">
              <label for="title_document">Title Document in Possession <span class="req">*</span></label>
              <select id="title_document" name="title_document" required>
                <option value="">-- Select Title Document --</option>
                <option value="Certificate of Occupancy (C of O)">Certificate of Occupancy (C of O)</option>
                <option value="Governor's Consent">Governor's Consent</option>
                <option value="Deed of Assignment & Registered Survey">Deed of Assignment & Registered Survey</option>
                <option value="Registered Survey Plan">Registered Survey Plan</option>
                <option value="Gazette / Government Excision">Gazette / Government Excision</option>
                <option value="Customary Grant / Family Allocation">Customary Grant / Family Allocation</option>
                <option value="Power of Attorney & Receipt">Power of Attorney & Receipt</option>
                <option value="Other / In Process">Other / In Process</option>
              </select>
              <span class="field-hint">Crucial for our legal search and verification.</span>
            </div>
          </div>

          <!-- 3. Location & Specifications -->
          <div class="form-group-title">
            <i class="bi bi-geo-alt-fill"></i> 3. Location & Specifications
          </div>

          <div class="field-grid-2">
            <div class="form-group">
              <label for="location">Neighborhood / Area / Street <span class="req">*</span></label>
              <input type="text" id="location" name="location" placeholder="e.g. Off World Bank Road, New Owerri" required>
            </div>

            <div class="form-group">
              <label for="state">State <span class="req">*</span></label>
              <select id="state" name="state" required>
                <option value="Imo" selected>Imo State</option>
                <option value="Lagos">Lagos State</option>
                <option value="Abuja">Abuja (FCT)</option>
                <option value="Rivers">Rivers State</option>
                <option value="Enugu">Enugu State</option>
                <option value="Anambra">Anambra State</option>
                <option value="Abia">Abia State</option>
                <option value="Delta">Delta State</option>
                <option value="Edo">Edo State</option>
                <option value="Other">Other State</option>
              </select>
            </div>
          </div>

          <div class="field-grid-3">
            <div class="form-group">
              <label for="bedrooms">Bedrooms</label>
              <input type="number" id="bedrooms" name="bedrooms" placeholder="e.g. 4" min="0" max="50">
              <span class="field-hint">Leave blank or 0 for Land.</span>
            </div>

            <div class="form-group">
              <label for="bathrooms">Bathrooms / Toilets</label>
              <input type="number" id="bathrooms" name="bathrooms" placeholder="e.g. 5" min="0" max="50">
            </div>

            <div class="form-group">
              <label for="plots">Land Size (Plots / Acre)</label>
              <input type="number" step="0.1" id="plots" name="plots" placeholder="e.g. 1.5" min="0">
              <span class="field-hint">Total plots or land area.</span>
            </div>
          </div>

          <div class="form-group">
            <label for="description">Detailed Description & Features <span class="req">*</span></label>
            <textarea id="description" name="description" placeholder="Describe the architectural design, finishing, road access, security, water supply, power, and any special amenities (e.g. CCTV, BQ, borehole, paved compound, perimeter fencing)..." required></textarea>
          </div>

          <!-- 4. Media Uploads -->
          <div class="form-group-title">
            <i class="bi bi-images"></i> 4. Property Photographs
          </div>

          <div class="field-grid-2">
            <div class="form-group">
              <label>Cover Photo (Primary Display Image)</label>
              <div class="dropzone-box" id="coverDropzone">
                <i class="bi bi-camera-fill dropzone-icon"></i>
                <div class="dropzone-text">Click or drop primary cover image</div>
                <div class="dropzone-hint">JPG, PNG, or WEBP up to 5MB</div>
                <input type="file" name="cover_image" id="cover_image" class="dropzone-file-input" accept="image/*">
              </div>
              <div class="preview-container" id="coverPreview"></div>
            </div>

            <div class="form-group">
              <label>Additional Gallery Photos</label>
              <div class="dropzone-box" id="galleryDropzone">
                <i class="bi bi-collection-fill dropzone-icon"></i>
                <div class="dropzone-text">Click or drop additional photos</div>
                <div class="dropzone-hint">Select multiple exterior, interior, compound & road photos</div>
                <input type="file" name="gallery_images[]" id="gallery_images" class="dropzone-file-input" accept="image/*" multiple>
              </div>
              <div class="preview-container" id="galleryPreview"></div>
            </div>
          </div>

          <!-- Verification Notice & Confirmation -->
          <div class="verify-notice">
            <i class="bi bi-exclamation-octagon-fill"></i>
            <div>
              <h4>Important Verification Policy</h4>
              <p>To uphold the highest trust and protect buyers from fraudulent claims, CANDIV Real Estate verifies title documents and seller identities before activating any listing. <strong>Your property will not be visible on the public website until reviewed and approved by an administrator.</strong></p>
            </div>
          </div>

          <div class="checkbox-group">
            <input type="checkbox" id="termsCheck" required>
            <label for="termsCheck">
              I confirm that I am the legal owner or authorized broker/representative of this property. The details provided are true and accurate, and I agree to allow CANDIV Real Estate's verification officers to conduct preliminary title and location inquiries.
            </label>
          </div>

          <div class="submit-btn-wrap">
            <button type="submit" class="btn-submit" id="submitBtn">
              <i class="bi bi-shield-lock-fill"></i> Submit Property for Verification
            </button>
            <div id="submitStatus" style="font-size:0.9rem;text-align:center;font-weight:600;min-height:24px;"></div>
          </div>

        </form>

      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container footer-grid">
      <div>
        <div class="brand">CANDIV<small>REAL ESTATE</small></div>
        <p style="margin-top:14px;font-size:0.9rem;line-height:1.6;">Premier property sourcing, inspections, title verification, and investment advisory in Eastern Nigeria and beyond.</p>
      </div>

      <div>
        <h4>Properties</h4>
        <ul>
          <li><a href="properties">All Listings</a></li>
          <li><a href="rent">Executive Rentals</a></li>
          <li><a href="land">Verified Land</a></li>
          <li><a href="list-property">List Your Property</a></li>
        </ul>
      </div>

      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="about">About CANDIV</a></li>
          <li><a href="services">Services</a></li>
          <li><a href="blog">Property Journal</a></li>
          <li><a href="contact">Contact & Support</a></li>
        </ul>
      </div>

      <div>
        <h4>Legal & Trust</h4>
        <ul>
          <li><a href="privacy-policy">Privacy Policy</a></li>
          <li><a href="terms">Terms of Listing</a></li>
          <li><a href="book-inspection">Book Inspection</a></li>
        </ul>
      </div>
    </div>

    <div class="container footer-bottom">
      <span>© <?= date('Y') ?> CANDIV Real Estate. All rights reserved.</span>
      <span>Owerri, Imo State, Nigeria · Verified Listings Only</span>
    </div>
  </footer>

  <script>
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.querySelector('.nav-links');
    if (menuToggle && navLinks) {
      menuToggle.addEventListener('click', () => {
        const open = navLinks.classList.toggle('open');
        menuToggle.setAttribute('aria-expanded', String(open));
        menuToggle.textContent = open ? '✕' : '☰';
      });
      navLinks.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
          navLinks.classList.remove('open');
          menuToggle.setAttribute('aria-expanded', 'false');
          menuToggle.textContent = '☰';
        });
      });
    }

    // Live price formatter
    const priceInput = document.getElementById('price');
    const priceFormatted = document.getElementById('priceFormatted');
    priceInput.addEventListener('input', () => {
      const val = parseFloat(priceInput.value);
      if (!isNaN(val) && val > 0) {
        priceFormatted.textContent = 'Formatted: ₦ ' + val.toLocaleString('en-NG');
        priceFormatted.style.color = '#1b7440';
      } else {
        priceFormatted.textContent = 'Enter amount in figures (e.g. 120000000 for ₦120,000,000).';
        priceFormatted.style.color = '';
      }
    });

    // Image previews
    const coverInput = document.getElementById('cover_image');
    const coverPreview = document.getElementById('coverPreview');
    coverInput.addEventListener('change', () => {
      coverPreview.innerHTML = '';
      const file = coverInput.files[0];
      if (file) {
        const img = document.createElement('img');
        img.className = 'preview-thumb';
        img.src = URL.createObjectURL(file);
        coverPreview.appendChild(img);
      }
    });

    const galleryInput = document.getElementById('gallery_images');
    const galleryPreview = document.getElementById('galleryPreview');
    galleryInput.addEventListener('change', () => {
      galleryPreview.innerHTML = '';
      const files = galleryInput.files;
      for (let i = 0; i < files.length; i++) {
        const img = document.createElement('img');
        img.className = 'preview-thumb';
        img.src = URL.createObjectURL(files[i]);
        galleryPreview.appendChild(img);
      }
    });

    // Handle AJAX Form Submission
    const form = document.getElementById('propertySubmitForm');
    const submitBtn = document.getElementById('submitBtn');
    const statusDiv = document.getElementById('submitStatus');
    const successBox = document.getElementById('successBox');
    const refDisplay = document.getElementById('refDisplay');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      if (!document.getElementById('termsCheck').checked) {
        statusDiv.style.color = '#c93b2b';
        statusDiv.textContent = 'Please check the agreement box before submitting.';
        return;
      }

      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Uploading & Securing Listing...';
      statusDiv.style.color = '#b8860b';
      statusDiv.textContent = 'Submitting property details and uploading images...';

      try {
        const formData = new FormData(form);
        const res = await fetch('api/list-property-submit.php', {
          method: 'POST',
          body: formData
        });

        const data = await res.json();

        if (res.ok && data.ok) {
          form.style.display = 'none';
          refDisplay.textContent = data.reference || 'CND-SUB-VERIFIED';
          successBox.classList.add('active');
          window.scrollTo({ top: successBox.offsetTop - 120, behavior: 'smooth' });
        } else {
          statusDiv.style.color = '#c93b2b';
          statusDiv.textContent = '⚠ ' + (data.message || 'Submission failed. Please check your inputs and try again.');
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<i class="bi bi-shield-lock-fill"></i> Submit Property for Verification';
        }
      } catch (err) {
        statusDiv.style.color = '#c93b2b';
        statusDiv.textContent = '⚠ Network error. Please check your internet connection and try again.';
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-shield-lock-fill"></i> Submit Property for Verification';
      }
    });
  </script>
</body>
</html>

