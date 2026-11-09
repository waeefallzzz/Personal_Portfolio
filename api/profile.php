<?php
$title  = 'Profile';
$active = 'profile';
include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/header.php';
?>

  <main class="profile-page">


    <section class="pf-hero">

      <div class="about-head">
        <h1 class="pf-name">Greetings!<br>I'm <span class="hl-color">Ralph Rafols</span></h1>
        <p class="pf-role">I can <span class="hl">make it happen.</span></p>
      </div>

      <div class="about-grid">

        <figure class="about-photo">
          <img src="/images/peek_img.jpg" alt="Ralph Rafols">
        </figure>

        <div class="about-info">

          <div class="about-cols">
            <div>
              <h3 class="about-title">Who Am I</h3>
              <p>I'm a <span class="hl">third-year Information Technology student</span> at Pamantasan ng Lungsod ng Valenzuela. My journey in IT is about learning how technology works, creating useful projects, and finding ways to <span class="hl-color">turn ideas into something real</span>.</p>
              <p>Outside technology, I enjoy <span class="hl">adventure, nature, animals</span>, and visual storytelling through <span class="hl-color">photography and videography</span>. I value personal growth, staying open to new experiences, and learning from the people and situations around me.</p>
            </div>

            <div>
              <h3 class="about-title">My Approach</h3>
              <p>I have been exploring <span class="hl-color">web development, programming, networking, databases, and digital design</span> through academic activities and personal projects. I enjoy <span class="hl">learning by experimenting</span>, solving problems, and improving my work one step at a time.</p>
              <p>I'm still discovering the path I want to specialize in, but I aim to keep building my skills, creating meaningful projects, and growing into a <span class="hl">capable IT professional</span>.</p>
            </div>
          </div>

          <div class="about-details">
            <h3 class="about-title">Personal Details</h3>
            <dl class="pf-facts">
              <div><dt>Full name</dt><dd>Ralph Benedict Rafols</dd></div>
              <div><dt>Course</dt><dd>BS Information Technology</dd></div>
              <div><dt>School</dt><dd>Pamantasan ng Lungsod ng Valenzuela</dd></div>
              <div><dt>Location</dt><dd>Valenzuela City, Philippines</dd></div>
              <div><dt>Focus</dt><dd>Currently Video Editing Maxxing</dd></div>
            </dl>
          </div>

        </div>
      </div>

    </section>

    <section class="profile-block">
      <h3 class="sub-title">Learning Journey</h3>

      <div class="cv-list">
        <article class="cv-row">
          <p class="cv-year">2026</p>
          <div>
            <h4 class="cv-role">Web Development Projects</h4>
            <p class="cv-org">Academic and personal projects</p>
          </div>
          <p class="cv-desc">Practicing front-end development with <span class="hl">HTML, CSS, and JavaScript</span> while exploring <span class="hl-color">PHP, MySQL</span>, and local development environments using XAMPP.</p>
        </article>

        <article class="cv-row">
          <p class="cv-year">2025–2026</p>
          <div>
            <h4 class="cv-role">IT Systems and Networking</h4>
            <p class="cv-org">Coursework and laboratory exercises</p>
          </div>
          <p class="cv-desc">Exploring network configuration, IP addressing, <span class="hl">VLANs, routing, and DHCP</span> through simulated network topologies.</p>
        </article>

        <article class="cv-row">
          <p class="cv-year">Ongoing</p>
          <div>
            <h4 class="cv-role">Programming and Databases</h4>
            <p class="cv-org">Continuous learning</p>
          </div>
          <p class="cv-desc">Strengthening programming fundamentals, <span class="hl">Java, JavaScript, SQL</span>, and the connection between front-end interfaces and <span class="hl-color">backend data</span>.</p>
        </article>
      </div>
    </section>

    <section class="profile-block">
      <h3 class="sub-title">Toolkit</h3>

      <div class="toolkit-grid">

        <article class="toolkit-card">
          <h4 class="toolkit-title">Build</h4>
          <ul class="toolkit-list">
            <li><span class="toolkit-name">VS Code</span><span class="toolkit-use">Code editor</span></li>
            <li><span class="toolkit-name">XAMPP</span><span class="toolkit-use">Local PHP and MySQL server</span></li>
            <li><span class="toolkit-name">MySQL Workbench</span><span class="toolkit-use">Database design and management</span></li>
            <li><span class="toolkit-name">Cisco Packet Tracer</span><span class="toolkit-use">Network simulation</span></li>
          </ul>
        </article>

        <article class="toolkit-card">
          <h4 class="toolkit-title">Design</h4>
          <ul class="toolkit-list">
            <li><span class="toolkit-name">Photoshop</span><span class="toolkit-use">Posters and graphics</span></li>
            <li><span class="toolkit-name">Figma</span><span class="toolkit-use">UI and prototypes</span></li>
            <li><span class="toolkit-name">Pixilart</span><span class="toolkit-use">Pixel art</span></li>
            <li><span class="toolkit-name">Canva</span><span class="toolkit-use">Graphic design</span></li>


          </ul>
        </article>

        <article class="toolkit-card">
          <h4 class="toolkit-title">Create</h4>
          <ul class="toolkit-list">
            <li><span class="toolkit-name">Capcut</span><span class="toolkit-use">Edits and cuts</span></li>
            <li><span class="toolkit-name">After Effects</span><span class="toolkit-use">Motion graphics</span></li>
          </ul>
        </article>

      </div>
    </section>

  </main>

<?php include __DIR__ . '/../includes/footer.php'; ?>