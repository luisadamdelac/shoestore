<?php
/**
 * Shipping Policy Page
 */
get_header(); ?>

<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread">
                    <span><a href="<?php echo home_url(); ?>">Home</a></span> / <span>Shipping Policy</span>
                </p>
            </div>
        </div>
    </div>
</div>

<div id="colorlib-main">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="page-title">Shipping Policy</h1>
                
                <div class="policy-section">
                    <h3>Fast & Free Shipping</h3>
                    <p><strong>FREE</strong> shipping on all orders over $75. Orders ship within 24 hours!</p>
                </div>
                
                <div class="policy-section">
                    <h3>Shipping Rates</h3>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Order Total</th>
                                    <th>Shipping</th>
                                    <th>Delivery Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>$0 - $49.99</td>
                                    <td>$7.99</td>
                                    <td>3-5 business days</td>
                                </tr>
                                <tr class="table-success">
                                    <td>$50 - $74.99</td>
                                    <td>$4.99</td>
                                    <td>3-5 business days</td>
                                </tr>
                                <tr class="table-primary">
                                    <td>$75+</td>
                                    <td><strong>FREE</strong></td>
                                    <td>2-4 business days</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="policy-section">
                    <h3>Shipping Carriers</h3>
                    <ul>
                        <li><strong>Standard:</strong> USPS First Class / LBC</li>
                        <li><strong>Expedited:</strong> USPS Priority / J&T Express (2 days)</li>
                        <li><strong>Local Pickup:</strong> Quezon City (free)</li>
                    </ul>
                </div>
                
                <div class="policy-section">
                    <h3>Processing Time</h3>
                    <p>Orders placed before 2PM (M-F) ship same day. Weekends/holidays ship next business day.</p>
                </div>
                
                <div class="policy-section">
                    <h3>International Shipping</h3>
                    <p>Available to PH only. Metro Manila: 1-2 days. Provinces: 3-7 days.</p>
                </div>
                
                <div class="policy-section highlight">
                    <h3>Order Tracking</h3>
                    <p>Track your order in real-time! Tracking link emailed once shipped.</p>
                </div>
                
                <div class="policy-section contact">
                    <h3>Shipping Issues?</h3>
                    <p>Contact <a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>">support</a> with your order number. Response within 12 hours.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.policy-section { margin-bottom: 2rem; padding: 1.5rem; background: #f8f9fa; border-left: 4px solid #28a745; }
.policy-section.highlight { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; }
.page-title { font-size: 2.5rem; margin-bottom: 2rem; }
.table th { background: #007cba; color: white; }
.contact a { color: #007cba; }
</style>

<?php get_footer(); ?>

