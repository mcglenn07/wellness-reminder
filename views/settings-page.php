<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
?>

<div class="wrap">
    <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

    <form action="options.php" method="post">
        <?php
            settings_fields( 'wr_settings_group' );      // nonce + option group housekeeping
            do_settings_sections( 'wr_settings_page' );   // renders your water + global sections/fields
            submit_button( esc_html__( 'Save Settings', 'wellness-reminder' ) );
        ?>
    </form>
</div>