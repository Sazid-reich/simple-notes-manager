<?php
SNM_Handler::handle_form();
?>

<div class="wrap">
    <h1>Add New Note</h1>

    <form method="post">
        <?php wp_nonce_field( 'snm_add_note', 'snm_nonce' ); ?>

        <table class="form-table">
            <tr>
                <th>Note Title</th>
                <td><input type="text" name="snm_title" class="regular-text" required></td>
            </tr>
            <tr>
                <th>Note Description</th>
                <td><textarea name="snm_description" rows="5" class="large-text" required></textarea></td>
            </tr>
        </table>

        <p>
            <input type="submit" name="snm_submit_note" class="button button-primary" value="Save Note">
        </p>
    </form>
</div>
