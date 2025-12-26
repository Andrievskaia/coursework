(function( $ ) {
	wp.customize.bind( 'ready', function() {

		var optPrefix = '#customize-control-flower_delivery_shop_options-';
		
		// Label
		function flower_delivery_shop_customizer_label( id, title ) {

			// Site Identity

			if ( id === 'custom_logo' || id === 'site_icon' ) {
				$( '#customize-control-'+ id ).before('<li class="tab-title customize-control">'+ title  +'</li>');
			} else {
				$( '#customize-control-flower_delivery_shop_options-'+ id ).before('<li class="tab-title customize-control">'+ title +'</li>');
			}

			// Global Color Setting

			if ( id === 'flower_delivery_shop_global_color' ) {
				$( '#customize-control-'+ id ).before('<li class="tab-title customize-control">'+ title  +'</li>');
			} else {
				$( '#customize-control-flower_delivery_shop_options-'+ id ).before('<li class="tab-title customize-control">'+ title +'</li>');
			}

			// General Setting

			if ( id === 'flower_delivery_shop_scroll_hide' || id === 'flower_delivery_shop_preloader_hide' || id === 'flower_delivery_shop_sticky_header' || id === 'flower_delivery_shop_products_per_row' || id === 'flower_delivery_shop_width_option' || id === 'flower_delivery_shop_nav_menu_text_transform')  {
				$( '#customize-control-'+ id ).before('<li class="tab-title customize-control">'+ title  +'</li>');
			} else {
				$( '#customize-control-flower_delivery_shop_options-'+ id ).before('<li class="tab-title customize-control">'+ title +'</li>');
			}

			// Colors

			if ( id === 'flower_delivery_shop_theme_color' || id === 'background_color' || id === 'background_image' ) {
				$( '#customize-control-'+ id ).before('<li class="tab-title customize-control">'+ title  +'</li>');
			} else {
				$( '#customize-control-flower_delivery_shop_options-'+ id ).before('<li class="tab-title customize-control">'+ title +'</li>');
			}

			// Header Image

			if ( id === 'header_image' ) {
				$( '#customize-control-'+ id ).before('<li class="tab-title customize-control">'+ title  +'</li>');
			} else {
				$( '#customize-control-flower_delivery_shop_options-'+ id ).before('<li class="tab-title customize-control">'+ title +'</li>');
			}

			// Social Icon

			if ( id === 'flower_delivery_shop_facebook_icon' || id === 'flower_delivery_shop_twitter_icon' || id === 'flower_delivery_shop_intagram_icon'|| id === 'flower_delivery_shop_linkedin_icon'|| id === 'flower_delivery_shop_pintrest_icon' ) {
				$( '#customize-control-'+ id ).before('<li class="tab-title customize-control">'+ title  +'</li>');
			} else {
				$( '#customize-control-flower_delivery_shop_options-'+ id ).before('<li class="tab-title customize-control">'+ title +'</li>');
			}

			//  Header

			if ( id === 'flower_delivery_shop_topbar_text' || id === 'flower_delivery_shop_header_search_setting' || id === 'flower_delivery_shop_header_sidebar_icon' ) {
				$( '#customize-control-'+ id ).before('<li class="tab-title customize-control">'+ title  +'</li>');
			} else {
				$( '#customize-control-flower_delivery_shop_options-'+ id ).before('<li class="tab-title customize-control">'+ title +'</li>');
			}


			// Slider

			if ( id === 'flower_delivery_shop_slider_background_image' ) {
				$( '#customize-control-'+ id ).before('<li class="tab-title customize-control">'+ title  +'</li>');
			} else {
				$( '#customize-control-flower_delivery_shop_options-'+ id ).before('<li class="tab-title customize-control">'+ title +'</li>');
			}

			// About Us

			if ( id === 'flower_delivery_shop_about_us_section_heading' || id === 'flower_delivery_shop_about_us_left_image1' || id === 'flower_delivery_shop_about_us_left_image2' || id === 'flower_delivery_shop_about_us_left_image3' ) {
				$( '#customize-control-'+ id ).before('<li class="tab-title customize-control">'+ title  +'</li>');
			} else {
				$( '#customize-control-flower_delivery_shop_options-'+ id ).before('<li class="tab-title customize-control">'+ title +'</li>');
			}

			// Footer

			if ( id === 'flower_delivery_shop_footer_bg_image' ) {
				$( '#customize-control-'+ id ).before('<li class="tab-title customize-control">'+ title  +'</li>');
			} else {
				$( '#customize-control-flower_delivery_shop_options-'+ id ).before('<li class="tab-title customize-control">'+ title +'</li>');
			}

			// Post Setting

			if ( id === 'flower_delivery_shop_post_page_title' ) {
				$( '#customize-control-'+ id ).before('<li class="tab-title customize-control">'+ title  +'</li>');
			} else {
				$( '#customize-control-flower_delivery_shop_options-'+ id ).before('<li class="tab-title customize-control">'+ title +'</li>');
			}

			// Single Post Setting

			if ( id === 'flower_delivery_shop_single_post_page_image_border_radius' ) {
				$( '#customize-control-'+ id ).before('<li class="tab-title customize-control">'+ title  +'</li>');
			} else {
				$( '#customize-control-flower_delivery_shop_options-'+ id ).before('<li class="tab-title customize-control">'+ title +'</li>');
			}
			
		}

	    // Site Identity
		flower_delivery_shop_customizer_label( 'custom_logo', 'Logo Setup' );
		flower_delivery_shop_customizer_label( 'site_icon', 'Favicon' );

		// Global Color Setting
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_global_color', 'Global Color' );

		// General Setting
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_preloader_hide', 'Preloader' );
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_scroll_hide', 'Scroll To Top' );
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_products_per_row', 'woocommerce Setting' );
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_width_option', 'Site Width Layouts' );
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_nav_menu_text_transform', 'Nav Menus Text Transform' );

		// Colors
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_theme_color', 'Theme Color' );
		flower_delivery_shop_customizer_label( 'background_color', 'Colors' );
		flower_delivery_shop_customizer_label( 'background_image', 'Image' );

		//Header Image
		flower_delivery_shop_customizer_label( 'header_image', 'Header Image' );

		// Social Icon
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_facebook_icon', 'Facebook' );
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_twitter_icon', 'Twitter' );
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_intagram_icon', 'Intagram' );
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_linkedin_icon', 'Linkedin' );
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_pintrest_icon', 'Pintrest' );

		// Header
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_topbar_text', 'Top Header Text' );
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_header_search_setting', 'Search Icon' );
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_header_sidebar_icon', 'Sidebar Icon' );

		//Slider
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_slider_background_image', 'Slider' );

		//About Us
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_about_us_section_heading', 'About Us Content' );
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_about_us_left_image1', 'About Us 1' );
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_about_us_left_image2', 'About Us 2' );
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_about_us_left_image3', 'About Us 3' );

		//Footer
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_footer_bg_image', 'Footer' );
	
		// Post Setting
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_post_page_title', 'Post Setting' );

		//Single Post Setting
		flower_delivery_shop_customizer_label( 'flower_delivery_shop_single_post_page_image_border_radius', 'Single Post Setting' );

	});

})( jQuery );
