<?php

class SNM_Admin_Menu {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'register_menu' ) );
        add_action( 'admin_post_snm_add_note', array( 'SNM_Handler', 'handle_form' ) );
    }

    public function register_menu() {
        add_menu_page(
            'Notes Manager',
            'Notes Manager',
            'manage_options',
            'snm-notes',
            array( $this, 'notes_list_page' ),
            'dashicons-welcome-write-blog'
        );

        add_submenu_page(
            'snm-notes',
            'Add New Note',
            'Add New Note',
            'manage_options',
            'snm-add-note',
            array( $this, 'add_note_page' )
        );
    }

    public function notes_list_page() {
        require SNM_PLUGIN_PATH . 'admin/notes-list-page.php';
    }

    public function add_note_page() {
        require SNM_PLUGIN_PATH . 'admin/add-note-page.php';
    }
}
