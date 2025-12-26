<?php

/*
Plugin Name: ADD_FLOWER
*/
////bouquetsComposition - ingredients - Состав букетов
////bouquetComposition - ingredient - Состав букета
////bouquets - recipes
////bouquetsType - cuisines
////bouquetType - Cuisine


//// Create bouquets CPT
function bouquets_post_type() {
    register_post_type( 'bouquets',
        array(
            'labels' => array(
                'name' => __( 'Букеты' ),
                'singular_name' => __( 'Букет' )
            ),
            'public' => true,
            'show_in_rest' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'has_archive' => true,
        'rewrite'   => array( 'slug' => 'our-bouquets' ),
            'menu_position' => 5,
        'menu_icon' => 'dashicons-food',
        // 'taxonomies' => array('bouquetsType', 'post_tag') // this is IMPORTANT
        )
    );
}
add_action( 'init', 'bouquets_post_type' );


//// Add bouquetsType taxonomy
function create_bouquets_taxonomy() {
    register_taxonomy('bouquetsType','bouquets',array(
        'hierarchical' => false,
        'labels' => array(
            'name' => _x( 'Типы букетов', 'taxonomy general name' ),
            'singular_name' => _x( 'Тип букета', 'taxonomy singular name' ),
            'menu_name' => __( 'Типы букетов' ),
            'all_items' => __( 'Bce типы букетов' ),
            'edit_item' => __( 'Изменить тип букета' ), 
            'update_item' => __( 'Обновить тип букета' ),
            'add_new_item' => __( 'Добавить тип букета' ),
            'new_item_name' => __( 'Новый тип букета' ),
        ),
    'show_ui' => true,
    'show_in_rest' => true,
    'show_admin_column' => true,
    ));
    register_taxonomy('bouquetsComposition','bouquets',array(
        'hierarchical' => false,
        'labels' => array(
            'name' => _x( 'Цветы в букете', 'taxonomy general name' ),
            'singular_name' => _x( 'Цветок в букете', 'taxonomy singular name' ),
            'menu_name' => __( 'Цветы в букете' ),
            'all_items' => __( 'Bce цветы' ),
            'edit_item' => __( 'Изменить цветы' ), 
            'update_item' => __( 'Обновить цветок' ),
            'add_new_item' => __( 'Добавить цветок' ),
            'new_item_name' => __( 'Новые цветы' ),
        ),
    'show_ui' => true,
    'show_in_rest' => true,
    'show_admin_column' => true,
    ));
}
add_action( 'init', 'create_bouquets_taxonomy', 0 );
