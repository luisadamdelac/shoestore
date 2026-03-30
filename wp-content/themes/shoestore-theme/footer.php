<?php get_footer(); ?>
<footer id="colorlib-footer">
	<div class="container">
		<div class="row row-pb-md">
			<div class="col footer-widget ftco-widget ftco-widget-2">
				<div class="f-widget">
					<div class="widget-title"><?php bloginfo('name'); ?></div>
					<p><?php bloginfo('description'); ?></p>
					<ul class="ftco-social">
						<li><a href="#"><span class="icon-twitter"></span></a></li>
						<li><a href="#"><span class="icon-facebook"></span></a></li>
						<li><a href="#"><span class="icon-instagram"></span></a></li>
					</ul>
				</div>
			</div>
			<div class="col footer-widget ftco-widget ftco-widget-2">
				<div class="f-widget">
					<div class="widget-title">Quick Links</div>
					<ul class="list-unstyled">
						<li><a href="<?php echo get_permalink( get_page_by_path( 'about' ) ); ?>">About Us</a></li>
						<li><a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>">Contact Info</a></li>
						<li><a href="<?php echo get_permalink( get_page_by_path( 'returns' ) ); ?>">Returns Policy</a></li>
						<li><a href="<?php echo get_permalink( get_page_by_path( 'shipping' ) ); ?>">Shipping Info</a></li>
					</ul>
				</div>
			</div>
			<div class="col footer-widget ftco-widget ftco-widget-2">
				<div class="f-widget">
					<div class="widget-title">Customer Care</div>
					<ul class="list-unstyled">
						<li><a href="<?php echo get_permalink( get_page_by_path( 'wishlist' ) ); ?>">My Wishlist</a></li>
						<li><a href="#">Order History</a></li>
						<li><a href="<?php echo get_permalink( get_page_by_path( 'privacy-policy' ) ); ?>">Privacy Policy</a></li>
						<li><a href="<?php echo get_permalink( get_page_by_path( 'terms-service' ) ); ?>">Terms of Service</a></li>
					</ul>
				</div>
			</div>
			<div class="col footer-widget ftco-widget ftco-widget-2">
				<div class="f-widget">
					<div class="widget-title">Categories</div>
					<ul class="list-unstyled">
						<li><a href="<?php echo get_permalink( get_page_by_path( 'men' ) ); ?>">Men Shoes</a></li>
						<li><a href="<?php echo get_permalink( get_page_by_path( 'women' ) ); ?>">Women Shoes</a></li>
						<li><a href="<?php echo get_post_type_archive_link('shoes'); ?>">All Products</a></li>
						<li><a href="#">Best Sellers</a></li>
					</ul>
				</div>
			</div>
			<div class="col footer-widget ftco-widget ftco-widget-2">
				<div class="f-widget">
					<div class="widget-title">Newsletter</div>
					<p>Stay updated with latest shoes & promotions!</p>
					<form action="#" class="subscribe-form">
						<div class="form-group">
							<input type="email" class="form-control" placeholder="Enter your email">
							<button type="submit" class="btn btn-primary">Subscribe</button>
						</div>
					</form>
				</div>
			</div>
		</div>
		<div class="w-100 mt-5 pt-5 border-top">
    		<div class="row">
    			<div class="col-md-6">
					<p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved. Designed for BSIS Project.</p>
				</div>
				<div class="col-md-6 d-flex justify-content-end">
					<div class="f-widgets">
						<a href="<?php echo get_permalink( get_page_by_path( 'privacy-policy' ) ); ?>">Privacy Policy</a>
						<a href="<?php echo get_permalink( get_page_by_path( 'terms-service' ) ); ?>">Terms of Service</a>
						<a href="<?php echo get_permalink( get_page_by_path( 'shipping' ) ); ?>">Shipping Info</a>
					</div>
				</div>
    		</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12 text-center">
			<p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All Rights Reserved.</p>
		</div>
	</div>
</footer>

<div id="ftco-loader" class="show fullscreen">
	<div class="spinner"></div>
</div>

<?php wp_footer(); ?>
</body>
</html>

