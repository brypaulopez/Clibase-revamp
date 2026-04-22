<?php
// ============================================
// SOLUTIONS PAGE - Clibase (Updated per wireframe)
// ============================================

require_once '../../includes/config.php';

$page_title = "Solutions - Clibase";
$page_description = "Complete business management solutions including POS, inventory, eCommerce, and more";

include root('/includes/header.php');
?>

<div class="content-wrapper">
    <section class="wrapper bg-light">
        <div class="container mt-20">
            <div class="row gx-lg-0 gx-xl-8 gy-10 gy-md-13 gy-lg-0 mb-7 mb-md-10 mb-lg-16 align-items-center">
                <div class="col-md-8 offset-md-2 col-lg-6 offset-lg-1 position-relative order-lg-2" data-cue="zoomIn">
                    <div class="shape bg-dot primary rellax w-17 h-19" data-rellax-speed="1" style="top: -1.7rem; left: -1.5rem;"></div>
                    <div class="shape rounded bg-soft-primary rellax d-md-block" data-rellax-speed="0" style="bottom: -1.8rem; right: -0.8rem; width: 85%; height: 90%;"></div>
                    <figure class="rounded"><img src="<?php echo asset_url('img/photos/about7.jpg') ?>" srcset="<?php echo asset_url('img/photos/about7@2x.jpg') ?> 2x" alt="" /></figure>
                </div>
                <!--/column -->
                <div class="col-lg-5 mt-lg-n10 text-center text-lg-start" data-cues="slideInDown" data-group="page-title" data-delay="600">
                    <h1 class="display-1 mb-5">We bring solutions to make life easier for our customers.</h1>
                    <p class="lead fs-25 lh-sm mb-7 px-md-10 px-lg-0">We have considered our solutions to support every stage of your growth.</p>
                    <div class="d-flex justify-content-center justify-content-lg-start" data-cues="slideInDown" data-group="page-title-buttons" data-delay="900">
                    <span><a href="#" class="btn btn-lg btn-primary rounded-pill me-2">Explore Now</a></span>
                    <span><a href="#" class="btn btn-lg btn-outline-primary rounded-pill">Free Trial</a></span>
                    </div>
                </div>
                <!--/column -->
            </div>
        </div>
        
        <div class="container mb-10">
            <div class="row g-4">
                <!-- Tab 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="nav-tabs-card">
                        <a class="nav-link d-flex flex-row" data-bs-toggle="tab" href="#tab2-1">
                            <div><img src="<?php echo asset_url('img/icons/solid/bulb.svg') ?>" class="svg-inject icon-svg icon-svg-sm solid-mono text-fuchsia me-4" alt="" /></div>
                            <div>
                                <h4>Collect Ideas</h4>
                                <p class="mb-0">Duis mollis commodo luctus cursus commodo tortor mauris.</p>
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- Tab 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="nav-tabs-card">
                        <a class="nav-link d-flex flex-row" data-bs-toggle="tab" href="#tab2-2">
                            <div><img src="<?php echo asset_url('img/icons/solid/compare.svg') ?>" class="svg-inject icon-svg icon-svg-sm solid-mono text-violet me-4" alt="" /></div>
                            <div>
                                <h4>Data Analysis</h4>
                                <p class="mb-0">Vivamus sagittis lacus augue fusce dapibus tellus nibh.</p>
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- Tab 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="nav-tabs-card">
                        <a class="nav-link d-flex flex-row" data-bs-toggle="tab" href="#tab2-3">
                            <div><img src="<?php echo asset_url('img/icons/solid/delivery-box.svg') ?>" class="svg-inject icon-svg icon-svg-sm solid-mono text-green me-4" alt="" /></div>
                            <div>
                                <h4>Finalize Product</h4>
                                <p class="mb-0">Vestibulum ligula porta felis maecenas faucibus mollis.</p>
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- Tab 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="nav-tabs-card">
                        <a class="nav-link d-flex flex-row" data-bs-toggle="tab" href="#tab2-4">
                            <div><img src="<?php echo asset_url('img/icons/solid/cloud-network-2.svg') ?>" class="svg-inject icon-svg icon-svg-sm solid-mono text-blue me-4" alt="" /></div>
                            <div>
                                <h4>Implementation</h4>
                                <p class="mb-0">Quick deployment and seamless integration with your systems.</p>
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- Tab 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="nav-tabs-card">
                        <a class="nav-link d-flex flex-row" data-bs-toggle="tab" href="#tab2-5">
                            <div><img src="<?php echo asset_url('img/icons/solid/team.svg') ?>" class="svg-inject icon-svg icon-svg-sm solid-mono text-orange me-4" alt="" /></div>
                            <div>
                                <h4>Training & Support</h4>
                                <p class="mb-0">Hands-on training and 24/7 customer support for your team.</p>
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- Tab 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="nav-tabs-card">
                        <a class="nav-link d-flex flex-row" data-bs-toggle="tab" href="#tab2-6">
                            <div><img src="<?php echo asset_url('img/icons/solid/rocket.svg') ?>" class="svg-inject icon-svg icon-svg-sm solid-mono text-purple me-4" alt="" /></div>
                            <div>
                                <h4>Scale & Grow</h4>
                                <p class="mb-0">Expand your business with our enterprise-grade solutions.</p>
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- Tab 7 - NEW -->
                <div class="col-md-6 col-lg-4">
                    <div class="nav-tabs-card">
                        <a class="nav-link d-flex flex-row" data-bs-toggle="tab" href="#tab2-7">
                            <div><img src="<?php echo asset_url('img/icons/solid/server.svg') ?>" class="svg-inject icon-svg icon-svg-sm solid-mono text-red me-4" alt="" /></div>
                            <div>
                                <h4>Security & Compliance</h4>
                                <p class="mb-0">Enterprise-grade security with full compliance standards.</p>
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- Tab 8 - NEW -->
                <div class="col-md-6 col-lg-4">
                    <div class="nav-tabs-card">
                        <a class="nav-link d-flex flex-row" data-bs-toggle="tab" href="#tab2-8">
                            <div><img src="<?php echo asset_url('img/icons/solid/bar-chart-2.svg') ?>" class="svg-inject icon-svg icon-svg-sm solid-mono text-yellow me-4" alt="" /></div>
                            <div>
                                <h4>Advanced Analytics</h4>
                                <p class="mb-0">Real-time insights and predictive analytics for better decisions.</p>
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- Tab 9 - NEW -->
                <div class="col-md-6 col-lg-4">
                    <div class="nav-tabs-card">
                        <a class="nav-link d-flex flex-row" data-bs-toggle="tab" href="#tab2-9">
                            <div><img src="<?php echo asset_url('img/icons/solid/supermarket.svg') ?>" class="svg-inject icon-svg icon-svg-sm solid-mono text-teal me-4" alt="" /></div>
                            <div>
                                <h4>Multi-Branch Sync</h4>
                                <p class="mb-0">Seamless synchronization across all your branches and locations.</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <!--/.row -->
            
            <!-- Tab Content Panels -->
            <div class="tab-content mt-6">
                <div class="tab-pane fade show active" id="tab2-1">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <h3>Collect Ideas</h3>
                            <p>Content for Collect Ideas tab goes here.</p>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab2-2">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <h3>Data Analysis</h3>
                            <p>Content for Data Analysis tab goes here.</p>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab2-3">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <h3>Finalize Product</h3>
                            <p>Content for Finalize Product tab goes here.</p>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab2-4">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <h3>Implementation</h3>
                            <p>Content for Implementation tab goes here.</p>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab2-5">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <h3>Training & Support</h3>
                            <p>Content for Training & Support tab goes here.</p>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab2-6">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <h3>Scale & Grow</h3>
                            <p>Content for Scale & Grow tab goes here.</p>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab2-7">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <h3>Security & Compliance</h3>
                            <p>Content for Security & Compliance tab goes here.</p>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab2-8">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <h3>Advanced Analytics</h3>
                            <p>Content for Advanced Analytics tab goes here.</p>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab2-9">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <h3>Multi-Branch Sync</h3>
                            <p>Content for Multi-Branch Sync tab goes here.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
/* Card styling for tabs */
.nav-tabs-card {
    height: 100%;
    border-radius: 1rem;
    transition: all 0.3s ease;
    background: white;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
}

.nav-tabs-card .nav-link {
    padding: 1.5rem;
    border-radius: 1rem;
    background: white;
    color: #4a5568;
    text-decoration: none;
    transition: all 0.3s ease;
    display: flex !important;
}

.nav-tabs-card .nav-link:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.1);
    background: #f8f9fa;
}

.nav-tabs-card .nav-link.active {
    background: #0073cd;
    color: white;
}

.nav-tabs-card .nav-link.active h4,
.nav-tabs-card .nav-link.active p {
    color: white;
}

.nav-tabs-card .nav-link.active img {
    filter: brightness(0) invert(1);
}

.nav-tabs-card h4 {
    font-size: 1.25rem;
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.nav-tabs-card p {
    font-size: 0.875rem;
    color: #718096;
    line-height: 1.4;
}

/* Responsive */
@media (max-width: 992px) {
    .col-lg-4 {
        width: 50%;
    }
}

@media (max-width: 768px) {
    .nav-tabs-card .nav-link {
        padding: 1rem;
    }
    
    .nav-tabs-card h4 {
        font-size: 1rem;
    }
    
    .nav-tabs-card p {
        font-size: 0.75rem;
    }
    
    .col-md-6 {
        width: 100%;
    }
}
</style>

<?php include root('/includes/sections/faqs.php'); ?>
<?php include root('/includes/sections/contact.php'); ?>
<?php include root('/includes/footer.php'); ?>