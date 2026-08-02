<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Google tag (gtag.js) -->
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('consent', 'default', {
      'ad_storage': 'denied',
      'analytics_storage': 'denied',
      'ad_user_data': 'denied',
      'ad_personalization': 'denied',
      'wait_for_update': 500
    });
  </script>
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-5F77TCV88J"></script>
  <script>
    gtag('js', new Date());
    gtag('config', 'G-5F77TCV88J');
  </script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Benefides Technologies</title>
  <meta name="description" content="Get in touch with Benefides Technologies for AI solutions, digital engineering, and cybersecurity services.">
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='6' fill='%230d9488'/%3E%3Ctext x='50%25' y='55%25' dominant-baseline='middle' text-anchor='middle' fill='white' font-family='sans-serif' font-size='20' font-weight='bold'%3EB%3C/text%3E%3C/svg%3E">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-primary: #0f1117;
      --bg-secondary: #161822;
      --bg-card: #1c1f2e;
      --teal: #0d9488;
      --teal-light: #14b8a6;
      --teal-glow: rgba(13,148,136,0.15);
      --cyan: #22d3ee;
      --text-primary: #f1f5f9;
      --text-secondary: #94a3b8;
      --text-muted: #64748b;
      --border: rgba(148,163,184,0.1);
      --font-heading: 'Figtree', system-ui, sans-serif;
      --font-body: 'Source Sans 3', system-ui, sans-serif;
    }
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    html { scroll-behavior:smooth; }
    body { font-family:var(--font-body); background:var(--bg-primary); color:var(--text-primary); line-height:1.7; -webkit-font-smoothing:antialiased; }
    a { color:inherit; text-decoration:none; }

    .nav { position:fixed; top:0; left:0; right:0; z-index:100; padding:1rem 2rem; background:rgba(15,17,23,0.85); backdrop-filter:blur(20px); border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
    .nav-logo { font-family:var(--font-heading); font-size:1.4rem; font-weight:700; color:var(--teal-light); }
    .nav-logo span { color:var(--text-primary); }
    .nav-links { display:flex; gap:2rem; align-items:center; }
    .nav-links a { font-size:0.9rem; font-weight:500; color:var(--text-secondary); transition:color 0.2s; position:relative; }
    .nav-links a:hover, .nav-links a.active { color:var(--teal-light); }
    .nav-links a.active::after { content:''; position:absolute; bottom:-4px; left:0; right:0; height:2px; background:var(--teal); border-radius:1px; }
    .nav-cta { padding:0.5rem 1.2rem!important; background:var(--teal)!important; color:#fff!important; border-radius:6px; font-weight:600!important; }
    .nav-cta:hover { background:var(--teal-light)!important; }
    .hamburger { display:none; flex-direction:column; gap:5px; cursor:pointer; background:none; border:none; }
    .hamburger span { width:24px; height:2px; background:var(--text-primary); border-radius:2px; }

    .page-header { padding:8rem 2rem 3rem; text-align:center; background:radial-gradient(ellipse at 50% 0%, rgba(13,148,136,0.1) 0%, transparent 60%), var(--bg-primary); }
    .page-header h1 { font-family:var(--font-heading); font-size:clamp(2rem,4vw,3rem); font-weight:700; margin-bottom:0.5rem; }
    .breadcrumb { font-size:0.85rem; color:var(--text-muted); }
    .breadcrumb a { color:var(--teal-light); }

    .contact-section { padding:4rem 2rem 5rem; }
    .contact-container { max-width:1100px; margin:0 auto; }
    .contact-intro { text-align:center; max-width:650px; margin:0 auto 3rem; }
    .contact-intro h2 { font-family:var(--font-heading); font-size:clamp(1.5rem,3vw,2.2rem); font-weight:700; margin-bottom:0.75rem; }
    .contact-intro p { font-size:1rem; color:var(--text-secondary); }
    .contact-grid { display:grid; grid-template-columns:1fr 1.4fr; gap:2.5rem; }

    .info-cards { display:flex; flex-direction:column; gap:1.25rem; }
    .info-card { background:var(--bg-card); border:1px solid var(--border); border-radius:12px; padding:1.5rem; display:flex; gap:1rem; align-items:flex-start; }
    .info-icon { width:44px; height:44px; border-radius:10px; flex-shrink:0; background:var(--teal-glow); display:flex; align-items:center; justify-content:center; font-size:1.2rem; }
    .info-card h4 { font-family:var(--font-heading); font-size:0.95rem; font-weight:700; margin-bottom:0.25rem; }
    .info-card p, .info-card a { font-size:0.85rem; color:var(--text-secondary); line-height:1.6; }
    .info-card a:hover { color:var(--teal-light); }

    .contact-form-wrapper { background:var(--bg-card); border:1px solid var(--border); border-radius:12px; padding:2.5rem; }
    .contact-form-wrapper h3 { font-family:var(--font-heading); font-size:1.3rem; font-weight:700; margin-bottom:0.5rem; }
    .contact-form-wrapper > p { font-size:0.85rem; color:var(--text-muted); margin-bottom:1.5rem; }
    .form-group { margin-bottom:1.25rem; }
    .form-group label { display:block; font-size:0.8rem; font-weight:600; text-transform:uppercase; letter-spacing:0.06em; color:var(--text-secondary); margin-bottom:0.4rem; }
    .form-group input, .form-group textarea { width:100%; padding:0.75rem 1rem; border-radius:8px; border:1px solid var(--border); background:var(--bg-primary); color:var(--text-primary); font-family:var(--font-body); font-size:0.9rem; transition:border-color 0.2s; outline:none; }
    .form-group input:focus, .form-group textarea:focus { border-color:var(--teal); }
    .form-group textarea { min-height:120px; resize:vertical; }
    .form-row { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
    .submit-btn { display:inline-flex; align-items:center; gap:0.5rem; padding:0.8rem 2rem; background:var(--teal); color:#fff; border:none; border-radius:8px; font-family:var(--font-body); font-size:0.95rem; font-weight:600; cursor:pointer; transition:all 0.3s; width:100%; justify-content:center; }
    .submit-btn:hover { background:var(--teal-light); transform:translateY(-2px); box-shadow:0 8px 30px rgba(13,148,136,0.3); }

    .cta-banner { text-align:center; padding:5rem 2rem; background:linear-gradient(135deg,rgba(13,148,136,0.1),rgba(34,211,238,0.05)),var(--bg-primary); border-top:1px solid var(--border); border-bottom:1px solid var(--border); }
    .cta-banner h2 { font-family:var(--font-heading); font-size:clamp(1.5rem,3vw,2.2rem); font-weight:700; max-width:700px; margin:0 auto 1.5rem; }
    .hero-cta { display:inline-flex; align-items:center; gap:0.5rem; padding:0.9rem 2rem; background:var(--teal); color:#fff; border-radius:8px; font-weight:600; transition:all 0.3s; }
    .hero-cta:hover { background:var(--teal-light); }

    .footer { padding:4rem 2rem 2rem; background:var(--bg-secondary); border-top:1px solid var(--border); }
    .footer-grid { display:grid; grid-template-columns:1.5fr 1fr 1fr; gap:3rem; max-width:1200px; margin:0 auto; }
    .footer-about p { font-size:0.9rem; color:var(--text-secondary); margin-top:1rem; line-height:1.7; }
    .footer h5 { font-family:var(--font-heading); font-size:0.9rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:1rem; }
    .footer ul { list-style:none; }
    .footer li { margin-bottom:0.5rem; }
    .footer li a, .footer li span { font-size:0.85rem; color:var(--text-secondary); transition:color 0.2s; }
    .footer li a:hover { color:var(--teal-light); }
    .footer-bottom { max-width:1200px; margin:2.5rem auto 0; padding-top:1.5rem; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; }
    .footer-bottom p { font-size:0.8rem; color:var(--text-muted); }
    .footer-bottom-links { display:flex; gap:1.5rem; }
    .footer-bottom-links a { font-size:0.8rem; color:var(--text-muted); transition:color 0.2s; }
    .footer-bottom-links a:hover { color:var(--teal-light); }

    @media (max-width:768px) {
      .nav-links { display:none; }
      .hamburger { display:flex; }
      .nav-links.open { display:flex; flex-direction:column; position:absolute; top:100%; left:0; right:0; background:var(--bg-secondary); padding:1.5rem 2rem; border-bottom:1px solid var(--border); }
      .contact-grid { grid-template-columns:1fr; }
      .form-row { grid-template-columns:1fr; }
      .footer-grid { grid-template-columns:1fr; gap:2rem; }
    }

    .cookie-consent { position:fixed; bottom:0; left:0; right:0; z-index:1000; background:var(--bg-card); border-top:1px solid var(--border); padding:1.25rem 2rem; display:none; align-items:center; justify-content:space-between; gap:1.5rem; flex-wrap:wrap; box-shadow:0 -10px 30px rgba(0,0,0,0.3); }
    .cookie-consent.show { display:flex; }
    .cookie-consent p { font-size:0.85rem; color:var(--text-secondary); line-height:1.6; margin:0; flex:1; min-width:240px; }
    .cookie-consent-actions { display:flex; gap:0.75rem; flex-shrink:0; }
    .cookie-consent-actions button { padding:0.6rem 1.4rem; border-radius:6px; font-weight:600; font-size:0.85rem; cursor:pointer; border:none; transition:all 0.2s; }
    .cookie-accept-btn { background:var(--teal); color:#fff; }
    .cookie-accept-btn:hover { background:var(--teal-light); }
    .cookie-decline-btn { background:transparent; color:var(--text-secondary); border:1px solid var(--border); }
    .cookie-decline-btn:hover { color:var(--text-primary); border-color:var(--text-secondary); }
    @media (max-width:640px) { .cookie-consent { padding:1rem 1.25rem; } }
  </style>
</head>
<body>

<nav class="nav">
  <div class="nav-logo"><span>Benefides</span> Technologies</div>
  <div class="nav-links" id="navLinks">
    <a href="index.php">Home</a>
    <a href="index.php#services">Services</a>
    <a href="index.php#industries">Industries</a>
    <a href="contact.php" class="nav-cta active">Contact Us</a>
  </div>
  <button class="hamburger" id="hamburger" aria-label="Toggle menu"><span></span><span></span><span></span></button>
</nav>

<div class="page-header">
  <h1>Contact Us</h1>
  <p class="breadcrumb"><a href="index.php">Home</a> &nbsp;/&nbsp; Contact Us</p>
</div>

<section class="contact-section">
  <div class="contact-container">
    <div class="contact-intro">
      <h2>Get In Touch</h2>
      <p>We're here to assist you in any way we can. Whether you have questions, feedback, or just want to say hello.</p>
    </div>
    <div class="contact-grid">
      <div class="info-cards">
        <div class="info-card"><div class="info-icon">📍</div><div><h4>Location</h4><p>122 South Michigan Avenue, Suite 1390,<br>Chicago, IL 60603</p></div></div>
        <div class="info-card"><div class="info-icon">✉️</div><div><h4>Email Address</h4><a href="mailto:support@benefidestechnologies.com">support@benefidestechnologies.com</a></div></div>
        <div class="info-card"><div class="info-icon">📞</div><div><h4>Make A Call</h4><a href="tel:+13123009766">(312) 300-9766</a></div></div>
        <div class="info-card"><div class="info-icon">🖨️</div><div><h4>Fax</h4><p>(312) 300-9776</p></div></div>
      </div>
      <div class="contact-form-wrapper">
        <h3>Send Us a Message</h3>
        <p>Questions or you would just like to say hello, contact us.</p>
        <form action="https://formspree.io/f/xwvwdvgv" method="POST">
          <div class="form-row">
            <div class="form-group"><label for="name">Full Name</label><input type="text" id="name" name="name" placeholder="Your name" required></div>
            <div class="form-group"><label for="email">Email</label><input type="email" id="email" name="email" placeholder="you@example.com" required></div>
          </div>
          <div class="form-group"><label for="subject">Subject</label><input type="text" id="subject" name="subject" placeholder="How can we help?"></div>
          <div class="form-group"><label for="message">Message</label><textarea id="message" name="message" placeholder="Tell us more..." required></textarea></div>
          <button type="submit" class="submit-btn">Send Message →</button>
        </form>
      </div>
    </div>
  </div>
</section>

<section class="cta-banner">
  <h2>Take the First Step Towards Innovation. Let's Build Something Extraordinary Together.</h2>
  <a href="contact.php" class="hero-cta">Contact Us →</a>
</section>

<footer class="footer">
  <div class="footer-grid">
    <div class="footer-about">
      <div class="nav-logo"><span>Benefides</span> Technologies</div>
      <p>We deliver innovative solutions in AI, data analytics, and digital transformation. Our expertise empowers businesses to achieve their goals and excel in a competitive market.</p>
    </div>
    <div>
      <h5>Contact</h5>
      <ul>
        <li><span>122 South Michigan Avenue, Suite 1390,<br>Chicago, IL 60603</span></li>
        <li style="margin-top:0.75rem;"><a href="mailto:support@benefidestechnologies.com">support@benefidestechnologies.com</a></li>
        <li><a href="tel:+13123009766">(312) 300-9766</a></li>
        <li>Fax: (312) 300-9776</li>
      </ul>
    </div>
    <div>
      <h5>Services</h5>
      <ul>
        <li><a href="#">Product Design &amp; UX</a></li>
        <li><a href="#">Digital Engineering</a></li>
        <li><a href="#">Mobile Development</a></li>
        <li><a href="#">AI Solutions</a></li>
        <li><a href="#">Cloud &amp; Infrastructure</a></li>
        <li><a href="#">Cybersecurity</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>Copyright &copy; 2025, Benefides Technologies Inc.</p>
    <div class="footer-bottom-links">
      <a href="index.php">Home</a>
      <a href="contact.php">Contact</a>
    </div>
  </div>
</footer>

<script>
  document.getElementById('hamburger').addEventListener('click', () => { document.getElementById('navLinks').classList.toggle('open'); });
</script>

<div class="cookie-consent" id="cookie-consent-banner">
  <p>We use cookies to analyze site traffic and improve your experience. By clicking "Accept", you consent to our use of cookies for analytics purposes.</p>
  <div class="cookie-consent-actions">
    <button type="button" class="cookie-decline-btn" id="cookie-decline">Decline</button>
    <button type="button" class="cookie-accept-btn" id="cookie-accept">Accept</button>
  </div>
</div>
<script>
  (function () {
    function applyConsent(state) {
      gtag('consent', 'update', {
        'ad_storage': state,
        'analytics_storage': state,
        'ad_user_data': state,
        'ad_personalization': state
      });
    }
    var stored = localStorage.getItem('bft_cookie_consent');
    var banner = document.getElementById('cookie-consent-banner');
    if (stored === 'granted' || stored === 'denied') {
      applyConsent(stored);
    } else if (banner) {
      banner.classList.add('show');
    }
    var acceptBtn = document.getElementById('cookie-accept');
    var declineBtn = document.getElementById('cookie-decline');
    if (acceptBtn) acceptBtn.addEventListener('click', function () {
      localStorage.setItem('bft_cookie_consent', 'granted');
      applyConsent('granted');
      banner.classList.remove('show');
    });
    if (declineBtn) declineBtn.addEventListener('click', function () {
      localStorage.setItem('bft_cookie_consent', 'denied');
      applyConsent('denied');
      banner.classList.remove('show');
    });
  })();
</script>
</body>
</html>
