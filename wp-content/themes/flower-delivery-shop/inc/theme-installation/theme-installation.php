<?php
/**
 * Flower Delivery Shop - Theme Info Admin Menu
 * @package TheMagnifico52
 * @subpackage Admin
 */
if ( ! class_exists( 'Flower_Delivery_Shop_Theme_Info' ) ) {
    class Flower_Delivery_Shop_Theme_Info{

        private $config;
        private $theme_name;
        private $theme_slug;
        private $theme_version;
        private $page_title;
        private $menu_title;
        private $tabs;

        /**
         * Constructor.
         */
        public function __construct( $config ) {
            $this->config = $config;
            $this->flower_delivery_shop_flower_delivery_shop_prepare_class();

            /*admin menu*/
            add_action( 'admin_menu', array( $this, 'flower_delivery_shop_tm_admin_menu' ) );

            /* enqueue script and style for about page */
            add_action( 'admin_enqueue_scripts', array( $this, 'flower_delivery_shop_style_and_scripts' ) );

            /* ajax callback for dismissable required actions */
            add_action( 'wp_ajax_tm_theme_info_update_recommend_action', array( $this, 'flower_delivery_shop_update_recommended_action_callback' ) );
        }

        /**
         * Prepare and setup class properties.
         */
        public function flower_delivery_shop_flower_delivery_shop_prepare_class() {
            $theme = wp_get_theme();
            $this->theme_name    = esc_html( $theme->get( 'Name' ) );
            $this->theme_slug    = $theme->get_template();
            $this->theme_version = $theme->get( 'Version' );
            $this->page_title    = $this->theme_name . esc_html__( ' Info', 'flower-delivery-shop' );
            $this->menu_title    = $this->theme_name . esc_html__( ' Theme', 'flower-delivery-shop' );
            $this->tabs          = isset( $this->config['tabs'] ) ? $this->config['tabs'] : array();
        }

        /**
         * Return the valid array of recommended actions.
         * @return array The valid array of recommended actions.
         */
        /**
         * Dismiss required actions
         */
        public function flower_delivery_shop_update_recommended_action_callback() {

            /*getting for provided array*/
            $recommended_actions = isset( $this->config['recommended_actions'] ) ? $this->config['recommended_actions'] : array();

            /*from js action*/
            $action_id = esc_attr( ( isset( $_GET['id'] ) ) ? $_GET['id'] : 0 );
            $todo = esc_attr( ( isset( $_GET['todo'] ) ) ? $_GET['todo'] : '' );

            /*getting saved actions*/
            $saved_actions = get_option( $this->theme_slug . '_recommended_actions' );

            echo esc_html( wp_unslash( $action_id ) ); /* this is needed and it's the id of the dismissable required action */

            if ( ! empty( $action_id ) ) {

                if( 'reset' == $todo ){
                    $saved_actions_new = array();
                    if ( ! empty( $recommended_actions ) ) {

                        foreach ( $recommended_actions as $recommended_action ) {
                            $saved_actions[ $recommended_action['id'] ] = true;
                        }
                        update_option( $this->theme_slug . '_recommended_actions', $saved_actions_new );
                    }
                }
                /* if the option exists, update the record for the specified id */
                elseif ( !empty( $saved_actions) and is_array( $saved_actions ) ) {

                    switch ( esc_html( $todo ) ) {
                        case 'add';
                            $saved_actions[ $action_id ] = true;
                            break;
                        case 'dismiss';
                            $saved_actions[ $action_id ] = false;
                            break;
                    }
                    update_option( $this->theme_slug . '_recommended_actions', $saved_actions );

                    /* create the new option,with false for the specified id */
                }
                else {
                    $saved_actions_new = array();
                    if ( ! empty( $recommended_actions ) ) {

                        foreach ( $recommended_actions as $recommended_action ) {
                            echo esc_html($recommended_action['id']);
                            echo " ". esc_html($todo);
                            if ( $recommended_action['id'] == $action_id ) {
                                switch ( esc_html( $todo ) ) {
                                    case 'add';
                                        $saved_actions_new[ $action_id ] = true;
                                        break;
                                    case 'dismiss';
                                        $saved_actions_new[ $action_id ] = false;
                                        break;
                                }
                            }
                        }
                    }
                    update_option( $this->theme_slug . '_recommended_actions', $saved_actions_new );
                }
            }
            exit;
        }

        private function flower_delivery_shop_get_recommended_actions() {
            $saved_actions = get_option( $this->theme_slug . '_recommended_actions' );
            if ( ! is_array( $saved_actions ) ) {
                $saved_actions = array();
            }
            $recommended_actions = isset( $this->config['recommended_actions'] ) ? $this->config['recommended_actions'] : array();
            $valid       = array();
            if( isset( $recommended_actions ) && is_array( $recommended_actions ) ){
                foreach ( $recommended_actions as $recommended_action ) {
                    if (
                        (
                            ! isset( $recommended_action['check'] ) ||
                            ( isset( $recommended_action['check'] ) && ( $recommended_action['check'] == false ) )
                        )
                        &&
                        ( ! isset( $saved_actions[ $recommended_action['id'] ] ) ||
                            ( isset( $saved_actions[ $recommended_action['id']] ) && ($saved_actions[ $recommended_action['id']] == true ) )
                        )
                    ) {
                        $valid[] = $recommended_action;
                    }
                }
            }
            return $valid;
        }

        private function flower_delivery_shop_count_recommended_actions() {
            $count = 0;
            $actions_count = $this->flower_delivery_shop_get_recommended_actions();
            if ( ! empty( $actions_count ) ) {
                $count = count( $actions_count );
            }
            return $count;
        }
        
        /**
         * Adding Theme Info Menu under Appearance.
         */
        function flower_delivery_shop_tm_admin_menu() {

            if ( ! empty( $this->page_title ) && ! empty( $this->menu_title ) ) {
                $count = $this->flower_delivery_shop_count_recommended_actions();
                $menu_title = $count > 0 ? $this->menu_title . '<span class="badge-action-count">' . esc_html( $count ) . '</span>' : $this->menu_title;
                /* Example
                 * add_theme_page('My Plugin Theme', 'My Plugin', 'edit_theme_options', 'my-unique-identifier', 'my_plugin_function');
                 * */
                add_theme_page( $this->page_title, $menu_title, 'edit_theme_options', $this->theme_slug . '-info', array(
                    $this,
                    'flower_delivery_shop_tm_theme_info_screen_main',
                ) );
            }
        }

        /**
         * Render the info content screen.
         */
        public function flower_delivery_shop_tm_theme_info_screen_main() {
            $theme_name_config = esc_attr ( wp_get_theme()->get('Name') );
            if ( ! empty( $this->config['info_title'] ) ) {
                $welcome_title = $this->config['info_title'];
            }
            if ( ! empty( $this->config['info_content'] ) ) {
                $welcome_content = $this->config['info_content'];
            }
            if ( ! empty( $this->config['quick_links'] ) ) {
                $quick_links = $this->config['quick_links'];
            }

            if (
                ! empty( $welcome_title ) ||
                ! empty( $welcome_content ) ||
                ! empty( $quick_links ) ||
                ! empty( $this->tabs )
            ) {
                echo '<div class="wrap about-wrap info-wrap epsilon-wrap">';
                echo '<div class="header-wrap display-grid col-grid-2 align-center">';
                echo '<div class="theme-detail col">';
                if ( ! empty( $welcome_title ) ) {
                    echo '<h1>';
                    echo esc_html( $welcome_title );
                    if ( ! empty( $this->theme_version ) ) {
                        echo esc_html( $this->theme_version ) . ' </sup>';
                    }
                    echo '</h1>';
                }
                if ( ! empty( $welcome_content ) ) {
                    echo '<div class="about-text">' . wp_kses_post( $welcome_content ) . '</div>';
                }

                /*quick links*/
                if( !empty( $quick_links ) && is_array( $quick_links ) ){
                    echo '<p class="quick-links">';
                    foreach ( $quick_links as $quick_key => $quick_link ) {
                        $button = 'button-secondary';
                        if( 'pro_url' == $quick_key ){
                            $button = 'button button-primary button-hero';
                        }
                        if( 'bundle_url' == $quick_key ){
                            $button = 'button button-primary button-hero bundle-btn';
                        }
                        echo '<a href="'.esc_url( $quick_link['url'] ).'" class="button button-hero '.esc_attr( $button ).'" target="_blank">'.esc_html( $quick_link['text'] ).'</a>';
                    }
                    echo "</p>";
                }
                echo '</div>';
                echo '<div class="theme-img col">';
                echo '<img src="' . get_theme_file_uri() . '/assets/image/bundle-img.png" alt="screenshot" />'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                echo '</div>';
                echo '</div><!--/header-wrap-->';
                /* Display tabs */
                if ( ! empty( $this->tabs ) ) {
                    $current_tab = isset( $_GET['tab'] ) ? wp_unslash( $_GET['tab'] ) : 'flower_delivery_shop_getting_started';

                    echo '<h2 class="nav-tab-wrapper wp-clearfix">';
                    $count = $this->flower_delivery_shop_count_recommended_actions();
                    foreach ( $this->tabs as $tab_key => $tab_name ) {
                        echo '<a href="' . esc_url( admin_url( 'themes.php?page=' . $this->theme_slug . '-info' ) ) . '&tab=' . esc_attr( $tab_key ) . '" class="nav-tab ' . ( $current_tab == $tab_key ? 'nav-tab-active' : '' ) . '" role="tab" data-toggle="tab">';
                        echo esc_html( $tab_name );
                        if ( $tab_key == 'recommended_actions' ) {
                            if ( $count > 0 ) {
                                echo '<span class="badge-action-count">' . esc_html( $count ) . '</span>';
                            }
                        }
                        echo '</a>';
                    }

                    echo '</h2>';

                    /* Display content for current tab, dynamic method according to key provided*/
                    if ( method_exists( $this, $current_tab ) ) {

                        echo "<div class='changelog point-releases'>";
                        $this->$current_tab();
                        echo "</div>";
                    }
                }
                echo '</div><!--/.wrap.about-wrap-->';
            }
        }

        /**
         * Getting started tab
         */
        public function flower_delivery_shop_demo_impoter() {
            echo '<div class="feature-section display-grid col-grid-1">';
            if ( ! empty( $this->config['flower_delivery_shop_demo_impoter_steps'] ) ) {
                $flower_delivery_shop_demo_impoter_steps = $this->config['flower_delivery_shop_demo_impoter_steps'];
                if ( ! empty( $flower_delivery_shop_demo_impoter_steps ) ) {

                    /*defaults values for flower_delivery_shop_demo_impoter_steps array */
                    $defaults = array(
                        'title'     => '',
                        'desc'       => '',
                        'button_label'   => '',
                        'button_link'   => '',
                        'is_button' => true,
                        'is_new_tab' => false,
                        'is_gs' => false,
                    );
                    foreach ( $flower_delivery_shop_demo_impoter_steps as $gs_step ) {
                        $instance = wp_parse_args( (array) $gs_step, $defaults );

                        /*allowed 7 value in array */
                        $title = $instance[ 'title' ];
                        $desc = $instance[ 'desc'];
                        $button_label = $instance[ 'button_label'];
                        $button_link = $instance[ 'button_link'];
                        $is_button = $instance[ 'is_button'];
                        $is_new_tab = $instance[ 'is_new_tab'];
                        $is_gs = $instance[ 'is_gs' ];
                        
                        echo '<div class="col-items impoter-box">';
                            if ( ! empty( $title ) ) {
                                echo '<h3>';
                                echo esc_html($title);
                                echo '</h3>';
                            }

                            if ( ! empty( $desc ) ) {
                                echo '<p>' . esc_html($desc) . '</p>';
                            }

                            if ( ! empty( $button_link ) && ! empty( $button_label ) ) {

                                echo '<p>';
                                $button_class = '';
                                if ( $is_button ) {
                                    $button_class = 'button button-primary button-hero';
                                }

                                $button_new_tab = '_self';
                                if ( isset( $is_new_tab ) ) {
                                    if ( $is_new_tab ) {
                                        $button_new_tab = '_blank';
                                    }
                                }
                                echo '<a target="' . esc_attr( $button_new_tab ) . '" href="' . esc_attr( $button_link ) . '" class="' . esc_attr( $button_class ) . '">' . esc_html( $button_label ) . '</a>';
                                echo '</p>';
                            }
                            echo '</div>';
                    }
                }
            }
            echo '</div><!-- .feature-section col-wrap -->';
        }


        /**
         * Getting started tab
         */
        public function flower_delivery_shop_getting_started() {
            echo '<div class="feature-section display-grid col-grid-3">';
            if ( ! empty( $this->config['flower_delivery_shop_gs_steps'] ) ) {
                $flower_delivery_shop_gs_steps = $this->config['flower_delivery_shop_gs_steps'];
                if ( ! empty( $flower_delivery_shop_gs_steps ) ) {

                    /*defaults values for flower_delivery_shop_gs_steps array */
                    $defaults = array(
                        'title'     => '',
                        'desc'       => '',
                        'button_label'   => '',
                        'button_link'   => '',
                        'is_button' => true,
                        'is_new_tab' => false,
                        'is_gs' => false,
                    );
                    foreach ( $flower_delivery_shop_gs_steps as $gs_step ) {
                        $instance = wp_parse_args( (array) $gs_step, $defaults );

                        /*allowed 7 value in array */
                        $title = $instance[ 'title' ];
                        $desc = $instance[ 'desc'];
                        $button_label = $instance[ 'button_label'];
                        $button_link = $instance[ 'button_link'];
                        $is_button = $instance[ 'is_button'];
                        $is_new_tab = $instance[ 'is_new_tab'];
                        $is_gs = $instance[ 'is_gs' ];
                        
                        echo '<div class="col-items">';
                        
                        
                        if ( ! empty( $title ) ) {
                            echo '<h3>';
                            echo esc_html($title);
                            echo '</h3>';
                        }

                        if ( ! empty( $desc ) ) {
                            echo '<p>' . esc_html($desc) . '</p>';
                        }

                        if ( ! empty( $button_link ) && ! empty( $button_label ) ) {

                            echo '<p>';
                            $button_class = '';
                            if ( $is_button ) {
                                $button_class = 'button button-primary button-hero';
                            }

                            $button_new_tab = '_self';
                            if ( isset( $is_new_tab ) ) {
                                if ( $is_new_tab ) {
                                    $button_new_tab = '_blank';
                                }
                            }
                            echo '<a target="' . esc_attr( $button_new_tab ) . '" href="' . esc_attr( $button_link ) . '" class="' . esc_attr( $button_class ) . '">' . esc_html( $button_label ) . '</a>';
                            echo '</p>';
                        }
                        echo '</div>';
                    }
                }
            }
            echo '</div><!-- .feature-section col-wrap -->';
        }

        /**
         * Recommended Actions tab
         */
        public function flower_delivery_shop_check_plugin_status( $slug ) {

            $path = WPMU_PLUGIN_DIR . '/' . $slug . '/' . $slug . '.php';
            if ( ! file_exists( $path ) ) {
                $path = WP_PLUGIN_DIR . '/' . $slug . '/' . $slug . '.php';
                if ( ! file_exists( $path ) ) {
                    $path = false;
                }
            }

            if ( file_exists( $path ) ) {
                include_once( ABSPATH . 'wp-admin/includes/plugin.php' ); // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound

                $needs = is_plugin_active( $slug . '/' . $slug . '.php' ) ? 'deactivate' : 'activate';

                return array( 'status' => is_plugin_active( $slug . '/' . $slug . '.php' ), 'needs' => $needs );
            }

            return array( 'status' => false, 'needs' => 'install' );
        }

        public function flower_delivery_shop_create_action_link( $state, $slug ) {

            switch ( $state ) {
                case 'install':
                    return wp_nonce_url(
                        add_query_arg(
                            array(
                                'action' => 'install-plugin',
                                'plugin' => $slug
                            ),
                            network_admin_url( 'update.php' )
                        ),
                        'install-plugin_' . $slug
                    );
                    break;

                case 'deactivate':
                    return add_query_arg(
                            array(
                                'action'        => 'deactivate',
                                'plugin'        => rawurlencode( $slug . '/' . $slug . '.php' ),
                                'plugin_status' => 'all',
                                'paged'         => '1',
                                '_wpnonce'      => wp_create_nonce( 'deactivate-plugin_' . $slug . '/' . $slug . '.php' )
                                ),
                            network_admin_url( 'plugins.php' )
                    );
                    break;

                case 'activate':
                    return add_query_arg(
                            array(
                                'action'        => 'activate',
                                'plugin'        => rawurlencode( $slug . '/' . $slug . '.php' ),
                                'plugin_status' => 'all',
                                'paged'         => '1',
                                '_wpnonce'      => wp_create_nonce( 'activate-plugin_' . $slug . '/' . $slug . '.php' )
                            ),
                            network_admin_url( 'plugins.php' )
                    );
                    break;
            }
        }

        public function recommended_actions() {

            $recommended_actions = isset( $this->config['recommended_actions'] ) ? $this->config['recommended_actions'] : array();
            $hooray = true;
            if ( ! empty( $recommended_actions ) ) {

                echo '<div class="feature-section action-recommended demo-import-boxed" id="plugin-filter">';

                if ( ! empty( $recommended_actions ) && is_array( $recommended_actions ) ) {

                    /*get saved recommend actions*/
                    $saved_recommended_actions = get_option( $this->theme_slug . '_recommended_actions' );

                    /*defaults values for flower_delivery_shop_getting_started array */
                    $defaults = array(
                        'title'         => '',
                        'desc'          => '',
                        'check'         => false,
                        'plugin_slug'   => '',
                        'id'            => ''
                    );
                    foreach ( $recommended_actions as $action_key => $action_value ) {
                        $instance = wp_parse_args( (array) $action_value, $defaults );

                        /*allowed 5 value in array */
                        $title = $instance[ 'title' ];
                        $desc = $instance[ 'desc' ];
                        $check = $instance[ 'check' ];
                        $plugin_slug = $instance[ 'plugin_slug' ];
                        $id = $instance[ 'id' ];

                        $hidden = false;

                        /*magic check for recommended actions*/
                        if (
                            isset( $saved_recommended_actions[ $id ] ) &&
                            $saved_recommended_actions[ $id ] == false ) {
                            $hidden = true;
                        }
                        if ( $hidden ) {
                            echo '';
                        }
                        $done = '';
                        if ( $check ) {
                           $done = 'done';
                        }

                        echo "<div class='tm-theme-installation-action-recommend-box {$done}'>"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

                        if ( ! $hidden ) {
                            echo '<span data-action="dismiss" class="dashicons dashicons-visibility tm-theme-installation-recommend-action-button" id="' . esc_attr( $action_value['id'] ) . '"></span>';
                        } else {
                            echo '<span data-action="add" class="dashicons dashicons-hidden tm-theme-installation-recommend-action-button" id="' . esc_attr( $action_value['id'] ) .'"></span>';
                        }

                        if ( ! empty( $title) ) {
                            echo '<h3>' . wp_kses_post( $title ) . '</h3>';
                        }

                        if ( ! empty( $desc ) ) {
                            echo '<p>' . wp_kses_post( $desc ) . '</p>';
                        }

                        if ( ! empty( $plugin_slug ) ) {

                            $active = $this->flower_delivery_shop_check_plugin_status( $action_value['plugin_slug'] );
                            $url    = $this->flower_delivery_shop_create_action_link( $active['needs'], $action_value['plugin_slug'] );
                            $label  = '';
                            $class  = '';
                            switch ( $active['needs'] ) {

                                case 'install':
                                    $class = 'install-now button';
                                    $label = esc_html__( 'Install', 'flower-delivery-shop' );
                                    break;

                                case 'activate':
                                    $class = 'activate-now button button-primary';
                                    $label = esc_html__( 'Activate', 'flower-delivery-shop' );

                                    break;

                                case 'deactivate':
                                    $class = 'deactivate-now button';
                                    $label = esc_html__( 'Deactivate', 'flower-delivery-shop' );

                                    break;
                            }

                            ?>
                            <p class="plugin-card-<?php echo esc_attr( $action_value['plugin_slug'] ) ?> action_button <?php echo ( $active['needs'] !== 'install' && $active['status'] ) ? 'active' : '' ?>">
                                <a data-slug="<?php echo esc_attr( $action_value['plugin_slug'] ) ?>"
                                   class="<?php echo esc_attr( $class ); ?>"
                                   href="<?php echo esc_url( $url ) ?>"> <?php echo esc_html( $label ) ?> </a>
                            </p>

                            <?php

                        }
                        echo '</div>';
                        $hooray = false;
                    }
                }
                if ( $hooray ){
                    echo '<span class="hooray">' . esc_html__( 'Hooray! There are no recommended actions for you right now.', 'flower-delivery-shop' ) . '</span>';
                    echo '<a data-action="reset" id="reset" class="reset-all" href="#">'.esc_html__('Show All Recommended Actions', 'flower-delivery-shop').'</a>';
                }
                echo '</div>';
            }
        }

        /**
         * Free vs Pro tab
         */
        public function flower_delivery_shop_free_pro() {
            $theme_name_config = esc_attr ( wp_get_theme()->get('Name') );
            $flower_delivery_shop_free_pro = isset( $this->config['flower_delivery_shop_free_pro'] ) ? $this->config['flower_delivery_shop_free_pro'] : array();
            if ( ! empty( $flower_delivery_shop_free_pro ) ) {
                /*defaults values for child theme array */
                $defaults = array(
                    'title'=> '',
                    'desc' => '',
                    'free' => '',
                    'pro'  => '',
                );

                if ( ! empty( $flower_delivery_shop_free_pro ) && is_array( $flower_delivery_shop_free_pro ) ) {
                    echo '<div class="feature-section">';
                    echo '<div id="flower_delivery_shop_free_pro" class="flower-delivery-shop-theme-installation-tab-pane flower-delivery-shop-theme-installation-fre-pro">';
                    echo '<table class="free-pro-table table-light-wrapper flower-delivery-shop-theme-installation-text-center">';
                    echo '<thead>';
                    echo '<tr>';
                    echo '<th>' . esc_html__( 'Theme Feature','flower-delivery-shop' ) . '</th>';
                    echo '<th>' . esc_html__( 'Basic Version','flower-delivery-shop' ) . '</th>';
                    echo '<th>' . esc_html__( 'Premium Version','flower-delivery-shop' ) . '</th>';
                    echo '</tr>';
                    echo '</thead>';
                    echo '<tbody>';
                    foreach ( $flower_delivery_shop_free_pro as $feature ) {

                        $instance = wp_parse_args( (array) $feature, $defaults );

                        /*allowed 7 value in array */
                        $title = $instance[ 'title' ];
                        $desc = $instance[ 'desc'];
                        $free = $instance[ 'free'];
                        $pro = $instance[ 'pro'];

                        echo '<tr>';
                        if ( ! empty( $title ) || ! empty( $desc ) ) {
                            echo '<td>';
                            if ( ! empty( $title ) ) {
                                echo '<h3>' . wp_kses_post( $title ) . '</h3>';
                            }
                            if ( ! empty( $desc ) ) {
                                echo '<p>' . wp_kses_post( $desc ) . '</p>';
                            }
                            echo '</td>';
                        }

                        if ( ! empty( $free )) {
                            if( 'yes' === $free ){
                                echo '<td class="only-lite"><span class="dashicons-before dashicons-yes"></span></td>';
                            }
                            elseif ( 'no' === $free ){
                                echo '<td class="only-pro"><span class="dashicons-before dashicons-no-alt"></span></td>';
                            }
                            else{
                                echo '<td class="only-lite">'.esc_html($free ).'</td>';
                            }

                        }
                        if ( ! empty( $pro )) {
                            if( 'yes' === $pro ){
                                echo '<td class="only-lite"><span class="dashicons-before dashicons-yes"></span></td>';
                            }
                            elseif ( 'no' === $pro ){
                                echo '<td class="only-pro"><span class="dashicons-before dashicons-no-alt"></span></td>';
                            }
                            else{
                                echo '<td class="only-lite">'.esc_html($pro ).'</td>';
                            }
                        }
                        echo '</tr>';
                    }

                    echo '<tr>';
                    echo '<td></td>';
                    echo '<td></td>';
                    echo '<td><a href="' . esc_url( FLOWER_DELIVERY_SHOP_GET_PREMIUM_PRO ).'" target="_blank" class="button button-primary button-hero">Buy Pro</a></td>';
                    echo '</tr>';
                    echo '</tbody>';
                    echo '</table>';
                    echo '</div>';
                    echo '</div>';

                }
            }
        }

        /**
         * Recommended plugins tab
         */
        /*
         * Call plugin api
         */
        public function call_plugin_api( $slug ) {
            include_once( ABSPATH . 'wp-admin/includes/plugin-install.php' ); // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound

            if ( false === ( $call_api = get_transient( 'tm_theme_info_plugin_information_' . $slug ) ) ) {
                $call_api = plugins_api( 'plugin_information', array(
                    'slug'   => $slug,
                    'fields' => array(
                        'downloaded'        => false,
                        'rating'            => false,
                        'description'       => false,
                        'short_description' => true,
                        'donate_link'       => false,
                        'tags'              => false,
                        'sections'          => true,
                        'homepage'          => true,
                        'added'             => false,
                        'last_updated'      => false,
                        'compatibility'     => false,
                        'tested'            => false,
                        'requires'          => false,
                        'downloadlink'      => false,
                        'icons'             => true
                    )
                ) );
                set_transient( 'tm_theme_info_plugin_information_' . $slug, $call_api, 30 * MINUTE_IN_SECONDS );
            }

            return $call_api;
        }
        public function get_plugin_icon( $arr ) {

            if ( ! empty( $arr['svg'] ) ) {
                $plugin_icon_url = $arr['svg'];
            } elseif ( ! empty( $arr['2x'] ) ) {
                $plugin_icon_url = $arr['2x'];
            } elseif ( ! empty( $arr['1x'] ) ) {
                $plugin_icon_url = $arr['1x'];
            } else {
                $plugin_icon_url = get_template_directory_uri() . '/assets/image/placeholder_plugin.png';
            }

            return $plugin_icon_url;
        }
        public function flower_delivery_shop_recommended_plugins() {
            $flower_delivery_shop_recommended_plugins = $this->config['flower_delivery_shop_recommended_plugins'];

            if ( ! empty( $flower_delivery_shop_recommended_plugins ) ) {
                if ( ! empty( $flower_delivery_shop_recommended_plugins ) && is_array( $flower_delivery_shop_recommended_plugins ) ) {

                    echo '<div class="feature-section recommended-plugins col-wrap demo-import-boxed" id="plugin-filter">';

                    foreach ( $flower_delivery_shop_recommended_plugins as $flower_delivery_shop_recommended_plugins_item ) {

                        if ( ! empty( $flower_delivery_shop_recommended_plugins_item['slug'] ) ) {
                            $info   = $this->call_plugin_api( $flower_delivery_shop_recommended_plugins_item['slug'] );
                            if ( ! empty( $info->icons ) ) {
                                $icon = $this->get_plugin_icon( $info->icons );
                            }

                            $active = $this->flower_delivery_shop_check_plugin_status( $flower_delivery_shop_recommended_plugins_item['slug'] );

                            if ( ! empty( $active['needs'] ) ) {
                                $url = $this->flower_delivery_shop_create_action_link( $active['needs'], $flower_delivery_shop_recommended_plugins_item['slug'] );
                            }

                            echo '<div class="col"><div class="col-items plugin_box">';
                            if ( ! empty( $icon ) ) {
                                echo '<img src="'.esc_url( $icon ).'" alt="plugin box image">';
                            }
                            if ( ! empty(  $info->version ) ) {
                                echo '<span class="version">'. ( ! empty( $this->config['flower_delivery_shop_recommended_plugins']['version_label'] ) ? esc_html( $this->config['flower_delivery_shop_recommended_plugins']['version_label'] ) : '' ) . esc_html( $info->version ).'</span>';
                            }
                            if ( ! empty( $info->author ) ) {
                                echo '<span class="separator"> | </span>' . wp_kses_post( $info->author );
                            }

                            if ( ! empty( $info->name ) && ! empty( $active ) ) {
                                echo '<div class="action_bar ' . ( ( $active['needs'] !== 'install' && $active['status'] ) ? 'active' : '' ) . '">';
                                echo '<span class="plugin_name">' . ( ( $active['needs'] !== 'install' && $active['status'] ) ? 'Active: ' : '' ) . esc_html( $info->name ) . '</span>';
                                echo '</div>';

                                $label = '';

                                switch ( $active['needs'] ) {

                                    case 'install':
                                        $class = 'install-now button';
                                        $label = esc_html__( 'Install', 'flower-delivery-shop' );
                                        break;

                                    case 'activate':
                                        $class = 'activate-now button button-primary';
                                        $label = esc_html__( 'Activate', 'flower-delivery-shop' );

                                        break;

                                    case 'deactivate':
                                        $class = 'deactivate-now button';
                                        $label = esc_html__( 'Deactivate', 'flower-delivery-shop' );

                                        break;
                                }

                                echo '<span class="plugin-card-' . esc_attr( $flower_delivery_shop_recommended_plugins_item['slug'] ) . ' action_button ' . ( ( $active['needs'] !== 'install' && $active['status'] ) ? 'active' : '' ) . '">';
                                echo '<a data-slug="' . esc_attr( $flower_delivery_shop_recommended_plugins_item['slug'] ) . '" class="' . esc_attr( $class ) . '" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
                                echo '</span>';
                            }
                            echo '</div></div><!-- .col.plugin_box -->';
                        }
                    }
                    echo '</div><!-- .recommended-plugins -->';
                }
            }
        }

        /**
         * Support tab
         */
        public function flower_delivery_shop_support() {
            echo '<div class="feature-section col-wrap">';

            if ( ! empty( $this->config['flower_delivery_shop_support_content'] ) ) {

                $supports = $this->config['flower_delivery_shop_support_content'];

                if ( ! empty( $supports ) ) {

                    /*defaults values for child theme array */
                    $defaults = array(
                        'title' => '',
                        'icon' => '',
                        'desc' => '',
                        'button_label' => '',
                        'button_link' => '',
                        'is_button' => true,
                        'is_new_tab' => true
                    );

                    foreach ( $supports as $support ) {
                        $instance = wp_parse_args( (array) $support, $defaults );

                        /*allowed 7 value in array */
                        $title = $instance[ 'title' ];
                        $icon = $instance[ 'icon'];
                        $desc = $instance[ 'desc'];
                        $button_label = $instance[ 'button_label'];
                        $button_link = $instance[ 'button_link'];
                        $is_button = $instance[ 'is_button'];
                        $is_new_tab = $instance[ 'is_new_tab'];
                        
                        echo '<div class="col"><div class="col-items">';

                        if ( ! empty( $title ) ) {
                            echo '<h3>';
                            if ( ! empty( $icon ) ) {
                                echo '<i class="' . esc_attr( $icon ) . '"></i>';
                            }
                            echo esc_html($title);
                            echo '</h3>';
                        }

                        if ( ! empty( $desc ) ) {
                            echo '<p>' . esc_html( $desc ) . '</p>';
                        }

                        if ( ! empty( $button_link ) && ! empty( $button_label ) ) {

                            echo '<p>';
                            $button_class = '';
                            if ( $is_button ) {
                                $button_class = 'button button-primary button-hero';
                            }

                            $button_new_tab = '_self';
                            if ( isset( $is_new_tab ) ) {
                                if ( $is_new_tab ) {
                                    $button_new_tab = '_blank';
                                }
                            }
                            echo '<a target="' . esc_attr( $button_new_tab ) . '" href="' . esc_attr( $button_link ) . '" class="' . esc_attr( $button_class ) . '">' . esc_html( $button_label ) . '</a>';
                            echo '</p>';
                        }
                        echo '</div></div>';
                    }
                }
            }
            echo '</div>';
        }

        /**
         * Changelog tab
         */
        private function flower_delivery_shop_parse_changelog() {
            WP_Filesystem();
            global $wp_filesystem;

            $readme_content = $wp_filesystem->get_contents( get_template_directory() . '/readme.txt' );

            if ( is_wp_error( $readme_content ) || empty( $readme_content ) ) {
                return '';
            }

            // Extract only the "Changelog" section
            $changelog = '';
            if ( preg_match( '/==\s*Changelog\s*==(.+?)(==\s*[A-Z][^=]+==|$)/is', $readme_content, $matches ) ) {
                $changelog = trim( $matches[1] );
            }

            return $changelog;
        }

        public function flower_delivery_shop_changelog() {
            $flower_delivery_shop_changelog = $this->flower_delivery_shop_parse_changelog();
            if ( ! empty( $flower_delivery_shop_changelog ) ) {
                echo '<div class="featured-section changelog">';
                echo "<pre class='changelog'>";
                echo esc_html($flower_delivery_shop_changelog);
                echo "</pre>";
                echo '</div><!-- .featured-section.changelog -->';
            }
        }

        /**
         * Load css and scripts for the about page
         */
        public function flower_delivery_shop_style_and_scripts( $hook_suffix ) {

            // this is needed on all admin pages, not just the about page, for the badge action count in the WordPress main sidebar
            wp_enqueue_style( 'flower-delivery-shop-theme-installation-css', get_template_directory_uri() . '/inc/theme-installation/assets/css/theme-installation.css' );

            if ( 'appearance_page_' . $this->theme_slug . '-info' == $hook_suffix ) {

                wp_enqueue_script( 'flower-delivery-shop-theme-installation-js', get_template_directory_uri() . '/inc/theme-installation/assets/js/theme-installation.js', array( 'jquery' ) );

                wp_enqueue_style( 'plugin-install' );
                wp_enqueue_script( 'plugin-install' );
                wp_enqueue_script( 'updates' );

                $count = $this->flower_delivery_shop_count_recommended_actions();
                wp_localize_script( 'flower-delivery-shop-theme-installation-js', 'tm_theme_info_box_object', array(
                    'nr_actions_recommended'   => $count,
                    'ajaxurl'                  => admin_url( 'admin-ajax.php' ),
                    'template_directory'       => get_template_directory_uri()
                ) );

            }

        }
    }
}

$theme_name_config = esc_attr ( wp_get_theme()->get('Name') );
$config = array(

    // Main welcome title
    /* translators: %s - Theme Name*/
    'info_title' => sprintf( esc_html__( 'Welcome to %s - ', 'flower-delivery-shop' ), $theme_name_config ),

    // Main welcome content
    /* translators: %s - Theme Name*/
    'info_content' => sprintf( esc_html__( '%s is now installed and ready to use. We hope the following information will help and you enjoy using it!', 'flower-delivery-shop' ), '<b>'.$theme_name_config.'</b>' ),

    /**
     * Quick links
     */
    'quick_links' => array(
        'theme_url'  => array(
            'text' => __( 'Try the Demo', 'flower-delivery-shop' ),
            'url' => esc_url( FLOWER_DELIVERY_SHOP_LIVE_DEMO )
        ),
        'pro_url'  => array(
            'text' => __( 'Buy Pro', 'flower-delivery-shop' ),
            'url'  => esc_url( FLOWER_DELIVERY_SHOP_GET_PREMIUM_PRO )
        ),
        'bundle_url'  => array(
            'text' => __( 'Buy All Themes - 120+ Templates', 'flower-delivery-shop' ),
            'url'  => esc_url( FLOWER_DELIVERY_SHOP_BUNDLE_LINK )
        ),
    ),

    'tabs' => array(
        //'flower_delivery_shop_demo_impoter'         => esc_html__( 'Demo Impoter', 'flower-delivery-shop' ),
        'flower_delivery_shop_getting_started'      => esc_html__( 'Getting Started', 'flower-delivery-shop' ),
        'flower_delivery_shop_free_pro'             => esc_html__( 'Compare Free Vs Pro', 'flower-delivery-shop' ),
        'flower_delivery_shop_recommended_plugins'  => esc_html__( 'Recommended Plugins', 'flower-delivery-shop' ),
        'flower_delivery_shop_support'              => esc_html__( 'Support', 'flower-delivery-shop' ),
        'flower_delivery_shop_changelog'            => esc_html__( 'Changelog', 'flower-delivery-shop' ),
    ),

    /*Getting started tab*/
    'flower_delivery_shop_gs_steps' => array(
        'first' => array(
            'title' => esc_html__( 'Checkout Premium', 'flower-delivery-shop' ),
            'desc' => esc_html__( 'Our premium theme comes with extended features like demo content import , responsive layouts etc.', 'flower-delivery-shop' ),
            'button_label' => esc_html__( 'Get Premium', 'flower-delivery-shop' ),
            'button_link' => esc_url( FLOWER_DELIVERY_SHOP_GET_PREMIUM_PRO ),
            'is_button' => true,
            'is_new_tab' => true
        ),
        'second' => array (
            'title' => esc_html__( 'Contact Support', 'flower-delivery-shop' ),
            'desc' => esc_html__( 'Thank you for trying Flower Delivery Shop , feel free to contact us for any support regarding our theme.', 'flower-delivery-shop' ),
            'button_label' => esc_html__( 'Contact Support', 'flower-delivery-shop' ),
            'button_link' => esc_url( FLOWER_DELIVERY_SHOP_CONTACT_SUPPORT ),
            'is_button' => true,
            'is_new_tab' => true
        ),
        'third' => array (
            'title' => esc_html__( 'Review', 'flower-delivery-shop' ),
            'desc' => esc_html__( 'If You love Flower Delivery Shop theme then we would appreciate your review about our theme.', 'flower-delivery-shop' ),
            'button_label' => esc_html__( 'Review', 'flower-delivery-shop' ),
            'button_link' => esc_url( FLOWER_DELIVERY_SHOP_REVIEW ),
            'is_button' => true,
            'is_new_tab' => true
        ),
        'fourth' => array (
            'title' => esc_html__( 'Go to Customizer', 'flower-delivery-shop' ),
            'desc' => esc_html__( 'All Settings, Header & Footer Options and Theme Options are available via Customize screen.', 'flower-delivery-shop' ),
            'button_label' => esc_html__( 'Go to Customizer', 'flower-delivery-shop' ),
            'button_link' => esc_url( admin_url( 'customize.php' ) ),
            'is_button' => true,
            'is_new_tab' => true
        ),
        'fifth' => array(
            'title' => esc_html__( 'Free Documentation', 'flower-delivery-shop' ),
            'desc' => esc_html__( 'Our guide is available if you require any help configuring and setting up the theme. Easy and quick way to setup the theme.', 'flower-delivery-shop' ),
            'button_label' => esc_html__( 'Free Documentation', 'flower-delivery-shop' ),
            'button_link' => esc_url( FLOWER_DELIVERY_SHOP_FREE_DOC ),
            'is_button' => true,
            'is_new_tab' => true
        ),
        'sixth' => array(
            'title' => esc_html__( 'View Theme Demo', 'flower-delivery-shop' ),
            'desc' => esc_html__( 'Explore the demo to see how easily you can set up and customize the theme.', 'flower-delivery-shop' ),
            'button_label' => esc_html__( 'View Demo', 'flower-delivery-shop' ),
            'button_link' => esc_url( FLOWER_DELIVERY_SHOP_LIVE_DEMO ),
            'is_button' => true,
            'is_new_tab' => true
        ),
    ),

    /*Getting started tab*/
    'flower_delivery_shop_demo_impoter_steps' => array(
        'first' => array(
            'title' => esc_html__( 'Instant Demo Setup', 'flower-delivery-shop' ),
            'desc' => esc_html__( 'Import your entire demo content in just one click, including pages, posts, and design elements for a quick setup.', 'flower-delivery-shop' ),
            'button_label' => esc_html__( 'Start Demo Import', 'flower-delivery-shop' ),
            'button_link' => esc_url( admin_url( 'admin.php?page=theme-importer' ) ),
            'is_button' => true,
            'is_new_tab' => true
        )
    ),

    // recommended actions array.
    'flower_delivery_shop_recommended_actions' => array(

    ),

    // Free vs pro array.
    'flower_delivery_shop_free_pro' => array(
        array(
            'desc'=> __( 'Header Background Color', 'flower-delivery-shop' ),
            'free' => __( 'yes','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Custom Navigation Logo Or Text', 'flower-delivery-shop' ),
            'free' => __( 'yes','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Hide Logo Text', 'flower-delivery-shop' ),
            'free' => __( 'yes','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Premium Support', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Fully SEO Optimized', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Recent Posts Widget', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Easy Google Fonts', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Pagespeed Plugin', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Only Show Header Image On Front Page', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Show Header Everywhere', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Custom Text On Header Image', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Full Width (Hide Sidebar)', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Only Show Upper Widgets On Front Page', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Replace Copyright Text', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Customize Upper Widgets Colors', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Customize Navigation Color', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Customize Post/Page Color', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Customize Blog Feed Color', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Customize Footer Color', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Customize Sidebar Color', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Customize Background Color', 'flower-delivery-shop' ),
            'free' => __( 'no','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
        array(
            'desc'=> __( 'Importable Demo Content', 'flower-delivery-shop' ),
            'free' => __( 'yes','flower-delivery-shop' ),
            'pro'  => __( 'yes','flower-delivery-shop' ),
        ),
    ),

    // Generic Plugins array.
    'flower_delivery_shop_recommended_plugins' => array(
        'Magnify – Suggestive Search' => array(
            'slug' => 'magnify-suggestive-search'
        ),
        'WooCommerce' => array(
            'slug' => 'woocommerce'
        ),
        'Classic Widgets' => array(
            'slug' => 'classic-widgets'
        ),
    ),

    // Support content tab.
    'flower_delivery_shop_support_content' => array(
        'first' => array(
            'title' => esc_html__( 'Have a question? We’re here to help—ask now!', 'flower-delivery-shop' ),
            'desc' => esc_html__( 'We are dedicated to addressing any issues that may occur, ensuring your experience with Shippable is seamless and uninterrupted.', 'flower-delivery-shop' ),
            'button_label' => esc_html__( 'Contact Support', 'flower-delivery-shop' ),
            'button_link' => esc_url( FLOWER_DELIVERY_SHOP_CONTACT_SUPPORT ),
            'is_button' => true,
            'is_new_tab' => true
        )
    ),

);
return new Flower_Delivery_Shop_Theme_Info( $config );