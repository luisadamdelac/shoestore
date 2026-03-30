<?php get_header(); ?>

<div class="container mt-5 mb-5">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <div class="row">
            <!-- Product Images -->
            <div class="col-md-6">
                <div class="product-images">
                    <?php 
                    if ( has_post_thumbnail() ) {
                        echo '<div class="main-image mb-3">';
                        the_post_thumbnail( 'shoe-single', array( 'class' => 'img-fluid' ) );
                        echo '</div>';
                    }
                    
                    $gallery_images = get_post_meta( get_the_ID(), 'shoe_images', true );
                    if ( ! empty( $gallery_images ) && is_array( $gallery_images ) ) {
                        echo '<div class="gallery-images row">';
                        foreach ( $gallery_images as $img_url ) {
                            echo '<div class="col-3 mb-2">';
                            echo '<img src="' . esc_url( $img_url ) . '" class="img-fluid cursor-pointer" alt="Shoe Image">';
                            echo '</div>';
                        }
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>

            <!-- Product Details -->
            <div class="col-md-6">
                <div class="product-details">
                    <h1 class="product-title mb-3"><?php the_title(); ?></h1>
                    
                    <!-- Price -->
                    <div class="product-price mb-3">
                        <?php 
                        $price = get_post_meta( get_the_ID(), '_shoe_price', true );
                        if ( ! empty( $price ) ) {
                            echo '<h2 class="price text-primary">₱' . esc_html( number_format( $price, 2 ) ) . '</h2>';
                        }
                        ?>
                    </div>

                    <!-- Product Description -->
                    <div class="product-description mb-4">
                        <?php the_content(); ?>
                    </div>

                    <!-- Available Sizes -->
                    <div class="product-sizes mb-4">
                        <h4>Available Sizes:</h4>
                        <div class="size-options">
                            <?php 
                            $sizes = get_post_meta( get_the_ID(), 'shoe_sizes', true );
                            if ( ! empty( $sizes ) && is_array( $sizes ) ) {
                                foreach ( $sizes as $size ) {
                                    echo '<button class="btn btn-outline-secondary btn-sm mr-2 mb-2">' . esc_html( $size ) . '</button>';
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Category -->
                    <div class="product-category mb-4">
                        <h5>Category:</h5>
                        <?php the_terms( get_the_ID(), 'shoe_category', '<span class="badge badge-info">', '</span> <span class="badge badge-info">', '</span>' ); ?>
                    </div>

                    <!-- Add to Cart Button -->
                    <div class="product-actions">
                        <button class="btn btn-primary btn-lg w-100 mb-2">Add to Cart</button>
                        <button class="btn btn-outline-secondary btn-lg w-100">Add to Wishlist</button>
                    </div>

                    <!-- Product Meta -->
                    <div class="product-meta mt-4 pt-4 border-top">
                        <p><strong>SKU:</strong> <?php echo esc_html( get_the_ID() ); ?></p>
                        <p><strong>Status:</strong> <span class="badge badge-success">In Stock</span></p>
                        <p><strong>Share:</strong> 
                            <a href="#" class="mr-2" title="Share on Facebook"><i class="fab fa-facebook"></i></a>
                            <a href="#" class="mr-2" title="Share on Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" title="Share on Pinterest"><i class="fab fa-pinterest"></i></a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <div class="row mt-5 pt-5 border-top">
            <div class="col-12">
                <h3 class="mb-4">Related Products</h3>
            </div>
            <?php 
            $related_args = array(
                'post_type' => 'shoes',
                'posts_per_page' => 4,
                'post__not_in' => array( get_the_ID() ),
                'orderby' => 'rand',
                'tax_query' => array(
                    array(
                        'taxonomy' => 'shoe_category',
                        'field' => 'term_id',
                        'terms' => wp_get_post_terms( get_the_ID(), 'shoe_category', array( 'fields' => 'ids' ) ),
                    ),
                ),
            );
            
            $related = new WP_Query( $related_args );
            if ( $related->have_posts() ) {
                while ( $related->have_posts() ) {
                    $related->the_post();
                    ?>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="product-card card">
                            <div class="product-image">
                                <?php the_post_thumbnail( 'shoe-thumb', array( 'class' => 'card-img-top' ) ); ?>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?php the_title(); ?></h5>
                                <?php 
                                $price = get_post_meta( get_the_ID(), '_shoe_price', true );
                                if ( ! empty( $price ) ) {
                                    echo '<p class="card-text text-primary">₱' . esc_html( number_format( $price, 2 ) ) . '</p>';
                                }
                                ?>
                                <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-outline-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                wp_reset_postdata();
            }
            ?>
        </div>

    <?php endwhile; endif; ?>
</div>

<?php get_footer(); ?>

<div class="breadcrumbs">
	<div class="container">
		<div class="row">
			<div class="col">
				<p class="bread">
					<span><a href="<?php echo home_url(); ?>">Home</a></span> 
					<span><span>/</span></span>
					<span><a href="<?php echo get_post_type_archive_link('shoes'); ?>">Shoes</a></span> 
					<span><span>/</span></span>
					<span><?php the_title(); ?></span>
				</p>
			</div>
		</div>
	</div>
</div>

<div class="colorlib-product">
	<div class="container">
		<div class="row row-pb-lg product-detail-wrap">
			<div class="col-sm-8">
				<?php 
				$images = get_post_meta( get_the_ID(), 'shoe_images', true ) ?: array( 
					get_template_directory_uri() . '/images/item-1.jpg',
					get_template_directory_uri() . '/images/item-2.jpg',
					get_template_directory_uri() . '/images/item-3.jpg',
					get_template_directory_uri() . '/images/item-4.jpg'
				); 
				?>
				<div class="owl-carousel owl-carousel3">
					<?php foreach ( $images as $img ) : ?>
					<div class="item">
						<div class="product-entry border">
							<a href="#" class="prod-img">
								<img src="<?php echo $img; ?>" class="img-fluid" alt="<?php the_title(); ?>">
							</a>
						</div>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="col-sm-4">
				<div class="product-desc">
					<h3><?php the_title(); ?></h3>
					<p class="price">
						<span>$<?php echo get_post_meta( get_the_ID(), '_shoe_price', true ) ?: '139'; ?></span> 
						<span class="rate">
							<i class="icon-star-full"></i><i class="icon-star-full"></i><i class="icon-star-full"></i><i class="icon-star-full"></i><i class="icon-star-half"></i>
							(74 Rating)
						</span>
					</p>
					<?php the_excerpt(); ?>
					<div class="size-wrap">
						<div class="block-26 mb-2">
							<h4>Size</h4>
							<ul>
								<li class="active"><a href="#">7</a></li><li><a href="#">7.5</a></li><li><a href="#">8</a></li><li><a href="#">8.5</a></li><li><a href="#">9</a></li><li><a href="#">9.5</a></li>
								<li><a href="#">10</a></li><li><a href="#">10.5</a></li><li><a href="#">11</a></li><li><a href="#">11.5</a></li><li><a href="#">12</a></li>
							</ul>
						</div>
						<div class="block-26 mb-4">
							<h4>Width</h4>
							<ul>
								<li class="active"><a href="#">M</a></li><li><a href="#">W</a></li>
							</ul>
						</div>
					</div>
					<div class="input-group mb-4">
						<span class="input-group-btn">
							<button type="button" class="quantity-left-minus btn" data-type="minus">
								<i class="icon-minus2"></i>
							</button>
						</span>
						<input type="text" id="quantity" name="quantity" class="form-control input-number" value="1" min="1" max="100">
						<span class="input-group-btn">
							<button type="button" class="quantity-right-plus btn" data-type="plus">
								<i class="icon-plus2"></i>
							</button>
						</span>
					</div>
					<div class="row">
						<div class="col-sm-12 text-center">
							<p class="addtocart">
								<a href="#" class="btn btn-primary btn-addtocart add-to-cart-btn" data-product-id="<?php the_ID(); ?>">
									<i class="icon-shopping-cart"></i> Add to Cart
								</a>
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-sm-12">
				<div class="row">
					<div class="col-md-12 pills">
						<ul class="nav nav-pills mb-3">
							<li class="nav-item"><a class="nav-link active" data-toggle="pill" href="#description">Description</a></li>
							<li class="nav-item"><a class="nav-link" data-toggle="pill" href="#manufacturer">Manufacturer</a></li>
							<li class="nav-item"><a class="nav-link" data-toggle="pill" href="#reviews">Reviews</a></li>
						</ul>
						<div class="tab-content">
							<div id="description" class="tab-pane fade show active border p-4">
								<?php the_content(); ?>
							</div>
							<div id="manufacturer" class="tab-pane fade border p-4">
								<p>Premium quality materials sourced from trusted manufacturers. Each shoe undergoes rigorous testing for durability and comfort.</p>
							</div>
							<div id="reviews" class="tab-pane fade border p-4">
								<div class="row">
									<div class="col-md-8">
										<h3>Reviews (3)</h3>
										<div class="review">
											<div class="user-img" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/person1.jpg);"></div>
											<div class="desc">
												<h4><span>John Doe</span><span>Today</span></h4>
												<p class="star"><i class="icon-star-full"></i><i class="icon-star-full"></i><i class="icon-star-full"></i><i class="icon-star-full"></i><i class="icon-star-half"></i></p>
												<p>Great shoes! Comfortable fit and stylish design.</p>
											</div>
										</div>
										<!-- More reviews -->
									</div>
									<div class="col-md-4">
										<h3>Give a Review</h3>
										<!-- Star rating form placeholder -->
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
jQuery(document).ready(function($) {
	var quantitiy = 0;
	$('.quantity-right-plus').click(function(e) {
		e.preventDefault();
		var quantity = parseInt($('#quantity').val());
		$('#quantity').val(quantity + 1);
	});
	$('.quantity-left-minus').click(function(e) {
		e.preventDefault();
		var quantity = parseInt($('#quantity').val());
		if(quantity > 0) $('#quantity').val(quantity - 1);
	});
	$('.add-to-cart-btn').click(function(e) {
		e.preventDefault();
		alert('Added to cart! (Demo - full cart requires WooCommerce)');
	});
});
</script>

<?php get_footer(); ?>
