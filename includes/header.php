<?php
// ============================================
// SITE HEADER - Included on EVERY page
// ============================================

// Make sure config is loaded
if (!isset($site_name)) {
    require_once __DIR__ . '/config.php';
}

require_once __DIR__ . '/functions.php';

// Set default page title if not set
$page_title = $page_title ?? $site_name;
$page_description = $page_description ?? "Welcome to " . $site_name;

// Get current page for active navigation
$current_page = basename($_SERVER['PHP_SELF']);
$is_contact_page = $current_page == 'contact.php';
// echo($current_page);
$navbar_theme = $is_contact_page ? 'navbar-dark' : ($current_page == 'faqs.php' ? 'navbar-dark' : 'navbar-light');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta name="author" content="<?php echo $site_name; ?>">
    
    <title><?php echo htmlspecialchars($page_title); ?></title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_url('css/new/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_url('css/new/plugins.css'); ?>">
    <!-- <link rel="stylesheet" href="<?php echo asset_url('css/colors/fuchsia.css'); ?>"> -->
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo asset_url('img/favicon.ico'); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo asset_url('img/favicon-16x16.png'); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo asset_url('img/favicon-32x32.png'); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo asset_url('img/apple-touch-icon.png'); ?>">
    <link rel="manifest" href="<?php echo asset_url('img/site.webmanifest'); ?>">
    <meta name="msapplication-TileColor" content="#0073cd">
    <meta name="theme-color" content="#0073cd">
</head>
<body>
<header class="position-absolute w-100">
      <nav class="navbar navbar-expand-lg center-nav transparent <?php echo $navbar_theme; ?>">
        <div class="container flex-lg-row flex-nowrap align-items-center">
          <div class="navbar-brand w-100">
            <a href="<?php echo site_url(); ?>">
              <img src="<?php echo asset_url('img/clibase-logo.png'); ?>" alt="" style="max-height: 50px; width: auto;" />
            </a>
          </div>
          <div class="navbar-collapse offcanvas offcanvas-nav offcanvas-start">
            <div class="offcanvas-header d-lg-none">
              <h3 class="text-white fs-30 mb-0">Sandbox</h3>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body ms-lg-auto d-flex flex-column h-100">
              <ul class="navbar-nav">
                <li class="nav-item dropdown dropdown-mega">
                  <a class="nav-link dropdown-toggle">Solutions</a>
                  <?php echo render_solutions_menu(); ?>
                </li>
                <li class="nav-item dropdown dropdown-mega">
                  <a class="nav-link dropdown-toggle">Industries</a>
                  <?php echo render_industries_menu(); ?>
                </li>
                <li class="nav-item dropdown dropdown-mega">
                  <a class="nav-link" href="<?php echo site_url('pages/hardware.php'); ?>" >Hardware</a>
                </li>
                <!-- <li class="nav-item dropdown dropdown-mega">
                  <a class="nav-link" href="<?php echo site_url('pages/clients.php'); ?>" >Clients</a>
                </li> -->
                <!-- <li class="nav-item dropdown dropdown-mega">
                  <a class="nav-link" href="<?php echo site_url('pages/about.php'); ?>" >About</a>
                </li> -->
                <!-- <li class="nav-item dropdown dropdown-mega">
                  <a class="nav-link" href="<?php echo site_url('pages/contact.php'); ?>" >Contact Us</a>
                </li> -->
                <!-- <li class="nav-item dropdown dropdown-mega">
                  <a class="nav-link" href="<?php echo site_url('pages/faqs.php'); ?>" >FAQs</a>
                </li> -->
                <li class="nav-item dropdown dropdown-mega">
                  <a class="nav-link" href="<?php echo site_url('pages/pricing.php'); ?>" >Pricing</a>
                </li>
                <li class="nav-item dropdown dropdown-mega">
                  <a class="nav-link dropdown-toggle">Resources</a>
                  <?php echo render_resources_menu(); ?>
                </li>
              </ul>
              <!-- /.navbar-nav -->
              <div class="offcanvas-footer d-lg-none">
                <div>
                  <a href="mailto:first.last@email.com" class="link-inverse">info@email.com</a>
                  <br /> 00 (123) 456 78 90 <br />
                  <nav class="nav social social-white mt-4">
                    <a href="#"><i class="uil uil-twitter"></i></a>
                    <a href="#"><i class="uil uil-facebook-f"></i></a>
                    <a href="#"><i class="uil uil-dribbble"></i></a>
                    <a href="#"><i class="uil uil-instagram"></i></a>
                    <a href="#"><i class="uil uil-youtube"></i></a>
                  </nav>
                  <!-- /.social -->
                </div>
              </div>
              <!-- /.offcanvas-footer -->
            </div>
            <!-- /.offcanvas-body -->
          </div>
          <!-- /.navbar-collapse -->
          <div class="navbar-other w-100 d-flex ms-auto">
            <ul class="navbar-nav flex-row align-items-center ms-auto">
              <li class="nav-item d-none d-md-block">
                <a href="https://clibase.tech/learn/" class="btn btn-primary rounded-xl" target="_blank">Book demo Now</a>
              </li>
              <li class="nav-item d-lg-none">
                <button class="hamburger offcanvas-nav-btn"><span></span></button>
              </li>
            </ul>
            <!-- /.navbar-nav -->
          </div>
          <!-- /.navbar-other -->
        </div>
        <!-- /.container -->
      </nav>
      <!-- /.navbar -->
    </header>
    
    <!-- Main Content Area -->
    <main id="main-content" class="main-content" tabindex="-1">
    <script>
        // Define logo URLs from PHP
        const logoGradientUrl = "<?php echo asset_url('img/logo.png'); ?>";
        const logoWhiteUrl = "<?php echo asset_url('img/logo2.png'); ?>";
    </script>