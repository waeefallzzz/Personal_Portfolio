<?php
$title  = 'Contact';
$active = 'contact';
include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/header.php';
?>

  <main class="contact-page">

    <header class="page-banner">
      <h1 class="sr-only">Contact</h1>
      <p class="page-lead">Have an internship, project, or idea in mind? Let's talk.</p>
    </header>

    <div class="contact-wrap">

      <section class="page-section">
        <h3 class="sub-title">Send a message</h3>

        <div class="contact-split">

          <figure class="contact-visual">
            <img src="/images/peek_img.jpg" alt="Photo of Ralph" onerror="this.remove()">
          </figure>

          <form class="contact-form" id="contact-form">
            <input type="checkbox" name="botcheck" style="display:none" tabindex="-1" autocomplete="off">

            <div class="field">
              <label for="cf-name">Name</label>
              <input type="text" id="cf-name" name="name" placeholder="Your name" required>
            </div>

            <div class="field">
              <label for="cf-email">Email</label>
              <input type="email" id="cf-email" name="email" placeholder="you@example.com" required>
            </div>

            <div class="field">
              <label for="cf-message">Message</label>
              <textarea id="cf-message" name="message" placeholder="Write your message here..." required></textarea>
            </div>

            <div class="form-actions">
              <button type="submit" class="button">Send message</button>
              <a href="/images/resume.pdf" class="button secondary" download>Download resume</a>
              <p class="form-note" id="form-note" role="status"></p>
            </div>
          </form>

        </div>
      </section>

      <section class="page-section contact-channels">
        <h3 class="sub-title">Direct channels</h3>

        <ul class="contact-list">
          <li><a href="mailto:ralphbenedictrafols11@gmail.com">Email <span>ralphbenedictrafols11@gmail.com</span></a></li>
          <li><a href="https://facebook.com/waeefallzz" target="_blank" rel="noopener">Facebook <span>@waeefallzz</span></a></li>
          <li><a href="https://github.com/waeefallzzz" target="_blank" rel="noopener">GitHub <span>@waeefallzzz</span></a></li>
          <li><a href="https://linkedin.com/in/waeefallzzz" target="_blank" rel="noopener">LinkedIn <span>@waeefallzzz</span></a></li>
        </ul>

      </section>

    </div>

  </main>

<?php include __DIR__ . '/../includes/footer.php'; ?>