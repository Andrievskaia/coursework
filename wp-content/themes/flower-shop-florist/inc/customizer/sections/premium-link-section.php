<?php

##################------ Pro Button Section ------##################
	$wp_customize->register_section_type( 'wpdevart_flower_shop_florist_Section_Premium' );

	$wp_customize->add_section(
		new wpdevart_flower_shop_florist_Section_Premium(
			$wp_customize,
			'theme_upsell',
			array(
				'title'    => esc_html__('Flower Shop: Florist','flower-shop-florist'),
				'pro_text' => esc_html__('Premium','flower-shop-florist'),
				'pro_url'  => esc_url('https://wpdevart.com/wordpress-flower-shop-theme'),
				'priority'  => 10,
			)
		)
	);