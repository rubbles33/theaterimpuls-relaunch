<?php
// One-off Stage header conversion using WordPress navigation and template-part blocks.
if ( get_stylesheet() !== 'twentytwentyfive' || get_option( 'blog_public' ) !== '0' ) {
    WP_CLI::error( 'Unexpected Stage theme or indexing setting.' );
}
if ( ! wp_attachment_is_image( 2827 ) || ! get_post( 4 ) || get_post( 4 )->post_type !== 'wp_navigation' ) {
    WP_CLI::error( 'Expected migrated logo or navigation record missing.' );
}
if ( get_posts( array( 'post_type' => 'wp_template_part', 'name' => 'header', 'posts_per_page' => 1 ) ) ) {
    WP_CLI::error( 'A custom header template part already exists.' );
}

$items = array(
    array( 'Über uns', 'https://theaterimpuls.de/ueber-uns/', array(
        array( 'Leitbild', 'https://theaterimpuls.de/?page_id=236/#leitbild' ),
        array( 'Team', 'https://theaterimpuls.de/?page_id=236/#team' ),
        array( 'Wirkung', 'https://theaterimpuls.de/?page_id=236/#wirkung' ),
        array( 'Geschichte', 'https://theaterimpuls.de/?page_id=236/#geschichte' ),
        array( 'Transparenz', 'https://theaterimpuls.de/?page_id=236/#transparenz' ),
        array( 'Fachbeiträge', 'https://theaterimpuls.de/?page_id=236/#fachbeitraege' ),
    ) ),
    array( 'Projekte', 'https://theaterimpuls.de/projekte/', array(
        array( 'Aktuelle Projekte', 'https://theaterimpuls.de/?page_id=306/#aktuelleprojekte' ),
        array( 'Ferienprojekte', 'https://theaterimpuls.de/?page_id=306/#ferienprojekte' ),
        array( 'Forumtheater', 'https://theaterimpuls.de/?page_id=306/#forumtheater' ),
        array( 'Archiv', 'https://theaterimpuls.de/?page_id=306/#archiv' ),
        array( 'Presseartikel', 'https://theaterimpuls.de/?page_id=306/#presse' ),
        array( 'Videos', 'https://theaterimpuls.de/?page_id=306/#video' ),
    ) ),
    array( 'Spenden/Unterstützen', 'https://theaterimpuls.de/spenden-unterstuetzen/', array(
        array( 'Bußgelder', 'https://theaterimpuls.de/?page_id=1779/#bussgelder' ),
        array( 'Ehrenamtlich engagieren', 'https://theaterimpuls.de/?page_id=1779/#ehrenamtlich' ),
        array( 'Spenden statt Geschenke', 'https://theaterimpuls.de/?page_id=1779/#geschenke' ),
        array( 'Stiftungen', 'https://theaterimpuls.de/?page_id=1779/#stiftungen' ),
        array( 'Unternehmen engagieren sich', 'https://theaterimpuls.de/?page_id=1779/#unternehmen' ),
        array( 'Ihr Kontakt', 'https://theaterimpuls.de/?page_id=1779/#kontakt' ),
    ) ),
    array( 'Partner', 'https://stage.theaterimpuls.de/partner/', array(
        array( 'Förderer', 'https://stage.theaterimpuls.de/partner/#foerderer' ),
        array( 'Kooperationspartner', 'https://stage.theaterimpuls.de/partner/#kooperation' ),
        array( 'Schulen', 'https://stage.theaterimpuls.de/partner/#schulen' ),
        array( 'Jugendeinrichtungen', 'https://stage.theaterimpuls.de/partner/#jugend' ),
    ) ),
    array( 'Praktika/Stellen', 'https://theaterimpuls.de/stellen/', array(
        array( 'Erfahrungsberichte', 'https://theaterimpuls.de/?page_id=310/#erfahrungsberichte' ),
    ) ),
);

$nav = '';
foreach ( $items as $item ) {
    $parent = array( 'label' => $item[0], 'url' => $item[1], 'kind' => 'custom', 'isTopLevelLink' => true );
    $nav .= '<!-- wp:navigation-submenu ' . wp_json_encode( $parent, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . " -->\n";
    foreach ( $item[2] as $child ) {
        $attrs = array( 'label' => $child[0], 'url' => $child[1], 'kind' => 'custom' );
        $nav .= '<!-- wp:navigation-link ' . wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . " /-->\n";
    }
    $nav .= "<!-- /wp:navigation-submenu -->\n";
}
$nav_result = wp_update_post( wp_slash( array( 'ID' => 4, 'post_content' => $nav ) ), true );
if ( is_wp_error( $nav_result ) ) {
    WP_CLI::error( $nav_result->get_error_message() );
}

$mods = get_theme_mods();
$mods['custom_logo'] = 2827;
update_option( 'theme_mods_twentytwentyfive', $mods );

$header = <<<'BLOCKS'
<!-- wp:group {"align":"full","className":"tip-header","style":{"position":{"type":"sticky","top":"0px"},"color":{"background":"#ffffff","text":"#333333"},"spacing":{"padding":{"top":"12px","bottom":"12px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull tip-header has-text-color has-background" style="color:#333333;background-color:#ffffff;padding-top:12px;padding-bottom:12px;position:sticky;top:0px">
<!-- wp:group {"align":"wide","className":"tip-header-inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide tip-header-inner">
<!-- wp:site-logo {"width":150,"shouldSyncIcon":false} /-->
<!-- wp:navigation {"ref":4,"overlayMenu":"mobile","icon":"menu","overlayBackgroundColor":"base","overlayTextColor":"contrast","layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
BLOCKS;
$header_id = wp_insert_post( wp_slash( array(
    'post_type'    => 'wp_template_part',
    'post_title'   => 'Header',
    'post_name'    => 'header',
    'post_status'  => 'publish',
    'post_content' => $header,
    'post_author'  => 1,
) ), true );
if ( is_wp_error( $header_id ) ) {
    WP_CLI::error( $header_id->get_error_message() );
}
wp_set_object_terms( $header_id, 'twentytwentyfive', 'wp_theme' );
wp_set_object_terms( $header_id, 'header', 'wp_template_part_area' );

$styles = get_post( 7 );
$data = json_decode( $styles->post_content, true );
$data['styles']['css'] = ( $data['styles']['css'] ?? '' ) . "\n.tip-header{z-index:1000;box-shadow:0 1px 5px rgba(0,0,0,.08)} .tip-header .wp-block-navigation-item__content:hover,.tip-header .wp-block-navigation-item__content:focus{color:#83c2df} .tip-header .wp-block-navigation__submenu-container{background:#83c2df;color:#fff} .tip-header .wp-block-navigation__submenu-container .wp-block-navigation-item__content:hover,.tip-header .wp-block-navigation__submenu-container .wp-block-navigation-item__content:focus{background:#fff;color:#428bad}@media(max-width:900px){.tip-header .wp-block-site-logo img{max-width:110px;height:auto}}";
$style_result = wp_update_post( wp_slash( array( 'ID' => 7, 'post_content' => wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ) ), true );
if ( is_wp_error( $style_result ) ) {
    WP_CLI::error( $style_result->get_error_message() );
}
WP_CLI::success( 'Header template part ' . $header_id . ', navigation and logo saved.' );
