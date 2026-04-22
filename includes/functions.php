<?php
// ============================================
// HELPER FUNCTIONS
// ============================================

/**
 * Sanitize input data
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Redirect to a page
 */
function redirect($path = '') {
    global $site_url;
    header("Location: " . site_url($path));
    exit;
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Display success or error messages
 */
function showMessage($type = 'success', $message = '') {
    $class = $type === 'success' ? 'alert-success' : 'alert-error';
    return "<div class='alert $class'>$message</div>";
}

/**
 * Get current year (for copyright)
 */
function currentYear() {
    return date('Y');
}

/**
 * Truncate text to a specific length
 */
function truncate($text, $length = 100) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

/**
 * Solutions Mega Menu
 */
function render_solutions_menu() {
    ob_start();
    ?>
    <ul class="dropdown-menu mega-menu">
        <li class="mega-menu-content">
            <div class="row gx-0 gx-lg-3">
                <div class="col-lg-4">
                    <a href="<?php echo site_url('pages/solutions/Enterprise.php'); ?>"><h6 class="dropdown-header">Enterprise Operations</h6></a>
                    <ul class="list-unstyled">
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/business-intelligence.php'); ?>">Business Intelligence & Dashboards</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/advanced-inventory.php'); ?>">Advanced Inventory Management</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/procurement.php'); ?>">Procurement & Accounts Payable</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/sales-invoicing.php'); ?>">Sales Invoicing & Accounts Receivable</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/expense-management.php'); ?>">Expense Management</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/franchise-management.php'); ?>">Franchise Management</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/human-capital.php'); ?>">Human Capital & Payroll</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <a href="<?php echo site_url('pages/solutions/Store-Operations.php'); ?>"><h6 class="dropdown-header">Store Operations</h6></a>
                    <ul class="list-unstyled">
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/point-of-sale.php'); ?>">Point of Sale System</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/timekeeping.php'); ?>">Timekeeping & Attendance</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/customer-display.php'); ?>">Customer Display System</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/kitchen-display.php'); ?>">Kitchen Display System</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/session-monitoring.php'); ?>">Session & Usage Monitoring</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/reservation-management.php'); ?>">Reservation Management</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/customer-qr-login.php'); ?>">Customer QR Login</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/qr-ticketing.php'); ?>">QR Ticketing & Access Control</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/door-access.php'); ?>">Door Access Control</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <a href="<?php echo site_url('pages/solutions/Customer-growth.php'); ?>"><h6 class="dropdown-header">Customer Growth</h6></a>
                    <ul class="list-unstyled">
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/online-booking.php'); ?>">Online Booking System</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/loyalty-program.php'); ?>">Loyalty Program</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/rewards-redemption.php'); ?>">Rewards & Redemption</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/messenger-commerce.php'); ?>">Messenger Commerce</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/membership-management.php'); ?>">Membership Management</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/customer-profiling.php'); ?>">Customer Profiling</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/feedback-management.php'); ?>">Feedback Management</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/solutions/sms-campaigns.php'); ?>">SMS Campaigns</a></li>
                    </ul>
                </div>
            </div>
        </li>
    </ul>
    <?php
    return ob_get_clean();
}

/**
 * Industries Mega Menu
 */
function render_industries_menu() {
    ob_start();
    ?>
    <ul class="dropdown-menu mega-menu">
        <li class="mega-menu-content">
            <div class="row gx-0 gx-lg-3">
                <div class="col-lg-4">
                    <a href="<?php echo site_url('pages/industries/food-and-beverage.php'); ?>"><h6 class="dropdown-header">Food & Beverage</h6></a>
                    <ul class="list-unstyled">
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/industries/bakeries.php'); ?>">Bakeries</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/industries/cafes.php'); ?>">Cafés & Coffee Shops</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/industries/qsr.php'); ?>">Quick Service Restaurants</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/industries/full-service-restaurants.php'); ?>">Full-Service Restaurants</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="dropdown-header">Service Businesses</h6>
                    <ul class="list-unstyled">
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/industries/beauty-clinics.php'); ?>">Beauty Clinics & Salons</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/industries/gyms.php'); ?>">Gyms, Fitness & Wellness</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/industries/water-sports.php'); ?>">Water Sports & Recreation</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/industries/coworking.php'); ?>">Co-Working Spaces & Rentals</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/industries/pet-care.php'); ?>">Pet Care Services</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/industries/cleaning-services.php'); ?>">Cleaning Services</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/industries/water-refilling.php'); ?>">Water Refilling & Collection</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="dropdown-header">Retail</h6>
                    <ul class="list-unstyled">
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/industries/groceries.php'); ?>">Groceries & Supermarkets</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/industries/pharmacies.php'); ?>">Pharmacies</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/industries/distributors.php'); ?>">Distributors & Suppliers</a></li>
                    </ul>
                </div>
            </div>
        </li>
    </ul>
    <?php
    return ob_get_clean();
}

/**
 * Hardware Mega Menu
 */
function render_hardware_menu() {
    ob_start();
    ?>
    <ul class="dropdown-menu mega-menu">
        <li class="mega-menu-content">
            <div class="row gx-0 gx-lg-3">
                <div class="col-lg-4">
                    <h6 class="dropdown-header">POS Hardware</h6>
                    <ul class="list-unstyled">
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/hardware/pos-terminals.php'); ?>">POS Terminals</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/hardware/tablets.php'); ?>">Tablets & iPads</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/hardware/cash-drawers.php'); ?>">Cash Drawers</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/hardware/receipt-printers.php'); ?>">Receipt Printers</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="dropdown-header">Peripherals</h6>
                    <ul class="list-unstyled">
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/hardware/barcode-scanners.php'); ?>">Barcode Scanners</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/hardware/card-readers.php'); ?>">Card Readers</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/hardware/label-printers.php'); ?>">Label Printers</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/hardware/customer-displays.php'); ?>">Customer Displays</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="dropdown-header">Access Control</h6>
                    <ul class="list-unstyled">
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/hardware/qr-scanners.php'); ?>">QR Scanners</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/hardware/door-access-systems.php'); ?>">Door Access Systems</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/hardware/thermal-printers.php'); ?>">Thermal Printers</a></li>
                    </ul>
                </div>
            </div>
        </li>
    </ul>
    <?php
    return ob_get_clean();
}

/**
 * Pricing Mega Menu
 */
function render_pricing_menu() {
    ob_start();
    ?>
    <ul class="dropdown-menu mega-menu">
        <li class="mega-menu-content">
            <div class="row gx-0 gx-lg-3">
                <div class="col-lg-4">
                    <h6 class="dropdown-header">Pricing Plans</h6>
                    <ul class="list-unstyled">
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/pricing/essential.php'); ?>">Essential Plan</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/pricing/professional.php'); ?>">Professional Plan</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/pricing/enterprise.php'); ?>">Enterprise Plan</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/pricing/custom.php'); ?>">Custom Solution</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="dropdown-header">Compare Plans</h6>
                    <ul class="list-unstyled">
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/pricing/feature-comparison.php'); ?>">Feature Comparison</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/pricing/addons.php'); ?>">Add-ons & Extras</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/pricing/volume-discounts.php'); ?>">Volume Discounts</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="dropdown-header">Resources</h6>
                    <ul class="list-unstyled">
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/pricing/roi-calculator.php'); ?>">ROI Calculator</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/pricing/faq-pricing.php'); ?>">Pricing FAQ</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/contact.php'); ?>">Contact Sales</a></li>
                    </ul>
                </div>
            </div>
        </li>
    </ul>
    <?php
    return ob_get_clean();
}

/**
 * Resources Mega Menu
 */
function render_resources_menu() {
    ob_start();
    ?>
    <ul class="dropdown-menu mega-menu">
        <li class="mega-menu-content">
            <div class="row gx-0 gx-lg-3">
                <div class="col-lg-4">
                    <h6 class="dropdown-header">Resources</h6>
                    <ul class="list-unstyled">
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/resources/knowledge-base.php'); ?>">Knowledge Base</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/resources/documentation.php'); ?>">Documentation</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/resources/video-tutorials.php'); ?>">Video Tutorials</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/resources/webinars.php'); ?>">Webinars</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="dropdown-header">About Clibase</h6>
                    <ul class="list-unstyled">
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/about/company.php'); ?>">Our Company</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/about/careers.php'); ?>">Careers</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/about/partners.php'); ?>">Partners</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/about/news.php'); ?>">News & Press</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="dropdown-header">Support</h6>
                    <ul class="list-unstyled">
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/contact.php'); ?>">Contact Us</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/support.php'); ?>">Support Center</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/faqs.php'); ?>">FAQs</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('pages/community.php'); ?>">Community Forum</a></li>
                    </ul>
                </div>
            </div>
        </li>
    </ul>
    <?php
    return ob_get_clean();
}
?>