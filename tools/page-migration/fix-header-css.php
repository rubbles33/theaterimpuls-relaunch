<?php
if ( get_stylesheet() !== 'twentytwentyfive' ) {
    WP_CLI::error( 'Unexpected theme.' );
}
$styles = get_post( 7 );
$data = json_decode( $styles->post_content, true );
$css = trim( $data['styles']['css'] ?? '' );
if ( ! str_contains( $css, '.tip-header' ) ) {
    WP_CLI::error( 'Expected header CSS not found in global styles.' );
}
$existing = trim( wp_get_custom_css( 'twentytwentyfive' ) );
if ( $existing !== '' ) {
    WP_CLI::error( 'Existing custom CSS requires manual reconciliation.' );
}
$result = wp_update_custom_css_post( $css, array( 'stylesheet' => 'twentytwentyfive' ) );
if ( is_wp_error( $result ) ) {
    WP_CLI::error( $result->get_error_message() );
}
unset( $data['styles']['css'] );
$style_result = wp_update_post( wp_slash( array( 'ID' => 7, 'post_content' => wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ) ), true );
if ( is_wp_error( $style_result ) ) {
    WP_CLI::error( $style_result->get_error_message() );
}
WP_CLI::success( 'Header CSS moved to WordPress additional CSS.' );
