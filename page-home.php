<?php
// farmspot-theme/page-home.php
/**
 * Template Name: Home Page Template
 */

get_header(); ?>

    <section class="hero-section" style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/hero_bg.jpg');">
        <div class="container">
            <div class="hero-content">
                <h2 class="hero-title"><?php echo get_field('hero_title') ? get_field('hero_title') : 'Fresh, Farm-to-Table Goodness'; ?></h2>
                <p class="hero-text">Shop organic fruits, vegetables, and dairy products directly from our farm.</p>
                <a href="<?php echo esc_url( home_url( '/products' ) ); ?>" class="btn btn-primary">Shop Now</a>
            </div>
        </div>
    </section>
    
    <section class="section-padding">
        <div class="container">
            <?php the_content(); ?>
        </div>
    </section>

    <section class="products-section section-padding bg-light">
        <div class="container">
            <h3 class="section-title">Our Featured Products</h3>
            <div class="product-grid">
                <p style="text-align:center;">*Product grid integration requires custom WP Query or WooCommerce setup.*</p>
                <div class="product-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/product_carrot.jpg" alt="Carrots">
                    <h4>Organic Carrots</h4>
                    <p class="price">$4.50/kg</p>
                    <a href="#" class="btn btn-secondary">Add to Cart</a>
                </div>
                <div class="product-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/product_milk.jpg" alt="Milk">
                    <h4>Farm Fresh Milk</h4>
                    <p class="price">$6.00/Liter</p>
                    <a href="#" class="btn btn-secondary">Add to Cart</a>
                </div>
            </div>
        </div>
    </section>

<?php get_footer(); ?>