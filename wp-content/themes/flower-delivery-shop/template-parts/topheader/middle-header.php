<?php
/**
 * Displays middle header
 *
 * @package Flower Delivery Shop
 */
?>

<div class="middle-header text-right pb-2">
	<div class="container">
		<div class="logo-box">
            <div class="navbar-brand ">
                <?php if ( has_custom_logo() ) : ?>
                    <div class="site-logo"><?php the_custom_logo(); ?></div>
                <?php endif; ?>
                <?php $flower_delivery_shop_blog_info = get_bloginfo( 'name' ); ?>
                    <?php if ( ! empty( $flower_delivery_shop_blog_info ) ) : ?>
                        <?php if ( is_front_page() && is_home() ) : ?>
                            <?php if( get_theme_mod('flower_delivery_shop_logo_title_text',true) != ''){ ?>
                                <h1 class="site-title pt-2"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
                            <?php } ?>
                        <?php else : ?>
                            <?php if( get_theme_mod('flower_delivery_shop_logo_title_text',true) != ''){ ?>
                                <p class="site-title "><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
                            <?php } ?>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php
                        $flower_delivery_shop_description = get_bloginfo( 'description', 'display' );
                        if ( $flower_delivery_shop_description || is_customize_preview() ) :
                    ?>
                    <?php if( get_theme_mod('flower_delivery_shop_theme_description',false) != ''){ ?>
                        <p class="site-description pb-2"><?php echo esc_html($flower_delivery_shop_description); ?></p>
                    <?php } ?>
                <?php endif; ?>
            </div>
        </div>
	</div>
</div>