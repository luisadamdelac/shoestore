<?php
/**
 * Returns Policy Page
 */
get_header(); ?>

<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread">
                    <span><a href="<?php echo home_url(); ?>">Home</a></span> / <span>Returns Policy</span>
                </p>
            </div>
        </div>
    </div>
</div>

<div id="colorlib-main">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="page-title">Returns Policy</h1>
                
                <div class="policy-section">
                    <h3>30-Day Hassle-Free Returns</h3>
                    <p>We want you to love your shoes! If you're not completely satisfied, return them within 30 days for a full refund or exchange.</p>
                </div>
                
                <div class="policy-section">
                    <h3>Eligible Items</h3>
                    <ul>
                        <li>Unworn shoes with original packaging & tags</li>
                        <li>Returned within 30 days of delivery</li>
                        <li>Not customized or personalized items</li>
                        <li>Complete with original boxes & accessories</li>
                    </ul>
                </div>
                
                <div class="policy-section">
                    <h3>Non-Returnable Items</h3>
                    <ul>
                        <li>Worn or used shoes</li>
                        <li>Swimwear, underwear, socks</li>
                        <li>Customized/embroidered products</li>
                        <li>Sale/clearance items (final sale)</li>
                    </ul>
                </div>
                
                <div class="policy-section">
                    <h3>How to Return</h3>
                    <ol>
                        <li><strong>Contact us</strong> via contact form with order #</li>
                        <li><strong>Print return label</strong> (we email it)</li>
                        <li><strong>Pack securely</strong> in original box</li>
                        <li><strong>Ship back</strong> using our prepaid label</li>
                        <li><strong>Refund processed</strong> within 5 business days</li>
                    </ol>
                </div>
                
                <div class="policy-section highlight">
                    <h3>Return Shipping</h3>
                    <p><strong>FREE</strong> return shipping on all orders. Use our prepaid return label. Exchanges also free!</p>
                </div>
                
                <div class="policy-section">
                    <h3>Refund Timeline</h3>
                    <ul>
                        <li>Inspected: 1-2 business days</li>
                        <li>Refund issued: 3-5 business days</li>
                        <li>Credit card: 5-10 business days to appear</li>
                        <li>PayPal/GC: Instant</li>
                    </ul>
                </div>
                
                <div class="policy-section contact">
                    <h3>Questions?</h3>
                    <p>Our team responds within 24 hours. Use the <a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>">contact form</a> or email <strong>support@shoestore.com</strong>.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.policy-section { margin-bottom: 2.5rem; padding: 1.5rem; background: #f8f9fa; border-left: 4px solid #007cba; }
.policy-section.highlight { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
.policy-section.highlight h3 { color: white; }
.policy-section ul, .policy-section ol { padding-left: 1.5rem; }
.page-title { font-size: 2.5rem; margin-bottom: 2rem; color: #333; }
.contact a { color: #007cba; font-weight: bold; }
</style>

<?php get_footer(); ?>

