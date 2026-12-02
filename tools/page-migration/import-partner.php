<?php
// One-off, guarded import on the documented Stage WordPress installation.
if ( ! defined( 'ABSPATH' ) || ! function_exists( 'wp_insert_post' ) ) {
    exit( 1 );
}
$content_file = '/home/www/partner-migration-20261202/partner-blocks.html';
$content = file_get_contents( $content_file );
if ( false === $content || ! has_blocks( $content ) || strpos( $content, '[vc_' ) !== false || strpos( $content, '[us_' ) !== false ) {
    WP_CLI::error( 'Import content is missing or still contains builder shortcodes.' );
}
if ( get_page_by_path( 'partner' ) ) {
    WP_CLI::error( 'The Stage slug partner already exists.' );
}
if ( get_option( 'blog_public' ) !== '0' || get_stylesheet() !== 'twentytwentyfive' ) {
    WP_CLI::error( 'Stage settings do not match the migration plan.' );
}
$id = wp_insert_post(
    wp_slash( array(
        'post_type'    => 'page',
        'post_title'   => 'Partner',
        'post_name'    => 'partner',
        'post_status'  => 'publish',
        'post_content' => $content,
        'post_author'  => 1,
    ) ),
    true
);
if ( is_wp_error( $id ) ) {
    WP_CLI::error( $id->get_error_message() );
}
WP_CLI::success( 'Partner page created with ID ' . $id );
