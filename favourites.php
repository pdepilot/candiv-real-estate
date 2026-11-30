<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <meta name="description" content="View and manage properties saved to your CANDIV Real Estate favourites list.">
  <title>Favourites | CANDIV Real Estate</title>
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
      --transition: 260ms ease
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
      text-decoration: none;
      color: inherit
    }

    button {
      font: inherit;
      cursor: pointer
    }

    img {
      display: block;
      width: 100%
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
      color: white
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

    .nav-links a:after {
      content: "";
      position: absolute;
      left: 0;
      bottom: 23px;
      width: 0;
      height: 1px;
      background: var(--gold);
      transition: var(--transition)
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
      color: var(--gold-light) !important;
      font-size: .78rem
    }

    .nav-cta {
      border: 1px solid var(--gold);
      color: white;
      padding: 12px 18px;
      text-transform: uppercase;
      font-size: .68rem;
      letter-spacing: .12em
    }

    .menu-toggle {
      display: none;
      color: white;
      background: transparent;
      border: 0;
      font-size: 1.65rem
    }

    .hero {
      padding: 165px 0 80px;
      background: linear-gradient(90deg, rgba(4, 16, 24, .97), rgba(4, 16, 24, .67)), url("https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1900&q=86") center/cover;
      color: white
    }

    .eyebrow {
      color: var(--gold-light);
      text-transform: uppercase;
      letter-spacing: .2em;
      font-size: .7rem;
      font-weight: 700
    }

    .hero h1 {
      font-size: clamp(3.5rem, 7vw, 7rem);
      margin: 12px 0 18px
    }

    .hero p {
      max-width: 690px;
      color: rgba(255, 255, 255, .72);
      font-size: 1.02rem
    }

    .main {
      padding: 80px 0 100px
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      gap: 25px;
      align-items: end;
      margin-bottom: 32px
    }

    .section-label {
      color: #9d7434;
      text-transform: uppercase;
      letter-spacing: .18em;
      font-size: .69rem;
      font-weight: 700
    }

    .section-title {
      font-size: clamp(2.5rem, 4.5vw, 4.5rem);
      margin-top: 9px
    }

    .counter {
      color: var(--muted);
      font-size: .83rem
    }

    .clear {
      border: 1px solid var(--line);
      background: white;
      padding: 11px 15px;
      text-transform: uppercase;
      font-size: .65rem;
      letter-spacing: .08em;
      font-weight: 700
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px
    }

    .card {
      background: white;
      border: 1px solid var(--line);
      overflow: hidden;
      transition: .3s
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow)
    }

    .media {
      height: 260px;
      position: relative;
      overflow: hidden
    }

    .media img {
      height: 100%;
      object-fit: cover;
      transition: .5s
    }

    .card:hover img {
      transform: scale(1.04)
    }

    .badge {
      position: absolute;
      left: 14px;
      top: 14px;
      background: var(--gold);
      color: var(--navy);
      padding: 7px 9px;
      font-size: .59rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 800
    }

    .remove {
      position: absolute;
      right: 14px;
      top: 14px;
      width: 40px;
      height: 40px;
      border: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, .94);
      font-size: 1.05rem;
      color: #8c3d3d
    }

    .body {
      padding: 21px
    }

    .meta {
      color: #9d7434;
      text-transform: uppercase;
      font-size: .62rem;
      letter-spacing: .09em;
      font-weight: 700
    }

    .body h3 {
      font-size: 1.7rem;
      margin: 9px 0 7px
    }

    .location {
      color: var(--muted);
      font-size: .8rem
    }

    .features {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      padding: 14px 0;
      margin: 14px 0;
      border-top: 1px solid var(--line);
      border-bottom: 1px solid var(--line)
    }

    .features span {
      font-size: .72rem;
      color: var(--muted)
    }

    .footer-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px
    }

    .price {
      color: #8b672e;
      font-weight: 700
    }

    .view {
      font-size: .65rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 700
    }

    .empty {
      display: none;
      text-align: center;
      padding: 75px 25px;
      background: white;
      border: 1px solid var(--line)
    }

    .empty.show {
      display: block
    }

    .empty h2 {
      font-size: 2.7rem;
      margin-bottom: 12px
    }

    .empty p {
      color: var(--muted);
      max-width: 550px;
      margin: 0 auto 25px
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: var(--navy);
      color: white;
      min-height: 48px;
      padding: 0 20px;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-size: .67rem;
      font-weight: 700
    }

    .info {
      padding: 85px 0;
      background: var(--cream)
    }

    .info-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px
    }

    .info-card {
      background: white;
      border: 1px solid var(--line);
      padding: 28px
    }

    .info-card strong {
      font-family: "Cormorant Garamond", serif;
      font-size: 2rem;
      color: #9d7434
    }

    .info-card h3 {
      font-size: 1.55rem;
      margin: 8px 0
    }

    .info-card p {
      font-size: .82rem;
      color: var(--muted)
    }

    .footer {
      background: #041018;
      color: white;
      padding: 72px 0 24px
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.4fr repeat(3, 1fr);
      gap: 42px
    }

    .footer-brand {
      font-family: "Cormorant Garamond", serif;
      font-size: 2rem;
      letter-spacing: .12em
    }

    .footer-brand small {
      display: block;
      font-family: "DM Sans";
      color: var(--gold-light);
      font-size: .58rem;
      letter-spacing: .28em
    }

    .footer p,
    .footer a,
    .footer li {
      color: rgba(255, 255, 255, .67);
      font-size: .85rem
    }

    .footer h4 {
      color: var(--gold-light);
      text-transform: uppercase;
      font-size: .7rem;
      letter-spacing: .12em;
      margin-bottom: 17px
    }

    .footer ul {
      list-style: none;
      display: grid;
      gap: 9px
    }

    .bottom {
      border-top: 1px solid rgba(255, 255, 255, .1);
      margin-top: 48px;
      padding-top: 21px;
      display: flex;
      justify-content: space-between;
      gap: 20px;
      color: rgba(255, 255, 255, .5);
      font-size: .76rem
    }

    @media(max-width:1000px) {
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
        padding: 15px 0
      }

      .nav-actions > :not(.menu-toggle) {
        display: none
      }

      .menu-toggle {
        display: grid
      }

      .grid {
        grid-template-columns: repeat(2, 1fr)
      }
    }

    @media(max-width:680px) {
      :root {
        --container: min(100% - 26px, 1240px)
      }

      .topbar {
        align-items: flex-start;
        flex-direction: column
      }

      .grid,
      .info-grid {
        grid-template-columns: 1fr
      }

      .footer-grid {
        grid-template-columns: 1fr 1fr
      }

      .bottom {
        flex-direction: column
      }
    }

    @media(max-width:480px) {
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
    <section class="hero">
      <div class="container"><span class="eyebrow">Saved Properties</span>
        <h1>Your favourites, all in one place.</h1>
        <p>Keep track of the CANDIV properties and land opportunities that interest you, compare them and return when
          you are ready to arrange an inspection.</p>
      </div>
    </section>
    <section class="main">
      <div class="container">
        <div class="topbar">
          <div><span class="section-label">My Favourites</span>
            <h2 class="section-title">Saved property shortlist.</h2>
          </div>
          <div><span class="counter" id="counter"></span> <button class="clear" id="clearAll">Clear All</button></div>
        </div>
        <div class="grid" id="favGrid" style="display:none;"></div>
        <div class="empty" id="empty">
          <h2>No saved properties yet.</h2>
          <p>Browse available properties and use the heart button to create your personal shortlist.</p>
          <a class="btn" href="properties">Browse Properties</a>
        </div>
      </div>
    </section>
    <section class="info">
      <div class="container info-grid">
        <article class="info-card"><strong>01</strong>
          <h3>Save Opportunities</h3>
          <p>Keep interesting buildings, apartments and land listings together for easier comparison.</p>
        </article>
        <article class="info-card"><strong>02</strong>
          <h3>Compare Before Deciding</h3>
          <p>Review locations, property features and asking prices before arranging your inspection.</p>
        </article>
        <article class="info-card"><strong>03</strong>
          <h3>Book an Inspection</h3>
          <p>When you are ready, open the property details or contact CANDIV to arrange a viewing.</p>
        </article>
      </div>
    </section>
  </main>
  <footer class="footer">
    <div class="container footer-grid">
      <div>
        <div class="footer-brand">CANDIV<small>REAL ESTATE</small></div>
        <p style="margin-top:17px">Professional property sales, land acquisition, inspections, marketing and real-estate
          advisory services.</p>
      </div>
      <div>
        <h4>Explore</h4>
        <ul>
          <li><a href="properties">Properties</a></li>
          <li><a href="land">Land</a></li>
          <li><a href="services">Services</a></li>
          <li><a href="book-inspection">Book Inspection</a></li>
        </ul>
      </div>
      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="about">About CANDIV</a></li>
          <li><a href="blog">Blog</a></li>
          <li><a href="contact">Contact</a></li>
          <li><a href="agent">Agents</a></li>
        </ul>
      </div>
      <div>
        <h4>Legal</h4>
        <ul>
          <li><a href="privacy-policy">Privacy Policy</a></li>
          <li><a href="terms">Terms of Use</a></li>
          <li><a href="client-dashboard">Client Dashboard</a></li>
        </ul>
      </div>
    </div>
    <div class="container bottom"><span>© <span id="year"></span> CANDIV Real Estate.</span><span>Owerri, Imo State,
        Nigeria · +234 707 146 0320</span></div>
  </footer>
  <script>
    const header = document.getElementById('header'), menuToggle = document.getElementById('menuToggle'), navLinks = document.getElementById('navLinks');
    window.addEventListener('scroll', () => header?.classList.toggle('scrolled', window.scrollY > 55));
    menuToggle?.addEventListener('click', () => { const open = navLinks.classList.toggle('open'); menuToggle.textContent = open ? '✕' : '☰' });
    const grid = document.getElementById('favGrid'), empty = document.getElementById('empty'), counter = document.getElementById('counter');

    function escapeHtmlFav(v) { return String(v ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c])); }

    async function loadSavedFavourites() {
      const savedRefs = JSON.parse(localStorage.getItem('candivSavedPropertyRefs') || '[]');
      if (!savedRefs || savedRefs.length === 0) {
        counter.textContent = '0 saved';
        empty.classList.add('show');
        grid.style.display = 'none';
        return;
      }

      try {
        const res = await fetch('api/properties.php', { headers: { Accept: 'application/json' } });
        if (!res.ok) throw new Error('API fetch failed');
        const data = await res.json();
        if (!data.ok || !Array.isArray(data.properties)) throw new Error('Invalid response');

        const favProps = data.properties.filter(p => savedRefs.includes(p.reference_no) || savedRefs.includes(String(p.id)));

        if (favProps.length === 0) {
          counter.textContent = '0 saved';
          empty.classList.add('show');
          grid.style.display = 'none';
          return;
        }

        grid.innerHTML = '';
        favProps.forEach(p => {
          const art = document.createElement('article');
          art.className = 'card favourite';
          art.dataset.ref = p.reference_no;
          art.dataset.id = p.id;

          const features = [];
          if (p.bedrooms) features.push(`${escapeHtmlFav(p.bedrooms)} Beds`);
          if (p.bathrooms) features.push(`${Number(p.bathrooms)} Baths`);
          if (p.plots) features.push(`${Number(p.plots)} Plots`);
          if (p.title_document) features.push(escapeHtmlFav(p.title_document));
          if (!features.length) features.push('Verified Listing');

          const img = escapeHtmlFav(p.cover_image || 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=84');
          art.innerHTML = `
            <div class="media">
              <img src="${img}" alt="${escapeHtmlFav(p.title)}" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=84'">
              <span class="badge">${p.listing_type === 'rent' ? 'For Rent' : (p.property_type === 'land' ? 'Land' : 'For Sale')}</span>
              <button class="remove" title="Remove from favourites" data-ref="${escapeHtmlFav(p.reference_no)}" style="background:none;border:none;color:#e63946;font-size:1.4rem;cursor:pointer;">♥</button>
            </div>
            <div class="body">
              <span class="meta">${escapeHtmlFav(p.property_type)} · Ref: ${escapeHtmlFav(p.reference_no)}</span>
              <h3>${escapeHtmlFav(p.title)}</h3>
              <p class="location"><i class="bi bi-geo-alt"></i> ${escapeHtmlFav(p.location)}${p.state ? ', ' + escapeHtmlFav(p.state) : ''}</p>
              <div class="features">${features.map(f => `<span>${f}</span>`).join('')}</div>
              <div class="footer-row">
                <strong class="price">₦${Number(p.price).toLocaleString('en-NG')}${p.listing_type === 'rent' ? ' / yr' : ''}</strong>
                <a class="view" href="property-details?id=${encodeURIComponent(p.id)}">View Details →</a>
              </div>
            </div>
          `;
          grid.appendChild(art);
        });

        counter.textContent = favProps.length + ' saved';
        empty.classList.remove('show');
        grid.style.display = 'grid';

        grid.querySelectorAll('.remove').forEach(btn => {
          btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const card = btn.closest('.favourite');
            const ref = card.dataset.ref;
            const currentSaved = JSON.parse(localStorage.getItem('candivSavedPropertyRefs') || '[]');
            const idx = currentSaved.indexOf(ref);
            if (idx >= 0) {
              currentSaved.splice(idx, 1);
              localStorage.setItem('candivSavedPropertyRefs', JSON.stringify(currentSaved));
            }
            card.remove();
            const remaining = grid.querySelectorAll('.favourite').length;
            counter.textContent = remaining + ' saved';
            if (remaining === 0) {
              empty.classList.add('show');
              grid.style.display = 'none';
            }
          });
        });

      } catch (err) {
        console.warn('Error loading real-time favourites:', err);
      }
    }

    document.getElementById('clearAll').addEventListener('click', () => {
      localStorage.removeItem('candivSavedPropertyRefs');
      grid.innerHTML = '';
      counter.textContent = '0 saved';
      empty.classList.add('show');
      grid.style.display = 'none';
    });

    document.getElementById('year').textContent = new Date().getFullYear();
    loadSavedFavourites();
  </script>
</body>

</html>