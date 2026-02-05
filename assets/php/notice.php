<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function custom_global_banner() {
    if ( is_admin() ) return;
    ?>
    <div id="custom-notice">
        <div class="notice-text">
            🔬 VeryDerm – Innovative dermatological care for healthy, long-lasting skin.
        </div>
    </div>
    <?php
}
add_action('wp_body_open', 'custom_global_banner');