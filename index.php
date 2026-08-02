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
  <title>Benefides Technologies - Global Technology &amp; Consulting</title>
  <meta name="description" content="Benefides Technologies delivers end-to-end technology services including digital engineering, AI solutions, cloud infrastructure, and cybersecurity for businesses worldwide.">
  <meta property="og:title" content="Benefides Technologies - Global Technology and Consulting">
  <meta property="og:description" content="End-to-end technology services: digital engineering, AI solutions, cloud infrastructure, and cybersecurity.">
  <meta property="og:type" content="website">
  <link rel="icon" type="image/png" href="assets/images/Benefides_logo.png">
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
    img { max-width:100%; display:block; }

    .nav { position:fixed; top:0; left:0; right:0; z-index:100; padding:1rem 2rem; background:rgba(15,17,23,0.85); backdrop-filter:blur(20px); border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; transition:padding 0.3s; }
    .nav.scrolled { padding:0.6rem 2rem; }
    .nav-logo { display:flex; align-items:center; gap:0.5rem; }
    .nav-logo img { height:36px; width:auto; filter:brightness(0) invert(1); transition:opacity 0.2s; }
    .nav-logo:hover img { opacity:0.85; }
    .footer-logo { display:flex; align-items:center; margin-bottom:1rem; }
    .footer-logo img { height:44px; width:auto; filter:brightness(0) invert(1); }
    .nav-links { display:flex; gap:2rem; align-items:center; }
    .nav-links a { font-size:0.9rem; font-weight:500; color:var(--text-secondary); transition:color 0.2s; position:relative; }
    .nav-links a:hover, .nav-links a.active { color:var(--teal-light); }
    .nav-links a.active::after { content:''; position:absolute; bottom:-4px; left:0; right:0; height:2px; background:var(--teal); border-radius:1px; }
    .nav-cta { padding:0.5rem 1.2rem!important; background:var(--teal)!important; color:#fff!important; border-radius:6px; font-weight:600!important; transition:background 0.2s!important; }
    .nav-cta:hover { background:var(--teal-light)!important; }
    .hamburger { display:none; flex-direction:column; gap:5px; cursor:pointer; background:none; border:none; }
    .hamburger span { width:24px; height:2px; background:var(--text-primary); border-radius:2px; }

    .hero { min-height:100vh; display:flex; align-items:center; justify-content:center; text-align:center; padding:8rem 2rem 4rem; position:relative; overflow:hidden; background:radial-gradient(ellipse at 50% 0%, rgba(13,148,136,0.12) 0%, transparent 60%), radial-gradient(ellipse at 80% 80%, rgba(34,211,238,0.06) 0%, transparent 50%), var(--bg-primary); }
    .hero-content { max-width:850px; position:relative; z-index:2; }
    .hero-badge { display:inline-flex; align-items:center; gap:0.5rem; padding:0.4rem 1rem; border-radius:50px; background:var(--teal-glow); border:1px solid rgba(13,148,136,0.3); font-size:0.8rem; font-weight:600; color:var(--teal-light); margin-bottom:2rem; letter-spacing:0.05em; text-transform:uppercase; }
    .hero h1 { font-family:var(--font-heading); font-size:clamp(2.4rem,5vw,4rem); font-weight:700; line-height:1.15; margin-bottom:1.5rem; letter-spacing:-0.02em; }
    .hero h1 .gradient { background:linear-gradient(135deg, var(--teal-light), var(--cyan)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
    .hero p { font-size:1.15rem; color:var(--text-secondary); max-width:600px; margin:0 auto 2.5rem; line-height:1.8; }
    .hero-tags { display:flex; flex-wrap:wrap; justify-content:center; gap:0.6rem; margin-bottom:2.5rem; }
    .hero-tags span { padding:0.35rem 0.9rem; border-radius:50px; background:var(--bg-card); border:1px solid var(--border); font-size:0.8rem; color:var(--text-secondary); font-weight:500; }
    .hero-cta { display:inline-flex; align-items:center; gap:0.5rem; padding:0.9rem 2rem; background:var(--teal); color:#fff; border-radius:8px; font-weight:600; font-size:1rem; transition:all 0.3s; border:none; cursor:pointer; }
    .hero-cta:hover { background:var(--teal-light); transform:translateY(-2px); box-shadow:0 8px 30px rgba(13,148,136,0.3); }

    .section { padding:5rem 2rem; }
    .container { max-width:1200px; margin:0 auto; }
    .section-label { display:inline-block; font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.12em; color:var(--teal-light); margin-bottom:0.75rem; }
    .section-title { font-family:var(--font-heading); font-size:clamp(1.8rem,3vw,2.6rem); font-weight:700; line-height:1.2; margin-bottom:1rem; }
    .section-desc { font-size:1.05rem; color:var(--text-secondary); max-width:650px; line-height:1.8; }

    .pillars-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:1.5rem; margin-top:3rem; }
    .pillar-card { background:var(--bg-card); border:1px solid var(--border); border-radius:12px; padding:2rem; transition:all 0.3s; }
    .pillar-card:hover { border-color:rgba(13,148,136,0.3); transform:translateY(-4px); box-shadow:0 12px 40px rgba(0,0,0,0.3); }
    .pillar-icon { width:48px; height:48px; border-radius:10px; background:var(--teal-glow); display:flex; align-items:center; justify-content:center; margin-bottom:1.25rem; font-size:1.4rem; }
    .pillar-card h3 { font-family:var(--font-heading); font-size:1.15rem; font-weight:700; margin-bottom:0.5rem; }
    .pillar-card p { font-size:0.9rem; color:var(--text-secondary); line-height:1.7; }

    .services-bg { background:var(--bg-secondary); }
    .services-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(340px,1fr)); gap:1.25rem; margin-top:3rem; }
    .service-card { background:var(--bg-card); border:1px solid var(--border); border-radius:12px; padding:1.75rem; transition:all 0.3s; }
    .service-card:hover { border-color:rgba(13,148,136,0.3); transform:translateY(-3px); box-shadow:0 8px 30px rgba(0,0,0,0.25); }
    .service-num { font-family:var(--font-heading); font-size:2rem; font-weight:700; color:rgba(13,148,136,0.25); margin-bottom:0.5rem; }
    .service-card h4 { font-family:var(--font-heading); font-size:1.05rem; font-weight:700; margin-bottom:0.5rem; }
    .service-card p { font-size:0.85rem; color:var(--text-secondary); line-height:1.7; }

    .ai-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:1.25rem; margin-top:3rem; }
    .ai-card { background:var(--bg-card); border:1px solid var(--border); border-radius:12px; padding:1.75rem; text-align:center; transition:all 0.3s; }
    .ai-card:hover { border-color:rgba(13,148,136,0.3); }
    .ai-card h4 { font-family:var(--font-heading); font-size:1rem; font-weight:700; margin-bottom:0.5rem; }
    .ai-card p { font-size:0.85rem; color:var(--text-secondary); }

    .process-steps { display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:2rem; margin-top:3rem; }
    .process-step { text-align:center; }
    .step-num { width:56px; height:56px; border-radius:50%; background:linear-gradient(135deg,var(--teal),var(--cyan)); display:flex; align-items:center; justify-content:center; font-family:var(--font-heading); font-size:1.3rem; font-weight:700; margin:0 auto 1rem; color:#fff; }
    .process-step h4 { font-family:var(--font-heading); font-size:1.05rem; font-weight:700; margin-bottom:0.5rem; }
    .process-step p { font-size:0.85rem; color:var(--text-secondary); max-width:300px; margin:0 auto; }

    .core-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:1.5rem; margin-top:3rem; }
    .core-card { background:linear-gradient(135deg,var(--bg-card),var(--bg-secondary)); border:1px solid var(--border); border-radius:12px; padding:2.25rem; position:relative; overflow:hidden; }
    .core-card::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg,var(--teal),var(--cyan)); }
    .core-card h4 { font-family:var(--font-heading); font-size:1.2rem; font-weight:700; margin-bottom:0.75rem; color:var(--teal-light); }
    .core-card p { font-size:0.9rem; color:var(--text-secondary); line-height:1.7; }

    .industries-bg { background:var(--bg-secondary); }
    .industries-grid { display:flex; flex-wrap:wrap; gap:0.75rem; margin-top:2.5rem; justify-content:center; }
    .industry-tag { padding:0.5rem 1.2rem; border-radius:50px; background:var(--bg-card); border:1px solid var(--border); font-size:0.85rem; font-weight:500; color:var(--text-secondary); transition:all 0.2s; }
    .industry-tag:hover { border-color:var(--teal); color:var(--teal-light); }

    .cta-banner { text-align:center; padding:5rem 2rem; background:linear-gradient(135deg,rgba(13,148,136,0.1),rgba(34,211,238,0.05)),var(--bg-primary); border-top:1px solid var(--border); border-bottom:1px solid var(--border); }
    .cta-banner h2 { font-family:var(--font-heading); font-size:clamp(1.5rem,3vw,2.2rem); font-weight:700; max-width:700px; margin:0 auto 1.5rem; }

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

    .fade-up { opacity:0; transform:translateY(30px); transition:opacity 0.6s ease, transform 0.6s ease; }
    .fade-up.visible { opacity:1; transform:translateY(0); }

    @media (max-width:768px) {
      .nav-links { display:none; }
      .hamburger { display:flex; }
      .nav-links.open { display:flex; flex-direction:column; position:absolute; top:100%; left:0; right:0; background:var(--bg-secondary); padding:1.5rem 2rem; border-bottom:1px solid var(--border); }
      .footer-grid { grid-template-columns:1fr; gap:2rem; }
      .hero { padding:7rem 1.5rem 3rem; }
      .section { padding:3.5rem 1.5rem; }
      .services-grid { grid-template-columns:1fr; }
      .nav-logo img { height:30px; }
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

<nav class="nav" id="nav">
  <a href="index.php" class="nav-logo"><img src="assets/images/Benefides_logo.png" alt="Benefides Technologies"></a>
  <div class="nav-links" id="navLinks">
    <a href="index.php" class="active">Home</a>
    <a href="#services">Services</a>
    <a href="#industries">Industries</a>
    <a href="contact.php" class="nav-cta">Contact Us</a>
  </div>
  <button class="hamburger" id="hamburger" aria-label="Toggle menu"><span></span><span></span><span></span></button>
</nav>

<section class="hero">
  <div class="hero-content fade-up">
    <div class="hero-badge">● Benefides Technologies</div>
    <h1>Global Technology &amp;<br>Consulting Group<br><span class="gradient">Delivering Intelligent Solutions</span></h1>
    <p>A global innovation platform delivering intelligent solutions to a connected world. From product design to production-grade software and AI-powered systems.</p>
    <div class="hero-tags">
      <span>Branding</span><span>UI/UX</span><span>Software Solutions</span>
      <span>Advanced AI</span><span>Cybersecurity</span>
    </div>
    <a href="contact.php" class="hero-cta">Get In Touch →</a>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="pillars-grid">
      <div class="pillar-card fade-up"><div class="pillar-icon">⚙️</div><h3>Technical Excellence</h3><p>Delivering robust and scalable software solutions to meet complex business challenges.</p></div>
      <div class="pillar-card fade-up"><div class="pillar-icon">🎨</div><h3>Creative Innovation</h3><p>Crafting compelling designs, from user interfaces to stunning graphics, that leave a lasting impact.</p></div>
      <div class="pillar-card fade-up"><div class="pillar-icon">🔒</div><h3>Cybersecurity Assurance</h3><p>Ensuring secure systems with advanced data protection measures.</p></div>
      <div class="pillar-card fade-up"><div class="pillar-icon">📈</div><h3>Scalable Infrastructure</h3><p>Building reliable systems that optimize workflows and support seamless growth.</p></div>
    </div>
  </div>
</section>

<section class="section services-bg" id="services">
  <div class="container">
    <span class="section-label">What We Do</span>
    <h2 class="section-title fade-up">Services</h2>
    <p class="section-desc fade-up">We offer a comprehensive suite of technology services designed to help businesses build, scale, and secure their digital operations.</p>
    <div class="services-grid">
      <div class="service-card fade-up"><div class="service-num">01</div><h4>Product Design &amp; UX</h4><p>Research-driven interface design and visual identity systems. We map user journeys, build design systems, and deliver production-ready assets your engineering team can implement directly.</p></div>
      <div class="service-card fade-up"><div class="service-num">02</div><h4>Digital Engineering</h4><p>Full-cycle engineering for web and enterprise platforms. We architect, build, and ship high-performance websites, web applications, APIs, and cloud-native software using scalable, maintainable code.</p></div>
      <div class="service-card fade-up"><div class="service-num">03</div><h4>Mobile Development</h4><p>Native and cross-platform mobile applications for iOS and Android. We handle everything from prototyping to App Store deployment and post-launch support.</p></div>
      <div class="service-card fade-up"><div class="service-num">04</div><h4>AI Solutions</h4><p>Custom AI agents, intelligent automation, and data intelligence systems. We design, train, and deploy AI that solves real business problems at scale.</p></div>
      <div class="service-card fade-up"><div class="service-num">05</div><h4>Cloud &amp; Infrastructure</h4><p>Cloud architecture, migration, and managed services across AWS, Azure, and GCP. DevOps pipelines, monitoring, and infrastructure-as-code for reliable operations.</p></div>
      <div class="service-card fade-up"><div class="service-num">06</div><h4>Cybersecurity</h4><p>End-to-end security services including audits, compliance consulting, penetration testing, and continuous monitoring to protect your digital assets.</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <span class="section-label">AI Capabilities</span>
    <h2 class="section-title fade-up">Revolutionize Operations with AI</h2>
    <div class="ai-grid">
      <div class="ai-card fade-up"><h4>Custom Large Language Models</h4><p>Bespoke AI models tailored to your business needs, ensuring precision and effectiveness in specific tasks.</p></div>
      <div class="ai-card fade-up"><h4>Intelligent Automation</h4><p>AI-powered agents and workflow automation that reduce manual effort and drive data-backed decision-making.</p></div>
      <div class="ai-card fade-up"><h4>Multilingual Solutions</h4><p>Solutions that communicate and operate fluently across multiple languages, serving global audiences at scale.</p></div>
    </div>
  </div>
</section>

<section class="section services-bg">
  <div class="container" style="text-align:center;">
    <span class="section-label">How We Work</span>
    <h2 class="section-title fade-up" style="margin:0 auto 0.5rem;">Our Approach</h2>
    <div class="process-steps">
      <div class="process-step fade-up"><div class="step-num">1</div><h4>Discover &amp; Define</h4><p>We start by understanding your business, users, and technical landscape to define the right problems to solve.</p></div>
      <div class="process-step fade-up"><div class="step-num">2</div><h4>Design &amp; Build</h4><p>Our teams design, architect, and engineer solutions using proven frameworks and modern tooling.</p></div>
      <div class="process-step fade-up"><div class="step-num">3</div><h4>Deploy &amp; Evolve</h4><p>We ship to production, monitor performance, and iterate based on real-world data and feedback.</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container" style="text-align:center;">
    <span class="section-label">Our Philosophy</span>
    <h2 class="section-title fade-up" style="margin:0 auto 0.5rem;">Our Core Pillars</h2>
    <div class="core-grid">
      <div class="core-card fade-up"><h4>Envision</h4><p>Turning ideas into reality by envisioning tomorrow's solutions today. We align technology with foresight to drive impactful strategies.</p></div>
      <div class="core-card fade-up"><h4>Innovate</h4><p>Driving progress through innovation by integrating cutting-edge technologies like generative AI and custom solutions.</p></div>
      <div class="core-card fade-up"><h4>Excel</h4><p>Achieving excellence with a commitment to quality, transparency, and scalable solutions that exceed expectations.</p></div>
    </div>
  </div>
</section>

<section class="section industries-bg" id="industries">
  <div class="container" style="text-align:center;">
    <span class="section-label">Sectors We Serve</span>
    <h2 class="section-title fade-up" style="margin:0 auto 0.5rem;">Empowering Businesses Worldwide</h2>
    <div class="industries-grid">
      <span class="industry-tag">Healthcare</span><span class="industry-tag">Education</span>
      <span class="industry-tag">Retail</span><span class="industry-tag">Insurance</span>
      <span class="industry-tag">Finance</span><span class="industry-tag">Technology</span>
      <span class="industry-tag">Logistics</span><span class="industry-tag">Manufacturing</span>
      <span class="industry-tag">Real Estate</span><span class="industry-tag">Hospitality</span>
      <span class="industry-tag">Entertainment</span><span class="industry-tag">Energy</span>
      <span class="industry-tag">Agriculture</span><span class="industry-tag">Transportation</span>
      <span class="industry-tag">Telecommunications</span><span class="industry-tag">E-commerce</span>
      <span class="industry-tag">Public Sector</span><span class="industry-tag">Non-Profit Organizations</span>
    </div>
  </div>
</section>

<section class="cta-banner">
  <h2 class="fade-up">Take the First Step Towards Innovation. Let's Build Something Extraordinary Together.</h2>
  <a href="contact.php" class="hero-cta">Contact Us →</a>
</section>

<footer class="footer">
  <div class="footer-grid">
    <div class="footer-about">
      <div class="footer-logo"><img src="assets/images/Benefides_logo.png" alt="Benefides Technologies"></div>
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
  window.addEventListener('scroll', () => { document.getElementById('nav').classList.toggle('scrolled', window.scrollY > 50); });
  const observer = new IntersectionObserver((entries) => { entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); }); }, { threshold: 0.1 });
  document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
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
