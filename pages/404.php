<?php
// ============================================
// 404 ERROR PAGE - Page Not Found
// ============================================

// Set HTTP response code to 404
http_response_code(404);

// Page configuration
$page_title = "404 - Page Not Found | Clibase";
$page_description = "Oops! The page you're looking for doesn't exist or has been moved.";

// Include header
include '../includes/header.php';
?>

<section class="wrapper bg-light">
      <div class="container pt-12 pt-md-14 pb-14 pb-md-16 mt-xs-10 mt-lg-15">
        <div class="row">
          <div class="col-lg-9 col-xl-8 mx-auto">
            <figure class="mb-10"><img class="img-fluid" src="<?php echo asset_url('/img/illustrations/404.png'); ?>" srcset="<?php echo asset_url('img/illustrations/404@2x.png'); ?> 2x" alt=""></figure>
          </div>
          <!-- /column -->
          <div class="col-lg-8 col-xl-7 col-xxl-6 mx-auto text-center">
            <h1 class="mb-3">Oops! Page Not Found.</h1>
            <p class="lead mb-7 px-md-12 px-lg-5 px-xl-7">The page you are looking for is not available or has been moved. Try a different page or go to homepage with the button below.</p>
            <a href="../index.php" class="btn btn-primary rounded-pill">Go to Homepage</a>
          </div>
          <!-- /column -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container -->
    </section>

<?php include '../includes/footer.php'; ?>