<?php
$template = get_block_template( 'twentytwentyfive//header', 'wp_template_part' );
$nav = get_post( 4 );
$html = $template ? do_blocks( $template->content ) : '';
$styles = wp_get_global_stylesheet();
$result = array(
    'template_found'     => (bool) $template,
    'template_source'    => $template ? $template->source : null,
    'header_id'          => $template ? $template->wp_id : null,
    'logo_id'            => get_theme_mod( 'custom_logo' ),
    'logo_stage_url'     => str_contains( $html, 'stage.theaterimpuls.de/wp-content/uploads/' ),
    'home_stage_url'     => str_contains( $html, 'https://stage.theaterimpuls.de/' ),
    'navigation_items'   => $nav ? substr_count( $nav->post_content, '<!-- wp:navigation-link ' ) + substr_count( $nav->post_content, '<!-- wp:navigation-submenu ' ) : 0,
    'rendered_links'     => substr_count( $html, 'wp-block-navigation-item__content' ),
    'partner_stage_link' => str_contains( $html, 'stage.theaterimpuls.de/partner/' ),
    'sticky'             => str_contains( $html, 'position:sticky' ),
    'custom_css'         => str_contains( wp_get_custom_css( 'twentytwentyfive' ), '.tip-header' ),
    'stylesheet_length'  => strlen( $styles ),
    'html_start'         => substr( $html, 0, 650 ),
);
echo wp_json_encode( $result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "\n";
