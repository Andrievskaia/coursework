<?php

/*
Plugin Name: My-bd
*/


define( 'MY_BD_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'MY_BD_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'MY_BD_PLUGIN_VERSION', '1.0.0' );
define( 'MY_BD_DB_VERSION', '1.0' );

function by_bd_activate() {
	require_once MY_BD_PLUGIN_PATH . 'includes/class-my-bd-activator.php';
    MY_BD_Activator::activate();
} 
add_action( 'init', 'by_bd_activate' );

register_activation_hook( __FILE__, 'by_bd_activate' );

function my_bd_plugin_deactivate(): void {
}

register_deactivation_hook( __FILE__, 'my_bd_plugin_deactivate' );


function my_bd_plugin_add_admin_menu(): void {
    add_menu_page(
        __( 'my-bd', 'my-crud-plugin' ), // Page title
        __( 'my-bd', 'my-crud-plugin' ), // Menu title
        'manage_options',                    // Capability required to access
        'my-crud-items',                     // Menu slug
        'my_bd_plugin_admin_page_html',    // Callback function to display page content
        'dashicons-database',                // Icon URL/Class
        80                                   // Menu position
    );
}

add_action( 'admin_menu', 'my_bd_plugin_add_admin_menu' );



function my_bd_plugin_admin_page_html(): void {
    // Check user capability
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    // Determine action (list, add, edit)
	$action = $_GET['action'] ?? null;
	$action = htmlspecialchars((string)$action, ENT_QUOTES, 'UTF-8');
    $item_id = filter_input( INPUT_GET, 'item_id', FILTER_SANITIZE_NUMBER_INT );

    echo '<div class="wrap">';
    echo '<h1>' . esc_html( get_admin_page_title() ) . '</h1>';

    if ( 'add' === $action ) {
        my_bd_plugin_add_item_page();
    } elseif ( 'edit' === $action && $item_id ) {
        my_bd_plugin_edit_item_page( $item_id );
    } else {
        my_bd_plugin_list_items_page();
    }

    echo '</div>';
}

/**
 * Display list of items.
 */
function my_bd_plugin_list_items_page(): void {
    global $wpdb;
    $table_name = $wpdb->prefix . 'my_bd_items';

    // Fetch all items
    $items = $wpdb->get_results(
        "SELECT id, name, description FROM $table_name ORDER BY created_at DESC",
        ARRAY_A
    );

    if ( $wpdb->last_error ) {
        error_log( 'My CRUD Plugin DB Error: ' . $wpdb->last_error );
        echo '<div class="notice notice-error"><p>' . esc_html__( 'Database error occurred.', 'my-crud-plugin' ) . '</p></div>';
        return;
    }

    echo '<a href="' . esc_url( admin_url( 'admin.php?page=my-crud-items&action=add' ) ) . '" class="page-title-action">' . esc_html__( 'Add New Item', 'my-crud-plugin' ) . '</a>';

    if ( $items ) {
        echo '<table class="wp-list-table widefat fixed striped">';
        echo '<thead><tr><th>' . esc_html__( 'ID', 'my-crud-plugin' ) . '</th><th>' . esc_html__( 'Name', 'my-crud-plugin' ) . '</th><th>' . esc_html__( 'Description', 'my-crud-plugin' ) . '</th><th>' . esc_html__( 'Actions', 'my-crud-plugin' ) . '</th></tr></thead>';
        echo '<tbody>';
        foreach ( $items as $item ) {
            $edit_url = esc_url( admin_url( 'admin.php?page=my-crud-items&action=edit&item_id=' . $item['id'] ) );
            $delete_url = esc_url( admin_url( 'admin.php?page=my-crud-items&action=delete&item_id=' . $item['id'] . '&_wpnonce=' . wp_create_nonce( 'delete_item_' . $item['id'] ) ) );

            echo '<tr>';
            echo '<td>' . absint( $item['id'] ) . '</td>';
            echo '<td>' . esc_html( $item['name'] ) . '</td>';
            echo '<td>' . esc_html( $item['description'] ) . '</td>';
            echo '<td>';
            echo '<a href="' . $edit_url . '">' . esc_html__( 'Edit', 'my-crud-plugin' ) . '</a> | ';
            echo '<a href="' . $delete_url . '" onclick="return confirm(\'Are you sure you want to delete this item?\');">' . esc_html__( 'Delete', 'my-crud-plugin' ) . '</a>';
            echo '</td>';
            echo '</tr>';
        }
        echo '</tbody>';
        echo '</table>';
    } else {
        echo '<p>' . esc_html__( 'No items found.', 'my-crud-plugin' ) . '</p>';
    }
}

/**
 * Display form to edit an item.
 *
 * @param int $item_id The ID of the item to edit.
 */
function my_bd_plugin_edit_item_page( int $item_id ): void {
    global $wpdb;
    $table_name = $wpdb->prefix . 'my_bd_items';

    $item = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT id, name, description FROM $table_name WHERE id = %d",
            $item_id
        ),
        ARRAY_A
    );

    if ( ! $item ) {
        echo '<div class="notice notice-error"><p>' . esc_html__( 'Item not found.', 'my-crud-plugin' ) . '</p></div>';
        return;
    }

    // Display edit form
    echo '<form method="post" action="">';
    settings_fields( 'my-crud-plugin-settings-group' ); // Optional: Use WordPress Settings API for nonce/fields
    wp_nonce_field( 'update_item_' . $item_id, 'my_bd_nonce' );
    echo '<input type="hidden" name="action" value="update_item">';
    echo '<input type="hidden" name="item_id" value="' . absint( $item['id'] ) . '">';

    echo '<table class="form-table">';
    echo '<tr><th><label for="item_name">' . esc_html__( 'Name', 'my-crud-plugin' ) . '</label></th><td>';
    echo '<input type="text" name="item_name" id="item_name" value="' . esc_attr( $item['name'] ) . '" class="regular-text" required></td></tr>';
    echo '<tr><th><label for="item_description">' . esc_html__( 'Description', 'my-crud-plugin' ) . '</label></th><td>';
    echo '<textarea name="item_description" id="item_description" rows="5" cols="50" class="large-text">' . esc_textarea( $item['description'] ) . '</textarea></td></tr>';
    echo '</table>';

    submit_button( __( 'Update Item', 'my-crud-plugin' ) );

    echo '</form>';
}

// Handle form submissions (add/update) in a separate function or hook
add_action( 'admin_init', 'my_bd_plugin_handle_form_submissions' );

/**
 * Handle form submissions for adding and updating items.
 */
function my_bd_plugin_handle_form_submissions(): void {
    // Check if we are on the correct page and form is submitted
	$page = $_GET['page'] ?? null;
	$page = htmlspecialchars((string)$page, ENT_QUOTES, 'UTF-8');
	$action = $_POST['action'] ?? null;
	$action = htmlspecialchars((string)$action, ENT_QUOTES, 'UTF-8');

    if ( 'my-crud-items' !== $page || ! in_array( $action, ['add_item', 'update_item'], true ) ) {
        return;
    }

    // Check nonce and user capability
    $nonce_action = ( 'add_item' === $action ) ? 'add_item' : 'update_item_' . filter_input( INPUT_POST, 'item_id', FILTER_SANITIZE_NUMBER_INT );
    $nonce = filter_input( INPUT_POST, 'my_bd_nonce', FILTER_SANITIZE_STRING );

    if ( ! isset( $nonce ) || ! wp_verify_nonce( $nonce, $nonce_action ) || ! current_user_can( 'manage_options' ) ) {
        // Nonce or capability check failed
        wp_die( esc_html__( 'Security check failed.', 'my-crud-plugin' ) );
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'my_bd_items';

    $name = filter_input( INPUT_POST, 'item_name', FILTER_SANITIZE_STRING );
    $description = filter_input( INPUT_POST, 'item_description', FILTER_SANITIZE_STRING ); // Or wp_kses_post for rich text

    // Basic validation
    if ( empty( $name ) ) {
        // Redirect back with an error message
        $redirect_url = admin_url( 'admin.php?page=my-crud-items' );
        if ( 'update_item' === $action ) {
             $redirect_url = admin_url( 'admin.php?page=my-crud-items&action=edit&item_id=' . absint( filter_input( INPUT_POST, 'item_id', FILTER_SANITIZE_NUMBER_INT ) ) );
        }
        // Use WordPress Settings API transients for notices
        set_transient( 'my_bd_notice', ['type' => 'error', 'message' => __( 'Name cannot be empty.', 'my-crud-plugin' )], 30 );
        wp_redirect( $redirect_url );
        exit;
    }

    $data = [
        'name'        => sanitize_text_field( $name ),
        'description' => sanitize_textarea_field( $description ), // Use appropriate sanitization
    ];
    $format = ['%s', '%s'];

    if ( 'add_item' === $action ) {
        // CREATE operation
        $wpdb->insert(
            $table_name,
            $data,
            $format
        );
        $message = __( 'Item added successfully.', 'my-crud-plugin' );

    } elseif ( 'update_item' === $action ) {
        // UPDATE operation
        $item_id = absint( filter_input( INPUT_POST, 'item_id', FILTER_SANITIZE_NUMBER_INT ) );
        if ( $item_id > 0 ) {
             $wpdb->update(
                $table_name,
                $data,
                [ 'id' => $item_id ],
                $format,
                [ '%d' ] // Where format
            );
            $message = __( 'Item updated successfully.', 'my-crud-plugin' );
        } else {
             // Invalid item ID
            set_transient( 'my_bd_notice', ['type' => 'error', 'message' => __( 'Invalid item ID for update.', 'my-crud-plugin' )], 30 );
            wp_redirect( admin_url( 'admin.php?page=my-crud-items' ) );
            exit;
        }
    }

    if ( $wpdb->last_error ) {
         error_log( 'My CRUD Plugin DB Error: ' . $wpdb->last_error );
         $message = __( 'Database error occurred.', 'my-crud-plugin' );
         set_transient( 'my_bd_notice', ['type' => 'error', 'message' => $message], 30 );
    } else {
         set_transient( 'my_bd_notice', ['type' => 'success', 'message' => $message], 30 );
    }

    // Redirect back to the list page
    wp_redirect( admin_url( 'admin.php?page=my-crud-items' ) );
    exit;
}

// Display admin notices (e.g., for success/error messages after redirect)
add_action( 'admin_notices', 'my_bd_plugin_admin_notices' );

/**
 * Display admin notices stored in transients.
 */
function my_bd_plugin_admin_notices(): void {
    $notice = get_transient( 'my_bd_notice' );
    if ( $notice && is_array( $notice ) ) {
        echo '<div class="notice notice-' . esc_attr( $notice['type'] ) . ' is-dismissible"><p>' . esc_html( $notice['message'] ) . '</p></div>';
        delete_transient( 'my_bd_notice' );
    }
}


/**
 * Display form to add a new item.
 */
function my_bd_plugin_add_item_page(): void {
    echo '<form method="post" action="">';
    wp_nonce_field( 'add_item', 'my_bd_nonce' );
    echo '<input type="hidden" name="action" value="add_item">';

    echo '<table class="form-table">';
    echo '<tr><th><label for="item_name">' . esc_html__( 'Name', 'my-crud-plugin' ) . '</label></th><td>';
    echo '<input type="text" name="item_name" id="item_name" value="" class="regular-text" required></td></tr>';
    echo '<tr><th><label for="item_description">' . esc_html__( 'Description', 'my-crud-plugin' ) . '</label></th><td>';
    echo '<textarea name="item_description" id="item_description" rows="5" cols="50" class="large-text"></textarea></td></tr>';
    echo '</table>';

    submit_button( __( 'Add Item', 'my-crud-plugin' ) );

    echo '</form>';
}


// Add handler for delete action
add_action( 'admin_init', 'my_bd_plugin_handle_delete' );

/**
 * Handle delete item request.
 */
function my_bd_plugin_handle_delete(): void {
	$page = $_GET['page'] ?? null;
	$page = htmlspecialchars((string)$page, ENT_QUOTES, 'UTF-8');
	$action = $_GET['action'] ?? null;
	$action = htmlspecialchars((string)$action, ENT_QUOTES, 'UTF-8');
	$nonce = $_GET['_wpnonce'] ?? null;
	$nonce = htmlspecialchars((string)$nonce, ENT_QUOTES, 'UTF-8');
    $item_id = filter_input( INPUT_GET, 'item_id', FILTER_SANITIZE_NUMBER_INT );

    if ( 'my-crud-items' !== $page || 'delete' !== $action || ! $item_id || ! $nonce ) {
        return;
    }

    // Check nonce and user capability
    if ( ! wp_verify_nonce( $nonce, 'delete_item_' . $item_id ) || ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Security check failed.', 'my-crud-plugin' ) );
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'my_bd_items';

    // DELETE operation
    $deleted = $wpdb->delete(
        $table_name,
        [ 'id' => absint( $item_id ) ],
        [ '%d' ]
    );

    if ( false === $deleted ) {
        error_log( 'My CRUD Plugin DB Error: ' . $wpdb->last_error );
        set_transient( 'my_bd_notice', ['type' => 'error', 'message' => __( 'Error deleting item.', 'my-crud-plugin' )], 30 );
    } else {
        set_transient( 'my_bd_notice', ['type' => 'success', 'message' => __( 'Item deleted successfully.', 'my-crud-plugin' )], 30 );
    }

    // Redirect back to the list page
    wp_redirect( admin_url( 'admin.php?page=my-crud-items' ) );
    exit;
}