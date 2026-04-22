<?php
// ============================================
// SOLUTIONS PAGE - Clibase (Updated per wireframe)
// ============================================

require_once '../../includes/config.php';

$page_title = "Solutions - Clibase";
$page_description = "Complete business management solutions including POS, inventory, eCommerce, and more";

include root('/includes/header.php');
?>


    <section class="wrapper bg-light">
        <div class="container mt-20 mb-18">
            <div class="row text-center">
                <div class="col-md-10 col-lg-9 col-xxl-8 mx-auto mb-12">
                    <h2 class="fs-16 text-uppercase text-muted mb-3">Our Services</h2>
                    <h3 class="display-2 ls-sm px-xxl-10">The service we offer is <span class="underline-3 style-1 primary"><em>designed</em></span> to meet your business needs.</h3>
                </div>
            <!-- /column -->
            </div>
            <!-- /.row -->
            <div class="row gy-10 align-items-center mb-15 mb-md-17">
            <div class="col-lg-6 bg-soft-red rounded-4">
                <figure><img class="img-fluid p-5" src="<?php echo asset_url('img/illustrations/i29.png') ?>" srcset="<?php echo asset_url('img/illustrations/i29@2x.png') ?> 2x" alt="" /></figure>
            </div>
            <!-- /column -->
            <div class="col-lg-5 ms-auto">
                <div class="svg-bg bg-pale-red rounded mb-5"> <img src="<?php echo asset_url('img/icons/solid/like.svg') ?>" class="svg-inject icon-svg solid text-red" alt="" /> </div>
                <h3 class="h1 post-title ls-sm mb-3">Online Booking System</h3>
                <p>Accept bookings 24/7 and reduce no-shows.</p>
                <ul class="icon-list bullet-bg bullet-soft-red">
                <li><i class="uil uil-check"></i>Real-time availability</li>
                <li><i class="uil uil-check"></i>Automated confirmations & reminders</li>
                <li><i class="uil uil-check"></i>Walk-ins & online booking</li>
                </ul>
                <a href="#" class="more hover link-red">Learn More</a>
            </div>
            <!-- /column -->
            </div>
            <!-- /.row -->
            <div class="row gy-10 align-items-center mb-15 mb-md-17">
            <div class="col-lg-6 order-lg-2 bg-soft-purple rounded-4">
                <figure><img class="img-fluid p-5" src="<?php echo asset_url('img/illustrations/i30.png') ?>" srcset="<?php echo asset_url('img/illustrations/i30@2x.png') ?> 2x" alt="" /></figure>
            </div>
            <!-- /column -->
            <div class="col-lg-6 me-auto">
                <div class="svg-bg bg-pale-purple rounded mb-5"> <img src="<?php echo asset_url('img/icons/solid/layout-2.svg') ?>" class="svg-inject icon-svg solid text-purple" alt="" /> </div>
                <h3 class="h1 post-title ls-sm mb-3">Loyalty Program</h3>
                <p>Turns visits into loyaly and customers into fans.</p>
                <ul class="icon-list bullet-bg bullet-soft-purple">
                <li><i class="uil uil-check"></i>Points-based or tiered loyalty</li>
                <li><i class="uil uil-check"></i>Personalized offers</li>
                <li><i class="uil uil-check"></i>Drive repeat purchases</li>
                </ul>
                <a href="#" class="more hover link-purple">Learn More</a>
            </div>
            <!-- /column -->
            </div>
            <!-- /.row -->
            <div class="row gy-10 align-items-center mb-15 mb-md-17">
            <div class="col-lg-6 rounded-4 bg-soft-yellow">
                <figure><img class="img-fluid p-5" src="<?php echo asset_url('img/illustrations/i31.png') ?>" srcset="<?php echo asset_url('img/illustrations/i31@2x.png') ?> 2x" alt="" /></figure>
            </div>
            <!-- /column -->
            <div class="col-lg-5 ms-auto">
                <div class="svg-bg bg-pale-yellow rounded mb-5"> <img src="<?php echo asset_url('img/icons/solid/bullhorn.svg') ?>" class="svg-inject icon-svg solid text-yellow" alt="" /> </div>
                <h3 class="h1 post-title ls-sm mb-3">Rewards & Redemption</h3>
                <p>Give rewards customers love and make redemption effortless.</p>
                <ul class="icon-list bullet-bg bullet-soft-yellow">
                <li><i class="uil uil-check"></i>Flexible rewards (discounts, freebies, gifts)</li>
                <li><i class="uil uil-check"></i>Easy redemption process in-store or online</li>
                <li><i class="uil uil-check"></i>Boost engagement and satisfaction</li>
                </ul>
                <a href="#" class="more hover link-yellow">Learn More</a>
            </div>
            <!-- /column -->
            </div>
            <div class="row gy-10 align-items-center mb-15 mb-md-17">
            <div class="col-lg-6 order-lg-2 rounded-4 bg-soft-primary">
                <figure><img class="img-fluid p-5" src="<?php echo asset_url('img/illustrations/i30.png') ?>" srcset="<?php echo asset_url('img/illustrations/i30@2x.png') ?> 2x" alt="" /></figure>
            </div>
            <!-- /column -->
            <div class="col-lg-6 me-auto">
                <div class="svg-bg bg-pale-primary rounded mb-5"> <img src="<?php echo asset_url('img/icons/solid/layout-2.svg') ?>" class="svg-inject icon-svg solid text-primary" alt="" /> </div>
                <h3 class="h1 post-title ls-sm mb-3">Messenger Commerce</h3>
                <p>Sell and support customers where they chat.</p>
                <ul class="icon-list bullet-bg bullet-soft-primary">
                <li><i class="uil uil-check"></i>Check balance, order and pay in Messenger</li>
                <li><i class="uil uil-check"></i>Automated responses & broadcasts</li>
                <li><i class="uil uil-check"></i>Seamless buying experience</li>
                </ul>
                <a href="#" class="more hover link-primary">Learn More</a>
            </div>
            <!-- /column -->
            </div>
            <!-- /.row -->
            <div class="row gy-10 align-items-center mb-15 mb-md-17">
            <div class="col-lg-6 rounded-4 bg-soft-fuchsia">
                <figure><img class="img-fluid p-5" src="<?php echo asset_url('img/illustrations/i31.png') ?>" srcset="<?php echo asset_url('img/illustrations/i31@2x.png') ?> 2x" alt="" /></figure>
            </div>
            <!-- /column -->
            <div class="col-lg-5 ms-auto">
                <div class="svg-bg bg-pale-fuchsia rounded mb-5"> <img src="<?php echo asset_url('img/icons/solid/bullhorn.svg') ?>" class="svg-inject icon-svg solid text-fuchsia" alt="" /> </div>
                <h3 class="h1 post-title ls-sm mb-3">Membership Management</h3>
                <p>Create exclusive experiences for members.</p>
                <ul class="icon-list bullet-bg bullet-soft-fuchsia">
                <li><i class="uil uil-check"></i>Manage plans, renewals, and benefits</li>
                <li><i class="uil uil-check"></i>Member-only promos and access</li>
                <li><i class="uil uil-check"></i>Stronger retention and lifetime value</li>
                </ul>
                <a href="#" class="more hover link-fuchsia">Learn More</a>
            </div>
            <!-- /column -->
            </div>
            <div class="row gy-10 align-items-center mb-15 mb-md-17">
            <div class="col-lg-6 order-lg-2 rounded-4 bg-soft-green">
                <figure><img class="img-fluid p-5" src="<?php echo asset_url('img/illustrations/i30.png') ?>" srcset="<?php echo asset_url('img/illustrations/i30@2x.png') ?> 2x" alt="" /></figure>
            </div>
            <!-- /column -->
            <div class="col-lg-6 me-auto">
                <div class="svg-bg bg-pale-green rounded mb-5"> <img src="<?php echo asset_url('img/icons/solid/layout-2.svg') ?>" class="svg-inject icon-svg solid text-green" alt="" /> </div>
                <h3 class="h1 post-title ls-sm mb-3">Customer Profiling</h3>
                <p>Understand your customers. Personalize every interaction.</p>
                <ul class="icon-list bullet-bg bullet-soft-green">
                <li><i class="uil uil-check"></i>Purchase history & behavior insights</li>
                <li><i class="uil uil-check"></i>Smarter segmentation</li>
                <li><i class="uil uil-check"></i>Target the right customers</li>
                </ul>
                <a href="#" class="more hover link-green">Learn More</a>
            </div>
            <!-- /column -->
            </div>
            <!-- /.row -->
            <div class="row gy-10 align-items-center mb-15 mb-md-17">
            <div class="col-lg-6 rounded-4 bg-soft-grape">
                <figure><img class="img-fluid p-5" src="<?php echo asset_url('img/illustrations/i31.png') ?>" srcset="<?php echo asset_url('img/illustrations/i31@2x.png') ?> 2x" alt="" /></figure>
            </div>
            <!-- /column -->
            <div class="col-lg-5 ms-auto">
                <div class="svg-bg bg-pale-grape rounded mb-5"> <img src="<?php echo asset_url('img/icons/solid/bullhorn.svg') ?>" class="svg-inject icon-svg solid text-grape" alt="" /> </div>
                <h3 class="h1 post-title ls-sm mb-3">Feedback Management</h3>
                <p>Listen, improve and build trust.</p>
                <ul class="icon-list bullet-bg bullet-soft-grape">
                <li><i class="uil uil-check"></i>Collect feedback in-store & online</li>
                <li><i class="uil uil-check"></i>Monitor ratings and reviews</li>
                <li><i class="uil uil-check"></i>Act on insights quickly</li>
                </ul>
                <a href="#" class="more hover link-grape">Learn More</a>
            </div>
            <!-- /column -->
            </div>
            <div class="row gy-10 align-items-center mb-15 mb-md-17">
            <div class="col-lg-6 order-lg-2 bg-soft-aqua rounded-4">
                <figure><img class="img-fluid p-5" src="<?php echo asset_url('img/illustrations/i30.png') ?>" srcset="<?php echo asset_url('img/illustrations/i30@2x.png') ?> 2x" alt="" /></figure>
            </div>
            <!-- /column -->
            <div class="col-lg-6 me-auto">
                <div class="svg-bg bg-pale-aqua rounded mb-5"> <img src="<?php echo asset_url('img/icons/solid/layout-2.svg') ?>" class="svg-inject icon-svg solid text-aqua" alt="" /> </div>
                <h3 class="h1 post-title ls-sm mb-3">SMS Campaigns</h3>
                <p>Reach customers instantly. Drive action.</p>
                <ul class="icon-list bullet-bg bullet-soft-aqua">
                <li><i class="uil uil-check"></i>Promos, reminders, and announcements</li>
                <li><i class="uil uil-check"></i>Segment and schedule campaigns</li>
                <li><i class="uil uil-check"></i>Higher response and conversions</li>
                </ul>
                <a href="#" class="more hover link-aqua">Learn More</a>
            </div>
            <!-- /column -->
            </div>
            <!-- smarter way to grow -->
            <div class="container">
                <div class="d-flex row text-center">
                    <h2 class="display-4 mb-3">Smarter Way to Grow</h2>
                    <p class="lead fs-lg mb-8">One connected <span class="underline">Journey</span> turns first visits into loyal customers.</p>
                </div>
                <div class="row gx-lg-8 gx-xl-12 gy-6 process-wrapper line" data-cues="slideInUp" data-group="process">
                    
                    <!-- Step 1 - Attract (mic) - Red -->
                    <div class="col-md-6 col-lg-2 px-1">
                        <div class="step-card">
                            <span class="icon btn btn-circle btn-lg btn-soft-red pe-none mb-4">
                                <i class="uil uil-microphone"></i>
                            </span>
                            <h4 class="mb-1">Attract</h4>
                            <p>We understand your business needs.</p>
                        </div>
                    </div>
                    
                    <!-- Step 2 - Engage (chat) - Green -->
                    <div class="col-md-6 col-lg-2 px-1">
                        <div class="step-card">
                            <span class="icon btn btn-circle btn-lg btn-soft-green pe-none mb-4">
                                <i class="uil uil-comment-dots"></i>
                            </span>
                            <h4 class="mb-1">Engage</h4>
                            <p>We configure and customize your system.</p>
                        </div>
                    </div>
                    
                    <!-- Step 3 - Personalize (person) - Purple -->
                    <div class="col-md-6 col-lg-2 px-1">
                        <div class="step-card">
                            <span class="icon btn btn-circle btn-lg btn-soft-purple pe-none mb-4">
                                <i class="uil uil-user"></i>
                            </span>
                            <h4 class="mb-1">Personalize</h4>
                            <p>Your team gets hands-on and confident.</p>
                        </div>
                    </div>
                    
                    <!-- Step 4 - Reward (gift) - Orange -->
                    <div class="col-md-6 col-lg-2 px-1">
                        <div class="step-card">
                            <span class="icon btn btn-circle btn-lg btn-soft-orange pe-none mb-4">
                                <i class="uil uil-gift"></i>
                            </span>
                            <h4 class="mb-1">Reward</h4>
                            <p>You're up and running!</p>
                        </div>
                    </div>
                    
                    <!-- Step 5 - Delight (heart) - Red -->
                    <div class="col-md-6 col-lg-2 px-1">
                        <div class="step-card">
                            <span class="icon btn btn-circle btn-lg btn-soft-red pe-none mb-4">
                                <i class="uil uil-heart"></i>
                            </span>
                            <h4 class="mb-1">Delight</h4>
                            <p>We monitor, support, and help you grow.</p>
                        </div>
                    </div>
                    
                    <!-- Step 6 - Grow (analytics) - Primary/Blue -->
                    <div class="col-md-6 col-lg-2 px-1">
                        <div class="step-card">
                            <span class="icon btn btn-circle btn-lg btn-soft-primary pe-none mb-4">
                                <i class="uil uil-chart-line"></i>
                            </span>
                            <h4 class="mb-1">Grow</h4>
                            <p>Scale with new features and branches.</p>
                        </div>
                    </div>
                    
                </div>
            <!--/.row -->
            </div>
        </div>
    </section>

<?php include root('/includes/sections/faqs.php'); ?>
<?php include root('/includes/sections/contact.php'); ?>
<?php include root('/includes/footer.php'); ?>