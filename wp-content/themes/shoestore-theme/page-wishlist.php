<?php
/**
 * Wishlist Page
 */
get_header(); ?>

<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread">
                    <span><a href="<?php echo home_url(); ?>">Home</a></span> / <span>My Wishlist</span>
                </p>
            </div>
        </div>
    </div>
</div>

<div id="colorlib-main">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="page-title">My Wishlist</h1>
                
                <?php
                // Simple cookie-based wishlist (no database)
                $wishlist = isset($_COOKIE['shoestore_wishlist']) ? json_decode(stripslashes($_COOKIE['shoestore_wishlist']), true) : array();
                if (empty($wishlist)) :
                ?>
                <div class="empty-wishlist text-center py-5">
                    <i class="icon-heart display-1 text-muted mb-4"></i>
                    <h3>Your wishlist is empty</h3>
                    <p>Browse our collection and click the ♥ heart icon on any shoe to add it to your wishlist!</p>
                    <a href="<?php echo home_url('/shoes/'); ?>" class="btn btn-primary btn-lg">Start Shopping</a>
                </div>
                <?php else : 
                    $shoes_query = new WP_Query(array(
                        'post_type' => 'shoes',
                        'post__in' => $wishlist,
                        'posts_per_page' => -1,
                    ));
                ?>
                <div class="table-responsive">
                    <table class="table table-wishlist">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Stock Status</th>
                                <th>Add to Cart</th>
                                <th>Remove</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($shoes_query->have_posts()) : $shoes_query->the_post(); ?>
                            <tr>
                                <td class="product-info">
                                    <div class="row">
                                        <div class="col-3">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_post_thumbnail('thumbnail', array('class' => 'img-fluid')); ?>
                                            </a>
                                        </div>
                                        <div class="col-9">
                                            <h5><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
                                            <p class="text-muted"><?php echo wp_trim_words(get_the_excerpt(), 10); ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="price">$<?php echo get_post_meta(get_the_ID(), '_shoe_price', true) ?: '139'; ?></td>
                                <td class="stock"><span class="badge badge-success">In Stock</span></td>
                                <td>
                                    <a href="#" class="btn btn-primary btn-sm add-to-cart-wishlist" data-id="<?php the_ID(); ?>">
                                        <i class="icon-shopping-cart"></i> Add to Cart
                                    </a>
                                </td>
                                <td>
                                    <a href="#" class="remove-wishlist text-danger" data-id="<?php the_ID(); ?>">
                                        <i class="icon-close"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; wp_reset_postdata(); ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
                
                <div class="wishlist-actions text-center mt-5">
                    <a href="<?php echo home_url('/shoes/'); ?>" class="btn btn-outline-primary mr-2">Continue Shopping</a>
                    <a href="#" class="btn btn-primary clear-wishlist">Clear Wishlist</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Add to cart from wishlist
    $('.add-to-cart-wishlist').click(function(e) {
        e.preventDefault();
        alert('Added to cart! (Demo functionality)');
    });
    
    // Remove from wishlist
    $('.remove-wishlist').click(function(e) {
        e.preventDefault();
        if (confirm('Remove from wishlist?')) {
            var id = $(this).data('id');
            // AJAX remove logic here
            $(this).closest('tr').fadeOut();
        }
    });
    
    // Clear wishlist
    $('.clear-wishlist').click(function(e) {
        e.preventDefault();
        if (confirm('Clear entire wishlist?')) {
            location.reload();
        }
    });
});
</script>

<style>
.table-wishlist th { background: #f8f9fa; font-weight: 600; }
.table-wishlist td { vertical-align: middle; }
.product-info img { max-height: 80px; }
.empty-wishlist { border: 2px dashed #dee2e6; border-radius: 10px; }
.wishlist-actions .btn { font-size: 1.1rem; padding: 12px 30px; }
</style>

<?php get_footer(); ?>

