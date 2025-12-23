<?php

class SNM_DB {

    public static function create_table() {
        global $wpdb;

        $table_name = $wpdb->prefix . 'simple_notes';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            title text NOT NULL,
            description text NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }

    public static function insert_note( $title, $description ) {
        global $wpdb;

        $wpdb->insert(
            $wpdb->prefix . 'simple_notes',
            array(
                'title' => $title,
                'description' => $description,
            ),
            array( '%s', '%s' )
        );
    }

    public static function get_notes() {
        global $wpdb;
        return $wpdb->get_results(
            "SELECT * FROM {$wpdb->prefix}simple_notes ORDER BY created_at DESC"
        );
    }
}
