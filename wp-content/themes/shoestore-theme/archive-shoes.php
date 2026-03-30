<?php get_header(); ?>

<div class="colorlib-shop">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="heading mb-5">
                    <h1 class="heading-title">All Shoes</h1>
                    <p class="heading-subtitle">Explore our complete collection of premium shoes</p>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Sidebar (Filters) -->
            <div class="col-md-3">
                <div class="sidebar">
                    <!-- Filter by Category -->
                    <div class="filter-widget mb-4">
                        <h4 class="filter-title">Filter by Category</h4>
                        <div class="filter-options">
                            <?php 
                            $categories = get_terms( array(
                                'taxonomy' => 'shoe_category',
                                'hide_empty' => true,
                            ) );
                            
                            if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
                                foreach ( $categories as $cat ) {
                                    $cat_link = get_term_link( $cat );
                                    echo '<label class="form-check"><input type="checkbox" class="form-check-input"> <a href="' . esc_url( $cat_link ) . '">' . esc_html( $cat->name ) . '</a> (' . esc_html( $cat->count ) . ')</label>';
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Filter by Price -->
                    <div class="filter-widget mb-4">
                        <h4 class="filter-title">Filter by Price</h4>
                        <div class="filter-options">
                            <label class="form-check"><input type="checkbox" class="form-check-input"> Below ₱500</label>
                            <label class="form-check"><input type="checkbox" class="form-check-input"> ₱500 - ₱1000</label>
                            <label class="form-check"><input type="checkbox" class="form-check-input"> ₱1000 - ₱2000</label>
                            <label class="form-check"><input type="checkbox" class="form-check-input"> Above ₱2000</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-md-9">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="result-count">
                            <?php 
                            $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                            echo 'Showing ' . ( ( $paged - 1 ) * 12 + 1 ) . ' - ' . min( $paged * 12, wp_count_posts( 'shoes' )->publish ) . ' of ' . wp_count_posts( 'shoes' )->publish . ' products';
                            ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <div class="sort-options">
                            <label for="sort-by">Sort by:</label>
                            <select id="sort-by" class="form-control form-control-sm">
                                <option>Latest</option>
                                <option>Price: Low to High</option>
                                <option>Price: High to Low</option>
                                <option>Popularity</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <?php
                    if ( have_posts() ) {
                        while ( have_posts() ) {
                            the_post();
                            ?>
                            <div class="col-md-4 col-sm-6 mb-4 text-center">
                                <div class="product-item">
                                    <div class="product-image mb-3">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail( 'shoe-thumb', array( 'class' => 'img-fluid' ) ); ?>
                                        </a>
                                        <div class="overlay-actions">
                                            <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-primary">Quick View</a>
                                        </div>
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
                                    <div class="product-rating">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star-half"></i>
                                        (24 reviews)
                                    </div>
                                    <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm mt-2">View Details</a>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<div class="col-12"><p class="text-center">No shoes found.</p></div>';
                    }
                    ?>
                </div>

                <!-- Pagination -->
                <div class="row mt-5">
                    <div class="col-12">
                        <nav aria-label="Page navigation">
                            <?php 
                            echo paginate_links( array(
                                'type' => 'list',
                                'prev_text' => '&laquo; Previous',
                                'next_text' => 'Next &raquo;',
                            ) );
                            ?>
                        </nav>
                    </div>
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
				<p class="bread">
					<span><a href="<?php echo home_url(); ?>">Home</a></span> 
					<span><span>/</span></span>
					<span>Shoes</span>
				</p>
			</div>
		</div>
	</div>
</div>

<div class="breadcrumbs-two">
	<div class="container">
		<div class="row">
			<div class="col">
				<div class="breadcrumbs-img" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/cover-img-1.jpg);">
					<h2><?php the_archive_title(); ?></h2>
				</div>
				<div class="menu text-center">
					<p><a href="#">New Arrivals</a> <a href="#">Best Sellers</a> <a href="#">Extended Widths</a> <a href="#">Sale</a></p>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="colorlib-featured">
	<div class="container">
		<div class="row">
			<div class="col-sm-4 text-center">
				<div class="featured">
					<div class="featured-img featured-img-2" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/men.jpg);">
						<h2>Casuals</h2>
						<p><a href="#" class="btn btn-primary btn-lg">Shop now</a></p>
					</div>
				</div>
			</div>
			<div class="col-sm-4 text-center">
				<div class="featured">
					<div class="featured-img featured-img-2" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/women.jpg);">
						<h2>Dress</h2>
						<p><a href="#" class="btn btn-primary btn-lg">Shop now</a></p>
					</div>
				</div>
			</div>
			<div class="col-sm-4 text-center">
				<div class="featured">
					<div class="featured-img featured-img-2" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/item-11.jpg);">
						<h2>Sports</h2>
						<p><a href="#" class="btn btn-primary btn-lg">Shop now</a></p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="colorlib-product">
	<div class="container">
		<div class="row">
			<div class="col-sm-8 offset-sm-2 text-center colorlib-heading colorlib-heading-sm">
				<h2>All Products</h2>
			</div>
		</div>
		<?php if ( have_posts() ) : ?>
		<div class="row row-pb-md">
			<?php while ( have_posts() ) : the_post(); ?>
			<div class="col-md-3 col-lg-3 mb-4 text-center">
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
			<?php endwhile; ?>
		</div>
		<div class="row">
			<div class="col-md-12 text-center">
				<div class="block-27">
					<?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?>
				</div>
			</div>
		</div>
		<?php endif; ?>
	</div>
</div>

<div class="colorlib-partner">
	<div class="container">
		<div class="row">
			<div class="col-sm-8 offset-sm-2 text-center colorlib-heading colorlib-heading-sm">
				<h2>Trusted Partners</h2>
			</div>
		</div>
		<div class="row">
			<div class="col partner-col text-center"><img src="<?php echo get_template_directory_uri(); ?>/images/brand-1.jpg" class="img-fluid" alt="Partner"></div>
			<div class="col partner-col text-center"><img src="<?php echo get_template_directory_uri(); ?>/images/brand-2.jpg" class="img-fluid" alt="Partner"></div>
			<div class="col partner-col text-center"><img src="<?php echo get_template_directory_uri(); ?>/images/brand-3.jpg" class="img-fluid" alt="Partner"></div>
			<div class="col partner-col text-center"><img src="<?php echo get_template_directory_uri(); ?>/images/brand-4.jpg" class="img-fluid" alt="Partner"></div>
			<div class="col partner-col text-center"><img src="<?php echo get_template_directory_uri(); ?>/images/brand-5.jpg" class="img-fluid" alt="Partner"></div>
		</div>
	</div>
</div>

<?php get_footer(); ?>
