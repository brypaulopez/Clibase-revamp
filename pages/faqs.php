<?php
// ============================================
// FAQS PAGE
// ============================================

// Include configuration
require_once '../includes/config.php';

// Page specific variables
$page_title = "FAQs - " . $site_name;
$page_description = "Find answers to frequently asked questions about our services";
$page_script = "faqs.js";  // This will load faqs.js

// Include header
include '../includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container mt-xs-10 mt-lg-15">
        <h1 style="color: white;">Frequently Asked Questions</h1>
        <p>Find answers to common questions about our services</p>
    </div>
</section>

<!-- FAQs Section -->
<section class="faqs-section ">
    <div class="container ">
        <div class="faq-category">
            <h2>General Questions</h2>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>What services does <?php echo $site_name; ?> offer?</h3>
                    <span class="faq-toggle">+</span>
                </div>
                <div class="faq-answer">
                    <p>We offer a comprehensive range of digital services including:</p>
                    <ul>
                        <li>Web Development & Design</li>
                        <li>Mobile App Development</li>
                        <li>Digital Marketing & SEO</li>
                        <li>IT Consulting & Strategy</li>
                        <li>Cloud Solutions</li>
                    </ul>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>How can I request a quote?</h3>
                    <span class="faq-toggle">+</span>
                </div>
                <div class="faq-answer">
                    <p>Getting a quote is easy! Simply:</p>
                    <ol>
                        <li>Visit our <a href="contact.php">Contact Page</a></li>
                        <li>Fill out the form with your project details</li>
                        <li>We'll respond within 24 hours with a customized quote</li>
                    </ol>
                    <p>Or email us directly at <a href="mailto:<?php echo $site_email; ?>"><?php echo $site_email; ?></a></p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>What is your pricing structure?</h3>
                    <span class="faq-toggle">+</span>
                </div>
                <div class="faq-answer">
                    <p>Our pricing is project-based and tailored to your specific needs. Factors that influence pricing include:</p>
                    <ul>
                        <li>Project complexity and scope</li>
                        <li>Timeline and deadline requirements</li>
                        <li>Number of features and integrations</li>
                        <li>Ongoing support and maintenance needs</li>
                    </ul>
                    <p>We offer competitive rates and flexible payment terms to suit your budget.</p>
                </div>
            </div>
        </div>
        
        <div class="faq-category">
            <h2>Technical Questions</h2>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>Do you provide support after project completion?</h3>
                    <span class="faq-toggle">+</span>
                </div>
                <div class="faq-answer">
                    <p>Absolutely! We offer several post-launch support options:</p>
                    <ul>
                        <li><strong>30-day warranty:</strong> Free bug fixes for 30 days</li>
                        <li><strong>Maintenance packages:</strong> Ongoing support, updates, and backups</li>
                        <li><strong>Hourly support:</strong> Pay-as-you-go assistance</li>
                    </ul>
                    <p>We believe in building long-term partnerships with our clients.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>How long does a typical project take?</h3>
                    <span class="faq-toggle">+</span>
                </div>
                <div class="faq-answer">
                    <p>Project timelines vary based on complexity:</p>
                    <ul>
                        <li><strong>Small projects:</strong> 2-4 weeks</li>
                        <li><strong>Medium projects:</strong> 1-2 months</li>
                        <li><strong>Large/complex projects:</strong> 3-6 months</li>
                    </ul>
                    <p>We'll provide a detailed timeline during our initial consultation.</p>
                </div>
            </div>
        </div>
        
        <div class="faq-category">
            <h2>Payment & Legal</h2>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>What payment methods do you accept?</h3>
                    <span class="faq-toggle">+</span>
                </div>
                <div class="faq-answer">
                    <p>We accept various payment methods:</p>
                    <ul>
                        <li>Bank transfer (BDO, BPI, Metrobank)</li>
                        <li>Credit/Debit cards (Visa, Mastercard)</li>
                        <li>GCash and PayMaya</li>
                        <li>PayPal (for international clients)</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Still Have Questions -->
        <div class="contact-support">
            <h3>Still have questions?</h3>
            <p>Can't find what you're looking for? Our team is here to help!</p>
            <a href="contact.php" class="btn btn-primary">Contact Support</a>
        </div>
    </div>
</section>

<?php
// Include footer
include '../includes/footer.php';
?>