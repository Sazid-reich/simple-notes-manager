<?php

class SNM_Handler {

    public static function handle_form() {
        if ( ! isset( $_POST['snm_submit_note'] ) ) {
            return;
        }

        if ( ! wp_verify_nonce( $_POST['snm_nonce'], 'snm_add_note' ) ) {
            return;
        }

        $title = sanitize_text_field( $_POST['snm_title'] );
        $description = wp_kses_post( $_POST['snm_description'] );

        if ( empty( $title ) || empty( $description ) ) {
            return;
        }

        SNM_DB::insert_note( $title, $description );
    }
}
