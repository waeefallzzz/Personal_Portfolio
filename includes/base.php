<?php
// Makes the site work both on Vercel (served from the domain root) and
// locally under XAMPP (e.g. http://localhost/portfolio-vercel-php/api/).
// On Vercel nothing changes. Locally, root paths like /css/style.css are
// rewritten to /portfolio-vercel-php/public/css/style.css.
$script = $_SERVER['SCRIPT_NAME'] ?? '';
$pos    = strpos($script, '/api/');

if ($pos !== false && $pos > 0) {
    $base = substr($script, 0, $pos);
    ob_start(function ($html) use ($base) {
        $html = preg_replace('#(href|src|action)="/(css|js|images)/#', '$1="' . $base . '/public/$2/', $html);
        $html = preg_replace('#(href|src|action)="/(index|profile|portfolio|contact)\.php#', '$1="' . $base . '/api/$2.php', $html);
        return $html;
    });
}
