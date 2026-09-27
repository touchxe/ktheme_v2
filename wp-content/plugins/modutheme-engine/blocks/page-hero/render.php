<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

$post_id = ! empty( $block->context['postId'] ) ? absint( $block->context['postId'] ) : get_queried_object_id();
$page    = $post_id ? get_post( $post_id ) : get_queried_object();
if ( ! $page instanceof WP_Post || 'page' !== $page->post_type ) { return; }

$use_theme_settings = ! array_key_exists( 'useThemeSettings', $attributes ) || (bool) $attributes['useThemeSettings'];
$settings = function_exists( 'modutheme_page_hero_settings' )
    ? modutheme_page_hero_settings()
    : array(
        'enabled'       => true,
        'style'         => 'clean',
        'image_url'     => '',
        'youtube_url'   => '',
        'accent_color'  => '#3a64f5',
        'text_color'    => '#0e1320',
        'overlay_color' => '#0e1320',
    );
if ( ! $use_theme_settings ) {
    $settings = array(
        'enabled'       => ! array_key_exists( 'enabled', $attributes ) || (bool) $attributes['enabled'],
        'style'         => function_exists( 'modutheme_sanitize_page_hero_style' ) ? modutheme_sanitize_page_hero_style( (string) ( $attributes['style'] ?? 'clean' ) ) : 'clean',
        'image_url'     => esc_url_raw( (string) ( $attributes['imageUrl'] ?? '' ) ),
        'youtube_url'   => esc_url_raw( (string) ( $attributes['youtubeUrl'] ?? '' ) ),
        'accent_color'  => sanitize_hex_color( (string) ( $attributes['accentColor'] ?? '#3a64f5' ) ) ?: '#3a64f5',
        'text_color'    => sanitize_hex_color( (string) ( $attributes['textColor'] ?? '#0e1320' ) ) ?: '#0e1320',
        'overlay_color' => sanitize_hex_color( (string) ( $attributes['overlayColor'] ?? '#0e1320' ) ) ?: '#0e1320',
    );
}
if ( empty( $settings['enabled'] ) ) { return; }

if ( function_exists( 'modutheme_render_page_hero_markup' ) ) {
    echo modutheme_render_page_hero_markup( $page, $settings ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shared renderer escapes page and navigation data.
    return;
}

$title       = get_the_title( $page );
$description = trim( wp_strip_all_tags( (string) $page->post_excerpt ) );
echo '<section class="modu-page-hero modu-shared-page-hero modu-shared-page-hero--clean"><nav class="modu-breadcrumb" aria-label="' . esc_attr__( '현재 위치', 'modutheme-engine' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">HOME</a><span>/</span><strong>' . esc_html( $title ) . '</strong></nav><div class="modu-page-hero__body"><div><h1>' . esc_html( $title ) . '</h1>' . ( $description ? '<p>' . esc_html( $description ) . '</p>' : '' ) . '</div></div></section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- all dynamic values are escaped above.
