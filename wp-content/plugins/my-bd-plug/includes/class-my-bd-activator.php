<?php

/**
 * Fired during plugin activation.
 *
 * @link       https://yourwebsite.com/
 * @since      1.0.0
 *
 * @package    MY_BD_Plugin
 * @subpackage MY_BD_Plugin/includes
 */

class MY_BD_Activator {

    /**
     * Create custom database table.
     *
     * @since    1.0.0
     */
    public static function activate(): void {
        global $wpdb;
        $table_name = $wpdb->prefix . 'my_bd_items';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            description text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );

        // Optional: Store DB version to manage future updates
        add_option( 'my_bd_db_version', MY_BD_DB_VERSION );
    }   
}


