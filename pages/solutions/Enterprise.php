<?php
// ============================================
// SOLUTIONS PAGE - Clibase (Updated per wireframe)
// ============================================

require_once '../../includes/config.php';

$page_title = "Solutions - Clibase";
$page_description = "Complete business management solutions including POS, inventory, eCommerce, and more";

include '../../includes/header.php';
?>

<section class="wrapper bg-soft-primary">
      <div class="container pt-10 pt-md-14 pb-8 text-center">
        <div class="row gx-lg-8 gx-xl-12 gy-10 align-items-center mt-xs-10 mt-lg-10">
          <div class="col-md-10 offset-md-1 offset-lg-0 col-lg-5 mt-lg-n2 text-center text-lg-start order-2 order-lg-0" data-cues="slideInDown" data-group="page-title" data-delay="600">
            <h1 class="display-1 mb-5 mx-md-10 mx-lg-0">Sandbox is effortless and powerful with <br /><span class="typer text-primary text-nowrap" data-delay="100" data-words="easy usage,fast transactions,secure payments"></span><span class="cursor text-primary" data-owner="typer"></span></h1>
            <p class="lead fs-lg mb-7">Achieve your saving goals. Have all your recurring and one time expenses and incomes in one place.</p>
            <div class="d-flex justify-content-center justify-content-lg-start" data-cues="slideInDown" data-group="page-title-buttons" data-delay="900">
              <span><a class="btn btn-lg btn-primary rounded me-2">Get a Free Demo</a></span>
              <span><a class="btn btn-lg btn-white rounded">Explore Solutions</a></span>
            </div>
          </div>
          <div class="col-lg-7">
            <div class="row">
              <div class="col-3 offset-1 offset-lg-0 col-lg-4 d-flex flex-column" data-cues="zoomIn" data-group="col-start" data-delay="300">
                <div class="ms-auto mt-auto"><img class="img-fluid rounded shadow-lg" src="<?php echo asset_url('img/photos/sa20.jpg') ?>" srcset="<?php echo asset_url('img/photos/sa20@2x.jpg') ?> 2x" alt="" /></div>
                <div class="ms-auto mt-5 mb-10"><img class="img-fluid rounded shadow-lg" src="<?php echo asset_url('img/photos/sa18.jpg') ?>" srcset="<?php echo asset_url('img/photos/sa18@2x.jpg') ?> 2x" alt="" /></div>
              </div>
              <!-- /column -->
              <div class="col-4 col-lg-5" data-cue="zoomIn">
                <div><img class="w-100 img-fluid rounded shadow-lg" src="<?php echo asset_url('img/photos/sa16.jpg') ?>" srcset="<?php echo asset_url('img/photos/sa16@2x.jpg') ?> 2x" alt="" /></div>
              </div>
              <!-- /column -->
              <div class="col-3 d-flex flex-column" data-cues="zoomIn" data-group="col-end" data-delay="300">
                <div class="mt-auto"><img class="img-fluid rounded shadow-lg" src="<?php echo asset_url('img/photos/sa21.jpg') ?>" srcset="<?php echo asset_url('img/photos/sa21@2x.jpg') ?> 2x" alt="" /></div>
                <div class="mt-5"><img class="img-fluid rounded shadow-lg" src="<?php echo asset_url('img/photos/sa19.jpg') ?>" srcset="<?php echo asset_url('img/photos/sa19@2x.jpg') ?> 2x" alt="" /></div>
                <div class="mt-5 mb-10"><img class="img-fluid rounded shadow-lg" src="<?php echo asset_url('img/photos/sa17.jpg') ?>" srcset="<?php echo asset_url('img/photos/sa17@2x.jpg') ?> 2x" alt="" /></div>
              </div>
              <!-- /column -->
            </div>
            <!-- /.row -->
          </div>
        </div>
      </div>
      <!-- /.container -->
    </section>
    <!-- /section -->
    <section class="wrapper bg-light">
      <div class="container pt-14 pt-md-16">
        <div class="row text-center">
          <div class="col-md-10 offset-md-1 col-lg-8 offset-lg-2">
            <h2 class="fs-16 text-uppercase text-muted mb-3">Enterprise Operations</h2>
            <h3 class="display-4  px-xl-10">Take Full Control of Your Business</h3>
            <h6 class="fs-16 text-uppercase text-muted mb-3">One integrated platform to manage, analyze and grow.</h6>
          </div>
          <!-- /column -->
        </div>
        <!-- /.row -->
        <div class="position-relative">
          <div class="shape rounded-circle bg-soft-blue rellax w-16 h-16" data-rellax-speed="1" style="bottom: -0.5rem; right: -2.2rem; z-index: 0;"></div>
          <div class="shape bg-dot primary rellax w-16 h-17" data-rellax-speed="1" style="top: -0.5rem; left: -2.5rem; z-index: 0;"></div>
          <div class="row gx-md-5 gy-5 text-center">
            <div class="col-md-6 col-xl-3">
              <div class="card shadow-lg">
                <div class="card-body">
                  <img src="<?php echo asset_url('img/icons/lineal/statistics.svg') ?>" class="svg-inject icon-svg icon-svg-md text-blue mb-3" alt="" />
                  <h4>Business Intelligence & Dashboards</h4>
                  <p class="mb-2">Nulla vitae elit libero, a pharetra augue. Donec id elit non mi porta gravida at eget metus cras justo.</p>
                  <a href="#" class="more hover link-blue">Learn More</a>
                </div>
                <!--/.card-body -->
              </div>
              <!--/.card -->
            </div>
            <!--/column -->
            <div class="col-md-6 col-xl-3">
              <div class="card shadow-lg">
                <div class="card-body">
                  <img src="<?php echo asset_url('img/icons/lineal/box.svg') ?>" class="svg-inject icon-svg icon-svg-md text-green mb-3" alt="" />
                  <h4>Advanced Inventory Management</h4>
                  <p class="mb-2">Nulla vitae elit libero, a pharetra augue. Donec id elit non mi porta gravida at eget metus cras justo.</p>
                  <a href="#" class="more hover link-green">Learn More</a>
                </div>
                <!--/.card-body -->
              </div>
              <!--/.card -->
            </div>
            <!--/column -->
            <div class="col-md-6 col-xl-3">
              <div class="card shadow-lg">
                <div class="card-body">
                  <img src="<?php echo asset_url('img/icons/lineal/shopping-cart.svg') ?>" class="svg-inject icon-svg icon-svg-md text-purple mb-3" alt="" />
                  <h4>Procurement & Accounts Payable</h4>
                  <p class="mb-2">Nulla vitae elit libero, a pharetra augue. Donec id elit non mi porta gravida at eget metus cras justo.</p>
                  <a href="#" class="more hover link-purple">Learn More</a>
                </div>
                <!--/.card-body -->
              </div>
              <!--/.card -->
            </div>
            <!--/column -->
            <div class="col-md-6 col-xl-3">
              <div class="card shadow-lg">
                <div class="card-body">
                  <img src="<?php echo asset_url('img/icons/lineal/paper.svg') ?>" class="svg-inject icon-svg icon-svg-md text-orange mb-3" alt="" />
                  <h4>Sales Invoicing & Accounts Receivable</h4>
                  <p class="mb-2">Nulla vitae elit libero, a pharetra augue. Donec id elit non mi porta gravida at eget metus cras justo.</p>
                  <a href="#" class="more hover link-orange">Learn More</a>
                </div>
                <!--/.card-body -->
              </div>
              <!--/.card -->
            </div>
            <div class="col-md-6 col-xl-4">
              <div class="card shadow-lg">
                <div class="card-body">
                  <img src="<?php echo asset_url('img/icons/lineal/wallet.svg') ?>" class="svg-inject icon-svg icon-svg-md text-red mb-3" alt="" />
                  <h4>Expense Management</h4>
                  <p class="mb-2">Nulla vitae elit libero, a pharetra augue. Donec id elit non mi porta gravida at eget metus cras justo.</p>
                  <a href="#" class="more hover link-red">Learn More</a>
                </div>
                <!--/.card-body -->
              </div>
              <!--/.card -->
            </div>
            <div class="col-md-6 col-xl-4">
              <div class="card shadow-lg">
                <div class="card-body">
                  <img src="<?php echo asset_url('img/icons/lineal/team.svg') ?>" class="svg-inject icon-svg icon-svg-md text-sky mb-3" alt="" />
                  <h4>Human Capital & Payroll</h4>
                  <p class="mb-2">Nulla vitae elit libero, a pharetra augue. Donec id elit non mi porta gravida at eget metus cras justo.</p>
                  <a href="#" class="more hover link-sky">Learn More</a>
                </div>
                <!--/.card-body -->
              </div>
              <!--/.card -->
            </div>
            <div class="col-md-6 col-xl-4">
              <div class="card shadow-lg">
                <div class="card-body">
                  <img src="<?php echo asset_url('img/icons/lineal/shope-3.svg') ?>" class="svg-inject icon-svg icon-svg-md text-yellow mb-3" alt="" />
                  <h4>Franchise Management</h4>
                  <p class="mb-2">Nulla vitae elit libero, a pharetra augue. Donec id elit non mi porta gravida at eget metus cras justo.</p>
                  <a href="#" class="more hover link-yellow">Learn More</a>
                </div>
                <!--/.card-body -->
              </div>
              <!--/.card -->
            </div>
            <!--/column -->
          </div>
          <!--/.row -->
        </div>
        <!-- /.position-relative -->
      </div>
      <!-- /.container -->
    </section>
    <!-- /section -->
    <section class="wrapper bg-light">
      <div class="container pt-14 pt-md-17 ">
        <div class="row gx-md-8 gx-xl-12 gy-10 mb-14 mb-md-18 align-items-center">
          <div class="col-lg-6 order-lg-2">
            <div class="card shadow-lg me-lg-6">
              <div class="card-body p-6">
                <div class="d-flex flex-row">
                  <div>
                    <span class="icon btn btn-circle btn-lg btn-soft-primary pe-none me-4"><span class="number">01</span></span>
                  </div>
                  <div>
                    <h4 class="mb-1">Collect Ideas</h4>
                    <p class="mb-0">Nulla vitae elit libero pharetra augue dapibus.</p>
                  </div>
                </div>
              </div>
              <!--/.card-body -->
            </div>
            <!--/.card -->
            <div class="card shadow-lg ms-lg-13 mt-6">
              <div class="card-body p-6">
                <div class="d-flex flex-row">
                  <div>
                    <span class="icon btn btn-circle btn-lg btn-soft-primary pe-none me-4"><span class="number">02</span></span>
                  </div>
                  <div>
                    <h4 class="mb-1">Data Analysis</h4>
                    <p class="mb-0">Vivamus sagittis lacus vel augue laoreet.</p>
                  </div>
                </div>
              </div>
              <!--/.card-body -->
            </div>
            <!--/.card -->
            <div class="card shadow-lg mx-lg-6 mt-6">
              <div class="card-body p-6">
                <div class="d-flex flex-row">
                  <div>
                    <span class="icon btn btn-circle btn-lg btn-soft-primary pe-none me-4"><span class="number">03</span></span>
                  </div>
                  <div>
                    <h4 class="mb-1">Finalize Product</h4>
                    <p class="mb-0">Cras mattis consectetur purus sit amet.</p>
                  </div>
                </div>
              </div>
              <!--/.card-body -->
            </div>
            <!--/.card -->
          </div>
          <!--/column -->
          <div class="col-lg-6">
            <h2 class="fs-16 text-uppercase text-muted mb-3">Our Strategy</h2>
            <h3 class="display-4 mb-5">Here are 3 working steps to organize our business projects.</h3>
            <p>Aenean eu leo quam. Pellentesque ornare sem lacinia quam venenatis vestibulum. Etiam porta sem malesuada magna mollis euismod. Nullam id dolor id nibh ultricies vehicula ut id elit. Nullam quis risus eget urna mollis.</p>
            <p class="mb-6">Nullam id dolor id nibh ultricies vehicula ut id elit. Vestibulum id ligula porta felis euismod semper. Aenean lacinia bibendum nulla sed consectetur.</p>
            <a href="#" class="btn btn-primary rounded-pill mb-0">Learn More</a>
          </div>
          <!--/column -->
        </div>
      </div>
    </section>
    <div class="container mt-10">
      <div class="text-center mb-8">
          <h2 class="display-4 mb-3">Multi-Branch Setup</h2>
          <p class="lead fs-lg mb-0">From Suppliers to Branches, <span class="underline">All Connected</span></p>
          <p class="lead fs-lg">A seamless flow that powers efficiency and growth.</p>
      </div>

      <section class="wrapper bg-light">
        <div class="container pb-14 pb-md-16 ">
          <div class="row gx-lg-8 gx-xl-12 gy-6 process-wrapper line fifth">
            <div class="col-lg-fifth col-md-12">
                <div class="text-center">
                    <span class="icon btn btn-circle btn-lg btn-soft-primary pe-none mb-4">
                        <span class="number">01</span>
                    </span>
                    <h4 class="mb-1">Suppliers</h4>
                    <p class="mb-0">Suppliers deliver goods and raw materials.</p>
                </div>
            </div>
            
            <!-- Step 2 -->
            <div class="col-lg-fifth col-md-12">
                <div class="text-center">
                    <span class="icon btn btn-circle btn-lg btn-soft-primary pe-none mb-4">
                        <span class="number">02</span>
                    </span>
                    <h4 class="mb-1">Purchasing System</h4>
                    <p class="mb-0">Create Purchase Orders and track deliveries.</p>
                </div>
            </div>
            
            <!-- Step 3 -->
            <div class="col-lg-fifth col-md-12">
                <div class="text-center">
                    <span class="icon btn btn-circle btn-lg btn-soft-primary pe-none mb-4">
                        <span class="number">03</span>
                    </span>
                    <h4 class="mb-1">Multiple Commissary</h4>
                    <p class="mb-0">Central kitchens receive, prepare, and manage stock.</p>
                </div>
            </div>
            
            <!-- Step 4 -->
            <div class="col-lg-fifth col-md-12">
                <div class="text-center">
                    <span class="icon btn btn-circle btn-lg btn-soft-primary pe-none mb-4">
                        <span class="number">04</span>
                    </span>
                    <h4 class="mb-1">Franchise Reordering</h4>
                    <p class="mb-0">Franchises reorder, sell, and generate invoices.</p>
                </div>
            </div>
            
            <!-- Step 5 -->
            <div class="col-lg-fifth col-md-12">
                <div class="text-center">
                    <span class="icon btn btn-circle btn-lg btn-primary pe-none mb-4">
                        <span class="number">05</span>
                    </span>
                    <h4 class="mb-1">Multiple Branches</h4>
                    <p class="mb-0">Branches operate smoothly with up-to-date inventory.</p>
                </div>
            </div>
            <!--/column -->
          </div>
          <!--/.row -->
        </div>
        <!-- /.container -->
      </section>
    </div>
<!--/.container -->
<?php include root('./includes/sections/faqs.php'); ?>
<?php include root('/includes/sections/contact.php'); ?>
<?php include root('/includes/footer.php'); ?>