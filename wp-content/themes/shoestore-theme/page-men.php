<?php
/*
Template Name: Men Shoes
*/
get_header(); ?>

<div class="colorlib-shop">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="heading mb-5">
                    <h1 class="heading-title">Men's Shoe Collection</h1>
                    <p class="heading-subtitle">Premium men's footwear for every occasion</p>
                </div>
            </div>
        </div>

        <?php if ( have_posts() ) : ?>
            <div class="row">
                <?php while ( have_posts() ) : the_post(); ?>
                    <div class="col-md-12 mb-4">
                        <div class="page-content">
                            <?php the_content(); ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

        <div class="row mb-5">
            <div class="col-md-12">
                <h3 class="mb-4">Our Men's Shoes</h3>
            </div>
        </div>

        <div class="row">
            <?php
            $args = array(
                'post_type' => 'shoes',
                'posts_per_page' => 12,
                'tax_query' => array(
                    array(
                        'taxonomy' => 'shoe_category',
                        'field' => 'slug',
                        'terms' => 'men',
                    ),
                ),
            );

            $men_shoes = new WP_Query( $args );
            if ( $men_shoes->have_posts() ) {
                while ( $men_shoes->have_posts() ) {
                    $men_shoes->the_post();
                    ?>
                    <div class="col-md-4 col-sm-6 mb-4 text-center">
                        <div class="product-item">
                            <div class="product-image mb-3">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'shoe-thumb', array( 'class' => 'img-fluid' ) ); ?>
                                </a>
                            </div>
                            <h5 class="product-name">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h5>
                            <?php 
                            $price = get_post_meta( get_the_ID(), '_shoe_price', true );
                            if ( ! empty( $price ) ) {
                                echo '<p class="product-price text-primary"><strong>₱' . esc_html( number_format( $price, 2 ) ) . '</strong></p>';
                            }
                            ?>
                            <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm">View Details</a>
                        </div>
                    </div>
                    <?php
                }
                wp_reset_postdata();
            } else {
                echo '<div class="col-12"><p class="text-center">No men\'s shoes found.</p></div>';
            }
            ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>

<div class="breadcrumbs">
	<div class="container">
		<div class="row">
			<div class="col">
				<p class="bread">
					<span><a href="<?php echo home_url(); ?>">Home</a></span> 
					<span><span>/</span></span>
					<span>Men</span>
				</p>
			</div>
		</div>
	</div>
</div>

<div class="colorlib-product">
	<div class="container">
		<div class="row">
			<div class="col-sm-8 offset-sm-2 text-center colorlib-heading">
				<h2>Men's Collection</h2>
				<p>Discover the latest trends in men's footwear - from casual sneakers to formal dress shoes.</p>
			</div>
		</div>
		<?php 
		$men_query = new WP_Query( array(
			'post_type' => 'shoes',
			'tax_query' => array(
				array(
					'taxonomy' => 'shoe_category',
					'field'    => 'slug',
					'terms'    => 'men',
				),
			),
			'posts_per_page' => 12,
		) );
		if ( $men_query->have_posts() ) : 
		?>
		<div class="row row-pb-md">
			<?php while ( $men_query->have_posts() ) : $men_query->the_post(); ?>
			<div class="col-lg-3 mb-4 text-center">
				<div class="product-entry border">
					<a href="<?php the_permalink(); ?>" class="prod-img">
						<?php the_post_thumbnail( 'medium', array( 'class' => 'img-fluid' ) ); ?>
					</a>
					<div class="desc">
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<span class="price">$<?php echo get_post_meta( get_the_ID(), '_shoe_price', true ) ?: '139'; ?></span>
					</div>
				</div>
			</div>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
		<?php endif; ?>
		<div class="row">
			<div class="col-md-12 text-center">
				<p><a href="<?php echo get_post_type_archive_link('shoes'); ?>" class="btn btn-primary btn-lg">View All Shoes</a></p>
			</div>
		</div>
	</div>
</div>

<?php get_footer(); ?>
