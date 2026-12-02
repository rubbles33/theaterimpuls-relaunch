<?php
$post = get_page_by_path( 'partner' );
if ( ! $post || $post->post_status !== 'publish' ) {
    WP_CLI::error( 'Partner page missing or not published.' );
}
$counts = array();
$walk = function ( $blocks ) use ( &$walk, &$counts ) {
    foreach ( $blocks as $block ) {
        $name = $block['blockName'];
        $counts[ $name ] = ( $counts[ $name ] ?? 0 ) + 1;
        $walk( $block['innerBlocks'] );
    }
};
$walk( parse_blocks( $post->post_content ) );
$html = apply_filters( 'the_content', $post->post_content );
$result = array(
    'id'               => $post->ID,
    'url'              => get_permalink( $post ),
    'blocks'           => $counts,
    'html_images'      => substr_count( $html, '<img ' ),
    'html_stage_images'=> substr_count( $html, 'stage.theaterimpuls.de/wp-content/uploads/' ),
    'builder_residue'  => preg_match( '/\[(vc_|us_)/', $html ) ? true : false,
    'intro_present'    => str_contains( $html, 'Nicht alleine im Backstage' ),
    'anchors'          => array_values( array_filter( array( 'foerderer', 'kooperation', 'schulen', 'jugend' ), fn ( $id ) => str_contains( $html, 'id="' . $id . '"' ) ) ),
    'wide_sections'    => count( array_filter( parse_blocks( $post->post_content ), fn ( $block ) => $block['blockName'] === 'core/group' && ( $block['attrs']['align'] ?? '' ) === 'wide' ) ),
    'layout'           => wp_get_global_settings( array( 'layout' ) ),
    'horizontal_padding' => array(
        'left'  => wp_get_global_styles( array( 'spacing', 'padding', 'left' ) ),
        'right' => wp_get_global_styles( array( 'spacing', 'padding', 'right' ) ),
    ),
);
echo wp_json_encode( $result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "\n";
