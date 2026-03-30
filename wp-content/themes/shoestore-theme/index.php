<?php get_header(); ?>

<aside id="colorlib-hero">
	<div class="flexslider">
		<ul class="slides">
			<li style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/img_bg_1.jpg);">
				<div class="overlay"></div>
				<div class="container-fluid">
					<div class="row">
						<div class="col-sm-6 offset-sm-3 text-center slider-text">
							<div class="slider-text-inner">
								<div class="desc">
									<h1 class="head-1">Men's</h1>
									<h2 class="head-2">Shoes</h2>
									<h2 class="head-3">Collection</h2>
									<p class="category"><span>New trending shoes</span></p>
									<p><a href="<?php echo get_permalink( get_page_by_path( 'men' ) ); ?>" class="btn btn-primary">Shop Collection</a></p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</li>
			<li style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/img_bg_2.jpg);">
				<div class="overlay"></div>
				<div class="container-fluid">
					<div class="row">
						<div class="col-sm-6 offset-sm-3 text-center slider-text">
							<div class="slider-text-inner">
								<div class="desc">
									<h1 class="head-1">Huge</h1>
									<h2 class="head-2">Sale</h2>
									<h2 class="head-3"><strong>50%</strong> Off</h2>
									<p class="category"><span>Big sale sandals</span></p>
									<p><a href="<?php echo get_permalink( get_page_by_path( 'women' ) ); ?>" class="btn btn-primary">Shop Collection</a></p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</li>
			<li style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/img_bg_3.jpg);">
				<div class="overlay"></div>
				<div class="container-fluid">
					<div class="row">
						<div class="col-sm-6 offset-sm-3 text-center slider-text">
							<div class="slider-text-inner">
								<div class="desc">
									<h1 class="head-1">New</h1>
									<h2 class="head-2">Arrival</h2>
									<h2 class="head-3">up to <strong>30%</strong> off</h2>
									<p class="category"><span>New stylish shoes</span></p>
									<p><a href="<?php echo get_post_type_archive_link('shoes'); ?>" class="btn btn-primary">Shop Collection</a></p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</li>
		</ul>
	</div>
</aside>

<div class="colorlib-intro">
	<div class="container">
		<div class="row">
			<div class="col-sm-12 text-center">
				<h2 class="intro">It started with a simple idea: Create quality, well-designed products for Janeth M. Cajara's BSIS project. StepStyle combines modern Bootstrap design with WordPress functionality.</h2>
			</div>
		</div>
	</div>
</div>

<div class="colorlib-product">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-6 text-center">
				<div class="featured">
					<a href="<?php echo get_permalink( get_page_by_path( 'men' ) ); ?>" class="featured-img" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/men.jpg);"></a>
					<div class="desc">
						<h2><a href="<?php echo get_permalink( get_page_by_path( 'men' ) ); ?>">Shop Men's Collection</a></h2>
					</div>
				</div>
			</div>
			<div class="col-sm-6 text-center">
				<div class="featured">
					<a href="<?php echo get_permalink( get_page_by_path( 'women' ) ); ?>" class="featured-img" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/women.jpg);"></a>
					<div class="desc">
						<h2><a href="<?php echo get_permalink( get_page_by_path( 'women' ) ); ?>">Shop Women's Collection</a></h2>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="colorlib-product">
	<div class="container">
		<div class="row">
			<div class="col-sm-8 offset-sm-2 text-center colorlib-heading">
				<h2>Best Sellers</h2>
				<p>Our top-selling shoes based on customer favorites</p>
			</div>
		</div>
		<?php 
		$best_sellers = new WP_Query( array(
			'post_type' => 'shoes',
			'posts_per_page' => 12,
			'meta_key' => '_shoe_price',
			'orderby' => 'meta_value_num',
			'order' => 'ASC',
			'tax_query' => array(
				array(
					'taxonomy' => 'shoe_category',
					'operator' => 'EXISTS',
				),
			),
		) );
		if ( $best_sellers->have_posts() ) : 
		?>
		<div class="row row-pb-md">
			<?php $i = 0; while ( $best_sellers->have_posts() ) : $best_sellers->the_post(); $i++; ?>
			<div class="col-lg-3 mb-4 text-center">
				<div class="product-entry border">
					<a href="<?php the_permalink(); ?>" class="prod-img">
						<?php the_post_thumbnail( 'shoe-thumb', array( 'class' => 'img-fluid', 'alt' => get_the_title() ) ); ?>
					</a>
					<div class="desc">
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
						<span class="price">$<?php echo get_post_meta( get_the_ID(), '_shoe_price', true ) ?: '139'; ?></span>
					</div>
				</div>
			</div>
			<?php if ( $i % 4 == 0 ) echo '<div class="w-100"></div>'; endwhile; wp_reset_postdata(); ?>
		</div>
		<?php else : ?>
		<div class="row">
			<div class="col text-center">
				<p>No products yet. <a href="/wp-admin/post-new.php?post_type=shoes">Add sample shoes</a> in WP Admin to see dynamic content!</p>
			</div>
		</div>
		<?php endif; ?>
		<div class="row">
			<div class="col-md-12 text-center">
				<p><a href="<?php echo get_post_type_archive_link('shoes'); ?>" class="btn btn-primary btn-lg">Shop All Products</a></p>
			</div>
		</div>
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
			<div class="col partner-col text-center"><img src="<?php echo get_template_directory_uri(); ?>/images/brand-1.jpg" class="img-fluid" alt="Nike"></div>
			<div class="col partner-col text-center"><img src="<?php echo get_template_directory_uri(); ?>/images/brand-2.jpg" class="img-fluid" alt="Adidas"></div>
			<div class="col partner-col text-center"><img src="<?php echo get_template_directory_uri(); ?>/images/brand-3.jpg" class="img-fluid" alt="Puma"></div>
			<div class="col partner-col text-center"><img src="<?php echo get_template_directory_uri(); ?>/images/brand-4.jpg" class="img-fluid" alt="Reebok"></div>
			<div class="col partner-col text-center"><img src="<?php echo get_template_directory_uri(); ?>/images/brand-5.jpg" class="img-fluid" alt="Vans"></div>
		</div>
	</div>
</div>

<?php get_footer(); ?>
