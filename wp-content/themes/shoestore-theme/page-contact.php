<?php
/*
Template Name: Contact
*/
get_header(); ?>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <?php
            if ( have_posts() ) {
                while ( have_posts() ) {
                    the_post();
                    ?>
                    <h1 class="page-title mb-4"><?php the_title(); ?></h1>
                    <div class="page-content mb-5">
                        <?php the_content(); ?>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-8">
            <!-- Contact Form -->
            <div class="contact-form">
                <h3 class="mb-4">Send us a Message</h3>
                <?php 
                $success = isset( $_GET['success'] ) ? sanitize_key( $_GET['success'] ) : '';
                $error = isset( $_GET['error'] ) ? sanitize_key( $_GET['error'] ) : '';

                if ( $success ) {
                    echo '<div class="alert alert-success">Thank you for your message. We\'ll be in touch soon!</div>';
                }
                if ( $error ) {
                    echo '<div class="alert alert-danger">There was an error sending your message. Please try again.</div>';
                }
                ?>
                <form method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                    <input type="hidden" name="action" value="shoestore_contact">
                    <?php wp_nonce_field( 'shoestore_contact_form', 'contact_nonce' ); ?>
                    
                    <div class="form-group">
                        <label for="contact_name">Name *</label>
                        <input type="text" class="form-control" id="contact_name" name="contact_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_email">Email *</label>
                        <input type="email" class="form-control" id="contact_email" name="contact_email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_subject">Subject *</label>
                        <input type="text" class="form-control" id="contact_subject" name="contact_subject" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_message">Message *</label>
                        <textarea class="form-control" id="contact_message" name="contact_message" rows="6" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                </form>
            </div>
        </div>
        
        <div class="col-md-4">
            <!-- Contact Info -->
            <div class="contact-info">
                <h3 class="mb-4">Contact Information</h3>
                
                <div class="info-item mb-4">
                    <h5><i class="fa fa-map-marker mr-2"></i> Address</h5>
                    <p>123 Shoe Street, Manila<br>Philippines 1200</p>
                </div>
                
                <div class="info-item mb-4">
                    <h5><i class="fa fa-phone mr-2"></i> Phone</h5>
                    <p><a href="tel:09641614359">+63 964 161 4359</a></p>
                </div>
                
                <div class="info-item mb-4">
                    <h5><i class="fa fa-envelope mr-2"></i> Email</h5>
                    <p><a href="mailto:info@shoestore.com">info@shoestore.com</a></p>
                </div>
                
                <div class="info-item mb-4">
                    <h5><i class="fa fa-clock-o mr-2"></i> Business Hours</h5>
                    <p>Monday - Friday: 9:00 AM - 6:00 PM<br>
                    Saturday: 10:00 AM - 4:00 PM<br>
                    Sunday: Closed</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>

<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread"><span><a href="<?php echo home_url(); ?>">Home</a></span> / <span>Contact</span></p>
            </div>
        </div>
    </div>
</div>

<div id="colorlib-contact">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <h3>Get in Touch</h3>
                <div class="row contact-info-wrap">
                    <div class="col-md-3">
                        <p><span><i class="icon-location"></i></span>Philippines</p>
                    </div>
                    <div class="col-md-3">
                        <p><span><i class="icon-phone3"></i></span> <a href="tel:09641614359">09641614359</a></p>
                    </div>
                    <div class="col-md-3">
                        <p><span><i class="icon-paperplane"></i></span> <a href="mailto:cajarajaneth28@example.com">cajarajaneth28@example.com</a></p>
                    </div>
                    <div class="col-md-3">
                        <p><span><i class="icon-globe"></i></span> <?php bloginfo('name'); ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="contact-wrap">
                    <h3>Send Message</h3>
                    <form action="<?php echo admin_url('admin-post.php'); ?>" method="post" class="contact-form">
                        <input type="hidden" name="action" value="shoestore_contact">
                        <?php wp_nonce_field('shoestore_contact_form', 'contact_nonce'); ?>
                        
                        <div class="form-group">
                            <input type="text" name="contact_name" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="contact_email" class="form-control" placeholder="Your Email" required>
                        </div>
                        <div class="form-group">
                            <textarea name="contact_message" rows="5" class="form-control" placeholder="Your Message" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                    
                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success mt-3">✅ Message sent successfully! We'll reply soon.</div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-6">
                <div id="map" class="colorlib-map"></div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
