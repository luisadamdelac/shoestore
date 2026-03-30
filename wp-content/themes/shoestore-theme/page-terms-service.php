<?php
/**
 * Terms of Service Page
 */
get_header(); ?>

<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread">
                    <span><a href="<?php echo home_url(); ?>">Home</a></span> / <span>Terms of Service</span>
                </p>
            </div>
        </div>
    </div>
</div>

<div id="colorlib-main">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="page-title">Terms of Service</h1>
                
                <div class="policy-section">
                    <h3>1. Acceptance of Terms</h3>
                    <p>By accessing and using Shoestore (the "Service"), you accept and agree to be bound by these Terms of Service ("Terms").</p>
                </div>
                
                <div class="policy-section">
                    <h3>2. Use of Service</h3>
                    <ul>
                        <li>You must be 13 years or older to use this Service</li>
                        <li>You agree not to misuse the Service</li>
                        <li>You are responsible for maintaining your account security</li>
                    </ul>
                </div>
                
                <div class="policy-section">
                    <h3>3. Orders & Payments</h3>
                    <ul>
                        <li>All sales final except per returns policy</li>
                        <li>Prices exclude taxes/shipping unless specified</li>
                        <li>Payment via secure gateways only</li>
                        <li>Stock availability not guaranteed</li>
                    </ul>
                </div>
                
                <div class="policy-section">
                    <h3>4. Product Information</h3>
                    <p>We strive for accuracy but cannot guarantee all product information. Colors may vary due to monitor settings.</p>
                </div>
                
                <div class="policy-section">
                    <h3>5. Intellectual Property</h3>
                    <p>All content, trademarks, and images are property of Shoestore or licensed partners. No unauthorized use permitted.</p>
                </div>
                
                <div class="policy-section">
                    <h3>6. Limitation of Liability</h3>
                    <p>Shoestore not liable for indirect damages. Maximum liability = order value.</p>
                </div>
                
                <div class="policy-section">
                    <h3>7. Termination</h3>
                    <p>We may suspend/terminate accounts for violations without notice.</p>
                </div>
                
                <div class="policy-section highlight">
                    <h3>8. Governing Law</h3>
                    <p>These Terms governed by laws of the Philippines. Disputes resolved in Quezon City courts.</p>
                </div>
                
                <div class="policy-section">
                    <h3>9. Changes to Terms</h3>
                    <p>We may update Terms. Continued use = acceptance of changes.</p>
                </div>
                
                <div class="policy-section contact">
                    <h3>Contact Us</h3>
                    <p>Questions? Use our <a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>">contact form</a>.</p>
                    <p><strong>Last updated:</strong> December 15, 2024</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.policy-section { margin-bottom: 2rem; padding: 1.5rem; background: #f8f9fa; border-left: 4px solid #fd7e14; }
.policy-section.highlight { background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); color: #333; }
.page-title { font-size: 2.5rem; margin-bottom: 2rem; color: #333; }
ul { padding-left: 1.5rem; }
strong { color: #007cba; }
.contact a { color: #007cba; font-weight: bold; }
</style>

<?php get_footer(); ?>

