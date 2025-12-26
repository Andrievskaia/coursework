<?php
/**
 * Displays main header
 *
 * @package Flower Delivery Shop
 */
?>

<div class="main-header text-center ">
    <div class="container">
        <div class="row nav-box">
            <div class="col-lg-9 col-md-11 col-sm-9 col-6 align-self-center header-box">
                <?php get_template_part('template-parts/navigation/nav'); ?>
            </div>
            <div class="col-lg-3 col-md-1 col-sm-3 col-6 align-self-center header-right-box">
                <?php if (get_theme_mod('flower_delivery_shop_header_search_setting', false) != '') { ?>
                    <span class="head-search">
                        <span class="header-search-wrapper">
                            <span class="search-main">
                                <i class="fa fa-search"></i>
                            </span>
                            <div class="search-form-main clearfix">
                                <form method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                                    <input type="hidden" name="post_type" value="product"> <!-- Set post type to product for WooCommerce products -->
                                    <label>
                                        <input type="search" class="search-field form-control" placeholder="Search for products..." value="<?php echo get_search_query(); ?>" name="s">
                                    </label>
                                    <input type="submit" class="search-submit btn btn-primary mt-3" value="Search">
                                </form>
                            </div>
                        </span>
                    </span>
                <?php } ?>
                <span class="cart_no">
                    <?php if(class_exists('woocommerce')){ ?>
                        <?php global $woocommerce; ?>
                        <a class="cart-customlocation" href="<?php echo esc_url(wc_get_cart_url()); ?>" title="<?php esc_attr_e( 'shopping cart','flower-delivery-shop' ); ?>"><i class="fas fa-shopping-bag"></i><span class="cart-value"><?php echo sprintf ( esc_html( '%d', '%d', WC()->cart->get_cart_contents_count() ), WC()->cart->get_cart_contents_count() ); ?></span></a>
                    <?php }?>
                </span>
                <?php if(class_exists('woocommerce')){ ?>
                    <span class="user-btn">
                        <?php if ( is_user_logged_in() ) { ?>
                            <a class="account-btn" href="<?php echo esc_url( get_permalink( get_option('woocommerce_myaccount_page_id') ) ); ?>" title="<?php esc_attr_e('My Account','flower-delivery-shop'); ?>"><i class="far fa-user"></i></a>
                        <?php } 
                        else { ?>
                            <a class="account-btn" href="<?php echo esc_url( get_permalink( get_option('woocommerce_myaccount_page_id') ) ); ?>" title="<?php esc_attr_e('My Account','flower-delivery-shop'); ?>"></a>
                        <?php } ?>
                    </span>
                <?php }?>
                <?php if(get_theme_mod('flower_delivery_shop_header_sidebar_icon','')){ ?>
                    <?php if(is_active_sidebar( 'sidebar' )) : ?>
                        <span class="header_in">
                            <button type="button" class="toggle" id="toggle">
                               <span></span>
                            </button>
                        </span>
                        <div class="slidebar text-left" id='slidebar'>
                            <div class="sidebar">
                                <?php dynamic_sidebar( 'sidebar' ); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
