<div role="complementary" class="wpdevart-woo-sidebar-container">
    <div class="wpdevart-woo-sidebar-container-inside <?php if ( !get_theme_mod( 'wpdevart_woocommerce_sidebar_shadow_color' ) ) {} else { echo esc_attr( 'wpdevart-woo-sidebar-container-shadow' ); } ?>">
        <?php if (!is_active_sidebar('wpdevart_flower_shop_florist_woocommerce_sidebar')) { ?>
            <section id="search" class="widget widget_search">
                <h3 class="widget-title"><?php esc_html_e('Search', 'flower-shop-florist'); ?></h3>
                <?php get_search_form(); ?>
            </section>
            <section id="tags" class="widget widget_tag_cloud">
                <h3 class="widget-title"><?php esc_html_e('Tag Cloud', 'flower-shop-florist'); ?></h3>
                <?php wp_tag_cloud(); ?>
            </section>
            <section id="archives" class="widget widget_archive">
                <h3 class="widget-title"><?php esc_html_e('Archives', 'flower-shop-florist'); ?></h3>
                    <?php wp_get_archives(); ?>
            </section>
        <?php } else { dynamic_sidebar( 'wpdevart_flower_shop_florist_woocommerce_sidebar' ); } ?>
    </div>
</div>