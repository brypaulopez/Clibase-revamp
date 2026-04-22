<?php
// ============================================
// HOME PAGE - Clibase
// ============================================

// At the very top of index.php <-- method 3
// ob_start();

// // Check if the request is for a non-existent page
// $request = $_SERVER['REQUEST_URI'];
// $valid_routes = ['/', '/index.php', '/pages/about.php', '/pages/faqs.php', '/pages/solutions.php', '/pages/contact.php'];

// if (!in_array($request, $valid_routes) && !file_exists('.' . $request)) {
//     include 'pages/404.php';
//     exit();
// } // <-- end of method 3

require_once 'includes/config.php';

$page_title = "Clibase - Complete Business Management Solution";
$page_description = "Enterprise management, POS, inventory, eCommerce, and loyalty programs all in one platform";
$page_script = "faqs.js";

include 'includes/header.php';
?>

<!-- Hero Section -->
<?php include 'includes/sections/hero.php'; ?>
<!-- Include all sections -->
<?php include 'includes/sections/industries.php'; ?>
<?php include 'includes/sections/mid-message.php'; ?>
<?php include 'includes/sections/leading-brands.php'; ?>
<?php include 'includes/sections/accredited.php'; ?>
<?php include 'includes/sections/case-studies.php'; ?>
<?php include 'includes/sections/ai-journey.php'; ?>
<?php include 'includes/sections/knowledge-base.php'; ?>
<?php include 'includes/sections/contact.php'; ?>

<?php include 'includes/footer.php'; ?>