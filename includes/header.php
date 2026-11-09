<?php
$nav = [
  'index'   => 'Home',
  'profile' => 'Profile',
  'portfolio'   => 'Portfolio',
  'contact' => 'Contact',
];
?>

  <header class="header">
    <a href="/index.php" class="logo"><span>Waeefallzz</span></a>
    <button type="button" class="nav-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="site-nav"><span></span><span></span><span></span></button>
    <nav id="site-nav">
<?php foreach ($nav as $file => $label): ?>
      <a href="/<?= $file ?>.php"<?= $file === $active ? ' class="active"' : '' ?>><?= $label ?></a>
<?php endforeach; ?>
    </nav>
  </header>