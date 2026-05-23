<?php
/**
 * components/header.php
 * ─────────────────────
 * Reusable page header component.
 * Includes: <head> section, Bootstrap 5 CDN, Bootstrap Icons CDN,
 *           Google Fonts, custom CSS, and the sticky navbar.
 *
 * Expected variables (set before including this file):
 *   $page_title       — string — <title> tag content
 *   $meta_description — string — meta description content
 *   $active_page      — string — 'home' | 'projects' | 'contact' (optional)
 */

// Defaults
$page_title       = $page_title       ?? 'Ayessa C. Egnio — Data Analyst';
$meta_description = $meta_description ?? 'Personal portfolio of Ayessa C. Egnio, a Data Analyst and BS Information Systems graduate from Davao del Norte State College.';
$active_page      = $active_page      ?? 'home';

// Base URL helper (works in sub-directories too)
$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
          . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />

  <!-- ── SEO Meta Tags ──────────────────────────────────── -->
  <title><?= htmlspecialchars($page_title) ?></title>
  <meta name="description" content="<?= htmlspecialchars($meta_description) ?>" />
  <meta name="author"      content="Ayessa C. Egnio" />
  <meta name="keywords"    content="Ayessa Egnio, data analyst, information systems, DNSC, portfolio, Davao, data visualization, Power BI, Excel" />
  <meta name="robots"      content="index, follow" />

  <!-- ── Open Graph / Social Preview ───────────────────── -->
  <meta property="og:type"        content="website" />
  <meta property="og:title"       content="<?= htmlspecialchars($page_title) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($meta_description) ?>" />
  <meta property="og:image"       content="assets/images/profile_avatar.jpg" />
  <meta property="og:url"         content="<?= htmlspecialchars($base_url) ?>" />

  <!-- ── Favicon (SVG inline emoji fallback) ───────────── -->
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚡</text></svg>" />

  <!-- ── Google Fonts ───────────────────────────────────── -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet" />

  <!-- ── Bootstrap 5.3 CSS (CDN) ───────────────────────── -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous"
  />

  <!-- ── Bootstrap Icons (CDN) ─────────────────────────── -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
  />

  <!-- ── Custom Stylesheet ──────────────────────────────── -->
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>

<!-- ══════════════════════════════════════════════════════════
     NAVIGATION BAR
     Glassmorphism sticky navbar with brand, nav links, resume CTA
     ══════════════════════════════════════════════════════════ -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNav" aria-label="Main navigation">
  <div class="container">

    <!-- Brand / Logo -->
    <a class="navbar-brand" href="index.php" id="navBrand">
      My Portfolio
    </a>

    <!-- Mobile Toggle -->
    <button
      class="navbar-toggler border-0"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#navbarContent"
      aria-controls="navbarContent"
      aria-expanded="false"
      aria-label="Toggle navigation"
      id="navToggleBtn"
    >
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Nav Links -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
      <ul class="navbar-nav align-items-lg-center gap-lg-1 me-lg-3 py-2 py-lg-0">
        <li class="nav-item">
          <a
            class="nav-link <?= $active_page === 'home' ? 'active' : '' ?>"
            href="index.php#hero"
            id="navHome"
            aria-current="<?= $active_page === 'home' ? 'page' : 'false' ?>"
          >Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#about" id="navAbout">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#projects" id="navProjects">Projects</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#certificates" id="navCertificates">Certifications</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#contact" id="navContact">Contact</a>
        </li>
      </ul>

      <!-- Resume Download CTA -->
      <a
        class="nav-link btn-resume ms-lg-2"
        href="assets/Ayessa_C_Egnio_Resume.jpg"
        download="Ayessa_C_Egnio_Resume.jpg"
        target="_blank"
        id="navResumeBtn"
        role="button"
        aria-label="Download resume"
      >
        <i class="bi bi-download me-1"></i> Resume
      </a>
    </div><!-- /.navbar-collapse -->

  </div><!-- /.container -->
</nav>
<!-- END NAVIGATION -->
