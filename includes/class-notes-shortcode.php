<?php

class SNM_Shortcode {

    public function __construct() {
        add_shortcode( 'simple_notes', array( $this, 'render_notes' ) );
    }

    public function render_notes() {
        $notes = SNM_DB::get_notes();

        if ( empty( $notes ) ) {
            return '<p>No notes available.</p>';
        }

        ob_start();

        foreach ( $notes as $note ) : ?>
            <div class="simple-note">
                <h3><?php echo esc_html( $note->title ); ?></h3>
                <p><?php echo wp_kses_post( $note->description ); ?></p>
            </div>
        <?php endforeach;

        return ob_get_clean();
    }
}
