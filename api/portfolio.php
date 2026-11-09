<?php
$title  = 'Portfolio';
$active = 'portfolio';
include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/header.php';
?>

  <main class="portfolio-page">

    <header class="page-banner">
      <h1 class="sr-only">Portfolio</h1>
      <p class="page-lead">Things I've built, earned, and explored.</p>
    </header>

    <section class="page-section">

      <div class="tabs" role="tablist" aria-label="Portfolio sections">
        <button type="button" class="tab" role="tab" id="tab-projects" data-tab="projects" aria-controls="panel-projects" aria-selected="true">
          <svg viewBox="0 0 24 24" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
          Projects
        </button>
        <button type="button" class="tab" role="tab" id="tab-certificates" data-tab="certificates" aria-controls="panel-certificates" aria-selected="false" tabindex="-1">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
          Certificates
        </button>
        <button type="button" class="tab" role="tab" id="tab-side-quests" data-tab="side-quests" aria-controls="panel-side-quests" aria-selected="false" tabindex="-1">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
          Side Quests
        </button>
        <button type="button" class="tab" role="tab" id="tab-tech-stack" data-tab="tech-stack" aria-controls="panel-tech-stack" aria-selected="false" tabindex="-1">
          <svg viewBox="0 0 24 24" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
          Tech Stack
        </button>
      </div>

      <div class="tab-panel" id="panel-projects" role="tabpanel" aria-labelledby="tab-projects">
        <div class="filter-bar" role="group" aria-label="Filter feats by category">
          <button type="button" class="chip active" data-filter="all" aria-pressed="true">All</button>
          <button type="button" class="chip" data-filter="networking" aria-pressed="false">Networking</button>
          <button type="button" class="chip" data-filter="web-design" aria-pressed="false">Web Design</button>
          <button type="button" class="chip" data-filter="figma" aria-pressed="false">Figma</button>
          <button type="button" class="chip" data-filter="multimedia" aria-pressed="false">Multi-media</button>
          <button type="button" class="chip" data-filter="programming" aria-pressed="false">Programming</button>
          <button type="button" class="chip" data-filter="collections" aria-pressed="false">Collections</button>
          <button type="button" class="chip" data-filter="database" aria-pressed="false">Database</button>
        </div>

        <div class="feat-grid">
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="networking">
            <img class="feat-cover" src="/images/net1.png" alt="Department Network Design preview" loading="lazy">
            <div class="feat-top"><span>Feat 01</span><span class="feat-tag">Networking</span></div>
            <h3>Department Network Design</h3>
            <p>A color-coded network with separate LANs for each department.</p>
            <ul class="feat-tools"><li>Cisco</li><li>Packet Tracer</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/net1.png" alt="Feat screenshot" loading="lazy">
              <p class="feat-long">A multi-department network built in Packet Tracer. Each department sits on its own LAN, and the groups are linked together through switches and routers. It helped me practice planning a network layout and connecting separate segments.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="networking">
            <img class="feat-cover" src="/images/net2.png" alt="Multi-Branch Topology preview" loading="lazy">
            <div class="feat-top"><span>Feat 01</span><span class="feat-tag">Networking</span></div>
            <h3>Multi-Branch Topology</h3>
            <p>A large topology of branch networks linked by WAN connections.</p>
            <ul class="feat-tools"><li>Cisco</li><li>Packet Tracer</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/net2.png" alt="Feat screenshot" loading="lazy">
              <p class="feat-long">A larger Packet Tracer topology with several branch clusters joined through highlighted WAN links. It taught me how bigger networks stay organized and how traffic is routed between sites.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="networking">
            <img class="feat-cover" src="/images/net3.png" alt="Subnetting Network preview" loading="lazy">
            <div class="feat-top"><span>Feat 01</span><span class="feat-tag">Networking</span></div>
            <h3>Subnetting Network</h3>
            <p>A network split into several subnets, one for each LAN cluster.</p>
            <ul class="feat-tools"><li>Cisco</li><li>Packet Tracer</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/net3.png" alt="Feat screenshot" loading="lazy">
              <p class="feat-long">A network divided into multiple subnets, with each cluster of devices on its own address range. It gave me hands-on practice with subnetting and assigning addresses across a topology.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="networking">
            <img class="feat-cover" src="/images/net4.png" alt="Supermarket Network Plan preview" loading="lazy">
            <div class="feat-top"><span>Feat 01</span><span class="feat-tag">Networking</span></div>
            <h3>Supermarket Network Plan</h3>
            <p>The logical network layout for a supermarket.</p>
            <ul class="feat-tools"><li>Cisco</li><li>Packet Tracer</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/net4.png" alt="Feat screenshot" loading="lazy">
              <p class="feat-long">The logical view of a network plan for a supermarket, with a central hub connecting many devices and a few remote groups. It shows how I plan a network around a real place and its needs.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="web-design">
            <img class="feat-cover" src="/images/web1.png" alt="Product Admin Dashboard preview" loading="lazy">
            <div class="feat-top"><span>Feat 02</span><span class="feat-tag">Web Design</span></div>
            <h3>Product Admin Dashboard</h3>
            <p>A PHP and MySQL admin page for managing store products.</p>
            <ul class="feat-tools"><li>HTML</li><li>CSS</li><li>PHP</li><li>MySQL</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/web1.png" alt="Feat screenshot" loading="lazy">
              <p class="feat-long">An admin page for a small online store. It lists products with their stock status, prices and discounts, shows the total inventory value, and has a form for adding new products with an image. I built it to practice how a PHP page talks to a MySQL database.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="figma">
            <img class="feat-cover" src="/images/figma1.png" alt="Meljune Store Dashboard preview" loading="lazy">
            <div class="feat-top"><span>Feat 03</span><span class="feat-tag">Figma</span></div>
            <h3>Meljune Store Dashboard</h3>
            <p>A prototype for a store management system.</p>
            <ul class="feat-tools"><li>Figma</li><li>Prototype</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/figma1.png" alt="Feat screenshot" loading="lazy">
              <p class="feat-long">A Figma prototype for a store management system. It includes dashboard, products, categories, suppliers, inventory, point of sale and settings pages, linked together with prototype flows.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
           <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="figma">
            <img class="feat-cover" src="/images/figma2.png" alt="Self Reflection Prototype preview" loading="lazy">
            <div class="feat-top"><span>Feat 03</span><span class="feat-tag">Figma</span></div>
            <h3>Self Reflection Prototype</h3>
            <p>An interactive prototype with pages on different parts of the self.</p>
            <ul class="feat-tools"><li>Figma</li><li>Prototype</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/figma2.png" alt="Feat screenshot" loading="lazy">
              <p class="feat-long">An interactive Figma prototype made of themed pages, with sections such as the physical, spiritual, digital and future self. I used it to practice laying out content-heavy pages and linking them into a flow.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
           <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="figma">
            <img class="feat-cover" src="/images/figma3.png" alt="Teki Monkey Website preview" loading="lazy">
            <div class="feat-top"><span>Feat 03</span><span class="feat-tag">Figma</span></div>
            <h3>Teki Monkey Website</h3>
            <p>A desktop and mobile website design with a booking flow.</p>
            <ul class="feat-tools"><li>Figma</li><li>Prototype</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/figma3.png" alt="Feat screenshot" loading="lazy">
              <p class="feat-long">A website design for Teki Monkey made for both desktop and mobile. The prototype follows a booking flow from the details form all the way to the confirmation page.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
           <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="figma">
            <img class="feat-cover" src="/images/figma4.png" alt="Naruto Themed Mobile App preview" loading="lazy">
            <div class="feat-top"><span>Feat 03</span><span class="feat-tag">Figma</span></div>
            <h3>Naruto Themed Mobile App</h3>
            <p>Mobile app screens with a Naruto theme.</p>
            <ul class="feat-tools"><li>Figma</li><li>Prototype</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/figma4.png" alt="Feat screenshot" loading="lazy">
              <p class="feat-long">A set of iPhone screens with a Naruto theme, including a welcome screen, login, create account, profile and home screen. I made it to practice mobile layouts and connecting screens in a prototype.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="multimedia">
            <img class="feat-cover" src="/images/JeriCoffee_Poster.jpg" alt="Jeri Coffee Poster preview" loading="lazy">
            <div class="feat-top"><span>Feat 04</span><span class="feat-tag">Multi-media</span></div>
            <h3>Jeri Coffee Poster</h3>
            <p>A teaser poster for a coffee brand.</p>
            <ul class="feat-tools"><li>Photoshop</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/JeriCoffee_Poster.jpg" alt="Jeri Coffee poster" loading="lazy">
              <p class="feat-long">A "brewing soon" poster for Jeri Coffee, showing coffee beans, an Americano and a Spanish Latte. I made it to practice composition and product-style visuals.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="multimedia">
            <img class="feat-cover" src="/images/JeriCoffee_Flyers_web.jpg" alt="Jeri Coffee Flyers preview" loading="lazy">
            <div class="feat-top"><span>Feat 04</span><span class="feat-tag">Multi-media</span></div>
            <h3>Jeri Coffee Flyers</h3>
            <p>Flyer designs for a coffee brand, shown as a mockup.</p>
            <ul class="feat-tools"><li>Photoshop</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/JeriCoffee_Flyers_web.jpg" alt="Jeri Coffee flyers" loading="lazy">
              <p class="feat-long">Flyer designs for Jeri Coffee presented in a mockup. They carry the "Kickstart your day" message and keep the same look as the rest of the brand pieces.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="multimedia">
            <img class="feat-cover" src="/images/JeriCoffee-Socmed.jpg" alt="Jeri Coffee Social Media Post preview" loading="lazy">
            <div class="feat-top"><span>Feat 04</span><span class="feat-tag">Multi-media</span></div>
            <h3>Jeri Coffee Social Media Post</h3>
            <p>A social media post with a "Kickstart your day" message.</p>
            <ul class="feat-tools"><li>Photoshop</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/JeriCoffee-Socmed.jpg" alt="Jeri Coffee social media post" loading="lazy">
              <p class="feat-long">A square social media post for Jeri Coffee with a cup of coffee, a bold headline and a price badge. I designed it to fit an Instagram and Facebook feed.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="programming">
            <img class="feat-cover" src="/images/prog1.png" alt="Menu Bar App preview" loading="lazy">
            <div class="feat-top"><span>Feat 05</span><span class="feat-tag">Programming</span></div>
            <h3>Menu Bar App</h3>
            <p>A small desktop app with a working menu bar.</p>
            <ul class="feat-tools"><li>Python</li><li>Tkinter</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/prog1.png" alt="Feat screenshot" loading="lazy">
              <p class="feat-long">A Python Tkinter window with a full menu bar and a button for loading and running a .py file. It was an exercise in building desktop interfaces with menus.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="programming">
            <img class="feat-cover" src="/images/prog2.png" alt="Snake and Ladder preview" loading="lazy">
            <div class="feat-top"><span>Feat 05</span><span class="feat-tag">Programming</span></div>
            <h3>Snake and Ladder</h3>
            <p>A playable Snake and Ladder board game.</p>
            <ul class="feat-tools"><li>Python</li><li>Tkinter</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/prog2.png" alt="Feat screenshot" loading="lazy">
              <p class="feat-long">A Snake and Ladder game made with Tkinter. It has a drawn board with snakes and ladders, player turns, a dice roll button and a new game button.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
                    <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="programming">
            <img class="feat-cover" src="/images/prog3.png" alt="Array Reshape Tool preview" loading="lazy">
            <div class="feat-top"><span>Feat 05</span><span class="feat-tag">Programming</span></div>
            <h3>Array Reshape Tool</h3>
            <p>A small tool that reshapes numbers into an array.</p>
            <ul class="feat-tools"><li>Python</li><li>Tkinter</li><li>NumPy</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/prog3.png" alt="Feat screenshot" loading="lazy">
              <p class="feat-long">A Tkinter app that takes two input numbers and a target shape, then reshapes them with NumPy. It also checks for invalid input and shows a message instead of crashing.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="programming">
            <img class="feat-cover" src="/images/prog4.png" alt="On-screen Keyboard preview" loading="lazy">
            <div class="feat-top"><span>Feat 05</span><span class="feat-tag">Programming</span></div>
            <h3>On-screen Keyboard</h3>
            <p>A clickable keyboard that types a name.</p>
            <ul class="feat-tools"><li>Python</li><li>Tkinter</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/prog4.png" alt="Feat screenshot" loading="lazy">
              <p class="feat-long">An on-screen keyboard where each letter is a button, with space and backspace keys. Pressing the buttons builds a name in the display box above.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="programming">
            <img class="feat-cover" src="/images/prog5.png" alt="Button Calculator preview" loading="lazy">
            <div class="feat-top"><span>Feat 05</span><span class="feat-tag">Programming</span></div>
            <h3>Button Calculator</h3>
            <p>A calculator that adds up chosen button values.</p>
            <ul class="feat-tools"><li>Python</li><li>Tkinter</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/prog5.png" alt="Feat screenshot" loading="lazy">
              <p class="feat-long">A calculator built from rows of number buttons and an operator row. You pick values and an operation, press Calculate, and the sum appears below.</p>
              <a class="button secondary feat-source" href="https://github.com/waeefallzzz" target="_blank" rel="noopener">Source code</a>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="collections">
            <img class="feat-cover" src="/images/art1.png" alt="The Hanged Man preview" loading="lazy">
            <div class="feat-top"><span>Feat 06</span><span class="feat-tag">Collections</span></div>
            <h3>The Hanged Man</h3>
            <p>Pixel art for a tarot-themed card.</p>
            <ul class="feat-tools"><li>Pixel art</li><li>Sprites</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/art1.png" alt="Game art one" loading="lazy">
              <p class="feat-long">Pixel art of The Hanged Man, made for a tarot-themed card game. It uses a dark night scene with a moon so the figure stands out.</p>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="collections">
            <img class="feat-cover" src="/images/art2.png" alt="The Lovers preview" loading="lazy">
            <div class="feat-top"><span>Feat 06</span><span class="feat-tag">Collections</span></div>
            <h3>The Lovers</h3>
            <p>Pixel art of two dancers under a street lamp.</p>
            <ul class="feat-tools"><li>Pixel art</li><li>Sprites</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/art2.png" alt="Game art two" loading="lazy">
              <p class="feat-long">Pixel art of The Lovers, showing two dancers on a starry night beside a street lamp. It is the artwork used on the matching card.</p>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="collections">
            <img class="feat-cover" src="/images/art3.png" alt="Death preview" loading="lazy">
            <div class="feat-top"><span>Feat 06</span><span class="feat-tag">Collections</span></div>
            <h3>Death</h3>
            <p>Pixel art of a hooded reaper with scythes.</p>
            <ul class="feat-tools"><li>Pixel art</li><li>Sprites</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/art3.png" alt="Game art three" loading="lazy">
              <p class="feat-long">Pixel art of Death, a hooded figure with glowing red eyes standing on a rock in a dark scene. It is the artwork used on the matching card.</p>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="collections">
            <img class="feat-cover" src="/images/card-hanged-man.png" alt="The Hanged Man Card preview" loading="lazy">
            <div class="feat-top"><span>Feat 06</span><span class="feat-tag">Collections</span></div>
            <h3>The Hanged Man Card</h3>
            <p>The finished card design with its stats and effect.</p>
            <ul class="feat-tools"><li>Pixel art</li><li>Card design</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/card-hanged-man.png" alt="The Hanged Man card" loading="lazy">
              <p class="feat-long">The finished The Hanged Man card for SoulBind, with its attack, defense and cost stats. Its effect gives an attack boost for two turns when the holder has the lowest health.</p>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="collections">
            <img class="feat-cover" src="/images/card-death.png" alt="Death Card preview" loading="lazy">
            <div class="feat-top"><span>Feat 06</span><span class="feat-tag">Collections</span></div>
            <h3>Death Card</h3>
            <p>The finished card design with its stats and effect.</p>
            <ul class="feat-tools"><li>Pixel art</li><li>Card design</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/card-death.png" alt="Death card" loading="lazy">
              <p class="feat-long">The finished Death card for SoulBind. Its effect lets it execute an opponent whose vessel is below a set threshold.</p>
            </div>
          </article>
          <article class="feat" tabindex="0" role="button" aria-haspopup="dialog" data-category="collections">
            <img class="feat-cover" src="/images/card-lovers.png" alt="The Lovers Card preview" loading="lazy">
            <div class="feat-top"><span>Feat 06</span><span class="feat-tag">Collections</span></div>
            <h3>The Lovers Card</h3>
            <p>The finished card design with its stats and effect.</p>
            <ul class="feat-tools"><li>Pixel art</li><li>Card design</li></ul>
            <div class="feat-more" hidden>
              <img src="/images/card-lovers.png" alt="The Lovers card" loading="lazy">
              <p class="feat-long">The finished The Lovers card for SoulBind. It can be combined with another Lovers card to increase attack.</p>
            </div>
          </article>
        </div>
      </div>

      <div class="tab-panel" id="panel-certificates" role="tabpanel" aria-labelledby="tab-certificates" hidden>
        <div class="cert-grid">
          <article class="cert" tabindex="0" role="button" aria-haspopup="dialog" data-tag="Certificate">
            <img class="cert-img" src="/images/sqlcert.png" alt="Introduction to SQL certificate" loading="lazy">
            <div class="cert-info">
              <h3>Introduction to SQL</h3>
              <p>Simplilearn SkillUP &middot; January 2026</p>
            </div>
            <div class="feat-more" hidden>
              <img src="/images/sqlcert.png" alt="Certificate" loading="lazy">
              <p class="feat-date">January 29, 2026</p>
              <p class="feat-long">A completion certificate for the Introduction to SQL course from Simplilearn SkillUP. It covered the basics of working with databases using SQL.</p>
            </div>
          </article>
          <article class="cert" tabindex="0" role="button" aria-haspopup="dialog" data-tag="Certificate">
            <img class="cert-img" src="/images/sqlcert2.png" alt="Mastering SQL Functions and Clauses certificate" loading="lazy">
            <div class="cert-info">
              <h3>Mastering SQL Functions and Clauses</h3>
              <p>CodeSignal &middot; February 2026</p>
            </div>
            <div class="feat-more" hidden>
              <img src="/images/sqlcert2.png" alt="Certificate" loading="lazy">
              <p class="feat-date">February 16, 2026</p>
              <p class="feat-long">A certificate from CodeSignal for finishing the Mastering SQL Functions and Clauses course, part of a Data Analysis for Insights learning path.</p>
            </div>
          </article>
        </div>
      </div>

      <div class="tab-panel" id="panel-side-quests" role="tabpanel" aria-labelledby="tab-side-quests" hidden>
        <p class="afk-lead"><span class="afk-dot" aria-hidden="true"></span>Status: away from keyboard</p>

        <ul class="afk-list">
          <li class="afk-item">
            <figure class="afk-photo"><img src="/images/games.png" alt="Games" loading="lazy"></figure>
            <span class="afk-num">01</span>
            <h4>Games</h4>
            <p>Games for fun, and for studying how good interactions are designed.</p>
          </li>
          <li class="afk-item">
            <figure class="afk-photo"><img src="/images/picko.png" alt="Wandering" loading="lazy"></figure>
            <span class="afk-num">02</span>
            <h4>Wandering</h4>
            <p>Hats on, trails ahead. Walks, new places, and anything outside.</p>
          </li>
          <li class="afk-item">
            <figure class="afk-photo"><img src="/images/ilog.jpg" alt="Nature" loading="lazy"></figure>
            <span class="afk-num">03</span>
            <h4>Nature</h4>
            <p>Rivers, forests, and animals: my favorite places to reset.</p>
          </li>
        </ul>
      </div>

      <div class="tab-panel" id="panel-tech-stack" role="tabpanel" aria-labelledby="tab-tech-stack" hidden>
        <div class="skill-groups">
          <div class="skill-group">
            <h3 class="skill-group-title">Frontend</h3>
            <ul class="skill-pills">
              <li class="skill-pill"><img src="/images/html.svg" alt=""><span>HTML</span></li>
              <li class="skill-pill"><img src="/images/css.svg" alt=""><span>CSS</span></li>
              <li class="skill-pill"><img src="/images/js.svg" alt=""><span>JavaScript</span></li>
            </ul>
          </div>
          <div class="skill-group">
            <h3 class="skill-group-title">Backend &amp; Data</h3>
            <ul class="skill-pills">
              <li class="skill-pill"><img src="/images/php.svg" alt=""><span>PHP</span></li>
              <li class="skill-pill"><img src="/images/sql.svg" alt=""><span>MySQL</span></li>
              <li class="skill-pill"><img src="/images/java.svg" alt=""><span>Java</span></li>
              <li class="skill-pill"><img src="/images/c-sharp.svg" alt=""><span>C#</span></li>
              <li class="skill-pill"><img src="/images/python.svg" alt=""><span>Python</span></li>
            </ul>
          </div>
          <div class="skill-group">
            <h3 class="skill-group-title">Design</h3>
            <ul class="skill-pills">
              <li class="skill-pill"><img src="/images/photoshop.svg" alt=""><span>Photoshop</span></li>
            </ul>
          </div>
          <div class="skill-group">
            <h3 class="skill-group-title">Networking</h3>
            <ul class="skill-pills">
              <li class="skill-pill"><img src="/images/cisco.svg" alt=""><span>Cisco</span></li>
            </ul>
          </div>
        </div>
      </div>

    </section>

  </main>

  <div class="showcase" id="feat-modal" aria-hidden="true">
    <div class="showcase-panel" role="dialog" aria-modal="true" aria-labelledby="feat-modal-title">
      <button type="button" class="showcase-close" aria-label="Close">&times;</button>
      <p class="feat-modal-tag"></p>
      <h2 class="feat-modal-title" id="feat-modal-title"></h2>
      <div class="feat-modal-body"></div>
    </div>
  </div>

<?php include __DIR__ . '/../includes/footer.php'; ?>