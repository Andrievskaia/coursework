<?php
/**
 * Displays top navigation
 *
 * @package Flower Delivery Shop
 */
?>

<div class="navigation_header">
    <div class="toggle-nav mobile-menu">
        <button onclick="flower_delivery_shop_openNav()"><i class="fas fa-th"></i></button>
    </div>
    <div id="mySidenav" class="nav sidenav">
        <nav id="site-navigation" class="main-navigation navbar navbar-expand-xl" aria-label="<?php esc_attr_e( 'Top Menu', 'flower-delivery-shop' ); ?>">
            <?php {
                wp_nav_menu(
                    array(
                        'theme_location' => 'primary',
                        'menu_class'     => 'menu', 
                        'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        'fallback_cb' => 'wp_page_menu',
                    )
                );
            } ?>
        </nav>
        <a href="javascript:void(0)" class="closebtn mobile-menu" onclick="flower_delivery_shop_closeNav()"><i class="fas fa-times"></i></a>
    </div>
</div>