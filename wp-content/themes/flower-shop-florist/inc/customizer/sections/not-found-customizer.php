<?php
    $wp_customize->add_section('wpdevart_flower_shop_florist_not_found_section',array(
		'title'	=> esc_html__('404 Page','flower-shop-florist'),					
		'priority'		=> 31
	));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_not_found_page_bg_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_flower_shop_florist_not_found_page_bg_color', esc_html('#ffffff')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_flower_shop_florist_not_found_page_bg_color', array(
        'label' => esc_html__('404 Page background color','flower-shop-florist'),
        'section' => 'wpdevart_flower_shop_florist_not_found_section',
        'settings' => 'wpdevart_flower_shop_florist_not_found_page_bg_color'
    )));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_not_found_image',array(
		'default'	=> esc_url(get_theme_file_uri('/images/wpdevart-default-404.png')),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_url_sanitization'
	));
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'wpdevart_flower_shop_florist_not_found_image', array(
        'label' => esc_html__('404 page Image','flower-shop-florist'),
		'description' => esc_html__( 'Recommended image size ~1080*550', 'flower-shop-florist' ),
        'section' => 'wpdevart_flower_shop_florist_not_found_section',
        'settings' => 'wpdevart_flower_shop_florist_not_found_image',
        'button_labels' => array(
                    'select' =>  esc_html__('Select Image', 'flower-shop-florist'),
                    'remove' =>  esc_html__('Remove Image', 'flower-shop-florist'),
                    'change' =>  esc_html__('Change Image', 'flower-shop-florist'),
                    )
    )));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_not_found_page_title',array(
		'default'	=> esc_html('Oops! Page Not Found'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'	
	));
    $wp_customize->add_control( new WP_Customize_Control(
        $wp_customize,
        'wpdevart_flower_shop_florist_not_found_page_title',
            array(
                'label'    => esc_html__('404 page title','flower-shop-florist'),
                'section'  => 'wpdevart_flower_shop_florist_not_found_section',
                'settings' => 'wpdevart_flower_shop_florist_not_found_page_title',
                'type'     => 'text'
            )
        )
    );
	$wp_customize->add_setting('wpdevart_flower_shop_florist_not_found_page_description',array(
		'default'	=> esc_html('The page or URL you are trying to access was not found. Use the homepage link below to navigate to the homepage. You can also use the search function.'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'	
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_not_found_page_description',array(
			'label'	=> esc_html__('404 page description','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_not_found_section',
			'setting'	=> 'wpdevart_flower_shop_florist_not_found_page_description'
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_not_found_page_button_text',array(
		'default'	=> esc_html('Back to Homepage'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'	
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_not_found_page_button_text',array(
			'label'	=> esc_html__('404 page button text','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_not_found_section',
			'setting'	=> 'wpdevart_flower_shop_florist_not_found_page_button_text'
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_not_found_page_button_url',array(
		'default'	=> esc_url(get_home_url()),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_url_sanitization'	
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_not_found_page_button_url',array(
			'label'	=> esc_html__('404 page button URL','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_not_found_section',
			'setting'	=> 'wpdevart_flower_shop_florist_not_found_page_button_url'
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_not_found_page_button_style',array(
		'default'	=> esc_html('wpdevart_flower_shop_florist_fourth_button_slide fourth_btn_slide_right'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'	
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_not_found_page_button_style',array(
			'label'	=> esc_html__('Back to Homepage button style','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_not_found_section',
			'setting'	=> 'wpdevart_flower_shop_florist_not_found_page_button_style',
			'type' => 'select',
			'choices' => array(
				'wpdevart_flower_shop_florist_first_button_slide first_btn_slide_right' => esc_html__('Style 1 - WpDevArt Color', 'flower-shop-florist'),
				'wpdevart_flower_shop_florist_second_button_slide second_btn_slide_right' => esc_html__('Style 2 - Grapefruit Red', 'flower-shop-florist'),
				'wpdevart_flower_shop_florist_third_button_slide third_btn_slide_right' => esc_html__('Style 3 - Blue', 'flower-shop-florist'),
				'wpdevart_flower_shop_florist_fourth_button_slide fourth_btn_slide_right' => esc_html__('Style 4 - Black', 'flower-shop-florist'),
				'wpdevart_flower_shop_florist_fifth_button_slide fifth_btn_slide_right' => esc_html__('Style 5 - Green', 'flower-shop-florist'),
				'wpdevart_flower_shop_florist_sixth_button_slide sixth_btn_slide_right' => esc_html__('Style 6 - Yellow', 'flower-shop-florist'),
				'wpdevart_flower_shop_florist_seventh_button_slide seventh_btn_slide_right' => esc_html__('Style 7 - Custom Green', 'flower-shop-florist'),
				'wpdevart_flower_shop_florist_eighth_button_slide eighth_btn_slide_right' => esc_html__('Style 8 - White', 'flower-shop-florist'),
				'wpdevart_flower_shop_florist_ninth_button_slide ninth_btn_slide_right' => esc_html__('Style 9 - Custom Primary', 'flower-shop-florist'),
				'wpdevart_flower_shop_florist_tenth_button_slide tenth_btn_slide_right' => esc_html__('Style 10 - Custom Secondary', 'flower-shop-florist'),
				)
	));	