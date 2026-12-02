<?php
// One-off Stage layout adjustment for Twenty Twenty-Five and the Partner page.
if ( get_stylesheet() !== 'twentytwentyfive' || get_option( 'blog_public' ) !== '0' ) {
    WP_CLI::error( 'Unexpected Stage theme or indexing setting.' );
}
$styles = get_post( 7 );
if ( ! $styles || $styles->post_type !== 'wp_global_styles' || $styles->post_name !== 'wp-global-styles-twentytwentyfive' ) {
    WP_CLI::error( 'Expected global styles record not found.' );
}
$data = json_decode( $styles->post_content, true );
if ( ! is_array( $data ) ) {
    WP_CLI::error( 'Global styles JSON is invalid.' );
}
$data['settings']['layout'] = array(
    'contentSize' => '760px',
    'wideSize'    => '1200px',
);
$data['styles']['spacing']['padding']['left']  = 'clamp(20px, 3vw, 40px)';
$data['styles']['spacing']['padding']['right'] = 'clamp(20px, 3vw, 40px)';
$page = get_page_by_path( 'partner' );
if ( ! $page || $page->ID !== 3223 ) {
    WP_CLI::error( 'Expected Partner page not found.' );
}
$blocks = parse_blocks( $page->post_content );
$changed = 0;
foreach ( $blocks as &$block ) {
    if ( $block['blockName'] !== 'core/group' ) {
        continue;
    }
    $block['attrs']['align'] = 'wide';
    foreach ( $block['innerContent'] as &$fragment ) {
        if ( is_string( $fragment ) && str_contains( $fragment, 'class="wp-block-group"' ) ) {
            $fragment = preg_replace( '/class="wp-block-group"/', 'class="wp-block-group alignwide"', $fragment, 1 );
            break;
        }
    }
    unset( $fragment );
    ++$changed;
}
unset( $block );
if ( $changed !== 5 ) {
    WP_CLI::error( 'Unexpected number of top-level Partner groups: ' . $changed );
}
$style_json = wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
$style_result = wp_update_post( wp_slash( array( 'ID' => 7, 'post_content' => $style_json ) ), true );
if ( is_wp_error( $style_result ) ) {
    WP_CLI::error( $style_result->get_error_message() );
}
$page_result = wp_update_post( wp_slash( array( 'ID' => 3223, 'post_content' => serialize_blocks( $blocks ) ) ), true );
if ( is_wp_error( $page_result ) ) {
    WP_CLI::error( $page_result->get_error_message() );
}
WP_CLI::success( 'Global widths and five Partner sections updated.' );
