<?php

    $flower_delivery_shop_theme_css= "";

    /*--------------------------- Scroll to top positions -------------------*/

    $flower_delivery_shop_scroll_position = get_theme_mod( 'flower_delivery_shop_scroll_top_position','Right');
    if($flower_delivery_shop_scroll_position == 'Right'){
        $flower_delivery_shop_theme_css .='#button{';
            $flower_delivery_shop_theme_css .='right: 20px;';
        $flower_delivery_shop_theme_css .='}';
    }else if($flower_delivery_shop_scroll_position == 'Left'){
        $flower_delivery_shop_theme_css .='#button{';
            $flower_delivery_shop_theme_css .='left: 20px;';
        $flower_delivery_shop_theme_css .='}';
    }else if($flower_delivery_shop_scroll_position == 'Center'){
        $flower_delivery_shop_theme_css .='#button{';
            $flower_delivery_shop_theme_css .='right: 50%;left: 50%;';
        $flower_delivery_shop_theme_css .='}';
    }

     /*--------------------------- Single Post Page Image Box Shadow -------------------*/

    $flower_delivery_shop_single_post_page_image_box_shadow = get_theme_mod('flower_delivery_shop_single_post_page_image_box_shadow',0);
    if($flower_delivery_shop_single_post_page_image_box_shadow != false){
        $flower_delivery_shop_theme_css .='.single-post .entry-header img{';
            $flower_delivery_shop_theme_css .='box-shadow: '.esc_attr($flower_delivery_shop_single_post_page_image_box_shadow).'px '.esc_attr($flower_delivery_shop_single_post_page_image_box_shadow).'px '.esc_attr($flower_delivery_shop_single_post_page_image_box_shadow).'px #cccccc;';
        $flower_delivery_shop_theme_css .='}';
    }

     /*--------------------------- Single Post Page Image Border Radius -------------------*/

    $flower_delivery_shop_single_post_page_image_border_radius = get_theme_mod('flower_delivery_shop_single_post_page_image_border_radius', 0);
    if($flower_delivery_shop_single_post_page_image_border_radius != false){
        $flower_delivery_shop_theme_css .='.single-post .entry-header img{';
            $flower_delivery_shop_theme_css .='border-radius: '.esc_attr($flower_delivery_shop_single_post_page_image_border_radius).'px;';
        $flower_delivery_shop_theme_css .='}';
    }

    /*--------------------------- Footer background image -------------------*/

    $flower_delivery_shop_footer_bg_image = get_theme_mod('flower_delivery_shop_footer_bg_image');
    if($flower_delivery_shop_footer_bg_image != false){
        $flower_delivery_shop_theme_css .='#colophon{';
            $flower_delivery_shop_theme_css .='background: url('.esc_attr($flower_delivery_shop_footer_bg_image).')!important;';
        $flower_delivery_shop_theme_css .='}';
    }

    /*--------------------------- Footer Background Image Position -------------------*/

    $flower_delivery_shop_footer_bg_image_position = get_theme_mod( 'flower_delivery_shop_footer_bg_image_position','scroll');
    if($flower_delivery_shop_footer_bg_image_position == 'fixed'){
        $flower_delivery_shop_theme_css .='#colophon{';
            $flower_delivery_shop_theme_css .='background-attachment: fixed !important; background-position: center !important;';
        $flower_delivery_shop_theme_css .='}';
    }elseif ($flower_delivery_shop_footer_bg_image_position == 'scroll'){
        $flower_delivery_shop_theme_css .='#colophon{';
            $flower_delivery_shop_theme_css .='background-attachment: scroll !important; background-position: center !important;';
        $flower_delivery_shop_theme_css .='}';
    }

    /*--------------------------- Footer Widget Heading Alignment -------------------*/

    $flower_delivery_shop_footer_widget_heading_alignment = get_theme_mod( 'flower_delivery_shop_footer_widget_heading_alignment','Left');
    if($flower_delivery_shop_footer_widget_heading_alignment == 'Left'){
        $flower_delivery_shop_theme_css .='#colophon h5, h5.footer-column-widget-title{';
        $flower_delivery_shop_theme_css .='text-align: left;';
        $flower_delivery_shop_theme_css .='}';
    }else if($flower_delivery_shop_footer_widget_heading_alignment == 'Center'){
        $flower_delivery_shop_theme_css .='#colophon h5, h5.footer-column-widget-title{';
            $flower_delivery_shop_theme_css .='text-align: center;';
        $flower_delivery_shop_theme_css .='}';
    }else if($flower_delivery_shop_footer_widget_heading_alignment == 'Right'){
        $flower_delivery_shop_theme_css .='#colophon h5, h5.footer-column-widget-title{';
            $flower_delivery_shop_theme_css .='text-align: right;';
        $flower_delivery_shop_theme_css .='}';
    }

    /*--------------------------- Footer Widget Content Alignment -------------------*/

    $flower_delivery_shop_footer_widget_content_alignment = get_theme_mod( 'flower_delivery_shop_footer_widget_content_alignment','Left');
    if($flower_delivery_shop_footer_widget_content_alignment == 'Left'){
        $flower_delivery_shop_theme_css .='#colophon ul, #colophon p, .tagcloud, .widget{';
        $flower_delivery_shop_theme_css .='text-align: left;';
        $flower_delivery_shop_theme_css .='}';
    }else if($flower_delivery_shop_footer_widget_content_alignment == 'Center'){
        $flower_delivery_shop_theme_css .='#colophon ul, #colophon p, .tagcloud, .widget{';
            $flower_delivery_shop_theme_css .='text-align: center;';
        $flower_delivery_shop_theme_css .='}';
    }else if($flower_delivery_shop_footer_widget_content_alignment == 'Right'){
        $flower_delivery_shop_theme_css .='#colophon ul, #colophon p, .tagcloud, .widget{';
            $flower_delivery_shop_theme_css .='text-align: right;';
        $flower_delivery_shop_theme_css .='}';
    }

    /*--------------------------- Copyright Content Alignment -------------------*/

    $flower_delivery_shop_copyright_content_alignment = get_theme_mod( 'flower_delivery_shop_copyright_content_alignment','Center');
    if($flower_delivery_shop_copyright_content_alignment == 'Left'){
        $flower_delivery_shop_theme_css .='.footer-menu-left{';
        $flower_delivery_shop_theme_css .='text-align: left;';
        $flower_delivery_shop_theme_css .='}';
    }else if($flower_delivery_shop_copyright_content_alignment == 'Center'){
        $flower_delivery_shop_theme_css .='.footer-menu-left{';
            $flower_delivery_shop_theme_css .='text-align: center;';
        $flower_delivery_shop_theme_css .='}';
    }else if($flower_delivery_shop_copyright_content_alignment == 'Right'){
        $flower_delivery_shop_theme_css .='.footer-menu-left{';
            $flower_delivery_shop_theme_css .='text-align: right;';
        $flower_delivery_shop_theme_css .='}';
    }

    /*---------------------------Width Layout -------------------*/

    $flower_delivery_shop_width_option = get_theme_mod( 'flower_delivery_shop_width_option','Full Width');
    if($flower_delivery_shop_width_option == 'Boxed Width'){
        $flower_delivery_shop_theme_css .='body{';
            $flower_delivery_shop_theme_css .='max-width: 1140px; width: 100%; padding-right: 15px; padding-left: 15px; margin-right: auto; margin-left: auto;';
        $flower_delivery_shop_theme_css .='}';
        $flower_delivery_shop_theme_css .='.scrollup i{';
            $flower_delivery_shop_theme_css .='right: 100px;';
        $flower_delivery_shop_theme_css .='}';
        $flower_delivery_shop_theme_css .='.page-template-custom-home-page .home-page-header{';
            $flower_delivery_shop_theme_css .='padding: 0px 40px 0 10px;';
        $flower_delivery_shop_theme_css .='}';
    }else if($flower_delivery_shop_width_option == 'Wide Width'){
        $flower_delivery_shop_theme_css .='body{';
            $flower_delivery_shop_theme_css .='width: 100%;padding-right: 15px;padding-left: 15px;margin-right: auto;margin-left: auto;';
        $flower_delivery_shop_theme_css .='}';
        $flower_delivery_shop_theme_css .='.scrollup i{';
            $flower_delivery_shop_theme_css .='right: 30px;';
        $flower_delivery_shop_theme_css .='}';
    }else if($flower_delivery_shop_width_option == 'Full Width'){
        $flower_delivery_shop_theme_css .='body{';
            $flower_delivery_shop_theme_css .='max-width: 100%;';
        $flower_delivery_shop_theme_css .='}';
    }

    /*------------------ Nav Menus -------------------*/

    $flower_delivery_shop_nav_menu = get_theme_mod( 'flower_delivery_shop_nav_menu_text_transform','Uppercase');
    if($flower_delivery_shop_nav_menu == 'Capitalize'){
        $flower_delivery_shop_theme_css .='.main-navigation .menu > li > a{';
            $flower_delivery_shop_theme_css .='text-transform:Capitalize;';
        $flower_delivery_shop_theme_css .='}';
    }
    if($flower_delivery_shop_nav_menu == 'Lowercase'){
        $flower_delivery_shop_theme_css .='.main-navigation .menu > li > a{';
            $flower_delivery_shop_theme_css .='text-transform:Lowercase;';
        $flower_delivery_shop_theme_css .='}';
    }
    if($flower_delivery_shop_nav_menu == 'Uppercase'){
        $flower_delivery_shop_theme_css .='.main-navigation .menu > li > a{';
            $flower_delivery_shop_theme_css .='text-transform:Uppercase;';
        $flower_delivery_shop_theme_css .='}';
    }

    /*-------------------- Global Color -------------------*/

    $flower_delivery_shop_global_color = get_theme_mod('flower_delivery_shop_global_color');

    if($flower_delivery_shop_global_color != false){
        $flower_delivery_shop_theme_css .='#button, span.cart-value, .search-form-main input.search-submit, .slide-bg, #top-slider .slide-btn a, .sidebar input[type="submit"], .sidebar button[type="submit"], a.btn-text, span.onsale, .pro-button a, .woocommerce:where(body:not(.woocommerce-block-theme-has-button-styles)) button.button.alt.disabled, .woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button, .woocommerce #respond input#submit.alt, .woocommerce a.button.alt, .woocommerce button.button.alt, .woocommerce input.button.alt, .woocommerce ul.products li.product .onsale, .woocommerce span.onsale, .woocommerce .woocommerce-ordering select, .woocommerce-account .woocommerce-MyAccount-navigation ul li, .main-navigation .sub-menu, .main-navigation .sub-menu > li > a:hover, .main-navigation .sub-menu > li > a:focus, .post-navigation .nav-previous a:hover, .post-navigation .nav-next a:hover, .posts-navigation .nav-previous a:hover, .posts-navigation .nav-next a:hover, .navigation.pagination .nav-links a.current, .navigation.pagination .nav-links a:hover, .navigation.pagination .nav-links span.current, .navigation.pagination .nav-links span:hover, .comment-respond input#submit, #colophon, .sidebar h5, .sidebar .tagcloud a:hover, p.wp-block-tag-cloud a:hover{';
            $flower_delivery_shop_theme_css .='background-color: '.esc_attr($flower_delivery_shop_global_color).';';
        $flower_delivery_shop_theme_css .='}';
    }

    if($flower_delivery_shop_global_color != false){
        $flower_delivery_shop_theme_css .='.navbar-brand a, .navbar-brand p, .slider-inner-box h2, #site-navigation .menu ul li a:hover, .article-box h3 a, p.price, .woocommerce ul.products li.product .price, .woocommerce div.product p.price, .woocommerce div.product span.price, .woocommerce-message::before, .woocommerce-info::before, .main-navigation .menu > li > a:hover, .widget a:hover, .widget a:focus, .sidebar ul li a:hover{';
            $flower_delivery_shop_theme_css .='color: '.esc_attr($flower_delivery_shop_global_color).';';
        $flower_delivery_shop_theme_css .='}';
    }

    if($flower_delivery_shop_global_color != false){
        $flower_delivery_shop_theme_css .='.postcat-name{';
            $flower_delivery_shop_theme_css .='color: '.esc_attr($flower_delivery_shop_global_color).' !important;';
        $flower_delivery_shop_theme_css .='}';
    }

    if($flower_delivery_shop_global_color != false){
        $flower_delivery_shop_theme_css .='.post-navigation .nav-previous a:hover, .post-navigation .nav-next a:hover, .posts-navigation .nav-previous a:hover, .posts-navigation .nav-next a:hover, .navigation.pagination .nav-links a.current, .navigation.pagination .nav-links a:hover, .navigation.pagination .nav-links span.current, .navigation.pagination .nav-links span:hover{';
            $flower_delivery_shop_theme_css .='border-color: '.esc_attr($flower_delivery_shop_global_color).' !important;';
        $flower_delivery_shop_theme_css .='}';
    }

    if($flower_delivery_shop_global_color != false){
        $flower_delivery_shop_theme_css .='.woocommerce-message, .woocommerce-info, .header-search-wrapper .search-form-main{';
            $flower_delivery_shop_theme_css .='border-top-color: '.esc_attr($flower_delivery_shop_global_color).';';
        $flower_delivery_shop_theme_css .='}';
    }

    if($flower_delivery_shop_global_color != false){
        $flower_delivery_shop_theme_css .='.header-search-wrapper .search-form-main:before{';
            $flower_delivery_shop_theme_css .='border-bottom-color: '.esc_attr($flower_delivery_shop_global_color).';';
        $flower_delivery_shop_theme_css .='}';
    }

    /*------------------ Slider CSS -------------------*/
    $flower_delivery_shop_slider_opacity_setting = get_theme_mod( 'flower_delivery_shop_slider_opacity_setting',false);
    $flower_delivery_shop_image_opacity_color = get_theme_mod( 'flower_delivery_shop_image_opacity_color');
    $flower_delivery_shop_slider_opacity = get_theme_mod( 'flower_delivery_shop_slider_opacity');
    if( $flower_delivery_shop_slider_opacity_setting != false) {
        $flower_delivery_shop_theme_css .='.slider-image img{';
            $flower_delivery_shop_theme_css .='opacity: '. $flower_delivery_shop_slider_opacity. ';';
        $flower_delivery_shop_theme_css .='}';
        if( $flower_delivery_shop_image_opacity_color != '') {
            $flower_delivery_shop_theme_css .='.slider-image{';
                $flower_delivery_shop_theme_css .='background-color: '. $flower_delivery_shop_image_opacity_color. ';';
            $flower_delivery_shop_theme_css .='}';
        }
    } else {
        $flower_delivery_shop_theme_css .='.slider-image img{';
            $flower_delivery_shop_theme_css .='opacity: 1;';
        $flower_delivery_shop_theme_css .='}';
    }

    /*------------------ Footer CSS -------------------*/
    $flower_delivery_shop_footer_bg_color = get_theme_mod( 'flower_delivery_shop_footer_bg_color');
    if($flower_delivery_shop_footer_bg_color != '' ){
        $flower_delivery_shop_theme_css .='#colophon {';
            $flower_delivery_shop_theme_css .='background-color: '.esc_attr($flower_delivery_shop_footer_bg_color).'; ';
        $flower_delivery_shop_theme_css .='}';
    }

    $flower_delivery_shop_footer_content_color = get_theme_mod( 'flower_delivery_shop_footer_content_color');
    if($flower_delivery_shop_footer_content_color != ''){
        $flower_delivery_shop_theme_css .='#colophon, #colophon a, #colophon h5, #colophon .widget #wp-calendar caption {';
            $flower_delivery_shop_theme_css .='color: '.esc_attr($flower_delivery_shop_footer_content_color).';';
        $flower_delivery_shop_theme_css .='}';
    }

    /*------------------ Copyright CSS -------------------*/
    $flower_delivery_shop_copyright_text_color = get_theme_mod( 'flower_delivery_shop_copyright_text_color');
    if($flower_delivery_shop_copyright_text_color != ''){
        $flower_delivery_shop_theme_css .='#colophon .site-info a, #colophon .site-info span {';
            $flower_delivery_shop_theme_css .='color: '.esc_attr($flower_delivery_shop_copyright_text_color).';';
        $flower_delivery_shop_theme_css .='}';
    }