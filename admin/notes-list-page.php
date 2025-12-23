<?php
$notes = SNM_DB::get_notes();
?>

<div class="wrap">
    <h1>Notes List</h1>

    <table class="widefat fixed striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Date Created</th>
            </tr>
        </thead>
        <tbody>
            <?php if ( $notes ) : ?>
                <?php foreach ( $notes as $note ) : ?>
                    <tr>
                        <td><?php echo esc_html( $note->id ); ?></td>
                        <td><?php echo esc_html( $note->title ); ?></td>
                        <td><?php echo esc_html( $note->created_at ); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr><td colspan="3">No notes found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
