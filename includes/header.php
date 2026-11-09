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
    <nav>
<?php foreach ($nav as $file => $label): ?>
      <a href="/<?= $file ?>.php"<?= $file === $active ? ' class="active"' : '' ?>><?= $label ?></a>
<?php endforeach; ?>
    </nav>
  </header>
