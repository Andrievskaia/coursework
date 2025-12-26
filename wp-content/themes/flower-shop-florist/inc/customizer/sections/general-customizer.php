<?php 
	$wp_customize->add_panel( 'wpdevart_flower_shop_florist_general_settings_panel', 
    array(
		'title'	=> esc_html__('General','flower-shop-florist'),			
        'description'	=> esc_html__('General Settings','flower-shop-florist'),		
		'priority'		=> 21
    ) 
	);

	##################------ Fonts ------##################

	$wp_customize->add_section('wpdevart_flower_shop_florist_fonts_section',array(
		'title'	=> esc_html__('Fonts','flower-shop-florist'),					
		'priority'		=> null,
		'panel'         => 'wpdevart_flower_shop_florist_general_settings_panel'
	));
		
	$wp_customize->add_setting('wpdevart_flower_shop_florist_global_fonts',array(
		'default'	=> esc_html('Alegreya'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'	
	));
  
	$wp_customize->add_control('wpdevart_flower_shop_florist_global_fonts',array(
			'label'	=> esc_html__('Select the font','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_fonts_section',
			'setting'	=> 'wpdevart_flower_shop_florist_global_fonts',
			'type' => 'select',
			'choices' => array(
				'Roboto' => esc_html__('Roboto', 'flower-shop-florist'),
				'Poppins' => esc_html__('Poppins', 'flower-shop-florist'),
				'Open Sans' => esc_html__('Open Sans', 'flower-shop-florist'),
				'Alegreya' => esc_html__('Alegreya', 'flower-shop-florist'),
				'Alegreya Sans' => esc_html__('Alegreya Sans', 'flower-shop-florist'),
				'Lato' => esc_html__('Lato', 'flower-shop-florist'),
				'Montserrat' => esc_html__('Montserrat', 'flower-shop-florist'),
				'Oswald' => esc_html__('Oswald', 'flower-shop-florist'),
				'Raleway' => esc_html__('Raleway', 'flower-shop-florist'),
				'Inknut Antiqua' => esc_html__('Inknut Antiqua', 'flower-shop-florist'),
				)
	));

    ##################------ Primary Button ------##################

	$wp_customize->add_section('wpdevart_flower_shop_florist_primary_button_settings',array(
		'title'	=> esc_html__('Primary Button','flower-shop-florist'),
		'priority'		=> null,
		'panel'         => 'wpdevart_flower_shop_florist_general_settings_panel'
	));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_primary_button_bg_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_flower_shop_florist_primary_button_bg_color', esc_html('#fa3c7a')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_flower_shop_florist_primary_button_bg_color', array(
        'label' => esc_html__('Primary button background color','flower-shop-florist'),
        'section' => 'wpdevart_flower_shop_florist_primary_button_settings',
        'settings' => 'wpdevart_flower_shop_florist_primary_button_bg_color'
    )));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_primary_button_link_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_flower_shop_florist_primary_button_link_color', esc_html('#ffffff')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_flower_shop_florist_primary_button_link_color', array(
        'label' => esc_html__('Primary button text color','flower-shop-florist'),
        'section' => 'wpdevart_flower_shop_florist_primary_button_settings',
        'settings' => 'wpdevart_flower_shop_florist_primary_button_link_color'
    )));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_primary_button_bg_hover_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_flower_shop_florist_primary_button_bg_hover_color', esc_html('#ffffff')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_flower_shop_florist_primary_button_bg_hover_color', array(
        'label' => esc_html__('Primary button background hover color','flower-shop-florist'),
        'section' => 'wpdevart_flower_shop_florist_primary_button_settings',
        'settings' => 'wpdevart_flower_shop_florist_primary_button_bg_hover_color'
    )));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_primary_button_link_hover_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_flower_shop_florist_primary_button_link_hover_color', esc_html('#fa3c7a')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_flower_shop_florist_primary_button_link_hover_color', array(
        'label' => esc_html__('Primary button text hover color','flower-shop-florist'),
        'section' => 'wpdevart_flower_shop_florist_primary_button_settings',
        'settings' => 'wpdevart_flower_shop_florist_primary_button_link_hover_color'
    )));

    ##################------ Colors ------##################

	$wp_customize->add_section('wpdevart_flower_shop_florist_main_colors_settings',array(
		'title'	=> esc_html__('Colors','flower-shop-florist'),					
		'priority'		=> null,
		'panel'         => 'wpdevart_flower_shop_florist_general_settings_panel'
	));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_bg_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_flower_shop_florist_main_container_bg_color', esc_html('#ffffff')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_bg_color', array(
        'label' => esc_html__('Main container background color','flower-shop-florist'),
        'section' => 'wpdevart_flower_shop_florist_main_colors_settings',
        'settings' => 'wpdevart_flower_shop_florist_main_container_bg_color'
    )));
	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_flower_shop_florist_main_container_heading_color', esc_html('#000000')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_heading_color', array(
        'label' => esc_html__('Main container heading color','flower-shop-florist'),
        'section' => 'wpdevart_flower_shop_florist_main_colors_settings',
        'settings' => 'wpdevart_flower_shop_florist_main_container_heading_color'
    )));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_text_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_flower_shop_florist_main_container_text_color', esc_html('#333333')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_text_color', array(
        'label' => esc_html__('Main container text color','flower-shop-florist'),
        'section' => 'wpdevart_flower_shop_florist_main_colors_settings',
        'settings' => 'wpdevart_flower_shop_florist_main_container_text_color'
    )));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_link_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_flower_shop_florist_main_container_link_color', esc_html('#1b745e')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_link_color', array(
        'label' => esc_html__('Main container link color','flower-shop-florist'),
        'section' => 'wpdevart_flower_shop_florist_main_colors_settings',
        'settings' => 'wpdevart_flower_shop_florist_main_container_link_color'
    )));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_link_hover_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_flower_shop_florist_main_container_link_hover_color', esc_html('#fa3c7a')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_link_hover_color', array(
        'label' => esc_html__('Main container link hover color','flower-shop-florist'),
        'section' => 'wpdevart_flower_shop_florist_main_colors_settings',
        'settings' => 'wpdevart_flower_shop_florist_main_container_link_hover_color'
    )));

	##################------ Sidebar Colors ------##################

	$wp_customize->add_section('wpdevart_flower_shop_florist_sidebar_colors_settings',array(
		'title'	=> esc_html__('Sidebar Colors','flower-shop-florist'),					
		'priority'		=> null,
		'panel'         => 'wpdevart_flower_shop_florist_general_settings_panel'
	));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_sidebar_bg_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_flower_shop_florist_main_container_sidebar_bg_color', esc_html('#ffffff')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_sidebar_bg_color', array(
		'label' => esc_html__('Sidebar background color','flower-shop-florist'),
		'section' => 'wpdevart_flower_shop_florist_sidebar_colors_settings',
		'settings' => 'wpdevart_flower_shop_florist_main_container_sidebar_bg_color'
	)));
	$wp_customize->add_setting('wpdevart_main_container_sidebar_bg_shadow_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_main_container_sidebar_bg_shadow_color', esc_html('#c9c9c9')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_main_container_sidebar_bg_shadow_color', array(
		'label' => esc_html__('Sidebar shadow color','flower-shop-florist'),
		'section' => 'wpdevart_flower_shop_florist_sidebar_colors_settings',
		'settings' => 'wpdevart_main_container_sidebar_bg_shadow_color'
	)));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_sidebar_heading_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_flower_shop_florist_main_container_sidebar_heading_color', esc_html('#000000')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_sidebar_heading_color', array(
		'label' => esc_html__('Sidebar headings color','flower-shop-florist'),
		'section' => 'wpdevart_flower_shop_florist_sidebar_colors_settings',
		'settings' => 'wpdevart_flower_shop_florist_main_container_sidebar_heading_color'
	)));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_sidebar_text_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_flower_shop_florist_main_container_sidebar_text_color', esc_html('#333333')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_sidebar_text_color', array(
		'label' => esc_html__('Sidebar text color','flower-shop-florist'),
		'section' => 'wpdevart_flower_shop_florist_sidebar_colors_settings',
		'settings' => 'wpdevart_flower_shop_florist_main_container_sidebar_text_color'
	)));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_sidebar_link_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_flower_shop_florist_main_container_sidebar_link_color', esc_html('#1b745e')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_sidebar_link_color', array(
		'label' => esc_html__('Sidebar link color','flower-shop-florist'),
		'section' => 'wpdevart_flower_shop_florist_sidebar_colors_settings',
		'settings' => 'wpdevart_flower_shop_florist_main_container_sidebar_link_color'
	)));
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_sidebar_link_hover_color',array(
		'default'	=> apply_filters( 'parent_wpdevart_flower_shop_florist_main_container_sidebar_link_hover_color', esc_html('#fa3c7a')),
		'sanitize_callback'	=> 'sanitize_hex_color'	
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_sidebar_link_hover_color', array(
		'label' => esc_html__('Sidebar link hover color','flower-shop-florist'),
		'section' => 'wpdevart_flower_shop_florist_sidebar_colors_settings',
		'settings' => 'wpdevart_flower_shop_florist_main_container_sidebar_link_hover_color'
	)));

	##################------ Typography ------##################

	$wp_customize->add_section('wpdevart_flower_shop_florist_text_link_typography_settings',array(
		'title'	=> esc_html__('Typography','flower-shop-florist'),					
		'priority'		=> null,
		'panel'         => 'wpdevart_flower_shop_florist_general_settings_panel'
	));

    $wp_customize->add_setting( 'wpdevart_flower_shop_florist_main_container_text_font_size',
    array(
       'default' => esc_html('17'),
       'sanitize_callback' => 'wpdevart_flower_shop_florist_sanitize_integer'
		)
	);
	$wp_customize->add_control( new Wpdevart_Slider_Custom_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_text_font_size',
		array(
		'label' => esc_html__( 'Main container text font-size (px)', 'flower-shop-florist' ),
		'section' => 'wpdevart_flower_shop_florist_text_link_typography_settings',
		'input_attrs' => array(
			'min' => esc_html('10'),
			'max' => esc_html('40'),
			'step' => esc_html('1'),
		),
		)
	) );
    $wp_customize->add_setting( 'wpdevart_flower_shop_florist_main_container_link_font_size',
    array(
       'default' => esc_html('17'),
       'sanitize_callback' => 'wpdevart_flower_shop_florist_sanitize_integer'
		)
	);
	$wp_customize->add_control( new Wpdevart_Slider_Custom_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_link_font_size',
		array(
		'label' => esc_html__( 'Main container link font-size (px)', 'flower-shop-florist' ),
		'section' => 'wpdevart_flower_shop_florist_text_link_typography_settings',
		'input_attrs' => array(
			'min' => esc_html('10'),
			'max' => esc_html('40'),
			'step' => esc_html('1'),
		),
		)
	) );
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_link_font_weight',array(
		'default'	=> esc_html('400'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'	
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_link_font_weight',array(
			'label'	=> esc_html__('Link font weight','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_link_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_link_font_weight',
			'type' => 'select',
			'choices' => array(
				'100' => esc_html__('Thin 100','flower-shop-florist'),
				'400' => esc_html__('Normal 400','flower-shop-florist'),
				'600' => esc_html__('Semi-Bold 600','flower-shop-florist'),
				'800' => esc_html__('Extra-Bold 800','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_link_font_style',array(
		'default'	=> esc_html('normal'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_link_font_style',array(
			'label'	=> esc_html__('Link font style','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_link_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_link_font_style',
			'type' => 'select',
			'choices' => array(
				'normal' => esc_html__('Normal','flower-shop-florist'),
				'italic' => esc_html__('Italic','flower-shop-florist'),
				)
	));	

	##################------ Typography H1 ------##################

	$wp_customize->add_section('wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',array(
		'title'	=> esc_html__('Typography H1, H2, H3, H4, H5, H6','flower-shop-florist'),					
		'priority'		=> null,
		'panel'         => 'wpdevart_flower_shop_florist_general_settings_panel'
	));

    $wp_customize->add_setting( 'wpdevart_flower_shop_florist_main_container_heading_h1_font_size',
    array(
       'default' => esc_html('40'),
       'sanitize_callback' => 'wpdevart_flower_shop_florist_sanitize_integer'
		)
	);
	$wp_customize->add_control( new Wpdevart_Slider_Custom_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_heading_h1_font_size',
		array(
		'label' => esc_html__( 'Heading H1 font-size (px)', 'flower-shop-florist' ),
		'section' => 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
		'input_attrs' => array(
			'min' => esc_html('25'),
			'max' => esc_html('70'),
			'step' => esc_html('1'),
		),
		)
	) );
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h1_font_weight',array(
		'default'	=> esc_html('400'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'	
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h1_font_weight',array(
			'label'	=> esc_html__('Heading H1 font weight','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h1_font_weight',
			'type' => 'select',
			'choices' => array(
				'100' => esc_html__('Thin 100','flower-shop-florist'),
				'400' => esc_html__('Normal 400','flower-shop-florist'),
				'600' => esc_html__('Semi-Bold 600','flower-shop-florist'),
				'800' => esc_html__('Extra-Bold 800','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h1_font_style',array(
		'default'	=> esc_html('normal'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h1_font_style',array(
			'label'	=> esc_html__('Heading H1 font style','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h1_font_style',
			'type' => 'select',
			'choices' => array(
				'normal' => esc_html__('Normal','flower-shop-florist'),
				'italic' => esc_html__('Italic','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h1_font_transform',array(
		'default'	=> esc_html('uppercase'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h1_font_transform',array(
			'label'	=> esc_html__('Heading H1 font transform','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h1_font_transform',
			'type' => 'select',
			'choices' => array(
				'none' => esc_html__('None','flower-shop-florist'),
				'capitalize' => esc_html__('Capitalize','flower-shop-florist'),
				'uppercase' => esc_html__('Uppercase','flower-shop-florist'),
				'lowercase' => esc_html__('Lowercase','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h1_font_decoration',array(
		'default'	=> esc_html('none'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h1_font_decoration',array(
			'label'	=> esc_html__('Heading H1 font decoration','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h1_font_decoration',
			'type' => 'select',
			'choices' => array(
				'none' => esc_html__('None','flower-shop-florist'),
				'underline' => esc_html__('Underline','flower-shop-florist'),
				'line-through' => esc_html__('Line-through','flower-shop-florist'),
				'overline' => esc_html__('Overline','flower-shop-florist'),
				)
	));	

	##################------ Typography H2 ------##################

    $wp_customize->add_setting( 'wpdevart_flower_shop_florist_main_container_heading_h2_font_size',
    array(
       'default' => esc_html('28'),
       'sanitize_callback' => 'wpdevart_flower_shop_florist_sanitize_integer'
		)
	);
	$wp_customize->add_control( new Wpdevart_Slider_Custom_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_heading_h2_font_size',
		array(
		'label' => esc_html__( 'Heading H2 font-size (px)', 'flower-shop-florist' ),
		'section' => 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
		'input_attrs' => array(
			'min' => esc_html('20'),
			'max' => esc_html('65'),
			'step' => esc_html('1'),
		),
		)
	) );
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h2_font_weight',array(
		'default'	=> esc_html('400'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'	
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h2_font_weight',array(
			'label'	=> esc_html__('Heading H2 font weight','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h2_font_weight',
			'type' => 'select',
			'choices' => array(
				'100' => esc_html__('Thin 100','flower-shop-florist'),
				'400' => esc_html__('Normal 400','flower-shop-florist'),
				'600' => esc_html__('Semi-Bold 600','flower-shop-florist'),
				'800' => esc_html__('Extra-Bold 800','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h2_font_style',array(
		'default'	=> esc_html('normal'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h2_font_style',array(
			'label'	=> esc_html__('Heading H2 font style','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h2_font_style',
			'type' => 'select',
			'choices' => array(
				'normal' => esc_html__('Normal','flower-shop-florist'),
				'italic' => esc_html__('Italic','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h2_font_transform',array(
		'default'	=> esc_html('uppercase'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h2_font_transform',array(
			'label'	=> esc_html__('Heading H2 font transform','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h2_font_transform',
			'type' => 'select',
			'choices' => array(
				'none' => esc_html__('None','flower-shop-florist'),
				'capitalize' => esc_html__('Capitalize','flower-shop-florist'),
				'uppercase' => esc_html__('Uppercase','flower-shop-florist'),
				'lowercase' => esc_html__('Lowercase','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h2_font_decoration',array(
		'default'	=> esc_html('none'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h2_font_decoration',array(
			'label'	=> esc_html__('Heading H2 font decoration','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h2_font_decoration',
			'type' => 'select',
			'choices' => array(
				'none' => esc_html__('None','flower-shop-florist'),
				'underline' => esc_html__('Underline','flower-shop-florist'),
				'line-through' => esc_html__('Line-through','flower-shop-florist'),
				'overline' => esc_html__('Overline','flower-shop-florist'),
				)
	));	

	##################------ Typography H3 ------##################

    $wp_customize->add_setting( 'wpdevart_flower_shop_florist_main_container_heading_h3_font_size',
    array(
       'default' => esc_html('24'),
       'sanitize_callback' => 'wpdevart_flower_shop_florist_sanitize_integer'
		)
	);
	$wp_customize->add_control( new Wpdevart_Slider_Custom_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_heading_h3_font_size',
		array(
		'label' => esc_html__( 'Heading H3 font-size (px)', 'flower-shop-florist' ),
		'section' => 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
		'input_attrs' => array(
			'min' => esc_html('20'),
			'max' => esc_html('65'),
			'step' => esc_html('1'),
		),
		)
	) );
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h3_font_weight',array(
		'default'	=> esc_html('400'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'	
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h3_font_weight',array(
			'label'	=> esc_html__('Heading H3 font weight','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h3_font_weight',
			'type' => 'select',
			'choices' => array(
				'100' => esc_html__('Thin 100','flower-shop-florist'),
				'400' => esc_html__('Normal 400','flower-shop-florist'),
				'600' => esc_html__('Semi-Bold 600','flower-shop-florist'),
				'800' => esc_html__('Extra-Bold 800','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h3_font_style',array(
		'default'	=> esc_html('normal'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h3_font_style',array(
			'label'	=> esc_html__('Heading H3 font style','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h3_font_style',
			'type' => 'select',
			'choices' => array(
				'normal' => esc_html__('Normal','flower-shop-florist'),
				'italic' => esc_html__('Italic','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h3_font_transform',array(
		'default'	=> esc_html('uppercase'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h3_font_transform',array(
			'label'	=> esc_html__('Heading H3 font transform','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h3_font_transform',
			'type' => 'select',
			'choices' => array(
				'none' => esc_html__('None','flower-shop-florist'),
				'capitalize' => esc_html__('Capitalize','flower-shop-florist'),
				'uppercase' => esc_html__('Uppercase','flower-shop-florist'),
				'lowercase' => esc_html__('Lowercase','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h3_font_decoration',array(
		'default'	=> esc_html('none'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h3_font_decoration',array(
			'label'	=> esc_html__('Heading H3 font decoration','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h3_font_decoration',
			'type' => 'select',
			'choices' => array(
				'none' => esc_html__('None','flower-shop-florist'),
				'underline' => esc_html__('Underline','flower-shop-florist'),
				'line-through' => esc_html__('Line-through','flower-shop-florist'),
				'overline' => esc_html__('Overline','flower-shop-florist'),
				)
	));	

	##################------ Typography H4 ------##################

    $wp_customize->add_setting( 'wpdevart_flower_shop_florist_main_container_heading_h4_font_size',
    array(
       'default' => esc_html('23'),
       'sanitize_callback' => 'wpdevart_flower_shop_florist_sanitize_integer'
		)
	);
	$wp_customize->add_control( new Wpdevart_Slider_Custom_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_heading_h4_font_size',
		array(
		'label' => esc_html__( 'Heading H4 font-size (px)', 'flower-shop-florist' ),
		'section' => 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
		'input_attrs' => array(
			'min' => esc_html('15'),
			'max' => esc_html('60'),
			'step' => esc_html('1'),
		),
		)
	) );
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h4_font_weight',array(
		'default'	=> esc_html('400'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'	
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h4_font_weight',array(
			'label'	=> esc_html__('Heading H4 font weight','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h4_font_weight',
			'type' => 'select',
			'choices' => array(
				'100' => esc_html__('Thin 100','flower-shop-florist'),
				'400' => esc_html__('Normal 400','flower-shop-florist'),
				'600' => esc_html__('Semi-Bold 600','flower-shop-florist'),
				'800' => esc_html__('Extra-Bold 800','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h4_font_style',array(
		'default'	=> esc_html('normal'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h4_font_style',array(
			'label'	=> esc_html__('Heading H4 font style','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h4_font_style',
			'type' => 'select',
			'choices' => array(
				'normal' => esc_html__('Normal','flower-shop-florist'),
				'italic' => esc_html__('Italic','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h4_font_transform',array(
		'default'	=> esc_html('uppercase'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h4_font_transform',array(
			'label'	=> esc_html__('Heading H4 font transform','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h4_font_transform',
			'type' => 'select',
			'choices' => array(
				'none' => esc_html__('None','flower-shop-florist'),
				'capitalize' => esc_html__('Capitalize','flower-shop-florist'),
				'uppercase' => esc_html__('Uppercase','flower-shop-florist'),
				'lowercase' => esc_html__('Lowercase','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h4_font_decoration',array(
		'default'	=> esc_html('none'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h4_font_decoration',array(
			'label'	=> esc_html__('Heading H4 font decoration','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h4_font_decoration',
			'type' => 'select',
			'choices' => array(
				'none' => esc_html__('None','flower-shop-florist'),
				'underline' => esc_html__('Underline','flower-shop-florist'),
				'line-through' => esc_html__('Line-through','flower-shop-florist'),
				'overline' => esc_html__('Overline','flower-shop-florist'),
				)
	));	

	##################------ Typography H5 ------##################

    $wp_customize->add_setting( 'wpdevart_flower_shop_florist_main_container_heading_h5_font_size',
    array(
       'default' => esc_html('22'),
       'sanitize_callback' => 'wpdevart_flower_shop_florist_sanitize_integer'
		)
	);
	$wp_customize->add_control( new Wpdevart_Slider_Custom_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_heading_h5_font_size',
		array(
		'label' => esc_html__( 'Heading H5 font-size (px)', 'flower-shop-florist' ),
		'section' => 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
		'input_attrs' => array(
			'min' => esc_html('15'),
			'max' => esc_html('60'),
			'step' => esc_html('1'),
		),
		)
	) );
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h5_font_weight',array(
		'default'	=> esc_html('400'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'	
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h5_font_weight',array(
			'label'	=> esc_html__('Heading H5 font weight','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h5_font_weight',
			'type' => 'select',
			'choices' => array(
				'100' => esc_html__('Thin 100','flower-shop-florist'),
				'400' => esc_html__('Normal 400','flower-shop-florist'),
				'600' => esc_html__('Semi-Bold 600','flower-shop-florist'),
				'800' => esc_html__('Extra-Bold 800','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h5_font_style',array(
		'default'	=> esc_html('normal'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h5_font_style',array(
			'label'	=> esc_html__('Heading H5 font style','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h5_font_style',
			'type' => 'select',
			'choices' => array(
				'normal' => esc_html__('Normal','flower-shop-florist'),
				'italic' => esc_html__('Italic','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h5_font_transform',array(
		'default'	=> esc_html('uppercase'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h5_font_transform',array(
			'label'	=> esc_html__('Heading H5 font transform','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h5_font_transform',
			'type' => 'select',
			'choices' => array(
				'none' => esc_html__('None','flower-shop-florist'),
				'capitalize' => esc_html__('Capitalize','flower-shop-florist'),
				'uppercase' => esc_html__('Uppercase','flower-shop-florist'),
				'lowercase' => esc_html__('Lowercase','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h5_font_decoration',array(
		'default'	=> esc_html('none'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h5_font_decoration',array(
			'label'	=> esc_html__('Heading H5 font decoration','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h5_font_decoration',
			'type' => 'select',
			'choices' => array(
				'none' => esc_html__('None','flower-shop-florist'),
				'underline' => esc_html__('Underline','flower-shop-florist'),
				'line-through' => esc_html__('Line-through','flower-shop-florist'),
				'overline' => esc_html__('Overline','flower-shop-florist'),
				)
	));	

	##################------ Typography H6 ------##################

    $wp_customize->add_setting( 'wpdevart_flower_shop_florist_main_container_heading_h6_font_size',
    array(
       'default' => esc_html('20'),
       'sanitize_callback' => 'wpdevart_flower_shop_florist_sanitize_integer'
		)
	);
	$wp_customize->add_control( new Wpdevart_Slider_Custom_Control( $wp_customize, 'wpdevart_flower_shop_florist_main_container_heading_h6_font_size',
		array(
		'label' => esc_html__( 'Heading H6 font-size (px)', 'flower-shop-florist' ),
		'section' => 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
		'input_attrs' => array(
			'min' => esc_html('15'),
			'max' => esc_html('60'),
			'step' => esc_html('1'),
		),
		)
	) );
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h6_font_weight',array(
		'default'	=> esc_html('400'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'	
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h6_font_weight',array(
			'label'	=> esc_html__('Heading H6 font weight','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h6_font_weight',
			'type' => 'select',
			'choices' => array(
				'100' => esc_html__('Thin 100','flower-shop-florist'),
				'400' => esc_html__('Normal 400','flower-shop-florist'),
				'600' => esc_html__('Semi-Bold 600','flower-shop-florist'),
				'800' => esc_html__('Extra-Bold 800','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h6_font_style',array(
		'default'	=> esc_html('normal'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h6_font_style',array(
			'label'	=> esc_html__('Heading H6 font style','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h6_font_style',
			'type' => 'select',
			'choices' => array(
				'normal' => esc_html__('Normal','flower-shop-florist'),
				'italic' => esc_html__('Italic','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h6_font_transform',array(
		'default'	=> esc_html('uppercase'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h6_font_transform',array(
			'label'	=> esc_html__('Heading H6 font transform','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h6_font_transform',
			'type' => 'select',
			'choices' => array(
				'none' => esc_html__('None','flower-shop-florist'),
				'capitalize' => esc_html__('Capitalize','flower-shop-florist'),
				'uppercase' => esc_html__('Uppercase','flower-shop-florist'),
				'lowercase' => esc_html__('Lowercase','flower-shop-florist'),
				)
	));	
	$wp_customize->add_setting('wpdevart_flower_shop_florist_main_container_heading_h6_font_decoration',array(
		'default'	=> esc_html('none'),
		'sanitize_callback'	=> 'wpdevart_flower_shop_florist_text_sanitization'
	));
	$wp_customize->add_control('wpdevart_flower_shop_florist_main_container_heading_h6_font_decoration',array(
			'label'	=> esc_html__('Heading H6 font decoration','flower-shop-florist'),
			'section'	=> 'wpdevart_flower_shop_florist_text_h1_h2_h3_h4_h5_h6_typography_settings',
			'setting'	=> 'wpdevart_flower_shop_florist_main_container_heading_h6_font_decoration',
			'type' => 'select',
			'choices' => array(
				'none' => esc_html__('None','flower-shop-florist'),
				'underline' => esc_html__('Underline','flower-shop-florist'),
				'line-through' => esc_html__('Line-through','flower-shop-florist'),
				'overline' => esc_html__('Overline','flower-shop-florist'),
				)
	));