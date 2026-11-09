<?php
$title  = 'Home';
$active = 'index';

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/header.php';
?>

  <main class="home">

    <section class="intro-hero">

      <div class="intro-main">

        <p class="hero-hello" data-words="Hello, I'm|Ralph Rafols">Hello, I'm Ralph Rafols</p>
        <h1>Peak is temporary.<br><span>Progress is absolute</span></h1>
        <p class="hero-sub">I'm a third-year Bachelor of Science in <span class="hl">Information Technology</span> student at Pamantasan ng Lungsod ng Valenzuela, exploring the world of <span class="hl-color">web development</span>, <span class="hl-color">programming</span>, and <span class="hl-color">technology</span>.</p>
        <p class="hero-desc">I enjoy turning ideas into <span class="hl">functional and creative projects</span> while continuously improving my skills through <span class="hl-color">hands-on experience</span>. I'm still learning, experimenting, and discovering where my interests can take me in the IT field.</p>

        <div class="hero-buttons">
          <a href="/portfolio.php" class="button">View my portfolio</a>
          <a href="/contact.php" class="button secondary">Contact me</a>
        </div>

        <div class="intro-connect">
          <span class="connect-label">Connect</span>
          <ul class="intro-links">
            <li><a href="https://github.com/waeefallzzz" target="_blank" rel="noopener" aria-label="GitHub"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg></a></li>
            <li><a href="https://linkedin.com/in/waeefallzzz" target="_blank" rel="noopener" aria-label="LinkedIn"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg></a></li>
            <li><a href="mailto:ralphbenedictrafols11@gmail.com" aria-label="Email"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></a></li>
          </ul>
        </div>

      </div>

      <div class="hero-visual">
        <div class="hero-circle"><img src="/images/peek_img.jpg" alt="Ralph Rafols"></div>
        <aside class="hero-details">
          <div class="detail"><span class="detail-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg></span><p>BS Information Technology</p></div>
          <div class="detail"><span class="detail-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span><p>Valenzuela City, Philippines</p></div>
          <div class="detail"><span class="detail-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></span><p>Building web projects</p></div>
        </aside>
      </div>

    </section>


    <section class="showcase-strip" id="showcase-strip">
      <h3 class="sub-title">Showcase</h3>
      <div class="strip-grid">
        <figure><img src="/images/JeriCoffee_Poster.jpg" alt="Jeri Coffee poster"></figure>
        <figure><img src="/images/net1.png" alt="Jeri Coffee flyers"></figure>
        <figure><img src="/images/art1.png" alt="Jeri Coffee social media"></figure>
      </div>
    </section>

    <section class="focus">
      <h3 class="sub-title">What I do</h3>
      <div class="focus-grid">
        <a href="/profile.php" class="focus-item">
          <span class="focus-num">01</span>
          <h3>Web Development</h3>
          <p>I build and customize websites using <span class="hl">HTML, CSS, and JavaScript</span>, and explore <span class="hl-color">PHP and MySQL</span> to understand how websites work on the backend.</p>
          <span class="focus-link">See profile &rarr;</span>
        </a>
        <a href="/portfolio.php" class="focus-item">
          <span class="focus-num">02</span>
          <h3>Graphic Design</h3>
          <p>I create <span class="hl">visually appealing designs</span> for various media, focusing on <span class="hl-color">branding, posters, and digital graphics</span>.</p>
          <span class="focus-link">See portfolio &rarr;</span>
        </a>
        <a href="/profile.php" class="focus-item">
          <span class="focus-num">03</span>
          <h3>UI/UX Design</h3>
          <p>I design <span class="hl">intuitive and user-friendly interfaces</span>, focusing on the overall <span class="hl-color">user experience</span> and visual appeal.</p>
          <span class="focus-link">See profile &rarr;</span>
        </a>
      </div>
    </section>

    <section class="now">
      <h3 class="sub-title">Right now</h3>
      <ul class="now-list">
        <li class="now-item">
          <span class="now-label">Learning</span>
          <p><span class="hl">PHP and MySQL</span>, and how the backend side of a website fits together.</p>
        </li>
        <li class="now-item">
          <span class="now-label">Building</span>
          <p><span class="hl">Small web projects</span> and design pieces that sharpen my skills with every iteration.</p>
        </li>
        <li class="now-item is-open">
          <span class="now-label">Open to</span>
          <p><span class="hl">Internships, collaborations</span>, and chances to learn on real projects.</p>
        </li>
      </ul>
    </section>

    <section class="closing">
      <p><span class="hl">Have a project in mind</span> or an opportunity to share? Feel free to reach out.</p>
      <a href="/contact.php" class="button">Contact me</a>
    </section>

  </main>

<?php include __DIR__ . '/../includes/footer.php'; ?>