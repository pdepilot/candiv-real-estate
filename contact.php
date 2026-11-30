<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Contact | CANDIV Real Estate</title>
  <style>
    :root {
      --n: #071722;
      --g: #d6b46a;
      --c: #f7f4ed;
      --m: #6d7a82;
      --l: #dfe3e4
    }

    * {
      box-sizing: border-box
    }

    body {
      margin: 0;
      font: 15px Arial, sans-serif;
      color: #17242d;
      background: #fcfbf8
    }

    a {
      text-decoration: none;
      color: inherit
    }

    .container {
      width: min(1200px, calc(100% - 36px));
      margin: auto
    }

    .header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 20;
      background: #071722
    }

    .nav {
      height: 86px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 25px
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
      gap: 27px
    }

    .nav-links a {
      color: #fff;
      text-transform: uppercase;
      font-size: 11px;
      letter-spacing: 1.4px
    }

    .nav-links .active {
      color: var(--g)
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 15px
    }

    .nav-actions a {
      color: #fff;
      font-size: 12px
    }

    .nav-cta {
      border: 1px solid var(--g);
      padding: 11px 15px
    }

    .menu {
      display: none;
      background: none;
      border: 0;
      color: #fff;
      font-size: 24px
    }

    .hero {
      min-height: 620px;
      display: flex;
      align-items: end;
      color: #fff;
      background: linear-gradient(90deg, rgba(3, 16, 24, .95), rgba(3, 16, 24, .55)), url("https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1900&q=88") center/cover
    }

    .hero-inner {
      padding: 160px 0 80px;
      max-width: 800px
    }

    .eyebrow {
      color: #f1d69a;
      text-transform: uppercase;
      letter-spacing: 3px;
      font-size: 11px
    }

    .hero h1,
    .title {
      font-family: Georgia, serif;
      font-weight: 400
    }

    .hero h1 {
      font-size: clamp(48px, 7vw, 88px);
      line-height: 1;
      margin: 14px 0
    }

    .hero p {
      max-width: 680px;
      color: #d6dadd;
      font-size: 17px;
      line-height: 1.7
    }

    .buttons {
      display: flex;
      gap: 12px;
      margin-top: 25px
    }

    .btn {
      padding: 15px 20px;
      text-transform: uppercase;
      font-size: 11px;
      letter-spacing: 1px
    }

    .gold {
      background: var(--g);
      color: var(--n)
    }

    .outline {
      border: 1px solid #ffffff66
    }

    .contact {
      padding: 90px 0
    }

    .grid {
      display: grid;
      grid-template-columns: .8fr 1.2fr;
      gap: 50px
    }

    .title {
      font-size: 52px;
      margin: 12px 0 18px
    }

    .lead {
      color: var(--m);
      line-height: 1.8
    }

    .info {
      display: grid;
      gap: 12px;
      margin-top: 28px
    }

    .info div {
      padding: 18px;
      background: #fff;
      border: 1px solid var(--l)
    }

    .info span {
      display: block;
      color: #9d7434;
      text-transform: uppercase;
      font-size: 10px;
      letter-spacing: 1.5px
    }

    .info strong {
      display: block;
      font: 22px Georgia, serif;
      margin-top: 5px
    }

    .info p {
      color: var(--m);
      font-size: 13px;
      margin: 5px 0 0
    }

    .form-card {
      background: #fff;
      padding: 34px;
      border: 1px solid var(--l);
      box-shadow: 0 20px 60px #07172214
    }

    .form-card h2 {
      font: 38px Georgia, serif;
      margin: 0 0 8px
    }

    .form-card>p {
      color: var(--m)
    }

    form {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      margin-top: 24px
    }

    .field {
      display: grid;
      gap: 6px
    }

    .full {
      grid-column: 1/-1
    }

    label {
      font-size: 10px;
      text-transform: uppercase;
      font-weight: bold;
      letter-spacing: 1px
    }

    input,
    select,
    textarea {
      width: 100%;
      border: 1px solid var(--l);
      background: #fbfbf8;
      padding: 13px;
      font: 14px Arial
    }

    input,
    select {
      height: 49px
    }

    textarea {
      min-height: 130px;
      resize: vertical
    }

    .submit {
      grid-column: 1/-1;
      height: 50px;
      border: 0;
      background: var(--n);
      color: #fff;
      text-transform: uppercase;
      letter-spacing: 1px;
      font-weight: bold
    }

    .status {
      grid-column: 1/-1;
      color: #287a45;
      min-height: 20px
    }

    .quick {
      background: var(--c);
      padding: 85px 0
    }

    .quick-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      margin-top: 30px
    }

    .card {
      background: #fff;
      border: 1px solid var(--l);
      padding: 28px
    }

    .card h3 {
      font: 28px Georgia, serif;
      margin: 0 0 10px
    }

    .card p {
      color: var(--m);
      line-height: 1.7
    }

    .card a {
      color: #8b672e;
      font-size: 11px;
      text-transform: uppercase;
      font-weight: bold
    }

    .location {
      padding: 85px 0
    }

    .map {
      min-height: 340px;
      background: #e8edee;
      display: grid;
      place-items: center;
      text-align: center;
      padding: 30px
    }

    .map h2 {
      font: 45px Georgia, serif;
      margin: 10px
    }

    .footer {
      background: #041018;
      color: #fff;
      padding: 65px 0 22px
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.4fr repeat(3, 1fr);
      gap: 35px
    }

    .footer h4 {
      color: #f1d69a;
      text-transform: uppercase;
      font-size: 11px
    }

    .footer ul {
      list-style: none;
      padding: 0;
      line-height: 2
    }

    .footer p,
    .footer a {
      color: #ffffffa8;
      font-size: 13px
    }

    .bottom {
      border-top: 1px solid #ffffff1a;
      margin-top: 40px;
      padding-top: 20px;
      display: flex;
      justify-content: space-between;
      color: #ffffff80;
      font-size: 12px
    }

    .wa {
      position: fixed;
      right: 20px;
      bottom: 20px;
      background: #173f32;
      color: #fff;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      font-size: 11px
    }

    @media(max-width:900px) {
      .nav-links {
        display: none;
        position: absolute;
        top: 86px;
        left: 0;
        right: 0;
        background: var(--n);
        padding: 20px;
        flex-direction: column
      }

      .nav-links.open {
        display: flex
      }

      .nav-actions>a {
        display: none
      }

      .menu {
        display: block
      }

      .grid {
        grid-template-columns: 1fr
      }

      .quick-grid {
        grid-template-columns: 1fr 1fr
      }

      .footer-grid {
        grid-template-columns: 1fr 1fr
      }
    }

    @media(max-width:600px) {
      .hero {
        min-height: 600px
      }

      .hero h1 {
        font-size: 50px
      }

      form,
      .quick-grid,
      .footer-grid {
        grid-template-columns: 1fr
      }

      .full,
      .submit,
      .status {
        grid-column: auto
      }

      .bottom {
        flex-direction: column;
        gap: 8px
      }
    }
  </style>
</head>

<body>
  <header class="header">
    <div class="container nav"><a class="brand" href="index">CANDIV<small>REAL ESTATE</small></a>
      <nav class="nav-links" id="nav"><a href="index">Home</a><a href="properties">Properties</a>
        <a href="rent">Rent</a><a href="about">About</a><a href="services">Services</a><a
          href="blog">Blog</a><a class="active" href="contact">Contact</a>
      </nav>
      <div class="nav-actions"><a href="favourites">♡ Saved</a><a class="nav-cta" href="list-property">List Your
          Property</a><button class="menu" id="menu">☰</button></div>
    </div>
  </header>
  <main>
    <section class="hero">
      <div class="container hero-inner"><span class="eyebrow">Contact CANDIV Real Estate</span>
        <h1>Start your next property conversation.</h1>
        <p>Speak with our team about properties for sale, apartments, land acquisition, property marketing, inspections
          and real-estate advisory services.</p>
        <div class="buttons"><a class="btn gold" href="#contactForm">Send an Enquiry</a><a class="btn outline"
            href="book-inspection">Book Inspection</a></div>
      </div>
    </section>
    <section class="contact">
      <div class="container grid">
        <div><span class="eyebrow" style="color:#9d7434">Get In Touch</span>
          <h2 class="title">We are ready to discuss your property needs.</h2>
          <p class="lead">Tell us what you are looking for, your preferred location and budget. You can also contact
            CANDIV directly by telephone, email or WhatsApp.</p>
          <div class="info">
            <div><span>Telephone</span><strong><a href="tel:+2347071460320">+234 707 146 0320</a></strong>
              <p>Property enquiries and inspection arrangements.</p>
            </div>
            <div><span>Email</span><strong><a href="mailto:candivgroup@gmail.com">candivgroup@gmail.com</a></strong>
              <p>Property requirements and listing enquiries.</p>
            </div>
            <div><span>Location</span><strong>Owerri, Imo State, Nigeria</strong>
              <p>Supporting property enquiries across Nigeria.</p>
            </div>
            <div><span>Business Hours</span><strong>Monday – Saturday</strong>
              <p>8:00 AM – 6:00 PM</p>
            </div>
          </div>
        </div>
        <div class="form-card">
          <h2>Send an Enquiry</h2>
          <p>Provide your property requirements and our team can follow up.</p>
          <form id="contactForm">
            <div class="field"><label for="name">Full Name *</label><input id="name" required name="name" placeholder="e.g. Chukwuma Obi"></div>
            <div class="field"><label for="phone">Phone Number *</label><input id="phone" type="tel" required name="phone" placeholder="e.g. 08012345678"></div>
            <div class="field"><label for="email">Email Address *</label><input id="email" type="email" required name="email" placeholder="e.g. name@example.com"></div>
            <div class="field"><label for="enquiry">Enquiry Type *</label><select id="enquiry" required name="enquiry_type">
                <option value="">Choose enquiry</option>
                <option value="Property for Sale">Property for Sale</option>
                <option value="Land">Land</option>
                <option value="Apartment">Apartment</option>
                <option value="Book Inspection">Book Inspection</option>
                <option value="List My Property">List My Property</option>
                <option value="Property Management">Property Management</option>
                <option value="Real Estate Advisory">Real Estate Advisory</option>
              </select></div>
            <div class="field full"><label for="preferred_location">Preferred Location</label><input id="preferred_location" name="preferred_location" placeholder="e.g. New Owerri, Imo State, Abuja">
            </div>
            <div class="field"><label for="min">Minimum Budget (₦)</label><input id="min" type="number" min="0" name="min_budget" placeholder="e.g. 50,000,000">
            </div>
            <div class="field"><label for="max">Maximum Budget (₦)</label><input id="max" type="number" min="0" name="max_budget" placeholder="e.g. 150,000,000">
            </div>
            <div class="field full"><label for="message">Message *</label><textarea id="message" name="message" required
                placeholder="Tell us about the property, land size in plots, preferred area, budget and timeline."></textarea>
            </div><button class="submit" id="submitBtn" type="submit">Submit Enquiry</button>
            <div class="status" id="status" style="font-weight:600;font-size:13px;padding:8px 0;"></div>
          </form>
        </div>
      </div>
    </section>
    <section class="quick">
      <div class="container"><span class="eyebrow" style="color:#9d7434">Quick Actions</span>
        <h2 class="title">Choose how you want to begin.</h2>
        <div class="quick-grid">
          <article class="card">
            <h3>Book an Inspection</h3>
            <p>Arrange a physical viewing for a building, apartment or parcel of land.</p><a
              href="book-inspection">Schedule Inspection →</a>
          </article>
          <article class="card">
            <h3>List Your Property</h3>
            <p>Discuss professional marketing for your land, apartment or building.</p><a href="list-property">Start
              Listing →</a>
          </article>
          <article class="card">
            <h3>WhatsApp CANDIV</h3>
            <p>Start a direct conversation with the CANDIV Real Estate team.</p><a
              href="https://wa.me/2347071460320">Open WhatsApp →</a>
          </article>
        </div>
      </div>
    </section>
    <section class="location">
      <div class="container">
        <div class="map">
          <div><span class="eyebrow" style="color:#9d7434">Our Base</span>
            <h2>Owerri, Imo State</h2>
            <p class="lead">CANDIV Real Estate is based in Owerri, Imo State, Nigeria. Inspection locations are
              confirmed when appointments are arranged.</p>
          </div>
        </div>
      </div>
    </section>
  </main>
  <footer class="footer">
    <div class="container footer-grid">
      <div>
        <div class="brand">CANDIV<small>REAL ESTATE</small></div>
        <p>Professional property sales, land acquisition, inspections, marketing and real-estate advisory services.</p>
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
          <li><a href="favourites">Favourites</a></li>
          <li><a href="client-dashboard">Client Dashboard</a></li>
        </ul>
      </div>
    </div>
    <div class="container bottom"><span>© <span id="year"></span> CANDIV Real Estate.</span><span>Owerri, Imo State,
        Nigeria · +234 707 146 0320</span></div>
  </footer><a class="wa" href="https://wa.me/2347071460320">WA</a>
  <script>
    const menu = document.getElementById("menu"), nav = document.getElementById("nav");
    if (menu) menu.onclick = () => nav.classList.toggle("open");

    const form = document.getElementById("contactForm");
    const statusEl = document.getElementById("status");
    const submitBtn = document.getElementById("submitBtn");

    form.addEventListener("submit", async e => {
      e.preventDefault();
      const min = Number(document.getElementById("min").value) || 0;
      const maxText = document.getElementById("max").value;
      const max = maxText !== "" ? Number(maxText) : Infinity;

      if (min > max) {
        statusEl.style.color = "#a3452e";
        statusEl.textContent = "⚠ Minimum budget cannot be greater than maximum budget.";
        return;
      }

      statusEl.style.color = "#d6b46a";
      statusEl.textContent = "Submitting enquiry to CANDIV Real Estate...";
      submitBtn.disabled = true;

      try {
        const res = await fetch("api/contact-submit.php", {
          method: "POST",
          body: new FormData(form)
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          statusEl.style.color = "#287a45";
          statusEl.textContent = "✓ " + (data.message || "Thank you! Your enquiry has been received.");
          form.reset();
        } else {
          statusEl.style.color = "#a3452e";
          statusEl.textContent = "⚠ " + (data.message || "Unable to send enquiry. Please check your information.");
        }
      } catch (err) {
        statusEl.style.color = "#a3452e";
        statusEl.textContent = "⚠ Could not reach the server. Please call +234 707 146 0320.";
      } finally {
        submitBtn.disabled = false;
      }
    });

    document.getElementById("year").textContent = new Date().getFullYear();
  </script>
</body>

</html>