<?php
/*
Template Name: About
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
                    <article class="about-page">
                        <h1 class="page-title mb-4"><?php the_title(); ?></h1>
                        <div class="page-content">
                            <?php the_content(); ?>
                        </div>
                    </article>
                    <?php
                }
            }
            ?>
        </div>
    </div>

    <!-- About Stats -->
    <div class="row mt-5 pt-5 border-top">
        <div class="col-md-12">
            <h3 class="mb-4 text-center">Why Choose Us</h3>
        </div>
        <div class="col-md-4 text-center mb-4">
            <div class="stat-box">
                <h2 class="text-primary">10K+</h2>
                <p>Happy Customers</p>
            </div>
        </div>
        <div class="col-md-4 text-center mb-4">
            <div class="stat-box">
                <h2 class="text-primary">500+</h2>
                <p>Product Styles</p>
            </div>
        </div>
        <div class="col-md-4 text-center mb-4">
            <div class="stat-box">
                <h2 class="text-primary">99%</h2>
                <p>Satisfaction Rate</p>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>

<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread"><span><a href="<?php echo home_url(); ?>">Home</a></span> / <span>About</span></p>
            </div>
        </div>
    </div>
</div>

<div class="colorlib-about">
    <div class="container">
        <div class="row row-pb-lg">
            <div class="col-sm-6 mb-3">
                <div class="video colorlib-video" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/about.jpg);">
                    <a href="https://vimeo.com/channels/staffpicks/93951774" class="popup-vimeo"><i class="icon-play3"></i></a>
                    <div class="overlay"></div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="about-wrap">
                    <h2>About the Developer</h2>
                    <p>This website is developed by <strong>Janeth M. Cajara</strong>, a Bachelor of Science in Information Systems (BSIS) student. This project demonstrates the integration of Bootstrap templates into WordPress using coding techniques rather than drag-and-drop builders.</p>
                    <p><strong>StepStyle Shoe Store</strong> is dedicated to delivering stylish, affordable, and comfortable footwear. We aim to provide customers with a seamless online shopping experience through a modern and responsive website design.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
