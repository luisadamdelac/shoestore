<?php
/**
 * Template for pages
 */
get_header(); ?>

<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread">
                    <span><a href="<?php echo home_url(); ?>">Home</a></span> / <span><?php the_title(); ?></span>
                </p>
            </div>
        </div>
    </div>
</div>

<div id="colorlib-main">
    <div class="container">
        <?php while ( have_posts() ) : the_post(); ?>
        <div class="row">
            <div class="col-md-8">
                <?php the_content(); ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php get_footer(); ?>
