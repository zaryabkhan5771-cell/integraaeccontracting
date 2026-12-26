<?php
/* Shared site header — includes <head>, nav and opens <body>.
   Pages set: $pageTitle, $pageDesc, $active before including this file. */
$pageTitle = isset($pageTitle) ? $pageTitle : "INTEGRA AEC CONTRACTING";
$pageDesc  = isset($pageDesc)  ? $pageDesc  : "Corporate office fit-outs, banking sector fit-outs, commercial buildings and turnkey Civil & MEP projects in Karachi, Lahore & Islamabad — from concept to completion, under one roof.";
$active    = isset($active)    ? $active    : "";
$ogImage   = isset($ogImage)   ? $ogImage   : "assets/img/original/hero-office.jpg";
$siteUrl   = "https://www.integraaeccontracting.pk/";
$currentScript = basename(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : 'index.php');
if ($currentScript === 'index.php') {
  $pageUrl = $siteUrl;
} else {
  $pageUrl = $siteUrl . $currentScript;
}
if ($currentScript === 'project.php' && isset($slug)) {
  $pageUrl .= '?slug=' . rawurlencode($slug);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($pageDesc); ?>">
  <meta name="theme-color" content="#0a0b0f">
  <link rel="canonical" href="<?php echo htmlspecialchars($pageUrl); ?>">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="INTEGRA AEC CONTRACTING">
  <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
  <meta property="og:description" content="<?php echo htmlspecialchars($pageDesc); ?>">
  <meta property="og:url" content="<?php echo htmlspecialchars($pageUrl); ?>">
  <meta property="og:image" content="<?php echo htmlspecialchars($siteUrl . $ogImage); ?>">

  <!-- Fonts (graceful fallback to system serif/sans offline) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <noscript><style>.reveal{opacity:1;transform:none}</style></noscript>
</head>
<body>

  <!-- ===================== NAVBAR ===================== -->
  <header class="nav">
    <div class="container nav-inner">
      <a href="index.php" class="brand">
        <img src="assets/img/logo-icon.png" alt="" class="brand-logo">
        <span>INTEGRA <span class="gold">AEC</span><small>CONTRACTING</small></span>
      </a>

      <nav class="nav-links" aria-label="Main navigation">
        <a href="index.php"      class="<?php echo $active=='home'?'active':''; ?>">Home</a>
        <a href="about.php"      class="<?php echo $active=='about'?'active':''; ?>">About Us</a>
        <a href="services.php"   class="<?php echo $active=='services'?'active':''; ?>">Services</a>
        <a href="projects.php"   class="<?php echo $active=='projects'?'active':''; ?>">Projects</a>
        <a href="contact.php"    class="<?php echo $active=='contact'?'active':''; ?>">Contact</a>
      </nav>

      <div class="nav-cta">
        <a href="tel:+923213381083" class="nav-wa">Call Us &middot; 0321 3381083</a>
        <a href="contact.php" class="btn btn-gold">Get a Quote <span class="btn-arrow">&rarr;</span></a>
        <button class="nav-toggle" aria-label="Toggle menu"><span></span><span></span><span></span></button>
      </div>
    </div>
  </header>
