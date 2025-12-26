<?php
/**
 * Flower Delivery Shop Theme Customizer
 *
 * @link: https://developer.wordpress.org/themes/customize-api/customizer-objects/
 *
 * @package Flower Delivery Shop
 */

if ( ! defined( 'FLOWER_DELIVERY_SHOP_URL' ) ) {
    define( 'FLOWER_DELIVERY_SHOP_URL', esc_url( 'https://www.themagnifico.net/products/flower-shop-wordpress-theme/', 'flower-delivery-shop') );
}
if ( ! defined( 'FLOWER_DELIVERY_SHOP_TEXT' ) ) {
    define( 'FLOWER_DELIVERY_SHOP_TEXT', __( 'Flower Delivery Shop Pro','flower-delivery-shop' ));
}
if ( ! defined( 'FLOWER_DELIVERY_SHOP_BUY_TEXT' ) ) {
    define( 'FLOWER_DELIVERY_SHOP_BUY_TEXT', __( 'Buy Flower Delivery Shop Pro','flower-delivery-shop' ));
}

use WPTRT\Customize\Section\Flower_Delivery_Shop_Button;

add_action( 'customize_register', function( $manager ) {

    $manager->register_section_type( Flower_Delivery_Shop_Button::class );

    $manager->add_section(
        new Flower_Delivery_Shop_Button( $manager, 'flower_delivery_shop_pro', [
            'title'       => esc_html( FLOWER_DELIVERY_SHOP_TEXT,'flower-delivery-shop' ),
            'priority'    => 0,
            'button_text' => __( 'GET PREMIUM', 'flower-delivery-shop' ),
            'button_url'  => esc_url( FLOWER_DELIVERY_SHOP_URL )
        ] )
    );

} );

// Load the JS and CSS.
add_action( 'customize_controls_enqueue_scripts', function() {

    $version = wp_get_theme()->get( 'Version' );

    wp_enqueue_script(
        'flower-delivery-shop-customize-section-button',
        get_theme_file_uri( 'vendor/wptrt/customize-section-button/public/js/customize-controls.js' ),
        [ 'customize-controls' ],
        $version,
        true
    );

    wp_enqueue_style(
        'flower-delivery-shop-customize-section-button',
        get_theme_file_uri( 'vendor/wptrt/customize-section-button/public/css/customize-controls.css' ),
        [ 'customize-controls' ],
        $version
    );

} );

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function flower_delivery_shop_customize_register($wp_customize){

    // Pro Version
    class Flower_Delivery_Shop_Customize_Pro_Version extends WP_Customize_Control {
        public $type = 'pro_options';

        public function render_content() {
            echo '<span>For More <strong>'. esc_html( $this->label ) .'</strong>?</span>';
            echo '<a href="'. esc_url($this->description) .'" target="_blank">';
                echo '<span class="dashicons dashicons-info"></span>';
                echo '<strong> '. esc_html( FLOWER_DELIVERY_SHOP_BUY_TEXT,'flower-delivery-shop' ) .'<strong></a>';
            echo '</a>';
        }
    }

    // Custom Controls
    function Flower_Delivery_Shop_sanitize_custom_control( $input ) {
        return $input;
    }

    $wp_customize->get_setting('blogname')->transport = 'postMessage';
    $wp_customize->get_setting('blogdescription')->transport = 'postMessage';

    $wp_customize->add_setting('flower_delivery_shop_logo_title_text', array(
        'default' => true,
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'flower_delivery_shop_logo_title_text',array(
        'label'          => __( 'Enable Disable Title', 'flower-delivery-shop' ),
        'section'        => 'title_tagline',
        'settings'       => 'flower_delivery_shop_logo_title_text',
        'type'           => 'checkbox',
    )));

    $wp_customize->add_setting('flower_delivery_shop_theme_description', array(
        'default' => false,
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'flower_delivery_shop_theme_description',array(
        'label'          => __( 'Enable Disable Tagline', 'flower-delivery-shop' ),
        'section'        => 'title_tagline',
        'settings'       => 'flower_delivery_shop_theme_description',
        'type'           => 'checkbox',
    )));

    //Logo
    $wp_customize->add_setting('flower_delivery_shop_logo_max_height',array(
        'default'   => '80',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_number_absint'
    ));
    $wp_customize->add_control('flower_delivery_shop_logo_max_height',array(
        'label' => esc_html__('Logo Width','flower-delivery-shop'),
        'section'   => 'title_tagline',
        'type'      => 'number'
    ));

    // Global Color Settings
     $wp_customize->add_section('flower_delivery_shop_global_color_settings',array(
        'title' => esc_html__('Global Color Settings','flower-delivery-shop'),
        'priority'   => 28,
    ));

     $wp_customize->add_setting( 'flower_delivery_shop_global_color', array(
        'default' => '#E2809F',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'flower_delivery_shop_global_color', array(
        'description' => __('Change the global color of the theme in one click.', 'flower-delivery-shop'),
        'section' => 'flower_delivery_shop_global_color_settings',
        'settings' => 'flower_delivery_shop_global_color',
    )));

    // General Settings
     $wp_customize->add_section('flower_delivery_shop_general_settings',array(
        'title' => esc_html__('General Settings','flower-delivery-shop'),
        'priority'   => 30,
    ));

     $wp_customize->add_setting('flower_delivery_shop_width_option',array(
        'default' => 'Full Width',
        'transport' => 'refresh',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control('flower_delivery_shop_width_option',array(
        'type' => 'select',
        'section' => 'flower_delivery_shop_general_settings',
        'choices' => array(
            'Full Width' => __('Full Width','flower-delivery-shop'),
            'Wide Width' => __('Wide Width','flower-delivery-shop'),
            'Boxed Width' => __('Boxed Width','flower-delivery-shop')
        ),
    ) );

    $wp_customize->add_setting('flower_delivery_shop_nav_menu_text_transform',array(
        'default'=> 'Uppercase',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control('flower_delivery_shop_nav_menu_text_transform',array(
        'type' => 'radio',
        'choices' => array(
            'Uppercase' => __('Uppercase','flower-delivery-shop'),
            'Capitalize' => __('Capitalize','flower-delivery-shop'),
            'Lowercase' => __('Lowercase','flower-delivery-shop'),
        ),
        'section'=> 'flower_delivery_shop_general_settings',
    ));

    $wp_customize->add_setting('flower_delivery_shop_preloader_hide', array(
        'default' => 0,
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'flower_delivery_shop_preloader_hide',array(
        'label'          => __( 'Show Theme Preloader', 'flower-delivery-shop' ),
        'section'        => 'flower_delivery_shop_general_settings',
        'settings'       => 'flower_delivery_shop_preloader_hide',
        'type'           => 'checkbox',
    )));

    $wp_customize->add_setting('flower_delivery_shop_preloader_type',array(
        'default' => 'Preloader 1',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control('flower_delivery_shop_preloader_type',array(
        'type' => 'radio',
        'label' => esc_html__('Preloader Type','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_general_settings',
        'choices' => array(
            'Preloader 1' => __('Preloader 1','flower-delivery-shop'),
            'Preloader 2' => __('Preloader 2','flower-delivery-shop'),
        ),
    ) );

    $wp_customize->add_setting( 'flower_delivery_shop_preloader_bg_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'flower_delivery_shop_preloader_bg_color', array(
        'label' => esc_html__('Preloader Background Color','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_general_settings',
        'settings' => 'flower_delivery_shop_preloader_bg_color'
    )));

    $wp_customize->add_setting( 'flower_delivery_shop_preloader_dot_1_color', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'flower_delivery_shop_preloader_dot_1_color', array(
        'label' => esc_html__('Preloader First Dot Color','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_general_settings',
        'settings' => 'flower_delivery_shop_preloader_dot_1_color',
        'active_callback' => 'flower_delivery_shop_preloader1'
    )));

    $wp_customize->add_setting( 'flower_delivery_shop_preloader_dot_2_color', array(
        'default' => '#463436',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'flower_delivery_shop_preloader_dot_2_color', array(
        'label' => esc_html__('Preloader Second Dot Color','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_general_settings',
        'settings' => 'flower_delivery_shop_preloader_dot_2_color',
        'active_callback' => 'flower_delivery_shop_preloader1'
    )));

    $wp_customize->add_setting( 'flower_delivery_shop_preloader2_dot_color', array(
        'default' => '#E2809F',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'flower_delivery_shop_preloader2_dot_color', array(
        'label' => esc_html__('Preloader Dot Color','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_general_settings',
        'settings' => 'flower_delivery_shop_preloader2_dot_color',
        'active_callback' => 'flower_delivery_shop_preloader2'
    )));

    $wp_customize->add_setting('flower_delivery_shop_scroll_hide', array(
        'default' => false,
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'flower_delivery_shop_scroll_hide',array(
        'label'          => __( 'Show Theme Scroll To Top', 'flower-delivery-shop' ),
        'section'        => 'flower_delivery_shop_general_settings',
        'settings'       => 'flower_delivery_shop_scroll_hide',
        'type'           => 'checkbox',
    )));

    $wp_customize->add_setting('flower_delivery_shop_scroll_top_position',array(
        'default' => 'Right',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control('flower_delivery_shop_scroll_top_position',array(
        'type' => 'radio',
        'label' => __( 'Scroll To Top Position', 'flower-delivery-shop' ),
        'section' => 'flower_delivery_shop_general_settings',
        'choices' => array(
            'Right' => __('Right','flower-delivery-shop'),
            'Left' => __('Left','flower-delivery-shop'),
            'Center' => __('Center','flower-delivery-shop')
        ),
    ) );

    $wp_customize->add_setting( 'flower_delivery_shop_scroll_bg_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'flower_delivery_shop_scroll_bg_color', array(
        'label' => esc_html__('Scroll Top Background Color','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_general_settings',
        'settings' => 'flower_delivery_shop_scroll_bg_color'
    )));

    $wp_customize->add_setting( 'flower_delivery_shop_scroll_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'flower_delivery_shop_scroll_color', array(
        'label' => esc_html__('Scroll Top Color','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_general_settings',
        'settings' => 'flower_delivery_shop_scroll_color'
    )));

    $wp_customize->add_setting('flower_delivery_shop_scroll_font_size',array(
        'default'   => '16',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('flower_delivery_shop_scroll_font_size',array(
        'label' => __('Scroll Top Font Size','flower-delivery-shop'),
        'description' => __('Put in px','flower-delivery-shop'),
        'section'   => 'flower_delivery_shop_general_settings',
        'type'      => 'number'
    ));

    $wp_customize->add_setting('flower_delivery_shop_scroll_border_radius',array(
        'default'   => '0',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('flower_delivery_shop_scroll_border_radius',array(
        'label' => __('Scroll Top Border Radius','flower-delivery-shop'),
        'description' => __('Put in %','flower-delivery-shop'),
        'section'   => 'flower_delivery_shop_general_settings',
        'type'      => 'number'
    ));

    // Product Columns
    $wp_customize->add_setting( 'flower_delivery_shop_products_per_row' , array(
       'default'           => '3',
       'transport'         => 'refresh',
       'sanitize_callback' => 'flower_delivery_shop_sanitize_select',
    ) );

    $wp_customize->add_control('flower_delivery_shop_products_per_row', array(
       'label' => __( 'Product per row', 'flower-delivery-shop' ),
       'section'  => 'flower_delivery_shop_general_settings',
       'type'     => 'select',
       'choices'  => array(
           '2' => '2',
           '3' => '3',
           '4' => '4',
       ),
    ) );

    $wp_customize->add_setting('flower_delivery_shop_product_per_page',array(
        'default'   => '9',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('flower_delivery_shop_product_per_page',array(
        'label' => __('Product per page','flower-delivery-shop'),
        'section'   => 'flower_delivery_shop_general_settings',
        'type'      => 'number'
    ));

    // Product Columns
    $wp_customize->add_setting('custom_related_products_number_per_row',array(
        'default'           => '3',
        'transport'         => 'refresh',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('custom_related_products_number_per_row',array(
        'label'       => esc_html__('Related Products Column Count', 'flower-delivery-shop'),
        'section'     => 'flower_delivery_shop_general_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'step' => 1,
            'min'  => 1,
            'max'  => 4,
        ),
    ));

    // Product Columns
    $wp_customize->add_setting('custom_related_products_number',array(
        'default'           => '3',
        'transport'         => 'refresh',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('custom_related_products_number',array(
        'label'       => esc_html__('Number of Related Products Per Page', 'flower-delivery-shop'),
        'section'     => 'flower_delivery_shop_general_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'step' => 1,
            'min'  => 1,
            'max'  => 10,
        ),
    ));

    $wp_customize->add_setting('flower_delivery_shop_related_product_display_setting', array(
        'default' => true,
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'flower_delivery_shop_related_product_display_setting',array(
        'label'          => __( 'Show Related Products', 'flower-delivery-shop' ),
        'section'        => 'flower_delivery_shop_general_settings',
        'settings'       => 'flower_delivery_shop_related_product_display_setting',
        'type'           => 'checkbox',
    )));

    //Woocommerce shop page Sidebar
    $wp_customize->add_setting('flower_delivery_shop_woocommerce_shop_page_sidebar', array(
        'default' => true,
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'flower_delivery_shop_woocommerce_shop_page_sidebar',array(
        'label'          => __( 'Hide Shop Page Sidebar', 'flower-delivery-shop' ),
        'section'        => 'flower_delivery_shop_general_settings',
        'settings'       => 'flower_delivery_shop_woocommerce_shop_page_sidebar',
        'type'           => 'checkbox',
    )));

    $wp_customize->add_setting('flower_delivery_shop_shop_page_sidebar_layout',array(
        'default' => 'Right Sidebar',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control('flower_delivery_shop_shop_page_sidebar_layout',array(
        'type' => 'select',
        'label' => __('Woocommerce Shop Page Sidebar','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_general_settings',
        'choices' => array(
            'Left Sidebar' => __('Left Sidebar','flower-delivery-shop'),
            'Right Sidebar' => __('Right Sidebar','flower-delivery-shop'),
        ),
    ) );

    //Woocommerce Single Product page Sidebar
    $wp_customize->add_setting('flower_delivery_shop_woocommerce_single_product_page_sidebar', array(
        'default' => true,
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'flower_delivery_shop_woocommerce_single_product_page_sidebar',array(
        'label'          => __( 'Hide Single Product Page Sidebar', 'flower-delivery-shop' ),
        'section'        => 'flower_delivery_shop_general_settings',
        'settings'       => 'flower_delivery_shop_woocommerce_single_product_page_sidebar',
        'type'           => 'checkbox',
    )));

    $wp_customize->add_setting('flower_delivery_shop_single_product_sidebar_layout',array(
        'default' => 'Right Sidebar',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control('flower_delivery_shop_single_product_sidebar_layout',array(
        'type' => 'select',
        'label' => __('Woocommerce Single Product Page Sidebar','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_general_settings',
        'choices' => array(
            'Left Sidebar' => __('Left Sidebar','flower-delivery-shop'),
            'Right Sidebar' => __('Right Sidebar','flower-delivery-shop'),
        ),
    ) );

    //404 Page Settings
    $wp_customize->add_section('flower_delivery_shop_404_page_settings',array(
        'title' => esc_html__(' 404 Page Settings','flower-delivery-shop')
    ));

    $wp_customize->add_setting('flower_delivery_shop_404_page_main_heading',array(
        'default'           => __( 'Oops! Page Not Found', 'flower-delivery-shop' ),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('flower_delivery_shop_404_page_main_heading',array(
        'label' => esc_html__('404 Main Heading','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_404_page_settings',
        'setting' => 'flower_delivery_shop_404_page_main_heading',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('flower_delivery_shop_404_page_content_1',array(
        'default'           => __( 'We can’t seem to find the page you’re looking for.', 'flower-delivery-shop' ),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('flower_delivery_shop_404_page_content_1',array(
        'label' => esc_html__('404 Main Content 1','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_404_page_settings',
        'setting' => 'flower_delivery_shop_404_page_content_1',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('flower_delivery_shop_404_page_text_1',array(
        'default'           => __( 'It looks like nothing was found at this location.', 'flower-delivery-shop' ),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('flower_delivery_shop_404_page_text_1',array(
        'label' => esc_html__('404 Text 1','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_404_page_settings',
        'setting' => 'flower_delivery_shop_404_page_text_1',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('flower_delivery_shop_404_page_content_2',array(
        'default'           => __( 'Need Help?', 'flower-delivery-shop' ),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('flower_delivery_shop_404_page_content_2',array(
        'label' => esc_html__('404 Main Content 2','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_404_page_settings',
        'setting' => 'flower_delivery_shop_404_page_content_2',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('flower_delivery_shop_404_page_text_2',array(
        'default'           => __( 'Try searching for what you need below.', 'flower-delivery-shop' ),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('flower_delivery_shop_404_page_text_2',array(
        'label' => esc_html__('404 Text 2','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_404_page_settings',
        'setting' => 'flower_delivery_shop_404_page_text_2',
        'type'  => 'text'
    ));

    //Top Header
    $wp_customize->add_section('flower_delivery_shop_top_header',array(
        'title' => esc_html__('Header Option','flower-delivery-shop')
    ));

    $wp_customize->add_setting('flower_delivery_shop_topbar_text',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('flower_delivery_shop_topbar_text',array(
        'label' => esc_html__('Topbar Text','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_top_header',
        'setting' => 'flower_delivery_shop_topbar_text',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('flower_delivery_shop_header_sidebar_icon', array(
        'default' => 0,
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'flower_delivery_shop_header_sidebar_icon',array(
        'label'          => __( 'Show Header Sidebar Icon', 'flower-delivery-shop' ),
        'section'        => 'flower_delivery_shop_top_header',
        'settings'       => 'flower_delivery_shop_header_sidebar_icon',
        'type'           => 'checkbox',
    )));

    $wp_customize->add_setting('flower_delivery_shop_header_search_setting', array(
        'default' => 0,
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'flower_delivery_shop_header_search_setting',array(
        'label'          => __( 'Show Header Search Icon', 'flower-delivery-shop' ),
        'section'        => 'flower_delivery_shop_top_header',
        'settings'       => 'flower_delivery_shop_header_search_setting',
        'type'           => 'checkbox',
    )));

    //Slider
    $wp_customize->add_section('flower_delivery_shop_top_slider',array(
        'title' => esc_html__('Slider Settings','flower-delivery-shop'),
    ));

    $wp_customize->add_setting('flower_delivery_shop_slider_section_setting', array(
        'default' => 0,
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'flower_delivery_shop_slider_section_setting',array(
        'label'          => __( 'Enable Disable Slider', 'flower-delivery-shop' ),
        'section'        => 'flower_delivery_shop_top_slider',
        'settings'       => 'flower_delivery_shop_slider_section_setting',
        'type'           => 'checkbox',
    )));

    $wp_customize->add_setting('flower_delivery_shop_slider_background_image',array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(
        new WP_Customize_Image_Control( $wp_customize,'flower_delivery_shop_slider_background_image',array(
        'label' => __('Slider Background Image ','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_top_slider',
        'settings' => 'flower_delivery_shop_slider_background_image'
    )));

    $wp_customize->add_setting('flower_delivery_shop_slider_opacity_setting', array(
        'default' => true,
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'flower_delivery_shop_slider_opacity_setting',array(
        'label'    => __( 'Show Image Opacity', 'flower-delivery-shop' ),
        'section'  => 'flower_delivery_shop_top_slider',
        'type'     => 'checkbox',
    )));

    $wp_customize->add_setting( 'flower_delivery_shop_image_opacity_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'flower_delivery_shop_image_opacity_color', array(
        'label' => __('Slider Image Opacity Color', 'flower-delivery-shop'),
        'section' => 'flower_delivery_shop_top_slider',
        'settings' => 'flower_delivery_shop_image_opacity_color',
    )));

    $wp_customize->add_setting('flower_delivery_shop_slider_opacity',array(
        'default'=> '0.3',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control('flower_delivery_shop_slider_opacity',array(
        'type' => 'select',
        'label' => esc_html__('Slider Image Opacity','flower-delivery-shop'),
        'choices' => array(
            '0'   => '0',
            '0.1' => '0.1',
            '0.2' => '0.2',
            '0.3' => '0.3',
            '0.4' => '0.4',
            '0.5' => '0.5',
            '0.6' => '0.6',
            '0.7' => '0.7',
            '0.8' => '0.8',
            '0.9' => '0.9',
            '1'   => '1',
        ),
        'section'=> 'flower_delivery_shop_top_slider',
    ));

    for ( $flower_delivery_shop_count = 1; $flower_delivery_shop_count <= 3; $flower_delivery_shop_count++ ) {

        $wp_customize->add_setting( 'flower_delivery_shop_top_slider_page' . $flower_delivery_shop_count, array(
            'default'           => '',
            'sanitize_callback' => 'flower_delivery_shop_sanitize_dropdown_pages'
        ) );
        $wp_customize->add_control( 'flower_delivery_shop_top_slider_page' . $flower_delivery_shop_count, array(
            'label'    => __( 'Select Slide Page', 'flower-delivery-shop' ),
            'section'  => 'flower_delivery_shop_top_slider',
            'type'     => 'dropdown-pages'
        ) );
    }

    // About Us
    $wp_customize->add_section('flower_delivery_shop_about_us_section',array(
        'title' => esc_html__('About Us Option','flower-delivery-shop'),
    ));

    $wp_customize->add_setting('flower_delivery_shop_about_us_section_setting', array(
        'default' => 0,
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'flower_delivery_shop_about_us_section_setting',array(
        'label'          => __( 'Enable Disable About Us', 'flower-delivery-shop' ),
        'section'        => 'flower_delivery_shop_about_us_section',
        'settings'       => 'flower_delivery_shop_about_us_section_setting',
        'type'           => 'checkbox',
    )));

    $wp_customize->add_setting('flower_delivery_shop_about_us_section_heading',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('flower_delivery_shop_about_us_section_heading',array(
        'label' => esc_html__('About Us Heading','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_about_us_section',
        'setting' => 'flower_delivery_shop_about_us_section_heading',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('flower_delivery_shop_about_us_section_sub_heading',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('flower_delivery_shop_about_us_section_sub_heading',array(
        'label' => esc_html__('About Us Content','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_about_us_section',
        'setting' => 'flower_delivery_shop_about_us_section_sub_heading',
        'type'  => 'text'
    ));

    for($i=1; $i<= 3; $i++) {

        $wp_customize->add_setting('flower_delivery_shop_about_us_left_image'.$i,array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(
            new WP_Customize_Image_Control( $wp_customize,'flower_delivery_shop_about_us_left_image'.$i,array(
            'label' => __('About Us Image ','flower-delivery-shop').$i,
            'section' => 'flower_delivery_shop_about_us_section',
            'settings' => 'flower_delivery_shop_about_us_left_image'.$i
        )));

        $wp_customize->add_setting('flower_delivery_shop_slideproduct_tab1title'.$i,array(
          'default' => '',
          'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('flower_delivery_shop_slideproduct_tab1title'.$i,array(
          'label' => __('Tab Icon ','flower-delivery-shop').$i,
          'section' => 'flower_delivery_shop_about_us_section',
          'setting' => 'flower_delivery_shop_slideproduct_tab1title'.$i,
          'type'  => 'text',
          'description' =>  __('Select font awesome icons <a target="_blank" href="https://fontawesome.com/v5/search?m=free">Click Here</a> for select icon. for eg:-fab fa-canadian-maple-leaf','flower-delivery-shop')
        ));

        $wp_customize->add_setting('flower_delivery_shop_about_us_tab_heading'.$i,array(
          'default' => '',
          'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('flower_delivery_shop_about_us_tab_heading'.$i,array(
          'label' => __('Tab Heading ','flower-delivery-shop').$i,
          'section' => 'flower_delivery_shop_about_us_section',
          'setting' => 'flower_delivery_shop_about_us_tab_heading'.$i,
          'type'  => 'text'
        ));

        $wp_customize->add_setting('flower_delivery_shop_about_us_tab_content'.$i,array(
          'default' => '',
          'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('flower_delivery_shop_about_us_tab_content'.$i,array(
          'label' => __('Tab Content ','flower-delivery-shop').$i,
          'section' => 'flower_delivery_shop_about_us_section',
          'setting' => 'flower_delivery_shop_about_us_tab_content'.$i,
          'type'  => 'text'
        ));
    }

    // Post Settings
     $wp_customize->add_section('flower_delivery_shop_post_settings',array(
        'title' => esc_html__('Post Settings','flower-delivery-shop'),
        'priority'   =>40,
    ));

    $wp_customize->add_setting('flower_delivery_shop_post_page_title',array(
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('flower_delivery_shop_post_page_title',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Enable Post Page Title', 'flower-delivery-shop'),
        'section'     => 'flower_delivery_shop_post_settings',
        'description' => esc_html__('Check this box to enable title on post page.', 'flower-delivery-shop'),
    ));

    $wp_customize->add_setting('flower_delivery_shop_post_page_meta',array(
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('flower_delivery_shop_post_page_meta',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Enable Post Page Meta', 'flower-delivery-shop'),
        'section'     => 'flower_delivery_shop_post_settings',
        'description' => esc_html__('Check this box to enable meta on post page.', 'flower-delivery-shop'),
    ));

    $wp_customize->add_setting('flower_delivery_shop_post_page_thumb',array(
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('flower_delivery_shop_post_page_thumb',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Enable Post Page Thumbnail', 'flower-delivery-shop'),
        'section'     => 'flower_delivery_shop_post_settings',
        'description' => esc_html__('Check this box to enable thumbnail on post page.', 'flower-delivery-shop'),
    ));

    $wp_customize->add_setting('flower_delivery_shop_post_page_content',array(
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('flower_delivery_shop_post_page_content',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Enable Post Page Content', 'flower-delivery-shop'),
        'section'     => 'flower_delivery_shop_post_settings',
        'description' => esc_html__('Check this box to enable content on post page.', 'flower-delivery-shop'),
    ));

    $wp_customize->add_setting('flower_delivery_shop_post_page_excerpt_length',array(
        'sanitize_callback' => 'flower_delivery_shop_sanitize_number_range',
        'default'           => 30,
    ));
    $wp_customize->add_control('flower_delivery_shop_post_page_excerpt_length',array(
        'label'       => esc_html__('Post Page Excerpt Length', 'flower-delivery-shop'),
        'section'     => 'flower_delivery_shop_post_settings',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ));

    $wp_customize->add_setting('flower_delivery_shop_post_page_excerpt_suffix',array(
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => '[...]',
    ));
    $wp_customize->add_control('flower_delivery_shop_post_page_excerpt_suffix',array(
        'type'        => 'text',
        'label'       => esc_html__('Post Page Excerpt Suffix', 'flower-delivery-shop'),
        'section'     => 'flower_delivery_shop_post_settings',
        'description' => esc_html__('For Ex. [...], etc', 'flower-delivery-shop'),
    ));

    $wp_customize->add_setting( 'flower_delivery_shop_blog_post_columns', array(
        'default'  => 'Two',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control( 'flower_delivery_shop_blog_post_columns', array(
        'section' => 'flower_delivery_shop_post_settings',
        'type' => 'select',
        'label' => __( 'No. of Posts per row', 'flower-delivery-shop' ),
        'choices' => array(
            'One'  => __( 'One', 'flower-delivery-shop' ),
            'Two' => __( 'Two', 'flower-delivery-shop' ),
            'Three' => __( 'Three', 'flower-delivery-shop' ),
        )
    ));

    $wp_customize->add_setting('flower_delivery_shop_post_page_pagination',array(
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('flower_delivery_shop_post_page_pagination',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Enable Post Page Pagination', 'flower-delivery-shop'),
        'section'     => 'flower_delivery_shop_post_settings',
        'description' => esc_html__('Check this box to enable pagination on post page.', 'flower-delivery-shop'),
    ));

    $wp_customize->add_setting( 'flower_delivery_shop_blog_pagination_type', array(
        'default'           => 'blog-nav-numbers',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control( 'flower_delivery_shop_blog_pagination_type', array(
        'section' => 'flower_delivery_shop_post_settings',
        'type' => 'select',
        'label' => __( 'Post Pagination Type', 'flower-delivery-shop' ),
        'choices' => array(
            'blog-nav-numbers'  => __( 'Numeric', 'flower-delivery-shop' ),
            'next-prev' => __( 'Older/Newer Posts', 'flower-delivery-shop' ),
        )
    ));

    $wp_customize->add_setting( 'flower_delivery_shop_blog_sidebar_position', array(
        'default'           => 'Right Side',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control( 'flower_delivery_shop_blog_sidebar_position', array(
        'section' => 'flower_delivery_shop_post_settings',
        'type' => 'select',
        'label' => __( 'Post Page Sidebar Position', 'flower-delivery-shop' ),
        'choices' => array(
            'Right Side' => __( 'Right Side', 'flower-delivery-shop' ),
            'Left Side' => __( 'Left Side', 'flower-delivery-shop' ),
        )
    ));

    // Single Post Page Settings
    $wp_customize->add_setting( 'flower_delivery_shop_single_post_page_image_border_radius', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'flower_delivery_shop_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'flower_delivery_shop_single_post_page_image_border_radius', array(
        'label'       => esc_html__( 'Single Post Page Image Border Radius','flower-delivery-shop' ),
        'section'     => 'flower_delivery_shop_post_settings',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    $wp_customize->add_setting( 'flower_delivery_shop_single_post_page_image_box_shadow', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'flower_delivery_shop_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'flower_delivery_shop_single_post_page_image_box_shadow', array(
        'label'       => esc_html__( 'Single Post Page Image Box Shadow','flower-delivery-shop' ),
        'section'     => 'flower_delivery_shop_post_settings',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    $wp_customize->add_setting('flower_delivery_shop_single_post_page_content',array(
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('flower_delivery_shop_single_post_page_content',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Enable Single Post Page Content', 'flower-delivery-shop'),
        'section'     => 'flower_delivery_shop_post_settings',
        'description' => esc_html__('Check this box to enable content on single post page.', 'flower-delivery-shop'),
    ));

    $wp_customize->add_setting('flower_delivery_shop_single_post_page_tag',array(
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('flower_delivery_shop_single_post_page_tag',array(
        'type'  => 'checkbox',
        'label' => esc_html__('Enable Single Post Page Tag', 'flower-delivery-shop'),
        'section' => 'flower_delivery_shop_post_settings',
        'description' => esc_html__('Check this box to enable content on single post page.', 'flower-delivery-shop'),
    ));

    $wp_customize->add_setting( 'flower_delivery_shop_single_post_sidebar_position', array(
        'default'           => 'Right Side',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control( 'flower_delivery_shop_single_post_sidebar_position', array(
        'section' => 'flower_delivery_shop_post_settings',
        'type' => 'select',
        'label' => __( 'Single Post Sidebar Position', 'flower-delivery-shop' ),
        'choices' => array(
            'Right Side' => __( 'Right Side', 'flower-delivery-shop' ),
            'Left Side' => __( 'Left Side', 'flower-delivery-shop' ),
        )
    ));
    
    // Page Settings
    $wp_customize->add_section('flower_delivery_shop_page_settings',array(
        'title' => esc_html__('Page Settings','flower-delivery-shop'),
        'priority' => 40,
    ));

    $wp_customize->add_setting( 'flower_delivery_shop_single_page_sidebar_layout', array(
        'default'           => 'No Sidebar',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control( 'flower_delivery_shop_single_page_sidebar_layout', array(
        'section' => 'flower_delivery_shop_page_settings',
        'type' => 'select',
        'label' => __( 'Single Page Sidebar Position', 'flower-delivery-shop' ),
        'choices' => array(
            'No Sidebar' => __( 'No Sidebar', 'flower-delivery-shop' ),
            'Right Side' => __( 'Right Side', 'flower-delivery-shop' ),
            'Left Side' => __( 'Left Side', 'flower-delivery-shop' ),
        )
    ));
    
    // Footer
    $wp_customize->add_section('flower_delivery_shop_site_footer_section', array(
        'title' => esc_html__('Footer', 'flower-delivery-shop'),
    ));

    $wp_customize->add_setting('flower_delivery_shop_footer_bg_image',array(
        'default'   => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control( new WP_Customize_Image_Control($wp_customize,'flower_delivery_shop_footer_bg_image',array(
        'label' => __('Footer Background Image','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_site_footer_section',
        'priority' => 1,
    )));

    $wp_customize->add_setting('flower_delivery_shop_footer_bg_image_position',array(
        'default'=> 'scroll',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control('flower_delivery_shop_footer_bg_image_position',array(
        'type' => 'select',
        'label' => __('Footer Background Image Position','flower-delivery-shop'),
        'choices' => array(
            'fixed' => __('fixed','flower-delivery-shop'),
            'scroll' => __('scroll','flower-delivery-shop'),
        ),
        'section'=> 'flower_delivery_shop_site_footer_section',
    ));

    $wp_customize->add_setting('flower_delivery_shop_footer_widget_heading_alignment',array(
        'default' => 'Left',
        'transport' => 'refresh',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control('flower_delivery_shop_footer_widget_heading_alignment',array(
        'type' => 'select',
        'label' => __('Footer Widget Heading Alignment','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_site_footer_section',
        'choices' => array(
            'Left' => __('Left','flower-delivery-shop'),
            'Center' => __('Center','flower-delivery-shop'),
            'Right' => __('Right','flower-delivery-shop')
        ),
    ) );

    $wp_customize->add_setting('flower_delivery_shop_footer_widget_content_alignment',array(
        'default' => 'Left',
        'transport' => 'refresh',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control('flower_delivery_shop_footer_widget_content_alignment',array(
        'type' => 'select',
        'label' => __('Footer Widget Content Alignment','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_site_footer_section',
        'choices' => array(
            'Left' => __('Left','flower-delivery-shop'),
            'Center' => __('Center','flower-delivery-shop'),
            'Right' => __('Right','flower-delivery-shop')
        ),
    ) );

    $wp_customize->add_setting( 'flower_delivery_shop_footer_bg_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'flower_delivery_shop_footer_bg_color', array(
        'label' => __('Footer Background Color', 'flower-delivery-shop'),
        'section' => 'flower_delivery_shop_site_footer_section',
        'settings' => 'flower_delivery_shop_footer_bg_color',
    )));

    $wp_customize->add_setting( 'flower_delivery_shop_footer_content_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'flower_delivery_shop_footer_content_color', array(
        'label' => __('Footer Content Color', 'flower-delivery-shop'),
        'section' => 'flower_delivery_shop_site_footer_section',
        'settings' => 'flower_delivery_shop_footer_content_color',
    )));

    $wp_customize->add_setting('flower_delivery_shop_show_hide_copyright',array(
        'default' => true,
        'sanitize_callback' => 'flower_delivery_shop_sanitize_checkbox'
    ));
    $wp_customize->add_control('flower_delivery_shop_show_hide_copyright',array(
        'type' => 'checkbox',
        'label' => __('Show / Hide Copyright','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_site_footer_section',
    ));

     $wp_customize->add_setting('flower_delivery_shop_footer_text_setting', array(
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('flower_delivery_shop_footer_text_setting', array(
        'label' => __('Replace the footer text', 'flower-delivery-shop'),
        'section' => 'flower_delivery_shop_site_footer_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('flower_delivery_shop_copyright_content_alignment',array(
        'default' => 'Center',
        'transport' => 'refresh',
        'sanitize_callback' => 'flower_delivery_shop_sanitize_choices'
    ));
    $wp_customize->add_control('flower_delivery_shop_copyright_content_alignment',array(
        'type' => 'select',
        'label' => __('Copyright Content Alignment','flower-delivery-shop'),
        'section' => 'flower_delivery_shop_site_footer_section',
        'choices' => array(
            'Left' => __('Left','flower-delivery-shop'),
            'Center' => __('Center','flower-delivery-shop'),
            'Right' => __('Right','flower-delivery-shop')
        ),
    ) );

    $wp_customize->add_setting( 'flower_delivery_shop_copyright_text_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'flower_delivery_shop_copyright_text_color', array(
        'label' => __('Copyright Text Color', 'flower-delivery-shop'),
        'section' => 'flower_delivery_shop_site_footer_section',
        'settings' => 'flower_delivery_shop_copyright_text_color',
    )));

    // Pro Version
    $wp_customize->add_setting( 'pro_version_footer', array(
        'sanitize_callback' => 'Flower_Delivery_Shop_sanitize_custom_control'
    ));
    $wp_customize->add_control( new Flower_Delivery_Shop_Customize_Pro_Version ( $wp_customize,'pro_version_footer', array(
        'section'     => 'flower_delivery_shop_site_footer_section',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Customizer Options', 'flower-delivery-shop' ),
        'description' => esc_url( FLOWER_DELIVERY_SHOP_URL ),
        'priority'    => 100
    )));

}
add_action('customize_register', 'flower_delivery_shop_customize_register');

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function flower_delivery_shop_customize_partial_blogname(){
    bloginfo('name');
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function flower_delivery_shop_customize_partial_blogdescription(){
    bloginfo('description');
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function flower_delivery_shop_customize_preview_js(){
    wp_enqueue_script('flower-delivery-shop-customizer', esc_url(get_template_directory_uri()) . '/assets/js/customizer.js', array('customize-preview'), '20151215', true);
}
add_action('customize_preview_init', 'flower_delivery_shop_customize_preview_js');

/*
** Load dynamic logic for the customizer controls area.
*/
function flower_delivery_shop_panels_js() {
    wp_enqueue_style( 'flower-delivery-shop-customizer-layout-css', get_theme_file_uri( '/assets/css/customizer-layout.css' ) );
    wp_enqueue_script( 'flower-delivery-shop-customize-layout', get_theme_file_uri( '/assets/js/customize-layout.js' ), array(), '1.2', true );
}
add_action( 'customize_controls_enqueue_scripts', 'flower_delivery_shop_panels_js' );