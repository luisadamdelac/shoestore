<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		
	<?php wp_head(); ?>
	
	<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Rokkitt:100,300,400,700" rel="stylesheet">
</head>
<body <?php body_class(); ?>>

<div class="colorlib-loader"></div>

<div id="page">
	<nav class="colorlib-nav" role="navigation">
		<div class="top-menu">
			<div class="container">
				<div class="row">
					<div class="col-sm-7 col-md-9">
						<div id="colorlib-logo">
							<a href="<?php echo home_url(); ?>">StepStyle</a>
							<?php if ( has_custom_logo() ) : the_custom_logo(); endif; ?>
						</div>
					</div>
					<div class="col-sm-5 col-md-3">
						<form action="<?php echo home_url(); ?>" method="get" class="search-wrap">
							<div class="form-group">
								<input type="search" name="s" class="form-control search" placeholder="Search">
								<button class="btn btn-primary submit-search text-center" type="submit"><i class="icon-search"></i></button>
							</div>
						</form>
					</div>
				</div>
				<div class="row">
					<div class="col-sm-12 text-left menu-1">
						<?php 
						wp_nav_menu( array(
							'theme_location'  => 'primary',
							'menu_id'         => 'primary-menu',
							'container'       => false,
							'depth'           => 2,
		'walker'          => '', // Simple WP walker - dropdowns via CSS
							'fallback_cb'     => 'WP_Simple_Menu_Walker',
						) );
						?>
						<!-- Fallback menu structure if no menu set -->
						<ul id="primary-menu" class="nav-menu">
							<li class="<?php if(is_home() || is_front_page()) echo 'active'; ?>"><a href="<?php echo home_url(); ?>">Home</a></li>
							<li class="has-dropdown">
								<a href="<?php echo get_permalink( get_page_by_path( 'men' ) ); ?>">Men</a>
								<ul class="dropdown">
									<li><a href="<?php echo get_post_type_archive_link('shoes'); ?>">All Shoes</a></li>
									<li><a href="#">Product Detail</a></li>
									<li><a href="#">Cart</a></li>
								</ul>
							</li>
							<li><a href="<?php echo get_permalink( get_page_by_path( 'women' ) ); ?>">Women</a></li>
							<li><a href="<?php echo get_permalink( get_page_by_path( 'about' ) ); ?>">About</a></li>
							<li><a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>">Contact</a></li>
 Cart [0]
						</ul>
					</div>
				</div>
			</div>
		</div>
		<div class="sale">
			<div class="container">
				<div class="row">
					<div class="col-sm-8 offset-sm-2 text-center">
						<div class="row">
							<div class="owl-carousel2 owl-loaded owl-drag">
								<div class="owl-wrapper-outer">
									<div class="owl-wrapper">
										<div class="owl-item active">
											<div class="item">
												<div class="col">
													<h3><a href="#">25% off Everything! Use Code: BSIS2024</a></h3>
												</div>
											</div>
										</div>
										<div class="owl-item">
											<div class="item">
												<div class="col">
													<h3><a href="#">50% off Summer Shoes Collection</a></h3>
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
		</div>
	</nav>
