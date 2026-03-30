<?php
/**
 * Privacy Policy Page
 */
get_header(); ?>

<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread">
                    <span><a href="<?php echo home_url(); ?>">Home</a></span> / <span>Privacy Policy</span>
                </p>
            </div>
        </div>
    </div>
</div>

<div id="colorlib-main">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="page-title">Privacy Policy</h1>
                
                <div class="policy-section">
                    <h3>Effective Date: December 15, 2024</h3>
                    <p>Shoestore ("we", "us", "our") respects your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information.</p>
                </div>
                
                <div class="policy-section">
                    <h3>1. Information We Collect</h3>
                    <h4>Personal Information</h4>
                    <ul>
                        <li>Name and contact details</li>
                        <li>Shipping/billing address</li>
                        <li>Email address and phone number</li>
                        <li>Payment information (processed securely by Stripe/PayPal)</li>
                        <li>Contact form submissions</li>
                    </ul>
                </div>
                
                <div class="policy-section">
                    <h3>2. How We Use Your Information</h3>
                    <ul>
                        <li>Process orders and payments</li>
                        <li>Fulfill shipping and returns</li>
                        <li>Send order confirmations and updates</li>
                        <li>Respond to customer service inquiries</li>
                        <li>Improve our services and marketing</li>
                    </ul>
                </div>
                
                <div class="policy-section">
                    <h3>3. Information Sharing</h3>
                    <p>We do <strong>NOT</strong> sell your personal data. We share only when necessary:</p>
                    <ul>
                        <li>Shipping carriers (name, address only)</li>
                        <li>Payment processors (payment details)</li>
                        <li>Legal requirements</li>
                    </ul>
                </div>
                
                <div class="policy-section">
                    <h3>4. Cookies & Tracking</h3>
                    <p>This site uses:</p>
                    <ul>
                        <li><strong>Essential cookies</strong> for cart functionality</li>
                        <li><strong>Session cookies</strong> for login state</li>
                        <li><strong>Analytics cookies</strong> (Google Analytics - anonymized)</li>
                    </ul>
                    <p>You can manage cookies in your browser settings.</p>
                </div>
                
                <div class="policy-section">
                    <h3>5. Your Rights</h3>
                    <ul>
                        <li><strong>Access:</strong> Request your data copy</li>
                        <li><strong>Delete:</strong> Request data removal</li>
                        <li><strong>Opt-out:</strong> Unsubscribe from emails</li>
                        <li><strong>Update:</strong> Correct inaccurate information</li>
                    </ul>
                </div>
                
                <div class="policy-section highlight">
                    <h3>6. Data Security</h3>
                    <p>Your data is protected with:</p>
                    <ul>
                        <li>SSL encryption (HTTPS)</li>
                        <li>Secure payment gateways</li>
                        <li>Regular security audits</li>
                        <li>WordPress security plugins</li>
                    </ul>
                </div>
                
                <div class="policy-section">
                    <h3>7. Third-Party Links</h3>
                    <p>This site may contain links to external sites. We are not responsible for their privacy practices.</p>
                </div>
                
                <div class="policy-section contact">
                    <h3>Questions?</h3>
                    <p>Contact us at <a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>">Contact Form</a> or privacy@shoestore.com</p>
                    <p>Last updated: December 15, 2024</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.policy-section { margin-bottom: 2rem; padding: 1.5rem; background: #f8f9fa; border-left: 4px solid #6f42c1; }
.policy-section.highlight { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; }
.policy-section.highlight h3, .policy-section.highlight ul li { color: white; }
.page-title { font-size: 2.5rem; margin-bottom: 2rem; color: #333; }
ul { padding-left: 1.5rem; }
.contact a { color: #007cba; font-weight: bold; text-decoration: underline; }
</style>

<?php get_footer(); ?>

