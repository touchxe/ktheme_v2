<?php

if ( ! function_exists( 'modutheme_setup' ) ) {
	function modutheme_setup(): void {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'post-thumbnails' );
		add_editor_style( 'style.css' );

		register_block_pattern_category(
			'modu-theme-style1',
			array( 'label' => __( 'ModuTheme Style 1', 'modu-theme' ) )
		);

		register_nav_menus(
			array(
				'primary'          => __( 'Header Primary Menu', 'modu-theme' ),
				'utility'          => __( 'Header Utility Menu', 'modu-theme' ),
				'footer-worship'   => __( 'Footer Worship Menu', 'modu-theme' ),
				'footer-community' => __( 'Footer Community Menu', 'modu-theme' ),
				'footer-links'     => __( 'Footer Links Menu', 'modu-theme' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'modutheme_setup' );

function modutheme_register_pill_button_styles(): void {
    register_block_style( 'core/button', array( 'name' => 'modu-play-pill', 'label' => __( 'Play pill', 'modu-theme' ) ) );
    register_block_style( 'core/button', array( 'name' => 'modu-outline-pill', 'label' => __( 'Outline pill', 'modu-theme' ) ) );
}
add_action( 'init', 'modutheme_register_pill_button_styles' );

function modutheme_enqueue_pill_button_styles(): void {
    $path = get_theme_file_path( 'assets/css/button-styles.css' );
    wp_enqueue_style( 'modu-theme-button-styles', get_theme_file_uri( 'assets/css/button-styles.css' ), array( 'modu-theme-style' ), (string) filemtime( $path ) );
}
add_action( 'wp_enqueue_scripts', 'modutheme_enqueue_pill_button_styles', 20 );
add_action( 'enqueue_block_editor_assets', 'modutheme_enqueue_pill_button_styles', 20 );

function modutheme_register_content_types(): void {
	register_post_type(
		'modutheme_sermon',
		array(
			'labels'       => array(
				'name'          => __( 'Sermons', 'modu-theme' ),
				'singular_name' => __( 'Sermon', 'modu-theme' ),
				'add_new_item'  => __( 'Add Sermon', 'modu-theme' ),
				'edit_item'     => __( 'Edit Sermon', 'modu-theme' ),
				'all_items'     => __( 'All Sermons', 'modu-theme' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-video-alt3',
			'has_archive'  => 'sermons',
			'rewrite'      => array( 'slug' => 'sermons' ),
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
		)
	);

	register_taxonomy(
		'modutheme_sermon_series',
		array( 'modutheme_sermon' ),
		array(
			'labels'       => array(
				'name'          => __( 'Sermon Series', 'modu-theme' ),
				'singular_name' => __( 'Sermon Series', 'modu-theme' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'sermon-series' ),
		)
	);

	register_post_type(
		'modutheme_event',
		array(
			'labels'       => array(
				'name'          => __( 'Events', 'modu-theme' ),
				'singular_name' => __( 'Event', 'modu-theme' ),
				'add_new_item'  => __( 'Add Event', 'modu-theme' ),
				'edit_item'     => __( 'Edit Event', 'modu-theme' ),
				'all_items'     => __( 'All Events', 'modu-theme' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-calendar-alt',
			'has_archive'  => 'events',
			'rewrite'      => array( 'slug' => 'events' ),
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
		)
	);

	register_post_type(
		'modutheme_album',
		array(
			'labels'       => array(
				'name'          => __( 'Gallery Albums', 'modu-theme' ),
				'singular_name' => __( 'Gallery Album', 'modu-theme' ),
				'add_new_item'  => __( 'Add Album', 'modu-theme' ),
				'edit_item'     => __( 'Edit Album', 'modu-theme' ),
				'all_items'     => __( 'All Albums', 'modu-theme' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-format-gallery',
			'has_archive'  => 'albums',
			'rewrite'      => array( 'slug' => 'albums' ),
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
		)
	);
}
add_action( 'init', 'modutheme_register_content_types' );

function modutheme_register_page_layout_meta(): void {
	register_post_meta(
		'page',
		'_modu_full_width',
		array(
			'type'              => 'boolean',
			'single'            => true,
			'default'           => false,
			'show_in_rest'      => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
			'auth_callback'     => static function (): bool {
				return current_user_can( 'edit_pages' );
			},
		)
	);
}
add_action( 'init', 'modutheme_register_page_layout_meta' );

function modutheme_maybe_flush_rewrite_rules(): void {
	$version = wp_get_theme()->get( 'Version' );

	if ( get_option( 'modutheme_rewrite_version' ) === $version ) {
		return;
	}

	flush_rewrite_rules();
	update_option( 'modutheme_rewrite_version', $version );
}
add_action( 'init', 'modutheme_maybe_flush_rewrite_rules', 20 );

function modutheme_text( string $encoded ): string {
	$decoded = json_decode( '"' . $encoded . '"' );

	return is_string( $decoded ) ? $decoded : $encoded;
}

function modutheme_default_menu_items(): array {
	return array(
		array(
			'title'    => modutheme_text( '\uC608\uBC30 \uC548\uB0B4' ),
			'url'      => home_url( '/worship/' ),
			'children' => array(
				array( 'title' => modutheme_text( '\uC8FC\uC77C\uC608\uBC30' ), 'url' => home_url( '/sunday-worship/' ) ),
				array( 'title' => modutheme_text( '\uC218\uC694\uC608\uBC30' ), 'url' => home_url( '/wednesday-worship/' ) ),
				array( 'title' => modutheme_text( '\uC0C8\uBCBD\uAE30\uB3C4' ), 'url' => home_url( '/dawn-prayer/' ) ),
				array( 'title' => modutheme_text( '\uC8FC\uBCF4' ), 'url' => home_url( '/bulletin/' ) ),
			),
		),
		array(
			'title'    => modutheme_text( '\uACF5\uB3D9\uCCB4' ),
			'url'      => home_url( '/community/' ),
			'children' => array(
				array( 'title' => modutheme_text( '\uC0C8\uAC00\uC871' ), 'url' => home_url( '/newcomers/' ) ),
				array( 'title' => modutheme_text( '\uC18C\uADF8\uB8F9/\uAD6C\uC5ED' ), 'url' => home_url( '/small-groups/' ) ),
				array( 'title' => modutheme_text( '\uB2E4\uC74C\uC138\uB300' ), 'url' => home_url( '/next-generation/' ) ),
				array( 'title' => modutheme_text( '\uCCAD\uB144\uBD80' ), 'url' => home_url( '/youth-ministry/' ) ),
				array( 'title' => modutheme_text( '\uC7A5\uB144/\uC2DC\uB2C8\uC5B4' ), 'url' => home_url( '/senior-ministry/' ) ),
			),
		),
		array(
			'title'    => modutheme_text( '\uC591\uC721' ),
			'url'      => home_url( '/training/' ),
			'children' => array(
				array( 'title' => modutheme_text( '\uC0C8\uAC00\uC871 \uACFC\uC815' ), 'url' => home_url( '/new-family-course/' ) ),
				array( 'title' => modutheme_text( '\uC131\uACBD\uACF5\uBD80' ), 'url' => home_url( '/bible-study/' ) ),
				array( 'title' => modutheme_text( '\uC81C\uC790\uD6C8\uB828' ), 'url' => home_url( '/discipleship/' ) ),
				array( 'title' => modutheme_text( 'QT/\uBB35\uC0C1' ), 'url' => home_url( '/qt/' ) ),
			),
		),
		array(
			'title'    => modutheme_text( '\uC120\uAD50 & \uC12C\uAE40' ),
			'url'      => home_url( '/mission/' ),
			'children' => array(
				array( 'title' => modutheme_text( '\uC120\uAD50 \uC548\uB0B4' ), 'url' => home_url( '/mission/' ) ),
				array( 'title' => modutheme_text( '\uC12C\uAE40 \uC0AC\uC5ED' ), 'url' => home_url( '/serve/' ) ),
				array( 'title' => modutheme_text( '\uD6C4\uC6D0 \uC548\uB0B4' ), 'url' => home_url( '/support/' ) ),
			),
		),
		array(
			'title'    => modutheme_text( '\uBBF8\uB514\uC5B4' ),
			'url'      => home_url( '/media/' ),
			'children' => array(
				array( 'title' => modutheme_text( '\uC124\uAD50' ), 'url' => home_url( '/sermons/' ) ),
				array( 'title' => modutheme_text( '\uAD50\uD68C\uC18C\uC2DD' ), 'url' => home_url( '/news/' ) ),
				array( 'title' => modutheme_text( '\uAD50\uB2E8\uC18C\uC2DD' ), 'url' => home_url( '/denomination-news/' ) ),
				array( 'title' => modutheme_text( '\uD589\uC0AC\uC568\uBC94' ), 'url' => home_url( '/albums/' ) ),
				array( 'title' => modutheme_text( '\uC601\uC0C1' ), 'url' => home_url( '/videos/' ) ),
				array( 'title' => modutheme_text( '\uC790\uB8CC\uC2E4' ), 'url' => home_url( '/library/' ) ),
			),
		),
		array(
			'title'    => modutheme_text( '\uAD50\uD68C\uC18C\uAC1C' ),
			'url'      => home_url( '/about/' ),
			'children' => array(
				array( 'title' => modutheme_text( '\uBE44\uC804' ), 'url' => home_url( '/vision/' ) ),
				array( 'title' => modutheme_text( '\uC12C\uAE30\uB294 \uC0AC\uB78C\uB4E4' ), 'url' => home_url( '/people/' ) ),
				array( 'title' => modutheme_text( '\uAD50\uD68C\uC5F0\uD601' ), 'url' => home_url( '/history/' ) ),
				array( 'title' => modutheme_text( '\uC5F0\uAC04\uC77C\uC815' ), 'url' => home_url( '/annual-schedule/' ) ),
				array( 'title' => modutheme_text( '\uC624\uC2DC\uB294 \uAE38' ), 'url' => home_url( '/location/' ) ),
			),
		),
		array(
			'title'    => modutheme_text( '\uD589\uC815' ),
			'url'      => home_url( '/admin-guide/' ),
			'children' => array(
				array( 'title' => modutheme_text( '\uC628\uB77C\uC778 \uD5CC\uAE08' ), 'url' => home_url( '/giving/' ) ),
				array( 'title' => modutheme_text( '\uC99D\uBA85\uC11C \uBC1C\uAE09' ), 'url' => home_url( '/documents/' ) ),
				array( 'title' => modutheme_text( '\uC7A5\uC18C \uC0AC\uC6A9 \uC2E0\uCCAD' ), 'url' => home_url( '/facility-request/' ) ),
				array( 'title' => modutheme_text( '\uCC28\uB7C9 \uC0AC\uC6A9 \uC2E0\uCCAD' ), 'url' => home_url( '/vehicle-request/' ) ),
			),
		),
	);
}

function modutheme_default_utility_items(): array {
	return array(
		array( 'title' => modutheme_text( '\uC0C8\uAC00\uC871 \uB4F1\uB85D' ), 'url' => home_url( '/newcomers/' ) ),
		array( 'title' => modutheme_text( '\uC624\uC2DC\uB294 \uAE38' ), 'url' => home_url( '/location/' ) ),
		array( 'title' => modutheme_text( '\uC628\uB77C\uC778 \uD5CC\uAE08' ), 'url' => home_url( '/giving/' ) ),
		array( 'title' => modutheme_text( '\uB85C\uADF8\uC778' ), 'url' => home_url( '/wp-login.php' ) ),
	);
}

function modutheme_get_menu_object_for_location( string $theme_location, int $fallback_menu_id = 0 ) {
	$locations = get_nav_menu_locations();

	if ( ! empty( $locations[ $theme_location ] ) ) {
		$menu = wp_get_nav_menu_object( $locations[ $theme_location ] );
		if ( $menu ) {
			return $menu;
		}
	}

	if ( $fallback_menu_id > 0 ) {
		$menu = wp_get_nav_menu_object( $fallback_menu_id );
		if ( $menu ) {
			return $menu;
		}
	}

	return null;
}

function modutheme_get_menu_tree( string $theme_location, int $fallback_menu_id = 0, array $fallback_items = array() ): array {
	$menu = modutheme_get_menu_object_for_location( $theme_location, $fallback_menu_id );

	if ( ! $menu ) {
		return $fallback_items;
	}

	$items = wp_get_nav_menu_items(
		$menu,
		array(
			'update_post_term_cache' => false,
		)
	);

	if ( empty( $items ) || ! is_array( $items ) ) {
		return $fallback_items;
	}

	$nodes = array();
	foreach ( $items as $item ) {
		$id           = (int) $item->ID;
		$parent       = (int) $item->menu_item_parent;
		$nodes[ $id ] = array(
			'id'       => $id,
			'parent'   => $parent,
			'title'    => wp_strip_all_tags( $item->title ),
			'url'      => $item->url,
			'target'   => $item->target,
			'xfn'      => $item->xfn,
			'object_id' => isset( $item->object_id ) ? (int) $item->object_id : 0,
			'children' => array(),
		);
	}

	$tree = array();
	foreach ( $nodes as $id => &$node ) {
		if ( $node['parent'] > 0 && isset( $nodes[ $node['parent'] ] ) ) {
			$nodes[ $node['parent'] ]['children'][] = &$node;
		} else {
			$tree[] = &$node;
		}
	}
	unset( $node );

	return $tree;
}

function modutheme_normalize_menu_path( string $url ): string {
	$path = wp_parse_url( $url, PHP_URL_PATH );

	if ( ! is_string( $path ) || '' === $path ) {
		return '';
	}

	return user_trailingslashit( '/' . trim( rawurldecode( $path ), '/' ) );
}

function modutheme_current_menu_path(): string {
	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( (string) $_SERVER['REQUEST_URI'] ) : '';
	$path        = wp_parse_url( $request_uri, PHP_URL_PATH );

	if ( ! is_string( $path ) || '' === $path ) {
		return user_trailingslashit( '/' );
	}

	return user_trailingslashit( '/' . trim( rawurldecode( $path ), '/' ) );
}

function modutheme_is_menu_item_active( array $item ): bool {
	$object_id = isset( $item['object_id'] ) ? (int) $item['object_id'] : 0;

	if ( $object_id > 0 && get_queried_object_id() === $object_id ) {
		return true;
	}

	$url = isset( $item['url'] ) ? (string) $item['url'] : '';

	if ( '' === $url || '#' === $url ) {
		return false;
	}

	$item_path = modutheme_normalize_menu_path( $url );

	return '' !== $item_path && $item_path === modutheme_current_menu_path();
}

function modutheme_menu_link( array $item, string $class = '', bool $mark_active = false ): string {
	$title = isset( $item['title'] ) ? (string) $item['title'] : '';
	$url   = isset( $item['url'] ) ? (string) $item['url'] : '#';
	$attrs = array(
		'href' => esc_url( $url ),
	);
	$is_active = $mark_active && modutheme_is_menu_item_active( $item );
	$classes   = array_filter( array( $class, $is_active ? 'is-active' : '' ) );

	if ( ! empty( $classes ) ) {
		$attrs['class'] = implode( ' ', $classes );
	}

	if ( $is_active ) {
		$attrs['aria-current'] = 'page';
	}

	if ( ! empty( $item['target'] ) ) {
		$attrs['target'] = esc_attr( $item['target'] );
	}

	if ( ! empty( $item['xfn'] ) ) {
		$attrs['rel'] = esc_attr( $item['xfn'] );
	}

	$attr_html = '';
	foreach ( $attrs as $name => $value ) {
		$attr_html .= ' ' . esc_attr( $name ) . '="' . $value . '"';
	}

	return '<a' . $attr_html . '>' . esc_html( $title ) . '</a>';
}

function modutheme_render_utility_menu(): string {
	$items = modutheme_get_menu_tree( 'utility', 0, modutheme_default_utility_items() );

	if ( empty( $items ) ) {
		return '';
	}

	$html = '<nav class="modu-utility-nav" aria-label="' . esc_attr__( '?ÅÎã® Î©îÎâ¥', 'modu-theme' ) . '">';
	foreach ( $items as $item ) {
		$html .= modutheme_menu_link( $item );
	}
	$html .= '</nav>';

	return $html;
}

function modutheme_render_primary_menu(): string {
	$items = modutheme_get_menu_tree( 'primary', 9, modutheme_default_menu_items() );

	if ( empty( $items ) ) {
		return '';
	}

	$total = count( $items );
	$html  = '<nav class="modu-nav" aria-label="' . esc_attr__( 'Ï£ºÏöî Î©îÎâ¥', 'modu-theme' ) . '"><ul class="modu-nav__list">';

	foreach ( array_values( $items ) as $index => $item ) {
		$children       = ! empty( $item['children'] ) && is_array( $item['children'] ) ? $item['children'] : array();
		$dropdown_class = 'modu-nav__dropdown' . ( $index === $total - 1 ? ' modu-nav__dropdown--right' : '' );
		$is_active      = modutheme_is_menu_item_active( $item );

		foreach ( $children as $child ) {
			if ( modutheme_is_menu_item_active( $child ) ) {
				$is_active = true;
				break;
			}
		}

		$html .= '<li class="modu-nav__item' . ( $is_active ? ' is-active' : '' ) . '">';
		$html .= '<a class="modu-nav__link" href="' . esc_url( (string) $item['url'] ) . '"><span>' . esc_html( (string) $item['title'] ) . '</span>';
		if ( false !== strpos( (string) $item['url'], '/worship' ) ) {
			$html .= '<span class="modu-nav-live">LIVE</span>';
		}
		$html .= '</a>';

		if ( ! empty( $children ) ) {
		$html .= '<div class="' . esc_attr( $dropdown_class ) . '">';
			foreach ( $children as $child ) {
				$html .= modutheme_menu_link( $child, '', true );
			}
			$html .= '</div>';
		}

		$html .= '</li>';
	}

	$html .= '</ul></nav>';

	return $html;
}

function modutheme_render_mega_menu(): string {
	$items = modutheme_get_menu_tree( 'primary', 9, modutheme_default_menu_items() );

	if ( empty( $items ) ) {
		return '';
	}

	$html  = '<div class="modu-mega-menu" id="modu-mega-menu" aria-hidden="true">';
	$html .= '<div class="modu-container modu-mega-menu__inner">';
	$html .= '<div class="modu-mega-menu__head"><strong>' . esc_html__( '?ÑÏ≤¥ Î©îÎâ¥', 'modu-theme' ) . '</strong><span>' . esc_html__( 'Í∞Ä?âÍµê?åÏùò ?àÎ∞∞, Í≥µÎèôÏ≤? ?ëÏú°Í≥??âÏ†ï ?àÎÇ¥Î•??úÍ≥≥?êÏÑú ?ïÏù∏?òÏÑ∏??', 'modu-theme' ) . '</span></div>';
	$html .= '<div class="modu-mega-menu__grid">';

	foreach ( $items as $item ) {
		$html .= '<section><h3>' . modutheme_menu_link( $item ) . '</h3>';
		if ( ! empty( $item['children'] ) && is_array( $item['children'] ) ) {
			foreach ( $item['children'] as $child ) {
				$html .= modutheme_menu_link( $child );
			}
		}
		$html .= '</section>';
	}

	$html .= '</div></div></div>';

	return $html;
}

function modutheme_compact_shortcode_html( string $html ): string {
	$html = preg_replace( '/>\s+</', '><', trim( $html ) );

	return str_replace( array( "\r", "\n", "\t" ), '', is_string( $html ) ? $html : '' );
}

function modutheme_render_header_shortcode(): string {
	ob_start();
	?>
	<div class="modu-topbar">
		<div class="modu-container modu-topbar__inner">
			<div><span class="modu-dot"></span><?php echo esc_html__( 'Ï£ºÏùº?àÎ∞∞ ¬∑ ?§Ï†Ñ 11:00 Î≥∏Îãπ', 'modu-theme' ); ?></div>
			<?php echo modutheme_render_utility_menu(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>

	<div class="modu-header">
		<div class="modu-container modu-header__inner">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="modu-brand modu-brand--mark-only" aria-label="<?php echo esc_attr__( 'Í∞Ä?âÍµê????', 'modu-theme' ); ?>">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logos/hanbit-book-light-color.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Í∞Ä?âÍµê??', 'modu-theme' ); ?>" />
			</a>

			<?php echo modutheme_render_primary_menu(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

			<div class="modu-header__actions">
				<button class="modu-icon-button" type="button" aria-label="<?php echo esc_attr__( 'Í≤Ä???¥Í∏∞', 'modu-theme' ); ?>" aria-controls="modu-header-search" aria-expanded="false" data-modu-search-toggle>
					<svg class="modu-icon modu-icon--sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
				</button>
				<a class="modu-header-register" href="<?php echo esc_url( home_url( '/newcomers/' ) ); ?>"><?php echo esc_html__( '?àÍ?Ï°??±Î°ù', 'modu-theme' ); ?></a>
				<button class="modu-mega-toggle" type="button" aria-label="<?php echo esc_attr__( '?ÑÏ≤¥ Î©îÎâ¥ ?¥Í∏∞', 'modu-theme' ); ?>" aria-controls="modu-mega-menu" aria-expanded="false" data-modu-mega-toggle>
					<span></span><span></span><span></span>
				</button>
			</div>
		</div>

		<div class="modu-header-search" id="modu-header-search" aria-hidden="true">
			<div class="modu-container modu-header-search__inner">
				<form class="modu-header-search__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="screen-reader-text" for="modu-header-search-input"><?php echo esc_html__( 'Í≤Ä?âÏñ¥', 'modu-theme' ); ?></label>
					<input id="modu-header-search-input" type="search" name="s" placeholder="<?php echo esc_attr__( 'Í≤Ä?âÏñ¥Î•??ÖÎ†•?òÏÑ∏??', 'modu-theme' ); ?>" autocomplete="off" />
					<button type="submit">
						<svg class="modu-icon modu-icon--sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
						<span><?php echo esc_html__( 'Í≤Ä??', 'modu-theme' ); ?></span>
					</button>
				</form>
			</div>
		</div>

		<?php echo modutheme_render_mega_menu(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>

	<script>
	(function () {
		var header = document.querySelector('.modu-header');
		if (!header) return;
		var topbar = header.previousElementSibling && header.previousElementSibling.classList.contains('modu-topbar') ? header.previousElementSibling : null;
		var headerShell = topbar && header.parentElement !== document.body ? header.parentElement : null;
		if (headerShell) {
			headerShell.classList.add('modu-site-header-shell');
		}
		var button = header.querySelector('[data-modu-mega-toggle]');
		var panel = header.querySelector('#modu-mega-menu');
		var searchButton = header.querySelector('[data-modu-search-toggle]');
		var searchPanel = header.querySelector('#modu-header-search');
		var searchInput = header.querySelector('#modu-header-search-input');

		function setMegaMenu(open) {
			if (!button || !panel) return;
			if (open) setSearch(false);
			header.classList.toggle('is-mega-open', open);
			button.setAttribute('aria-expanded', open ? 'true' : 'false');
			button.setAttribute('aria-label', open ? '?ÑÏ≤¥ Î©îÎâ¥ ?´Í∏∞' : '?ÑÏ≤¥ Î©îÎâ¥ ?¥Í∏∞');
			panel.setAttribute('aria-hidden', open ? 'false' : 'true');
		}

		function setSearch(open) {
			if (!searchButton || !searchPanel) return;
			if (open) setMegaMenu(false);
			header.classList.toggle('is-search-open', open);
			searchButton.setAttribute('aria-expanded', open ? 'true' : 'false');
			searchButton.setAttribute('aria-label', open ? 'Í≤Ä???´Í∏∞' : 'Í≤Ä???¥Í∏∞');
			searchPanel.setAttribute('aria-hidden', open ? 'false' : 'true');
			if (open && searchInput) {
				window.setTimeout(function () {
					searchInput.focus();
				}, 80);
			}
		}

		if (button) {
			button.addEventListener('click', function () {
				setMegaMenu(!header.classList.contains('is-mega-open'));
			});
		}

		if (searchButton) {
			searchButton.addEventListener('click', function () {
				setSearch(!header.classList.contains('is-search-open'));
			});
		}

		document.addEventListener('click', function (event) {
			if (!header.contains(event.target)) {
				setMegaMenu(false);
				setSearch(false);
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				setMegaMenu(false);
				setSearch(false);
			}
		});

		function syncHeaderScroll() {
			var isScrolled = window.scrollY > 8;
			header.classList.toggle('is-scrolled', isScrolled);
			if (headerShell) {
				headerShell.classList.toggle('is-scrolled', isScrolled);
			}
		}

		syncHeaderScroll();
		window.addEventListener('scroll', syncHeaderScroll, { passive: true });
	})();
	</script>
	<?php
	return modutheme_compact_shortcode_html( (string) ob_get_clean() );
}
add_shortcode( 'modutheme_header', 'modutheme_render_header_shortcode' );
add_shortcode( 'modutheme_site_header', 'modutheme_render_header_shortcode' );

function modutheme_render_dynamic_template_part_block( string $block_content, array $block ): string {
	if ( 'core/html' !== ( $block['blockName'] ?? '' ) ) {
		return $block_content;
	}

	$inner_html = (string) ( $block['innerHTML'] ?? $block_content );

	if ( false !== strpos( $inner_html, 'data-modutheme-dynamic-header' ) ) {
		return modutheme_render_header_shortcode();
	}

	if ( false !== strpos( $inner_html, 'data-modutheme-dynamic-footer' ) ) {
		return modutheme_render_footer_shortcode();
	}

	return $block_content;
}
add_filter( 'render_block', 'modutheme_render_dynamic_template_part_block', 10, 2 );

function modutheme_footer_menu_html( string $theme_location, string $fallback_title, array $fallback_items ): string {
	$items = modutheme_get_menu_tree( $theme_location, 0, $fallback_items );
	if ( empty( $items ) ) {
		return '';
	}

	$menu  = modutheme_get_menu_object_for_location( $theme_location );
	$title = $menu ? $menu->name : $fallback_title;
	$html  = '<div><h4>' . esc_html( $title ) . '</h4><ul>';

	foreach ( $items as $item ) {
		$html .= '<li>' . modutheme_menu_link( $item ) . '</li>';
	}

	$html .= '</ul></div>';

	return $html;
}

function modutheme_has_assigned_menu( string $theme_location ): bool {
	$locations = get_nav_menu_locations();

	return ! empty( $locations[ $theme_location ] ) && (bool) wp_get_nav_menu_object( $locations[ $theme_location ] );
}

function modutheme_footer_primary_columns_html(): string {
	$items = modutheme_get_menu_tree( 'primary', 9, modutheme_default_menu_items() );
	if ( empty( $items ) ) {
		return '';
	}

	$html = '';
	foreach ( $items as $item ) {
		$children = ! empty( $item['children'] ) && is_array( $item['children'] ) ? $item['children'] : array();
		$links    = ! empty( $children ) ? $children : array( $item );

		$html .= '<div><h4>' . esc_html( (string) $item['title'] ) . '</h4><ul>';
		foreach ( $links as $link ) {
			$html .= '<li>' . modutheme_menu_link( $link ) . '</li>';
		}
		$html .= '</ul></div>';
	}

	return $html;
}

function modutheme_render_footer_shortcode(): string {
	$footer_worship = array_slice( modutheme_default_menu_items()[0]['children'], 0 );
	$footer_comm    = array_merge(
		array_slice( modutheme_default_menu_items()[1]['children'], 0, 3 ),
		array_slice( modutheme_default_menu_items()[2]['children'], 0, 2 )
	);
	$footer_links   = array(
		array( 'title' => modutheme_text( '\uAC1C\uC778\uC815\uBCF4\uCC98\uB9AC\uBC29\uCE68' ), 'url' => home_url( '/privacy-policy/' ) ),
		array( 'title' => modutheme_text( '\uC774\uBA54\uC77C \uBB34\uB2E8\uC218\uC9D1\uAC70\uBD80' ), 'url' => home_url( '/email-policy/' ) ),
	);
	$has_footer_menus = modutheme_has_assigned_menu( 'footer-worship' ) || modutheme_has_assigned_menu( 'footer-community' ) || modutheme_has_assigned_menu( 'footer-links' );

	ob_start();
	?>
	<div class="modu-footer">
		<div class="modu-container modu-footer__grid">
			<div class="modu-footer__brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="modu-brand modu-brand--mark-only" aria-label="<?php echo esc_attr__( 'Í∞Ä?âÍµê????', 'modu-theme' ); ?>">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logos/hanbit-book-light-white.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Í∞Ä?âÍµê??', 'modu-theme' ); ?>" />
				</a>
				<p><?php echo esc_html__( '?§Ïùå ?∏Î??Ä ?®Íªò ?àÎ∞∞?òÍ≥†, ÏßÄ??≥º ?ºÏÉÅ???¨Í∏∞??ÍµêÌöå?ÖÎãà??', 'modu-theme' ); ?></p>
			</div>

			<nav class="modu-footer-menu-grid" aria-label="<?php echo esc_attr__( '?∏ÌÑ∞ Ï£ºÏöî Î©îÎâ¥', 'modu-theme' ); ?>">
				<?php
				if ( $has_footer_menus ) {
					echo modutheme_footer_menu_html( 'footer-worship', modutheme_text( '\uC608\uBC30' ), $footer_worship ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo modutheme_footer_menu_html( 'footer-community', modutheme_text( '\uACF5\uB3D9\uCCB4/\uC591\uC721' ), $footer_comm ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo modutheme_footer_menu_html( 'footer-links', modutheme_text( '\uC815\uCC45' ), $footer_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				} else {
					echo modutheme_footer_primary_columns_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</nav>

			<div class="modu-footer__connect">
				<h4><?php echo esc_html__( 'Î∞îÎ°úÍ∞ÄÍ∏?', 'modu-theme' ); ?></h4>
				<details class="modu-family-dropdown">
					<summary>
						<span><?php echo esc_html__( '?®Î?Î¶??¨Ïù¥??', 'modu-theme' ); ?></span>
						<svg class="modu-icon modu-icon--sm modu-family-dropdown__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
					</summary>
					<div class="modu-family-dropdown__menu">
						<a href="#" target="_blank" rel="noopener"><?php echo esc_html__( '?Ä?úÏòà?òÍµê?•Î°ú??', 'modu-theme' ); ?></a>
						<a href="#" target="_blank" rel="noopener"><?php echo esc_html__( 'Ï¥ùÌöåÍµêÏú°?êÏõêÎ∂Ä', 'modu-theme' ); ?></a>
						<a href="#" target="_blank" rel="noopener"><?php echo esc_html__( '?úÍµ≠Í∏∞ÎèÖÍ≥µÎ≥¥', 'modu-theme' ); ?></a>
					</div>
				</details>
				<div class="modu-social-links" aria-label="<?php echo esc_attr__( 'Ï£ºÏöî SNS Î∞îÎ°úÍ∞ÄÍ∏?', 'modu-theme' ); ?>">
					<a href="#" aria-label="YouTube"><svg class="modu-icon modu-icon--sm" viewBox="0 0 24 24" fill="currentColor"><path d="M23 6.2s-.2-1.6-.9-2.3c-.9-.9-1.9-.9-2.3-1C16.6 2.5 12 2.5 12 2.5s-4.6 0-7.8.4c-.5 0-1.5.1-2.3 1-.7.7-.9 2.3-.9 2.3S.7 8 .7 9.9v1.7c0 1.9.3 3.7.3 3.7s.2 1.6.9 2.3c.9.9 2.1.9 2.6 1 1.9.2 8 .3 8 .3s4.6 0 7.8-.4c.5 0 1.5-.1 2.3-1 .7-.7.9-2.3.9-2.3s.3-1.9.3-3.7V9.9C23.3 8 23 6.2 23 6.2zM9.5 13.6V7.7l5.9 3z"/></svg></a>
					<a href="#" aria-label="Instagram"><svg class="modu-icon modu-icon--sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="4"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.5" fill="currentColor"/></svg></a>
					<a href="#" aria-label="Facebook"><svg class="modu-icon modu-icon--sm" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.5 2.9h-2.4v7A10 10 0 0 0 22 12z"/></svg></a>
				</div>
			</div>
		</div>

		<div class="modu-footer__bottom">
			<div class="modu-container modu-footer__bottom-inner">
				<p><?php echo esc_html__( '08512 ?úÏö∏?πÎ≥Ñ??Í∏àÏ≤úÍµ?Í∞Ä?∞ÎîîÏßÄ??Î°?168', 'modu-theme' ); ?></p>
				<p><?php echo esc_html__( 'TEL. 02-704-3300 ¬∑ FAX. 02-704-3301', 'modu-theme' ); ?></p>
				<a class="modu-footer-dev-link" href="<?php echo esc_url( home_url( '/design-library/' ) ); ?>">DEV ¬∑ Design Library</a>
				<p><?php echo esc_html__( '¬© 2026 GAPYEONG CHURCH. ALL RIGHTS RESERVED.', 'modu-theme' ); ?></p>
			</div>
		</div>
	</div>
	<?php
	return modutheme_compact_shortcode_html( (string) ob_get_clean() );
}
add_shortcode( 'modutheme_footer', 'modutheme_render_footer_shortcode' );

function modutheme_required_pages(): array {
	return array(
		array( 'title' => modutheme_text( '\uAD50\uD68C\uC18C\uAC1C' ), 'slug' => 'about', 'template' => 'page-about' ),
		array( 'title' => modutheme_text( '\uBE44\uC804' ), 'slug' => 'vision' ),
		array( 'title' => modutheme_text( '\uC12C\uAE30\uB294 \uC0AC\uB78C\uB4E4' ), 'slug' => 'people' ),
		array( 'title' => modutheme_text( '\uAD50\uD68C\uC5F0\uD601' ), 'slug' => 'history' ),
		array( 'title' => modutheme_text( '\uC5F0\uAC04\uC77C\uC815' ), 'slug' => 'annual-schedule' ),
		array( 'title' => modutheme_text( '\uC624\uC2DC\uB294 \uAE38' ), 'slug' => 'location' ),
		array( 'title' => modutheme_text( '\uC608\uBC30 \uC548\uB0B4' ), 'slug' => 'worship', 'template' => 'page-worship' ),
		array( 'title' => modutheme_text( '\uC8FC\uC77C\uC608\uBC30' ), 'slug' => 'sunday-worship', 'template' => 'page-sunday-worship' ),
		array( 'title' => modutheme_text( '\uC218\uC694\uC608\uBC30' ), 'slug' => 'wednesday-worship', 'template' => 'page-wednesday-worship' ),
		array( 'title' => modutheme_text( '\uC0C8\uBCBD\uAE30\uB3C4' ), 'slug' => 'dawn-prayer', 'template' => 'page-dawn-prayer' ),
		array( 'title' => modutheme_text( '\uC8FC\uBCF4' ), 'slug' => 'bulletin', 'template' => 'page-bulletin' ),
		array( 'title' => modutheme_text( '\uACF5\uB3D9\uCCB4' ), 'slug' => 'community', 'template' => 'page-community' ),
		array( 'title' => modutheme_text( '\uC0C8\uAC00\uC871' ), 'slug' => 'newcomers', 'template' => 'page-newcomers' ),
		array( 'title' => modutheme_text( '\uC18C\uADF8\uB8F9/\uAD6C\uC5ED' ), 'slug' => 'small-groups', 'template' => 'page-small-groups' ),
		array( 'title' => modutheme_text( '\uB2E4\uC74C\uC138\uB300' ), 'slug' => 'next-generation', 'template' => 'page-next-generation' ),
		array( 'title' => modutheme_text( '\uCCAD\uB144\uBD80' ), 'slug' => 'youth-ministry', 'template' => 'page-youth-ministry' ),
		array( 'title' => modutheme_text( '\uC7A5\uB144/\uC2DC\uB2C8\uC5B4' ), 'slug' => 'senior-ministry', 'template' => 'page-senior-ministry' ),
		array( 'title' => modutheme_text( '\uC591\uC721' ), 'slug' => 'training', 'template' => 'page-training' ),
		array( 'title' => modutheme_text( '\uC0C8\uAC00\uC871 \uACFC\uC815' ), 'slug' => 'new-family-course' ),
		array( 'title' => modutheme_text( '\uC131\uACBD\uACF5\uBD80' ), 'slug' => 'bible-study' ),
		array( 'title' => modutheme_text( '\uC81C\uC790\uD6C8\uB828' ), 'slug' => 'discipleship' ),
		array( 'title' => modutheme_text( 'QT/\uBB35\uC0C1' ), 'slug' => 'qt' ),
		array( 'title' => modutheme_text( '\uC120\uAD50 \uC548\uB0B4' ), 'slug' => 'mission' ),
		array( 'title' => modutheme_text( '\uC12C\uAE40 \uC0AC\uC5ED' ), 'slug' => 'serve' ),
		array( 'title' => modutheme_text( '\uD6C4\uC6D0 \uC548\uB0B4' ), 'slug' => 'support' ),
		array( 'title' => modutheme_text( '\uBBF8\uB514\uC5B4' ), 'slug' => 'media', 'template' => 'page-media' ),
		array( 'title' => modutheme_text( '\uAD50\uD68C\uC18C\uC2DD' ), 'slug' => 'news' ),
		array( 'title' => modutheme_text( '\uAD50\uB2E8\uC18C\uC2DD' ), 'slug' => 'denomination-news' ),
		array( 'title' => modutheme_text( '\uC601\uC0C1' ), 'slug' => 'videos' ),
		array( 'title' => modutheme_text( '\uC790\uB8CC\uC2E4' ), 'slug' => 'library', 'template' => 'page-library' ),
		array( 'title' => modutheme_text( '\uD589\uC815' ), 'slug' => 'admin-guide', 'template' => 'page-admin-guide' ),
		array( 'title' => modutheme_text( '\uC628\uB77C\uC778 \uD5CC\uAE08' ), 'slug' => 'giving' ),
		array( 'title' => modutheme_text( '\uC99D\uBA85\uC11C \uBC1C\uAE09' ), 'slug' => 'documents' ),
		array( 'title' => modutheme_text( '\uC7A5\uC18C \uC0AC\uC6A9 \uC2E0\uCCAD' ), 'slug' => 'facility-request' ),
		array( 'title' => modutheme_text( '\uCC28\uB7C9 \uC0AC\uC6A9 \uC2E0\uCCAD' ), 'slug' => 'vehicle-request' ),
		array( 'title' => modutheme_text( '\uBB38\uC758\uD558\uAE30' ), 'slug' => 'contact' ),
		array( 'title' => modutheme_text( '\uB514\uC790\uC778 \uB77C\uC774\uBE0C\uB7EC\uB9AC' ), 'slug' => 'design-library', 'template' => 'page-design-library' ),
		array( 'title' => modutheme_text( '\uB85C\uADF8\uC778' ), 'slug' => 'login' ),
		array( 'title' => modutheme_text( '\uD68C\uC6D0\uAC00\uC785' ), 'slug' => 'register' ),
		array( 'title' => modutheme_text( '\uAC1C\uC778\uC815\uBCF4\uCC98\uB9AC\uBC29\uCE68' ), 'slug' => 'privacy-policy' ),
		array( 'title' => modutheme_text( '\uC774\uBA54\uC77C \uBB34\uB2E8\uC218\uC9D1\uAC70\uBD80' ), 'slug' => 'email-policy' ),
	);
}

function modutheme_page_parent_map(): array {
	return array(
		'vision'             => 'about',
		'people'             => 'about',
		'history'            => 'about',
		'annual-schedule'    => 'about',
		'location'           => 'about',
		'sunday-worship'     => 'worship',
		'wednesday-worship'  => 'worship',
		'dawn-prayer'        => 'worship',
		'bulletin'           => 'worship',
		'newcomers'          => 'community',
		'small-groups'       => 'community',
		'next-generation'    => 'community',
		'youth-ministry'     => 'community',
		'senior-ministry'    => 'community',
		'new-family-course'  => 'training',
		'bible-study'        => 'training',
		'discipleship'       => 'training',
		'qt'                 => 'training',
		'serve'              => 'mission',
		'support'            => 'mission',
		'news'               => 'media',
		'denomination-news'  => 'media',
		'videos'             => 'media',
		'library'            => 'media',
		'giving'             => 'admin-guide',
		'documents'          => 'admin-guide',
		'facility-request'   => 'admin-guide',
		'vehicle-request'    => 'admin-guide',
		'contact'            => 'admin-guide',
	);
}

function modutheme_get_page_by_slug( string $slug ): ?WP_Post {
	global $wpdb;

	$page_id = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_name = %s AND post_status NOT IN ('trash','auto-draft') ORDER BY CASE WHEN post_status = 'publish' THEN 0 ELSE 1 END, ID ASC LIMIT 1",
			$slug
		)
	);

	if ( $page_id <= 0 ) {
		return null;
	}

	$page = get_post( $page_id );

	return $page instanceof WP_Post ? $page : null;
}

function modutheme_page_seed_content( string $title ): string {
	return '<!-- wp:paragraph {"className":"modu-empty"} -->' .
		'<p class="modu-empty">' . esc_html( $title . ' ' . modutheme_text( '\uCF58\uD150\uCE20\uB97C \uC900\uBE44\uD558\uACE0 \uC788\uC2B5\uB2C8\uB2E4.' ) ) . '</p>' .
		'<!-- /wp:paragraph -->';
}

function modutheme_ensure_required_pages(): void {
	if ( ! is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );
	if ( get_option( 'modutheme_required_pages_version' ) === $version ) {
		return;
	}

	foreach ( modutheme_required_pages() as $page ) {
		$existing = modutheme_get_page_by_slug( $page['slug'] );

		if ( ! $existing ) {
			$parent_id = 0;
			$parents   = modutheme_page_parent_map();

			if ( ! empty( $parents[ $page['slug'] ] ) ) {
				$parent = modutheme_get_page_by_slug( $parents[ $page['slug'] ] );
				if ( $parent instanceof WP_Post ) {
					$parent_id = (int) $parent->ID;
				}
			}

			$page_id = wp_insert_post(
				array(
					'post_title'   => $page['title'],
					'post_name'    => $page['slug'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_parent'  => $parent_id,
					'post_content' => modutheme_page_seed_content( $page['title'] ),
				),
				true
			);

			if ( is_wp_error( $page_id ) ) {
				continue;
			}
		} else {
			$page_id = (int) $existing->ID;
		}

		if ( ! empty( $page['template'] ) ) {
			$current_template = get_post_meta( $page_id, '_wp_page_template', true );
			if ( '' === $current_template || 'default' === $current_template ) {
				update_post_meta( $page_id, '_wp_page_template', $page['template'] );
			}
		}
	}

	update_option( 'modutheme_required_pages_version', $version );
}
add_action( 'admin_init', 'modutheme_ensure_required_pages' );

function modutheme_flat_child_page_slugs(): array {
	return array(
		'vision',
		'people',
		'history',
		'annual-schedule',
		'location',
		'sunday-worship',
		'wednesday-worship',
		'dawn-prayer',
		'bulletin',
		'newcomers',
		'small-groups',
		'next-generation',
		'youth-ministry',
		'senior-ministry',
		'new-family-course',
		'bible-study',
		'discipleship',
		'qt',
		'serve',
		'support',
		'news',
		'denomination-news',
		'videos',
		'library',
		'giving',
		'documents',
		'facility-request',
		'vehicle-request',
		'contact',
	);
}

function modutheme_use_flat_child_page_links( string $link, int $post_id ): string {
	$page = get_post( $post_id );

	if ( $page instanceof WP_Post && 'page' === $page->post_type && in_array( $page->post_name, modutheme_flat_child_page_slugs(), true ) ) {
		return home_url( user_trailingslashit( $page->post_name ) );
	}

	return $link;
}
add_filter( 'page_link', 'modutheme_use_flat_child_page_links', 10, 2 );

function modutheme_resolve_flat_child_page_request( array $query_vars ): array {
	if ( empty( $query_vars['pagename'] ) || ! is_string( $query_vars['pagename'] ) ) {
		return $query_vars;
	}

	$slug = trim( $query_vars['pagename'], '/' );
	if ( ! in_array( $slug, modutheme_flat_child_page_slugs(), true ) ) {
		return $query_vars;
	}

	$pages = get_posts(
		array(
			'name'           => $slug,
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( empty( $pages ) ) {
		return $query_vars;
	}

	$query_vars['page_id'] = (int) $pages[0];
	unset( $query_vars['pagename'] );

	return $query_vars;
}
add_filter( 'request', 'modutheme_resolve_flat_child_page_request' );

function modutheme_resolve_flat_child_page_parse_request( WP $wp ): void {
	$slug = trim( (string) $wp->request, '/' );

	if ( ! in_array( $slug, modutheme_flat_child_page_slugs(), true ) ) {
		return;
	}

	global $wpdb;
	$page_id = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_name = %s AND post_status IN ('publish','private') ORDER BY ID ASC LIMIT 1",
			$slug
		)
	);

	if ( $page_id <= 0 ) {
		return;
	}

	$wp->query_vars = array(
		'page_id' => $page_id,
	);
}
add_action( 'parse_request', 'modutheme_resolve_flat_child_page_parse_request', 1 );

function modutheme_keep_flat_child_page_canonical( $redirect_url, string $requested_url ) {
	$path = trim( (string) wp_parse_url( $requested_url, PHP_URL_PATH ), '/' );

	if ( in_array( $path, modutheme_flat_child_page_slugs(), true ) ) {
		return false;
	}

	return $redirect_url;
}
add_filter( 'redirect_canonical', 'modutheme_keep_flat_child_page_canonical', 10, 2 );

function modutheme_redirect_legacy_slugs(): void {
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );

	if ( 'worship-guide' === $path ) {
		wp_safe_redirect( home_url( '/worship/' ), 301 );
		exit;
	}

	if ( 'ministries' === $path ) {
		wp_safe_redirect( home_url( '/community/' ), 301 );
		exit;
	}

	$parts = array_values( array_filter( explode( '/', $path ) ) );
	if ( 2 === count( $parts ) ) {
		$legacy_parents = array( 'about', 'worship', 'community', 'training', 'media', 'admin-guide', 'mission' );
		$child_slug     = $parts[1];

		if ( in_array( $parts[0], $legacy_parents, true ) && in_array( $child_slug, modutheme_flat_child_page_slugs(), true ) ) {
			wp_safe_redirect( home_url( user_trailingslashit( $child_slug ) ), 301 );
			exit;
		}
	}
}
add_action( 'template_redirect', 'modutheme_redirect_legacy_slugs' );

function modutheme_page_sections(): array {
	return array(
		'about'       => array(
			'title'       => modutheme_text( '\uAD50\uD68C\uC18C\uAC1C' ),
			'description' => modutheme_text( '\uAD50\uD68C\uC758 \uC815\uCCB4\uC131, \uBE44\uC804, \uC0AC\uB78C\uB4E4\uACFC \uC5F0\uD601\uC744 \uC548\uB0B4\uD569\uB2C8\uB2E4.' ),
			'items'       => array(
				array( 'label' => modutheme_text( '\uAD50\uD68C\uC18C\uAC1C' ), 'slug' => 'about', 'description' => modutheme_text( '\uAC00\uD3C9\uAD50\uD68C\uC758 \uC0AC\uC5ED \uBC29\uD5A5\uACFC \uC18C\uAC1C\uB97C \uD655\uC778\uD558\uC138\uC694.' ) ),
				array( 'label' => modutheme_text( '\uBE44\uC804' ), 'slug' => 'vision', 'description' => modutheme_text( '\uAD50\uD68C\uAC00 \uD568\uAED8 \uD5A5\uD574\uAC00\uB294 \uBE44\uC804\uACFC \uAC00\uCE58\uB97C \uB098\uB215\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uC12C\uAE30\uB294 \uC0AC\uB78C\uB4E4' ), 'slug' => 'people', 'description' => modutheme_text( '\uAC00\uD3C9\uAD50\uD68C\uB97C \uC12C\uAE30\uB294 \uC0AC\uB78C\uB4E4\uC744 \uC18C\uAC1C\uD569\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uAD50\uD68C\uC5F0\uD601' ), 'slug' => 'history', 'description' => modutheme_text( '\uAC00\uD3C9\uAD50\uD68C\uAC00 \uAC78\uC5B4\uC628 \uC2DC\uAC04\uACFC \uAE30\uB85D\uC744 \uC815\uB9AC\uD588\uC2B5\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uC5F0\uAC04\uC77C\uC815' ), 'slug' => 'annual-schedule', 'description' => modutheme_text( '\uC62C\uD574\uC758 \uC8FC\uC694 \uC0AC\uC5ED\uACFC \uC77C\uC815\uC744 \uD55C\uB208\uC5D0 \uBCF4\uC138\uC694.' ) ),
				array( 'label' => modutheme_text( '\uC624\uC2DC\uB294 \uAE38' ), 'slug' => 'location', 'description' => modutheme_text( '\uC608\uBC30\uB2F9 \uC704\uCE58\uC640 \uBC29\uBB38 \uC548\uB0B4\uB97C \uD655\uC778\uD558\uC138\uC694.' ) ),
			),
		),
		'worship'     => array(
			'title'       => modutheme_text( '\uC608\uBC30 \uC548\uB0B4' ),
			'description' => modutheme_text( '\uC8FC\uC77C\uC608\uBC30\uBD80\uD130 \uC0C8\uBCBD\uAE30\uB3C4\uAE4C\uC9C0, \uD568\uAED8 \uC608\uBC30\uD558\uB294 \uC2DC\uAC04\uC744 \uC548\uB0B4\uD569\uB2C8\uB2E4.' ),
			'items'       => array(
				array( 'label' => modutheme_text( '\uC608\uBC30 \uC548\uB0B4' ), 'slug' => 'worship', 'description' => modutheme_text( '\uAC00\uD3C9\uAD50\uD68C\uC758 \uC608\uBC30 \uD750\uB984\uACFC \uC548\uB0B4\uB97C \uD655\uC778\uD558\uC138\uC694.' ) ),
				array( 'label' => modutheme_text( '\uC8FC\uC77C\uC608\uBC30' ), 'slug' => 'sunday-worship', 'description' => modutheme_text( '\uC8FC\uC77C\uC608\uBC30 \uC2DC\uAC04\uACFC \uC7A5\uC18C, \uC608\uBC30 \uC815\uBCF4\uB97C \uC548\uB0B4\uD569\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uC218\uC694\uC608\uBC30' ), 'slug' => 'wednesday-worship', 'description' => modutheme_text( '\uC218\uC694\uC608\uBC30\uC640 \uAE30\uB3C4\uD68C \uC548\uB0B4\uB97C \uD655\uC778\uD558\uC138\uC694.' ) ),
				array( 'label' => modutheme_text( '\uC0C8\uBCBD\uAE30\uB3C4' ), 'slug' => 'dawn-prayer', 'description' => modutheme_text( '\uD558\uB8E8\uB97C \uAE30\uB3C4\uB85C \uC5EC\uB294 \uC0C8\uBCBD\uAE30\uB3C4 \uC2DC\uAC04\uC744 \uC548\uB0B4\uD569\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uC8FC\uBCF4' ), 'slug' => 'bulletin', 'description' => modutheme_text( '\uC8FC\uAC04 \uC608\uBC30 \uC21C\uC11C\uC640 \uAD50\uD68C \uC18C\uC2DD\uC744 \uD655\uC778\uD558\uC138\uC694.' ) ),
			),
		),
		'community'   => array(
			'title'       => modutheme_text( '\uACF5\uB3D9\uCCB4' ),
			'description' => modutheme_text( '\uC0C8\uAC00\uC871, \uC18C\uADF8\uB8F9, \uB2E4\uC74C\uC138\uB300\uC640 \uCCAD\uB144\uBD80\uAC00 \uD568\uAED8 \uC790\uB77C\uAC00\uB294 \uACF5\uB3D9\uCCB4\uB97C \uC548\uB0B4\uD569\uB2C8\uB2E4.' ),
			'items'       => array(
				array( 'label' => modutheme_text( '\uACF5\uB3D9\uCCB4' ), 'slug' => 'community', 'description' => modutheme_text( '\uAC00\uD3C9\uAD50\uD68C\uC758 \uACF5\uB3D9\uCCB4 \uC0AC\uC5ED\uC744 \uD55C\uB208\uC5D0 \uBCF4\uC138\uC694.' ) ),
				array( 'label' => modutheme_text( '\uC0C8\uAC00\uC871' ), 'slug' => 'newcomers', 'description' => modutheme_text( '\uCC98\uC74C \uC624\uC2E0 \uBD84\uB4E4\uC744 \uC704\uD55C \uB4F1\uB85D\uACFC \uC815\uCC29 \uACFC\uC815\uC744 \uC548\uB0B4\uD569\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uC18C\uADF8\uB8F9/\uAD6C\uC5ED' ), 'slug' => 'small-groups', 'description' => modutheme_text( '\uC0B6\uC744 \uB098\uB204\uACE0 \uC11C\uB85C\uB97C \uB3CC\uBCF4\uB294 \uC18C\uADF8\uB8F9 \uACF5\uB3D9\uCCB4\uB97C \uC18C\uAC1C\uD569\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uB2E4\uC74C\uC138\uB300' ), 'slug' => 'next-generation', 'description' => modutheme_text( '\uC544\uC774\uB4E4\uACFC \uCCAD\uC18C\uB144\uC774 \uBCF5\uC74C \uC548\uC5D0\uC11C \uC790\uB77C\uAC00\uB294 \uC608\uBC30\uC640 \uAD50\uC721\uC744 \uC548\uB0B4\uD569\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uCCAD\uB144\uBD80' ), 'slug' => 'youth-ministry', 'description' => modutheme_text( '\uCCAD\uB144\uB4E4\uC774 \uBBFF\uC74C\uACFC \uC0B6\uC744 \uD568\uAED8 \uC138\uC6CC\uAC00\uB294 \uC790\uB9AC\uC785\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uC7A5\uB144/\uC2DC\uB2C8\uC5B4' ), 'slug' => 'senior-ministry', 'description' => modutheme_text( '\uC7A5\uB144\uACFC \uC2DC\uB2C8\uC5B4 \uC131\uB3C4\uB4E4\uC744 \uC704\uD55C \uC0AC\uC5ED\uACFC \uBAA8\uC784\uC744 \uC548\uB0B4\uD569\uB2C8\uB2E4.' ) ),
			),
		),
		'training'    => array(
			'title'       => modutheme_text( '\uC591\uC721' ),
			'description' => modutheme_text( '\uC0C8\uAC00\uC871 \uACFC\uC815\uBD80\uD130 \uC81C\uC790\uD6C8\uB828\uAE4C\uC9C0, \uBBFF\uC74C\uC758 \uC131\uC7A5\uC744 \uB3D5\uB294 \uC591\uC721 \uACFC\uC815\uC785\uB2C8\uB2E4.' ),
			'items'       => array(
				array( 'label' => modutheme_text( '\uC591\uC721' ), 'slug' => 'training', 'description' => modutheme_text( '\uC2E0\uC559\uC758 \uAE30\uCD08\uBD80\uD130 \uC131\uC7A5\uAE4C\uC9C0 \uD568\uAED8 \uAC78\uC5B4\uAC11\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uC0C8\uAC00\uC871 \uACFC\uC815' ), 'slug' => 'new-family-course', 'description' => modutheme_text( '\uAD50\uD68C\uB97C \uC774\uD574\uD558\uACE0 \uACF5\uB3D9\uCCB4\uC5D0 \uC815\uCC29\uD558\uB294 \uACFC\uC815\uC785\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uC131\uACBD\uACF5\uBD80' ), 'slug' => 'bible-study', 'description' => modutheme_text( '\uB9D0\uC500\uC744 \uAE4A\uC774 \uBC30\uC6B0\uACE0 \uC0B6\uC5D0 \uC801\uC6A9\uD558\uB294 \uACF5\uBD80\uC785\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uC81C\uC790\uD6C8\uB828' ), 'slug' => 'discipleship', 'description' => modutheme_text( '\uC608\uC218\uB2D8\uC758 \uC81C\uC790\uB85C \uC0B4\uC544\uAC00\uB3C4\uB85D \uB3D5\uB294 \uD6C8\uB828 \uACFC\uC815\uC785\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( 'QT/\uBB35\uC0C1' ), 'slug' => 'qt', 'description' => modutheme_text( '\uB9E4\uC77C \uB9D0\uC500\uC73C\uB85C \uD558\uB8E8\uB97C \uC5EC\uB294 \uBB35\uC0C1 \uC790\uB8CC\uC785\uB2C8\uB2E4.' ) ),
			),
		),
		'mission'     => array(
			'title'       => modutheme_text( '\uC120\uAD50 \uC548\uB0B4' ),
			'description' => modutheme_text( '\uAD6D\uB0B4\uC640 \uD574\uC678 \uC120\uAD50\uB97C \uD558\uB098\uC758 \uC120\uAD50 \uC548\uB0B4\uC5D0\uC11C \uD1B5\uD569\uD574 \uBCF4\uC5EC\uB4DC\uB9BD\uB2C8\uB2E4.' ),
			'items'       => array(
				array( 'label' => modutheme_text( '\uC120\uAD50 \uC548\uB0B4' ), 'slug' => 'mission', 'description' => modutheme_text( '\uAC00\uD3C9\uAD50\uD68C\uC758 \uC120\uAD50 \uBC29\uD5A5\uACFC \uD611\uB825 \uC0AC\uC5ED\uC744 \uC548\uB0B4\uD569\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uC12C\uAE40 \uC0AC\uC5ED' ), 'slug' => 'serve', 'description' => modutheme_text( '\uAD50\uD68C\uC640 \uC9C0\uC5ED\uC744 \uC12C\uAE30\uB294 \uC0AC\uC5ED\uC744 \uC18C\uAC1C\uD569\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uD6C4\uC6D0 \uC548\uB0B4' ), 'slug' => 'support', 'description' => modutheme_text( '\uC120\uAD50\uC640 \uC12C\uAE40\uC5D0 \uD568\uAED8\uD558\uB294 \uD6C4\uC6D0 \uBC29\uBC95\uC744 \uC548\uB0B4\uD569\uB2C8\uB2E4.' ) ),
			),
		),
		'media'       => array(
			'title'       => modutheme_text( '\uBBF8\uB514\uC5B4' ),
			'description' => modutheme_text( '\uAD50\uD68C\uC18C\uC2DD, \uAD50\uB2E8\uC18C\uC2DD, \uC124\uAD50, \uC601\uC0C1\uACFC \uC790\uB8CC\uB97C \uD55C\uACF3\uC5D0\uC11C \uBCF4\uC138\uC694.' ),
			'items'       => array(
				array( 'label' => modutheme_text( '\uBBF8\uB514\uC5B4' ), 'slug' => 'media', 'description' => modutheme_text( '\uAC00\uD3C9\uAD50\uD68C\uC758 \uC8FC\uC694 \uCF58\uD150\uCE20\uB97C \uBAA8\uC544 \uBCF4\uC138\uC694.' ) ),
				array( 'label' => modutheme_text( '\uAD50\uD68C\uC18C\uC2DD' ), 'slug' => 'news', 'description' => modutheme_text( '\uAD50\uD68C\uC758 \uC0C8\uB85C\uC6B4 \uC18C\uC2DD\uACFC \uACF5\uC9C0\uB97C \uC804\uD574\uB4DC\uB9BD\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uAD50\uB2E8\uC18C\uC2DD' ), 'slug' => 'denomination-news', 'description' => modutheme_text( '\uAD50\uB2E8\uC758 \uC8FC\uC694 \uC18C\uC2DD\uC744 \uD568\uAED8 \uD655\uC778\uD558\uC138\uC694.' ) ),
				array( 'label' => modutheme_text( '\uC124\uAD50' ), 'slug' => 'sermons', 'description' => modutheme_text( '\uC8FC\uC77C\uC608\uBC30\uC640 \uC8FC\uC694 \uC608\uBC30\uC758 \uB9D0\uC500\uC744 \uB2E4\uC2DC \uBCF4\uC138\uC694.' ) ),
				array( 'label' => modutheme_text( '\uD589\uC0AC\uC568\uBC94' ), 'slug' => 'albums', 'description' => modutheme_text( '\uAD50\uD68C \uD589\uC0AC\uC640 \uACF5\uB3D9\uCCB4\uC758 \uC7A5\uBA74\uC744 \uC0AC\uC9C4\uC73C\uB85C \uB098\uB215\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uC601\uC0C1' ), 'slug' => 'videos', 'description' => modutheme_text( '\uAD50\uD68C \uC0AC\uC5ED\uACFC \uC608\uBC30 \uC601\uC0C1\uC744 \uBAA8\uC544 \uBCF4\uC138\uC694.' ) ),
				array( 'label' => modutheme_text( '\uC790\uB8CC\uC2E4' ), 'slug' => 'library', 'description' => modutheme_text( '\uC0AC\uC5ED\uACFC \uC2E0\uC559\uC0DD\uD65C\uC5D0 \uD544\uC694\uD55C \uC790\uB8CC\uB97C \uC81C\uACF5\uD569\uB2C8\uB2E4.' ) ),
			),
		),
		'admin-guide' => array(
			'title'       => modutheme_text( '\uD589\uC815' ),
			'description' => modutheme_text( '\uD5CC\uAE08, \uC99D\uBA85\uC11C, \uACF5\uAC04\uACFC \uCC28\uB7C9 \uC2E0\uCCAD, \uBB38\uC758\uB97C \uC548\uB0B4\uD569\uB2C8\uB2E4.' ),
			'items'       => array(
				array( 'label' => modutheme_text( '\uD589\uC815' ), 'slug' => 'admin-guide', 'description' => modutheme_text( '\uAD50\uD68C \uD589\uC815 \uC0AC\uD56D\uACFC \uC8FC\uC694 \uC2E0\uCCAD \uCC3D\uAD6C\uB97C \uC548\uB0B4\uD569\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uC628\uB77C\uC778 \uD5CC\uAE08' ), 'slug' => 'giving', 'description' => modutheme_text( '\uC628\uB77C\uC778 \uD5CC\uAE08 \uBC29\uBC95\uACFC \uACC4\uC88C \uC815\uBCF4\uB97C \uC548\uB0B4\uD569\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uC99D\uBA85\uC11C \uBC1C\uAE09' ), 'slug' => 'documents', 'description' => modutheme_text( '\uAD50\uC801 \uBC0F \uD589\uC815 \uC99D\uBA85\uC11C \uBC1C\uAE09 \uC2E0\uCCAD\uC744 \uC548\uB0B4\uD569\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uC7A5\uC18C \uC0AC\uC6A9 \uC2E0\uCCAD' ), 'slug' => 'facility-request', 'description' => modutheme_text( '\uAD50\uD68C \uACF5\uAC04 \uC0AC\uC6A9 \uC2E0\uCCAD \uC808\uCC28\uB97C \uC548\uB0B4\uD569\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uCC28\uB7C9 \uC0AC\uC6A9 \uC2E0\uCCAD' ), 'slug' => 'vehicle-request', 'description' => modutheme_text( '\uAD50\uD68C \uCC28\uB7C9 \uC0AC\uC6A9 \uC2E0\uCCAD \uC548\uB0B4\uC785\uB2C8\uB2E4.' ) ),
				array( 'label' => modutheme_text( '\uBB38\uC758\uD558\uAE30' ), 'slug' => 'contact', 'description' => modutheme_text( '\uAD50\uD68C\uC5D0 \uD544\uC694\uD55C \uBB38\uC758\uB97C \uB0A8\uACA8\uC8FC\uC138\uC694.' ) ),
			),
		),
	);
}

function modutheme_find_page_section( string $slug ): ?array {
	foreach ( modutheme_page_sections() as $section_slug => $section ) {
		foreach ( $section['items'] as $item ) {
			if ( $slug === $item['slug'] ) {
				return array(
					'slug'    => $section_slug,
					'section' => $section,
					'item'    => $item,
				);
			}
		}
	}

	return null;
}

function modutheme_page_hero_style_options(): array {
	return array(
		'clean'    => __( 'Clean', 'modu-theme' ),
		'image'    => __( 'Image Background', 'modu-theme' ),
		'kenburns' => __( 'Ken Burns', 'modu-theme' ),
		'split'    => __( 'Split Right Visual', 'modu-theme' ),
		'video'    => __( 'Video Background', 'modu-theme' ),
	);
}

function modutheme_sanitize_page_hero_style( string $style ): string {
	return array_key_exists( $style, modutheme_page_hero_style_options() ) ? $style : 'clean';
}

function modutheme_sanitize_checkbox( $checked ): bool {
	return (bool) $checked;
}

function modutheme_page_hero_default_image(): string {
	return 'https://images.unsplash.com/photo-1507692049790-de58290a4334?auto=format&fit=crop&w=1600&q=80';
}

function modutheme_page_hero_settings(): array {
	$style      = modutheme_sanitize_page_hero_style( (string) get_theme_mod( 'modutheme_page_hero_style', 'clean' ) );
	$text_color = sanitize_hex_color( (string) get_theme_mod( 'modutheme_page_hero_text_color', '' ) );

	if ( ! $text_color ) {
		$text_color = in_array( $style, array( 'image', 'kenburns', 'video' ), true ) ? '#ffffff' : '#0e1320';
	}

	return array(
		'enabled'       => (bool) get_theme_mod( 'modutheme_page_hero_enabled', true ),
		'style'         => $style,
		'image_url'     => esc_url_raw( (string) get_theme_mod( 'modutheme_page_hero_image_url', modutheme_page_hero_default_image() ) ),
		'youtube_url'   => esc_url_raw( (string) get_theme_mod( 'modutheme_page_hero_youtube_url', '' ) ),
		'accent_color'  => sanitize_hex_color( (string) get_theme_mod( 'modutheme_page_hero_accent_color', '#3a64f5' ) ) ?: '#3a64f5',
		'text_color'    => $text_color,
		'overlay_color' => sanitize_hex_color( (string) get_theme_mod( 'modutheme_page_hero_overlay_color', '#0e1320' ) ) ?: '#0e1320',
	);
}

function modutheme_extract_youtube_id( string $url ): string {
	if ( '' === $url ) {
		return '';
	}

	$parts = wp_parse_url( $url );
	if ( empty( $parts['host'] ) ) {
		return '';
	}

	$host = strtolower( (string) $parts['host'] );
	$path = trim( (string) ( $parts['path'] ?? '' ), '/' );

	if ( false !== strpos( $host, 'youtu.be' ) ) {
		return sanitize_text_field( strtok( $path, '/' ) );
	}

	if ( false !== strpos( $host, 'youtube.com' ) ) {
		if ( 0 === strpos( $path, 'embed/' ) ) {
			return sanitize_text_field( substr( $path, 6 ) );
		}

		if ( ! empty( $parts['query'] ) ) {
			parse_str( $parts['query'], $query );
			if ( ! empty( $query['v'] ) && is_string( $query['v'] ) ) {
				return sanitize_text_field( $query['v'] );
			}
		}
	}

	return '';
}

function modutheme_render_page_hero_media( string $style, array $settings ): string {
	if ( 'clean' === $style || 'split' === $style ) {
		return '';
	}

	if ( 'video' === $style ) {
		$youtube_id = modutheme_extract_youtube_id( $settings['youtube_url'] );
		if ( '' !== $youtube_id ) {
			$src = add_query_arg(
				array(
					'autoplay'       => '1',
					'mute'           => '1',
					'controls'       => '0',
					'loop'           => '1',
					'playlist'       => $youtube_id,
					'playsinline'    => '1',
					'modestbranding' => '1',
					'rel'            => '0',
				),
				'https://www.youtube.com/embed/' . rawurlencode( $youtube_id )
			);

			return '<div class="modu-page-hero__media" aria-hidden="true"><iframe src="' . esc_url( $src ) . '" title="' . esc_attr__( 'Background video', 'modu-theme' ) . '" loading="lazy"></iframe></div>';
		}
	}

	$image_url = '' !== $settings['image_url'] ? $settings['image_url'] : modutheme_page_hero_default_image();

	return '<div class="modu-page-hero__media" aria-hidden="true"><img src="' . esc_url( $image_url ) . '" alt="" /></div>';
}

function modutheme_render_page_hero_visual( string $style, array $settings ): string {
	if ( 'split' !== $style ) {
		return '';
	}

	$image_url = '' !== $settings['image_url'] ? $settings['image_url'] : modutheme_page_hero_default_image();

	return '<div class="modu-page-hero__visual" aria-hidden="true">' .
		'<img src="' . esc_url( $image_url ) . '" alt="" />' .
		'<div class="modu-page-hero__side-card"><strong>' . esc_html__( 'Ï£ºÏùº ?àÎÇ¥', 'modu-theme' ) . '</strong><span>' . esc_html__( '1Î∂Ä 09:00 ¬∑ 2Î∂Ä 11:00', 'modu-theme' ) . '</span></div>' .
		'</div>';
}

function modutheme_render_page_hero_shortcode(): string {
	if ( ! is_page() ) {
		return '';
	}

	$settings = modutheme_page_hero_settings();
	if ( ! $settings['enabled'] ) {
		return '';
	}

	$page = get_queried_object();
	if ( ! $page instanceof WP_Post ) {
		return '';
	}

	$current_slug = $page->post_name;
	$match        = modutheme_find_page_section( $current_slug );
	$title        = get_the_title( $page );
	$description  = '';
	$tabs         = '';

	if ( null !== $match ) {
		$section     = $match['section'];
		$current     = $match['item'];
		$description = $current['description'] ?? $section['description'];

		$tab_links = array();
		foreach ( $section['items'] as $item ) {
			$is_active   = $current_slug === $item['slug'];
			$tab_links[] = sprintf(
				'<a class="%1$s" href="%2$s"%3$s>%4$s</a>',
				$is_active ? 'is-active' : '',
				esc_url( home_url( user_trailingslashit( $item['slug'] ) ) ),
				$is_active ? ' aria-current="page"' : '',
				esc_html( $item['label'] )
			);
		}

		$tabs = sprintf(
			'<nav class="modu-page-tabs" aria-label="%s">%s</nav>',
			esc_attr( $section['title'] . ' ?òÏúÑ Î©îÎâ¥' ),
			implode( '', $tab_links )
		);
	}

	$breadcrumb = '<a href="' . esc_url( home_url( '/' ) ) . '"><svg class="modu-icon modu-icon--xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 11l9-8 9 8M5 10v10h14V10"/></svg>HOME</a>';
	if ( null !== $match && $match['slug'] !== $current_slug ) {
		$breadcrumb .= '<span>/</span><a href="' . esc_url( home_url( user_trailingslashit( $match['slug'] ) ) ) . '">' . esc_html( $match['section']['title'] ) . '</a>';
	}
	$breadcrumb .= '<span>/</span><strong>' . esc_html( $title ) . '</strong>';

	$description_html = '' !== $description ? '<p>' . esc_html( $description ) . '</p>' : '';
	$style            = $settings['style'];
	$classes          = array(
		'modu-page-hero',
		'modu-shared-page-hero',
		'modu-shared-page-hero--' . $style,
	);
	$style_attr       = sprintf(
		'--modu-page-hero-accent:%1$s;--modu-page-hero-text:%2$s;--modu-page-hero-overlay:%3$s;',
		esc_attr( $settings['accent_color'] ),
		esc_attr( $settings['text_color'] ),
		esc_attr( $settings['overlay_color'] )
	);
	$media_html       = modutheme_render_page_hero_media( $style, $settings );
	$visual_html      = modutheme_render_page_hero_visual( $style, $settings );

	return '<section class="' . esc_attr( implode( ' ', $classes ) ) . '" style="' . esc_attr( $style_attr ) . '">' .
		$media_html .
		'<nav class="modu-breadcrumb" aria-label="' . esc_attr__( '?ÑÏû¨ ?ÑÏπò', 'modu-theme' ) . '">' . $breadcrumb . '</nav>' .
		'<div class="modu-page-hero__body"><div><h1>' . esc_html( $title ) . '</h1>' . $description_html . '</div>' . $visual_html . wp_kses_post( $tabs ) . '</div>' .
		'</section>';
}
add_shortcode( 'modutheme_page_hero', 'modutheme_render_page_hero_shortcode' );

function modutheme_component_icon( string $name, string $class = 'modu-icon modu-icon--sm', string $stroke_width = '1.8' ): string {
	$paths = array(
		'arrow-right' => '<path d="M5 12h14M13 5l7 7-7 7"/>',
		'map-pin'     => '<path d="M12 21s-7-4.5-7-11a7 7 0 1 1 14 0c0 6.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'phone'       => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.7.6 2.5a2 2 0 0 1-.5 2.1L8 9.5a16 16 0 0 0 6.5 6.5l1.2-1.2a2 2 0 0 1 2.1-.5c.8.3 1.6.5 2.5.6a2 2 0 0 1 1.7 2z"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . esc_attr( $stroke_width ) . '" aria-hidden="true">' . $paths[ $name ] . '</svg>';
}

function modutheme_component_section_head( array $args ): string {
	$id          = isset( $args['id'] ) ? (string) $args['id'] : '';
	$eyebrow     = isset( $args['eyebrow'] ) ? (string) $args['eyebrow'] : '';
	$title       = isset( $args['title'] ) ? (string) $args['title'] : '';
	$description = isset( $args['description'] ) ? (string) $args['description'] : '';
	$action      = isset( $args['action'] ) && is_array( $args['action'] ) ? $args['action'] : array();

	$html = '<div class="modu-origin-section-head"><div>';
	if ( '' !== $eyebrow ) {
		$html .= '<div class="modu-card-label">' . esc_html( $eyebrow ) . '</div>';
	}
	if ( '' !== $title ) {
		$html .= '<h2' . ( '' !== $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '>' . esc_html( $title ) . '</h2>';
	}
	if ( '' !== $description ) {
		$html .= '<p>' . esc_html( $description ) . '</p>';
	}
	$html .= '</div>';

	if ( ! empty( $action ) ) {
		$html .= '<div class="modu-component-action">' . modutheme_component_action_link( $action ) . '</div>';
	}

	return $html . '</div>';
}

function modutheme_component_action_link( array $args ): string {
	$label  = isset( $args['label'] ) ? (string) $args['label'] : '';
	$url    = isset( $args['url'] ) ? (string) $args['url'] : '#';
	$class  = isset( $args['class'] ) ? (string) $args['class'] : 'modu-origin-link';
	$target = ! empty( $args['external'] ) ? ' target="_blank" rel="noopener"' : '';
	$icon   = ! empty( $args['icon'] ) ? modutheme_component_icon( (string) $args['icon'], 'modu-icon modu-icon--xs', '2.4' ) : '';

	return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $url ) . '"' . $target . '>' . esc_html( $label ) . $icon . '</a>';
}

function modutheme_component_info_card( array $item ): string {
	return '<article class="modu-info-card">' .
		'<strong>' . esc_html( (string) ( $item['title'] ?? '' ) ) . '</strong>' .
		'<span>' . esc_html( (string) ( $item['description'] ?? '' ) ) . '</span>' .
		'</article>';
}

function modutheme_component_route_list( array $items ): string {
	$html = '<ul class="modu-location-route-list">';

	foreach ( $items as $item ) {
		$steps = isset( $item['steps'] ) && is_array( $item['steps'] ) ? $item['steps'] : array();
		$html .= '<li><strong>' . esc_html( (string) ( $item['title'] ?? '' ) ) . '</strong>';

		foreach ( $steps as $index => $step ) {
			if ( $index > 0 ) {
				$html .= '<i aria-hidden="true"></i>';
			}

			$is_last = $index === count( $steps ) - 1;
			$html   .= $is_last ? '<b>' . esc_html( (string) $step ) . '</b>' : '<span>' . esc_html( (string) $step ) . '</span>';
		}

		$html .= '</li>';
	}

	return $html . '</ul>';
}

function modutheme_component_tab_panels( array $args ): string {
	$prefix = isset( $args['id_prefix'] ) ? (string) $args['id_prefix'] : 'component-tab';
	$label  = isset( $args['label'] ) ? (string) $args['label'] : '';
	$tabs   = isset( $args['tabs'] ) && is_array( $args['tabs'] ) ? $args['tabs'] : array();

	$html = '<div class="modu-component-tabs" data-modu-component-tabs><div class="modu-location-tabs" role="tablist" aria-label="' . esc_attr( $label ) . '">';
	foreach ( $tabs as $index => $tab ) {
		$key       = (string) ( $tab['key'] ?? 'tab-' . $index );
		$is_active = 0 === $index;
		$html     .= '<button class="' . ( $is_active ? 'is-active' : '' ) . '" type="button" id="' . esc_attr( $prefix . '-tab-' . $key ) . '" role="tab" aria-selected="' . ( $is_active ? 'true' : 'false' ) . '" aria-controls="' . esc_attr( $prefix . '-panel-' . $key ) . '" data-modu-component-tab="' . esc_attr( $key ) . '">' . esc_html( (string) ( $tab['label'] ?? '' ) ) . '</button>';
	}
	$html .= '</div><div class="modu-location-panels">';

	foreach ( $tabs as $index => $tab ) {
		$key       = (string) ( $tab['key'] ?? 'tab-' . $index );
		$is_active = 0 === $index;
		$html     .= '<div class="modu-location-panel ' . ( $is_active ? 'is-active' : '' ) . '" id="' . esc_attr( $prefix . '-panel-' . $key ) . '" role="tabpanel" aria-labelledby="' . esc_attr( $prefix . '-tab-' . $key ) . '" data-modu-component-panel="' . esc_attr( $key ) . '"' . ( $is_active ? '' : ' hidden' ) . '>';
		$html     .= '<h3>' . esc_html( (string) ( $tab['title'] ?? '' ) ) . '</h3>';
		$html     .= modutheme_component_route_list( isset( $tab['routes'] ) && is_array( $tab['routes'] ) ? $tab['routes'] : array() );
		$html     .= '</div>';
	}

	return $html . '</div></div>';
}

function modutheme_location_page_data(): array {
	$address = "ÏÑúÏö∏ÌäπÎ≥ÑÏãú Í∏àÏ≤úÍµ¨ Í∞ÄÏÇ∞ÎîîÏßÄÌÑ∏1Î°ú 168";
	$address_query = rawurlencode( $address );

	return array(
		"name" => "Í∞ÄÌèâÍµêÌöå",
		"address" => $address,
		"phone" => "02-704-3300",
		"map_url" => "https://www.google.com/maps/search/?api=1&query=" . $address_query,
		"map_embed_url" => "https://www.google.com/maps?q=" . $address_query . "&output=embed",
		"direction_url" => "https://www.google.com/maps/dir/?api=1&destination=" . $address_query,
		"routes" => array(
			array(
				"key" => "car",
				"label" => "ÏûêÍ∞ÄÏö©",
				"title" => "ÏûêÍ∞ÄÏö©ÏúºÎ°ú Ïò§ÏãúÎäî Í∏∏",
				"routes" => array(
					array( "title" => "Í∞ÑÏÑ†ÎèÑÎ°ú Ïù¥Ïö©", "steps" => array( "Í∞ÄÏÇ∞ÎîîÏßÄÌÑ∏Îã®ÏßÄ Î∞©Ìñ•ÏúºÎ°ú ÏßÑÏûÖ", "ÍµêÏ∞®Î°úÎ•º ÏßÄÎÇò ÏßÅÏßÑ", "Í∞ÄÌèâÍµêÌöå ÎèÑÏ∞©" ) ),
					array( "title" => "ÏàúÌôòÎèÑÎ°ú Ïù¥Ïö©", "steps" => array( "Íµ¨Î°úIC Î∞©Î©¥ÏúºÎ°ú ÏßÑÏûÖ", "Í∞ÄÏÇ∞ÎîîÏßÄÌÑ∏Î°ú Ïù¥Îèô", "Í∞ÄÌèâÍµêÌöå ÎèÑÏ∞©" ) ),
					array( "title" => "ÎÇ¥ÎπÑÍ≤åÏù¥ÏÖò", "steps" => array( "Í∞ÄÌèâÍµêÌöåÎ•º Í≤ÄÏÉâÌïòÍ±∞ÎÇò Ï£ºÏÜåÎ•º ÏûÖÎ†•", $address ) ),
				),
			),
			array(
				"key" => "transit",
				"label" => "ÎåÄÏ§ëÍµêÌÜµ",
				"title" => "ÎåÄÏ§ëÍµêÌÜµÏúºÎ°ú Ïò§ÏãúÎäî Í∏∏",
				"routes" => array(
					array( "title" => "ÏßÄÌïòÏ≤†", "steps" => array( "Í∞ÄÏÇ∞ÎîîÏßÄÌÑ∏Îã®ÏßÄÏó≠ ÌïòÏ∞®", "ÎèÑÎ≥¥ ÏïΩ 10Î∂Ñ", "Í∞ÄÌèâÍµêÌöå ÎèÑÏ∞©" ) ),
					array( "title" => "Î≤ÑÏä§", "steps" => array( "Í∞ÄÏÇ∞ÎîîÏßÄÌÑ∏Îã®ÏßÄ Ï†ïÎ•òÏû• ÌïòÏ∞®", "ÎèÑÎ≥¥Î°ú Ïù¥Îèô" ) ),
				),
			),
		),
	);
}

function modutheme_print_component_tabs_script(): void {
	?>
	<script>
		(() => {
			document.querySelectorAll('[data-modu-component-tabs]').forEach((root) => {
				const tabs = Array.from(root.querySelectorAll('[data-modu-component-tab]'));
				const panels = Array.from(root.querySelectorAll('[data-modu-component-panel]'));

				tabs.forEach((tab) => {
					tab.addEventListener('click', () => {
						const target = tab.dataset.ktComponentTab;

						tabs.forEach((item) => {
							const active = item === tab;
							item.classList.toggle('is-active', active);
							item.setAttribute('aria-selected', active ? 'true' : 'false');
						});

						panels.forEach((panel) => {
							const active = panel.dataset.ktComponentPanel === target;
							panel.classList.toggle('is-active', active);
							panel.hidden = !active;
						});
					});
				});
			});
		})();
	</script>
	<?php
}

function modutheme_enqueue_component_tabs_script(): void {
	static $is_queued = false;

	if ( $is_queued ) {
		return;
	}

	$is_queued = true;
	add_action( 'wp_footer', 'modutheme_print_component_tabs_script', 30 );
}

function modutheme_render_location_page_shortcode(): string {
	$data = modutheme_location_page_data();
	modutheme_enqueue_component_tabs_script();

	$html  = '<div class="modu-origin-page modu-location-page">';
	$html .= '<section class="modu-origin-section modu-location-map-section" aria-labelledby="modu-location-map-title">';
	$html .= modutheme_component_section_head(
		array(
			'id'          => 'modu-location-map-title',
			'eyebrow'     => 'Location',
			'title'       => '?àÎ∞∞???ÑÏπò',
			'description' => 'Ï≤òÏùå ?§Ïãú??Î∂ÑÎèÑ Í∏∏ÏùÑ ?ΩÍ≤å Ï∞æÏùÑ ???àÎèÑÎ°?Ï£ºÏÜå?Ä ÍµêÌÜµ?∏ÏùÑ ?ïÎ¶¨?àÏäµ?àÎã§.',
			'action'      => array(
				'label'    => '??ÏßÄ??Î≥¥Í∏∞',
				'url'      => $data['map_url'],
				'external' => true,
			),
		)
	);
	$html .= '<div class="modu-location-map-card">' .
		'<div class="modu-location-map-frame"><iframe title="' . esc_attr__( 'Í∞Ä?âÍµê???ÑÏπò ÏßÄ??', 'modu-theme' ) . '" src="' . esc_url( $data['map_embed_url'] ) . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>' .
		'<div class="modu-location-marker-card"><strong>' . esc_html( $data['name'] ) . '</strong><span>' . esc_html( $data['address'] ) . '</span><small>' . esc_html__( 'Ï£ºÏùº?àÎ∞∞ ?ÑÌõÑ ?àÎÇ¥?Ä???àÎ∞∞?§Í≥º Ï£ºÏ∞® ?ôÏÑ†???ÑÏ??úÎ¶Ω?àÎã§.', 'modu-theme' ) . '</small></div>' .
		'</div>';
	$html .= '<div class="modu-location-info-strip">' .
		'<div><span class="modu-location-info-icon" aria-hidden="true">' . modutheme_component_icon( 'map-pin' ) . '</span><strong>' . esc_html__( 'Ï£ºÏÜå', 'modu-theme' ) . '</strong><span>' . esc_html( $data['address'] ) . '</span></div>' .
		'<div><span class="modu-location-info-icon" aria-hidden="true">' . modutheme_component_icon( 'phone' ) . '</span><strong>' . esc_html__( '?Ä?úÏ†Ñ??', 'modu-theme' ) . '</strong><a href="tel:' . esc_attr( $data['phone'] ) . '">' . esc_html( $data['phone'] ) . '</a></div>' .
		'<div class="modu-location-info-action">' . modutheme_component_action_link(
			array(
				'label'    => 'Í∏∏Ï∞æÍ∏?',
				'url'      => $data['direction_url'],
				'class'    => 'modu-button modu-button--brand',
				'external' => true,
				'icon'     => 'arrow-right',
			)
		) . '</div>' .
		'</div></section>';

	$html .= '<section class="modu-origin-section modu-location-route-section" aria-labelledby="modu-location-route-title">';
	$html .= modutheme_component_section_head(
		array(
			'id'          => 'modu-location-route-title',
			'title'       => '?§Ïãú??Î∞©Î≤ï',
			'description' => 'Î∞©Î¨∏?òÏãú??ÍµêÌÜµ?òÎã®??ÎßûÏ∂∞ ?ÑÏöî???ïÎ≥¥Îß??ïÏù∏?òÏÑ∏??',
		)
	);
	$html .= modutheme_component_tab_panels(
		array(
			'id_prefix' => 'location',
			'label'     => 'ÍµêÌÜµ?òÎã®Î≥??àÎÇ¥',
			'tabs'      => $data['routes'],
		)
	);
	$html .= '</section>';

	$html .= '<section class="modu-origin-section modu-location-guide-section" aria-labelledby="modu-location-guide-title">';
	$html .= modutheme_component_section_head(
		array(
			'id'          => 'modu-location-guide-title',
			'title'       => 'Î∞©Î¨∏ ???àÎÇ¥',
			'description' => '?àÎ∞∞?Ä ?àÍ?Ï°??àÎÇ¥, Î¨∏Ïùò ?ôÏÑ†??ÎØ∏Î¶¨ ?ïÏù∏?òÏã§ ???àÏäµ?àÎã§.',
		)
	);
	$html .= '<div class="modu-location-guide-grid">' . implode( '', array_map( 'modutheme_component_info_card', $data['guide_cards'] ) ) . '</div></section>';

	return modutheme_compact_shortcode_html( $html . '</div>' );
}
add_shortcode( 'modutheme_location_page', 'modutheme_render_location_page_shortcode' );

function modutheme_sermon_card_items(): array {
	$image_base = get_template_directory_uri() . '/assets/images/generated/';

	return array(
		array(
			'image'  => $image_base . 'church-generated-01.jpg',
			'series' => 'Î®∏Î¨¥Î¶ÑÏùò ?ÅÏÑ±',
			'title'  => '?ìÏ? ?êÎ¶¨Î°?Î∂ÄÎ•¥Ïãú???òÎÇò??',
			'date'   => '2026.03.29',
		),
		array(
			'image'  => $image_base . 'church-generated-02.jpg',
			'series' => 'Î®∏Î¨¥Î¶ÑÏùò ?ÅÏÑ±',
			'title'  => 'Í∏∞Îã§Î¶¨Îäî ÎØøÏùå???úÍ∞Ñ',
			'date'   => '2026.03.22',
		),
		array(
			'image'  => $image_base . 'church-generated-03.jpg',
			'series' => 'Î®∏Î¨¥Î¶ÑÏùò ?ÅÏÑ±',
			'title'  => '?ùÍπåÏßÄ ?òÎÇò?òÏùò ?¥Î¶Ñ?ºÎ°ú',
			'date'   => '2026.03.15',
		),
		array(
			'image'  => $image_base . 'church-generated-04.jpg',
			'series' => 'Î®∏Î¨¥Î¶ÑÏùò ?ÅÏÑ±',
			'title'  => '?ùÍπåÏßÄ ?àÏñ¥?????êÎ¶¨',
			'date'   => '2026.03.07',
		),
		array(
			'image'  => $image_base . 'church-generated-05.jpg',
			'series' => '?êÏú†Ï£ºÏ†ú',
			'title'  => '[Ï£ºÏùº?§Íµê] Î∂ÄÎ•¥Ïã¨??Ï£ºÏù∏Í≥?',
			'date'   => '2026.03.01',
		),
		array(
			'image'  => $image_base . 'church-generated-06.jpg',
			'series' => '?êÏú†Ï£ºÏ†ú',
			'title'  => '[?òÏöî?§Íµê] Í∞Ä????Í∏∏ÏùÑ Î∞îÎùºÎ≥???',
			'date'   => '2026.02.28',
		),
		array(
			'image'  => $image_base . 'church-generated-07.jpg',
			'series' => '2026 Î≥Ä?îÏÇ∞',
			'title'  => '[2026 Î≥Ä?îÏÇ∞] Í∏∞Îã§Î¶ºÏ? ?®Íªò Í±∑Îäî Í∏∏ÏûÖ?àÎã§',
			'date'   => '2026.02.28',
		),
		array(
			'image'  => $image_base . 'church-generated-08.jpg',
			'series' => '2026 Î≥Ä?îÏÇ∞',
			'title'  => '[2026 Î≥Ä?îÏÇ∞] Í∏∞Îã§Î¶ºÏ? ?ÅÏ†Å???úÏ¢Ö?ÖÎãà??',
			'date'   => '2026.02.27',
		),
		array(
			'image'  => $image_base . 'church-generated-09.jpg',
			'series' => '2026 Î≥Ä?îÏÇ∞',
			'title'  => '[2026 Î≥Ä?îÏÇ∞] Í∏∞Îã§Î¶ºÏ? ?∏ÎÇ¥Î°??£Îäî ÎßàÏùå?ÖÎãà??',
			'date'   => '2026.02.26',
		),
	);
}

function modutheme_render_sermon_item_card( array $item ): string {
	$url = home_url( user_trailingslashit( 'sermons' ) );

	return '<a class="modu-sermon-item-card modu-story-card modu-story-card--editorial" href="' . esc_url( $url ) . '">' .
		'<span class="modu-story-card__media modu-sermon-item-card__media">' .
			'<img src="' . esc_url( $item['image'] ) . '" alt="" loading="lazy" />' .
		'</span>' .
		'<span class="modu-story-card__body">' .
			'<span class="modu-story-card__meta"><span>' . esc_html( $item['series'] ) . '</span><time datetime="' . esc_attr( str_replace( '.', '-', $item['date'] ) ) . '">' . esc_html( $item['date'] ) . '</time></span>' .
			'<strong>' . esc_html( $item['title'] ) . '</strong>' .
			'<span class="modu-story-card__link">Read More <svg class="modu-icon modu-icon--xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg></span>' .
		'</span>' .
		'</a>';
}

function modutheme_render_sunday_worship_grid_shortcode(): string {
	$cards = array_map( 'modutheme_render_sermon_item_card', modutheme_sermon_card_items() );
	$pagination = '<nav class="modu-sermon-pagination modu-component-pagination" aria-label="' . esc_attr__( 'Pagination', 'modu-theme' ) . '">' .
		'<a class="modu-component-pagination__edge" href="#" aria-label="' . esc_attr__( 'Previous page', 'modu-theme' ) . '"><svg class="modu-icon modu-icon--xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><path d="M15 18 9 12l6-6"/></svg><span>' . esc_html( modutheme_text( '\uC774\uC804' ) ) . '</span></a>' .
		'<span class="page-numbers current" aria-current="page">1</span><a href="#">2</a><a href="#">3</a><a href="#">4</a><a href="#">5</a>' .
		'<a class="modu-component-pagination__edge" href="#" aria-label="' . esc_attr__( 'Next page', 'modu-theme' ) . '"><span>' . esc_html( modutheme_text( '\uB2E4\uC74C' ) ) . '</span><svg class="modu-icon modu-icon--xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>' .
		'</nav>';

	return '<section class="modu-sermon-feed modu-sermon-feed--static" aria-label="' . esc_attr__( 'Sunday worship sermon list', 'modu-theme' ) . '">' .
		'<div class="modu-sermon-item-grid">' . implode( '', $cards ) . '</div>' .
		$pagination .
		'</section>';
}
add_shortcode( 'modutheme_sunday_worship_grid', 'modutheme_render_sunday_worship_grid_shortcode' );

function modutheme_photo_carousel_presets(): array {
	$image_base = get_template_directory_uri() . '/assets/images/generated/';

	return array(
		'community' => array(
			'eyebrow'     => 'Community Life',
			'title'       => 'Í≥µÎèôÏ≤¥Í? ?®Íªò???úÎèô ?¨ÏßÑ',
			'description' => '?àÎ∞∞?Ä Î™®ÏûÑ, ?§Ïùå?∏Î??Ä ?¨Í????êÎ¶¨?êÏÑú ?®Íªò ?êÎùºÍ∞Ä???•Î©¥??Î™®Ïïò?µÎãà??',
			'items'       => array(
				array(
					'image'   => $image_base . 'church-generated-04.jpg',
					'label'   => '?åÍ∑∏Î£?',
					'title'   => '?∂ÏùÑ ?òÎàÑ??Î™©Ïû• Î™®ÏûÑ',
					'caption' => 'ÎßêÏ?Í≥??ùÌÉÅ, Í∏∞ÎèÑÍ∞Ä ?êÏó∞?§ÎüΩÍ≤??¥Ïñ¥ÏßÄ???ëÏ? Í≥µÎèôÏ≤¥Ïùò ?úÍ∞Ñ?ÖÎãà??',
				),
				array(
					'image'   => $image_base . 'church-generated-03.jpg',
					'label'   => '?§Ïùå?∏Î?',
					'title'   => 'ÎØøÏùå?ºÎ°ú ?êÎùº???§Ïùå?∏Î?',
					'caption' => '?ÑÏù¥?§Í≥º Ï≤?Üå?ÑÏù¥ ?àÎ∞∞?Ä ÍµêÏú° ?àÏóê??Î≥µÏùå??Î∞∞ÏõÅ?àÎã§.',
				),
				array(
					'image'   => $image_base . 'church-generated-14.jpg',
					'label'   => '?àÍ?Ï°?',
					'title'   => 'Ï≤òÏùå ?§Ïã† Î∂ÑÏùÑ ?òÏòÅ?òÎäî ?êÎ¶¨',
					'caption' => '??Ñ† Î∞©Î¨∏???∞Îúª??ÎßåÎÇ®?ºÎ°ú ?¥Ïñ¥ÏßÄ?ÑÎ°ù ?®Íªò ?ïÏäµ?àÎã§.',
				),
				array(
					'image'   => $image_base . 'church-generated-02.jpg',
					'label'   => 'Ï≤?ÖÑÎ∂Ä',
					'title'   => '?®Íªò Í∏∞ÎèÑ?òÎäî Ï≤?ÖÑ Í≥µÎèôÏ≤?',
					'caption' => 'Ï≤?ÖÑ?§Ïù¥ ÎßêÏ? ?ûÏóê???∂Ïùò Î∞©Ìñ•???òÎàÑÍ≥??úÎ°úÎ•??∏ÏõÅ?àÎã§.',
				),
				array(
					'image'   => $image_base . 'church-generated-10.jpg',
					'label'   => '?ëÏú°',
					'title'   => 'Î∞∞Ï??ºÎ°ú ÍπäÏñ¥ÏßÄ???†Ïïô',
					'caption' => '?àÍ?Ï°?Í≥ºÏ†ïÍ≥??±Í≤ΩÍ≥µÎ?Î•??µÌï¥ ÎØøÏùå??Í∏∞Ï¥àÎ•??§Ïßë?àÎã§.',
				),
				array(
					'image'   => $image_base . 'church-generated-08.jpg',
					'label'   => '?¨Í?',
					'title'   => '?úÎ°ú???ÑÏöîÎ•??åÎ≥¥???êÍ∏∏',
					'caption' => 'ÍµêÌöå ?àÌåé???ÑÏöîÎ•??¥ÌîºÎ©??§Ï†ú?ÅÏù∏ ?¨Îûë???òÎàï?àÎã§.',
				),
			),
		),
		'newcomers' => array(
			'eyebrow'     => 'Welcome Moments',
			'title'       => 'Ï≤òÏùå Î∞©Î¨∏Î∂Ä???ïÏ∞©ÍπåÏ? ?®Íªò?©Îãà??',
			'description' => '?àÎ∞∞ ???àÎÇ¥, ?àÍ?Ï°?Í≥ºÏ†ï, ?åÍ∑∏Î£??∞Í≤∞ÍπåÏ? ?àÍ?Ï°±Ïùò Ï≤´Í±∏?åÏùÑ ?ïÎäî ?•Î©¥?§ÏûÖ?àÎã§.',
			'items'       => array(
				array(
					'image'   => $image_base . 'church-generated-14.jpg',
					'label'   => '?òÏòÅ',
					'title'   => '?àÎ∞∞ ???àÎÇ¥ ?∞Ïä§??',
					'caption' => '?ÑÏ∞©?òÎ©¥ ?àÎÇ¥?Ä???àÎ∞∞?§Í≥º ?àÍ?Ï°±ÏÑù, ?êÎ? ?àÎ∞∞ ?ôÏÑ†???®Íªò ?àÎÇ¥?©Îãà??',
				),
				array(
					'image'   => $image_base . 'church-generated-10.jpg',
					'label'   => 'Í≥ºÏ†ï',
					'title'   => '?àÍ?Ï°?Í≥ºÏ†ï',
					'caption' => 'ÍµêÌöå??ÎπÑÏ†ÑÍ≥??†Ïïô??Í∏∞Ï¥àÎ•?Î∞∞Ïö∞Î©?Í≥µÎèôÏ≤¥Î? ?êÏó∞?§ÎüΩÍ≤??åÏïÑÍ∞ëÎãà??',
				),
				array(
					'image'   => $image_base . 'church-generated-04.jpg',
					'label'   => '?∞Í≤∞',
					'title'   => '?åÍ∑∏Î£??∞Í≤∞',
					'caption' => '?∂Ïùò ?êÎ¶¨?Ä ?∞Î†π?ÄÎ•?Í≥†Î†§???®Íªò Í±∏Ïñ¥Í∞?Í≥µÎèôÏ≤¥Î? ?åÍ∞ú?©Îãà??',
				),
				array(
					'image'   => $image_base . 'church-generated-03.jpg',
					'label'   => 'Í∞Ä??',
					'title'   => '?êÎ? ?ôÎ∞ò Î∞©Î¨∏',
					'caption' => '?§Ïùå?∏Î? ?àÎ∞∞?Ä ÍµêÏú° Í≥µÍ∞Ñ???àÎÇ¥????Í∞ÄÏ°±Ïù¥ ?∏Ïïà?òÍ≤å ?àÎ∞∞?????àÏäµ?àÎã§.',
				),
			),
		),
		'small-groups' => array(
			'eyebrow'     => 'Small Group Life',
			'title'       => '?∂ÏùÑ ?òÎàÑÍ≥??úÎ°úÎ•??åÎ≥¥???êÎ¶¨',
			'description' => '?àÎ∞∞??Í≥†Î∞±???ºÏÉÅ???åÎ¥Ñ?ºÎ°ú ?¥Ïñ¥ÏßÄ?ÑÎ°ù ?åÍ∑∏Î£πÍ≥º Íµ¨Ïó≠ Î™®ÏûÑ???®Íªò Í±∑Ïäµ?àÎã§.',
			'items'       => array(
				array(
					'image'   => $image_base . 'church-generated-04.jpg',
					'label'   => 'Î™©Ïû•',
					'title'   => 'Í∞Ä?ïÍ≥º ?ºÏÉÅ?êÏÑú ÎßåÎÇò??Î™®ÏûÑ',
					'caption' => 'ÎßêÏ????òÎàÑÍ≥??úÎ°ú??Í∏∞ÎèÑ ?úÎ™©???àÎäî ?ëÏ? Í≥µÎèôÏ≤¥ÏûÖ?àÎã§.',
				),
				array(
					'image'   => $image_base . 'church-generated-12.jpg',
					'label'   => '?åÎ¥Ñ',
					'title'   => '?ºÏûê ?®Ï? ?äÎèÑÎ°??¥Ìîº???∞Í≤∞',
					'caption' => '?àÍ?Ï°±Í≥º ?òÏö∞, ?ÑÏ????ÑÏöî??Í∞Ä?ïÏùÑ Í∞ÄÍπåÏö¥ Í≥µÎèôÏ≤¥Í? ?®Íªò ?åÎ¥Ö?àÎã§.',
				),
				array(
					'image'   => $image_base . 'church-generated-14.jpg',
					'label'   => 'ÍµêÏ†ú',
					'title'   => '?àÎ∞∞ ???¥Ïñ¥ÏßÄ???ùÌÉÅÍ≥??Ä??',
					'caption' => 'ÏßßÏ? ?∏ÏÇ¨?êÏÑú ?úÏûë??ÎßåÎÇ®???†Ïïô???ôÌñâ?ºÎ°ú ?êÎûç?àÎã§.',
				),
				array(
					'image'   => $image_base . 'church-generated-08.jpg',
					'label'   => '?¨Í?',
					'title'   => '?®Íªò ?ÄÏßÅÏù¥???ëÏ? ?¨Í?',
					'caption' => 'Í∞?Íµ¨Ïó≠??ÏßÄ??≥º ÍµêÌöå ?àÏùò ?ÑÏöîÎ•??¥ÌîºÎ©??¨Îûë???§Ï≤ú?©Îãà??',
				),
			),
		),
		'next-generation' => array(
			'eyebrow'     => 'Next Generation',
			'title'       => '?ÑÏù¥?§Ïù¥ ÎßêÏ? ?àÏóê???êÎùºÍ∞ëÎãà??',
			'description' => '?ÅÏú†?ÑÎ???Ï≤?Üå?ÑÍπåÏßÄ ?∞Î†π??ÎßûÎäî ?àÎ∞∞?Ä ÍµêÏú°?ºÎ°ú ?§Ïùå?∏Î???ÎØøÏùå???∏ÏõÅ?àÎã§.',
			'items'       => array(
				array(
					'image'   => $image_base . 'church-generated-03.jpg',
					'label'   => '?àÎ∞∞',
					'title'   => '?∞Î†πÎ≥??§Ïùå?∏Î? ?àÎ∞∞',
					'caption' => '?ÑÏù¥?§Ïù¥ ?¥Ìï¥?????àÎäî ?∏Ïñ¥Î°?ÎßêÏ????£Í≥† ?®Íªò Ï∞¨Ïñë?©Îãà??',
				),
				array(
					'image'   => $image_base . 'church-generated-11.jpg',
					'label'   => 'ÍµêÏú°',
					'title'   => 'Î≥µÏùå??Í∏∞Ï¥àÎ•?Î∞∞Ïö∞???úÍ∞Ñ',
					'caption' => '?±Í≤Ω ?¥ÏïºÍ∏∞Ï? ?úÎèô???µÌï¥ ÎØøÏùå??Í≥†Î∞±???ºÏÉÅÍ≥??∞Í≤∞?©Îãà??',
				),
				array(
					'image'   => $image_base . 'church-generated-10.jpg',
					'label'   => 'ÍµêÏÇ¨',
					'title'   => '?®Íªò Í∏∞ÎèÑ?òÎäî ÍµêÏÇ¨ Í≥µÎèôÏ≤?',
					'caption' => 'ÍµêÏÇ¨?Ä Î∂ÄÎ™®Í? ?ÑÏù¥?§Ïùò ?†Ïïô ?±Ïû•???ÑÌï¥ ?®Íªò Í∏∞ÎèÑ?©Îãà??',
				),
				array(
					'image'   => $image_base . 'church-generated-15.jpg',
					'label'   => 'Ï∫†ÌîÑ',
					'title'   => '?¨Î¶Ñ?±Í≤Ω?ôÍµê?Ä ?òÎ†®??',
					'caption' => 'ÏßëÏ§ë?ÅÏù∏ ?àÎ∞∞?Ä ÍµêÏ†úÎ•??µÌï¥ ?òÎÇò?òÏùÑ ??ÍπäÏù¥ ÎßåÎÇò???úÍ∞Ñ??Í∞ñÏäµ?àÎã§.',
				),
			),
		),
		'youth-ministry' => array(
			'eyebrow'     => 'Young Adults',
			'title'       => 'Ï≤?ÖÑ?§Ïù¥ ÎØøÏùåÍ≥??∂ÏùÑ ?®Íªò ?∏ÏõÅ?àÎã§',
			'description' => '?àÎ∞∞, ?åÍ∑∏Î£? Í∏∞ÎèÑ?Ä ?¨Í????µÌï¥ Ï≤?ÖÑ??Í≥ÑÏ†à???®Íªò Í±∏Ïñ¥Í∞ëÎãà??',
			'items'       => array(
				array(
					'image'   => $image_base . 'church-generated-02.jpg',
					'label'   => '?àÎ∞∞',
					'title'   => 'Ï≤?ÖÑ?àÎ∞∞?Ä ÎßêÏ? ?òÎàî',
					'caption' => '?∂Ïùò ÏßàÎ¨∏??ÎßêÏ? ?ûÏóê Í∞Ä?∏Ïò§Í≥??®Íªò ?ëÎãµ?òÎäî ?êÎ¶¨?ÖÎãà??',
				),
				array(
					'image'   => $image_base . 'church-generated-04.jpg',
					'label'   => '?åÍ∑∏Î£?',
					'title'   => 'Í¥ÄÍ≥ÑÍ? ÍπäÏñ¥ÏßÄ???úÎ™®??',
					'caption' => '?ôÍµê?Ä ÏßÅÏû•, ÏßÑÎ°ú?Ä Í¥ÄÍ≥ÑÏùò Í≥†Î???ÎØøÏùå ?àÏóê???òÎàï?àÎã§.',
				),
				array(
					'image'   => $image_base . 'church-generated-13.jpg',
					'label'   => 'Ï∞¨Ïñë',
					'title'   => '?àÎ∞∞Î•??®Íªò ?∏Ïö∞???¨Í?',
					'caption' => 'Ï∞¨ÏñëÍ≥?ÎØ∏Îîî?? ?òÎ????êÎ¶¨?êÏÑú Ï≤?ÖÑ?§Ïù¥ ?Ä?¨Î? ?òÎàï?àÎã§.',
				),
				array(
					'image'   => $image_base . 'church-generated-17.jpg',
					'label'   => '?†Íµê',
					'title'   => 'ÏßÄ??≥º ?∏ÏÉÅ???•Ìïú Î∞úÍ±∏??',
					'caption' => 'Î¥âÏÇ¨?Ä ?®Í∏∞ ?†ÍµêÎ•??µÌï¥ Î≥µÏùå???∂Ïùò ?êÎ¶¨Î°?Í∞Ä?∏Í∞ë?àÎã§.',
				),
			),
		),
		'senior-ministry' => array(
			'eyebrow'     => 'Senior Ministry',
			'title'       => '?•ÎÖÑÍ≥??úÎãà?¥Ïùò ÎØøÏùå???§Ïùå?∏Î?Î•??∏ÏõÅ?àÎã§',
			'description' => '?àÎ∞∞, ÍµêÏ†ú, ?åÎ¥ÑÍ≥??¨Í????µÌï¥ ?∏ÏÉù??Í≥ÑÏ†àÎßàÎã§ ?®Íªò Í±∑Îäî Í≥µÎèôÏ≤¥ÏûÖ?àÎã§.',
			'items'       => array(
				array(
					'image'   => $image_base . 'church-generated-12.jpg',
					'label'   => '?åÎ¥Ñ',
					'title'   => 'Í∏∞ÎèÑ?Ä ?¨Î∞©?ºÎ°ú ?¥Ïñ¥ÏßÄ???åÎ¥Ñ',
					'caption' => 'Î™∏Í≥º ÎßàÏùå???ÑÏöîÎ•??¥ÌîºÎ©?Í∞ÄÍπåÏö¥ Í≥µÎèôÏ≤¥Í? ?®Íªò Í∏∞ÎèÑ?©Îãà??',
				),
				array(
					'image'   => $image_base . 'church-generated-14.jpg',
					'label'   => 'ÍµêÏ†ú',
					'title'   => '?®Íªò ?ùÌÉÅ???òÎàÑ??Î™®ÏûÑ',
					'caption' => 'Ï£ºÏ§ë Î™®ÏûÑÍ≥??àÍ∏∞ ?âÏÇ¨Î•??µÌï¥ Í¥ÄÍ≥ÑÏ? Í≤©Î†§Í∞Ä ?¥Ïñ¥ÏßëÎãà??',
				),
				array(
					'image'   => $image_base . 'church-generated-10.jpg',
					'label'   => 'Î∞∞Ï?',
					'title'   => 'ÎßêÏ??ºÎ°ú ÍπäÏñ¥ÏßÄ???†Ïïô',
					'caption' => '?±Í≤ΩÍ≥µÎ??Ä Í∏∞ÎèÑ Î™®ÏûÑ?ºÎ°ú ?∏ÏÉù??Í≥ÑÏ†à??ÎßêÏ? ?àÏóê???¥ÏÑù?©Îãà??',
				),
				array(
					'image'   => $image_base . 'church-generated-08.jpg',
					'label'   => '?¨Í?',
					'title'   => 'Í≤ΩÌóòÍ≥??Ä?¨Î? ?òÎàÑ???êÎ¶¨',
					'caption' => '?§Îûú ÎØøÏùå??Í≤ΩÌóò??ÍµêÌöå?Ä ?§Ïùå?∏Î?Î•??∏Ïö∞???¨Í??ºÎ°ú ?¥Ïñ¥ÏßëÎãà??',
				),
			),
		),
	);
}

function modutheme_enqueue_photo_carousel_script(): void {
	$script_path = get_theme_file_path( 'assets/js/photo-carousel.js' );

	wp_enqueue_script(
		'modu-theme-photo-carousel',
		get_theme_file_uri( 'assets/js/photo-carousel.js' ),
		array(),
		file_exists( $script_path ) ? (string) filemtime( $script_path ) : wp_get_theme()->get( 'Version' ),
		true
	);
}

function modutheme_render_photo_carousel_shortcode( $atts = array() ): string {
	if ( ! is_array( $atts ) ) {
		$atts = array();
	}

	$atts = shortcode_atts(
		array(
			'preset'      => 'community',
			'eyebrow'     => '',
			'title'       => '',
			'description' => '',
			'class'       => '',
		),
		$atts,
		'modutheme_photo_carousel'
	);

	$presets = modutheme_photo_carousel_presets();
	$preset  = isset( $presets[ $atts['preset'] ] ) ? $presets[ $atts['preset'] ] : $presets['community'];
	$items   = isset( $preset['items'] ) && is_array( $preset['items'] ) ? $preset['items'] : array();

	if ( empty( $items ) ) {
		return '';
	}

	modutheme_enqueue_photo_carousel_script();

	$title       = '' !== $atts['title'] ? $atts['title'] : $preset['title'];
	$eyebrow     = '' !== $atts['eyebrow'] ? $atts['eyebrow'] : $preset['eyebrow'];
	$description = '' !== $atts['description'] ? $atts['description'] : $preset['description'];
	$section_id  = wp_unique_id( 'modu-photo-carousel-' );
	$classes     = array_filter(
		array(
			'modu-photo-carousel',
			'modu-photo-carousel--' . sanitize_html_class( (string) $atts['preset'] ),
			sanitize_html_class( (string) $atts['class'] ),
		)
	);
	$total       = count( $items );
	$slides      = '';
	$dots        = '';

	foreach ( array_values( $items ) as $index => $item ) {
		$slide_id = $section_id . '-slide-' . ( $index + 1 );
		$label    = isset( $item['label'] ) ? (string) $item['label'] : '';
		$caption  = isset( $item['caption'] ) ? (string) $item['caption'] : '';
		$item_title = isset( $item['title'] ) ? (string) $item['title'] : '';

		$slides .= '<figure class="modu-photo-carousel__slide" id="' . esc_attr( $slide_id ) . '" data-modu-carousel-slide>' .
			'<span class="modu-photo-carousel__image"><img src="' . esc_url( (string) $item['image'] ) . '" alt="' . esc_attr( $item_title ) . '" loading="lazy" /></span>' .
			'<figcaption class="modu-photo-carousel__caption">' .
				( '' !== $label ? '<span>' . esc_html( $label ) . '</span>' : '' ) .
				'<strong>' . esc_html( $item_title ) . '</strong>' .
				( '' !== $caption ? '<small>' . esc_html( $caption ) . '</small>' : '' ) .
			'</figcaption>' .
		'</figure>';

		$dots .= '<button class="modu-photo-carousel__dot" type="button" aria-label="' . esc_attr( sprintf( '%dÎ≤àÏß∏ ?¨ÏßÑ Î≥¥Í∏∞', $index + 1 ) ) . '" aria-controls="' . esc_attr( $slide_id ) . '" data-modu-carousel-dot="' . esc_attr( (string) $index ) . '"><span></span></button>';
	}

	return '<section class="' . esc_attr( implode( ' ', $classes ) ) . '" aria-labelledby="' . esc_attr( $section_id . '-title' ) . '" data-modu-photo-carousel>' .
		'<div class="modu-photo-carousel__head">' .
			'<div><span class="modu-card-label">' . esc_html( $eyebrow ) . '</span><h2 id="' . esc_attr( $section_id . '-title' ) . '">' . esc_html( $title ) . '</h2>' .
			( '' !== $description ? '<p>' . esc_html( $description ) . '</p>' : '' ) . '</div>' .
			'<div class="modu-photo-carousel__controls">' .
				'<button class="modu-photo-carousel__button" type="button" aria-label="' . esc_attr__( '?¥Ï†Ñ ?¨ÏßÑ', 'modu-theme' ) . '" data-modu-carousel-prev><svg class="modu-icon modu-icon--sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><path d="M15 18 9 12l6-6"/></svg></button>' .
				'<button class="modu-photo-carousel__button" type="button" aria-label="' . esc_attr__( '?§Ïùå ?¨ÏßÑ', 'modu-theme' ) . '" data-modu-carousel-next><svg class="modu-icon modu-icon--sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></button>' .
			'</div>' .
		'</div>' .
		'<div class="modu-photo-carousel__viewport" tabindex="0" data-modu-carousel-viewport>' .
			'<div class="modu-photo-carousel__track" data-modu-carousel-track>' . $slides . '</div>' .
		'</div>' .
		'<div class="modu-photo-carousel__footer">' .
			'<div class="modu-photo-carousel__dots" aria-label="' . esc_attr__( '?¨ÏßÑ ?†ÌÉù', 'modu-theme' ) . '">' . $dots . '</div>' .
			'<div class="modu-photo-carousel__count" aria-live="polite"><span data-modu-carousel-current>01</span><span>/</span><span>' . esc_html( str_pad( (string) $total, 2, '0', STR_PAD_LEFT ) ) . '</span></div>' .
		'</div>' .
	'</section>';
}
add_shortcode( 'modutheme_photo_carousel', 'modutheme_render_photo_carousel_shortcode' );

function modutheme_body_classes( array $classes ): array {
	if ( is_page() && rest_sanitize_boolean( get_post_meta( get_queried_object_id(), '_modu_full_width', true ) ) ) {
		$classes[] = 'modu-page-width-full';
	}
	if ( is_page( array( 'sunday-worship', 'wednesday-worship', 'dawn-prayer' ) ) ) {
		$classes[] = 'modu-page-sunday-worship';
	}

	if ( is_page( 'bulletin' ) ) {
		$classes[] = 'modu-page-bulletin';
	}

	return $classes;
}
add_filter( 'body_class', 'modutheme_body_classes' );

function modutheme_customize_register_page_hero( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_section(
		'modutheme_page_hero',
		array(
			'title'       => __( 'ModuTheme Í≥µÏö© ?àÏñ¥Î°?', 'modu-theme' ),
			'description' => __( 'Î™®Îì† ?òÏù¥ÏßÄ ?úÌîåÎ¶øÏóê???¨Ïö©?òÎäî ?åÎßà Ï¢ÖÏÜç Í≥µÏö© ?àÏñ¥Î°??§Ï†ï?ÖÎãà??', 'modu-theme' ),
			'priority'    => 35,
		)
	);

	$wp_customize->add_setting(
		'modutheme_page_hero_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'modutheme_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'modutheme_page_hero_enabled',
		array(
			'label'   => __( 'Í≥µÏö© ?àÏñ¥Î°??úÏãú', 'modu-theme' ),
			'section' => 'modutheme_page_hero',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'modutheme_page_hero_style',
		array(
			'default'           => 'clean',
			'sanitize_callback' => 'modutheme_sanitize_page_hero_style',
		)
	);

	$wp_customize->add_control(
		'modutheme_page_hero_style',
		array(
			'label'   => __( '?àÏñ¥Î°??§Ì???', 'modu-theme' ),
			'section' => 'modutheme_page_hero',
			'type'    => 'select',
			'choices' => modutheme_page_hero_style_options(),
		)
	);

	$wp_customize->add_setting(
		'modutheme_page_hero_image_url',
		array(
			'default'           => modutheme_page_hero_default_image(),
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		'modutheme_page_hero_image_url',
		array(
			'label'       => __( 'Î∞∞Í≤Ω/?∞Ï∏° ?¥Î?ÏßÄ URL', 'modu-theme' ),
			'description' => __( 'Image, Ken Burns, Split ?§Ì??ºÏóê ?¨Ïö©?©Îãà??', 'modu-theme' ),
			'section'     => 'modutheme_page_hero',
			'type'        => 'url',
		)
	);

	$wp_customize->add_setting(
		'modutheme_page_hero_youtube_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		'modutheme_page_hero_youtube_url',
		array(
			'label'       => __( '?†ÌäúÎ∏?Î∞∞Í≤Ω ?ÅÏÉÅ URL', 'modu-theme' ),
			'description' => __( 'Video Background ?§Ì??ºÏóê ?¨Ïö©?©Îãà??', 'modu-theme' ),
			'section'     => 'modutheme_page_hero',
			'type'        => 'url',
		)
	);

	foreach (
		array(
			'modutheme_page_hero_accent_color'  => array( __( 'Í∞ïÏ°∞ ?âÏÉÅ', 'modu-theme' ), '#3a64f5' ),
			'modutheme_page_hero_text_color'    => array( __( '?çÏä§???âÏÉÅ', 'modu-theme' ), '' ),
			'modutheme_page_hero_overlay_color' => array( __( '?§Î≤Ñ?àÏù¥ ?âÏÉÅ', 'modu-theme' ), '#0e1320' ),
		) as $setting_id => $config
	) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $config[1],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$setting_id,
				array(
					'label'   => $config[0],
					'section' => 'modutheme_page_hero',
				)
			)
		);
	}
}
add_action( 'customize_register', 'modutheme_customize_register_page_hero' );

function modutheme_normalize_front_content_labels( string $block_content ): string {
	if ( is_admin() ) {
		return $block_content;
	}

	return str_replace( '?¨ÌÜ†Í∞§Îü¨Î¶??ÑÏ≤¥Î≥¥Í∏∞', '?ÑÏ≤¥Î≥¥Í∏∞', $block_content );
}
add_filter( 'render_block', 'modutheme_normalize_front_content_labels', 20 );

function modutheme_enqueue_front_animation_assets(): void {
	if ( is_admin() || ! is_front_page() ) {
		return;
	}

	wp_enqueue_script(
		'modu-theme-gsap',
		'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js',
		array(),
		'3.13.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'modutheme_enqueue_front_animation_assets' );

function modutheme_render_home_hero_slider_script(): void {
	if ( is_admin() || ! is_front_page() ) {
		return;
	}
	?>
	<script>
	(function () {
	  var hero = document.querySelector('.modu-hero') || document.querySelector('.style1-static > section');
	  if (!hero) return;

	  var image = hero.querySelector('img.w-full.h-full.object-cover') || hero.querySelector('.modu-hero__media img');
	  var content = hero.querySelector('[class*="md:col-span-7"]') || hero.querySelector('.modu-hero__inner > div');
	  var side = hero.querySelector('[class*="md:col-span-5"]') || hero.querySelector('.modu-hero-side');
	  if (!image || !content || !side) return;

	  var eyebrow = content.querySelector('.inline-flex') || content.querySelector('.modu-eyebrow');
	  var title = content.querySelector('h1');
	  var copy = content.querySelector('p');
	  var buttons = content.querySelectorAll('button, .modu-button');
	  var metaItems = content.querySelectorAll('dl dd');
	  var pager = side.querySelector('[class*="tracking-widest"]') || side.querySelector('.modu-hero-pager');
	  var controlButtons = side.querySelectorAll('button');
	  var previousButton = controlButtons[0];
	  var nextButton = controlButtons[1];
	  if (!title || !copy || !pager || !previousButton || !nextButton) return;

	  var slides = [
	    {
	      image: '/wp-content/themes/modu-theme/assets/images/generated/church-generated-01.jpg',
	      eyebrow: '2026 SPRING SERIES ¬∑ VOL. 04',
	      title: 'ÎßêÏ???Î®∏Î¨¥???êÎ¶¨,<br />?Ä?úÍ? ?êÎ•¥??Í≥µÎèôÏ≤?,
	      copy: 'Îß§Ï£º ?àÎ°≠Í≤?Î∂Ä?¥Ï????Ä?úÎ? ?®Íªò ?ÑÎ¶Ω?àÎã§. ?àÎ∞∞?Ä ÎßêÏ?, Í∑∏Î¶¨Í≥?Í≥µÎèôÏ≤??àÏóê???∂Ïù¥ ?åÎ≥µ?òÎäî ?êÎ¶¨Î°??¨Îü¨Î∂ÑÏùÑ Ï¥àÎ??©Îãà??',
	      meta: ['Î®∏Î¨¥Î¶ÑÏùò ?ÅÏÑ±', '?úÌé∏ 23:1-6', '?ïÌïúÍ≤??¥ÏûÑÎ™©ÏÇ¨'],
	      primary: '?¥Î≤à Ï£??§Íµê Î≥¥Í∏∞',
	      secondary: '?àÎ∞∞ ?úÍ∞Ñ ?àÎÇ¥'
	    },
	    {
	      image: '/wp-content/themes/modu-theme/assets/images/generated/church-generated-08.jpg',
	      eyebrow: 'WORSHIP TOGETHER ¬∑ SUNDAY',
	      title: '?®Íªò ?àÎ∞∞?òÍ≥†,<br />?®Íªò ?∏ÏõåÏßÄ???úÍ∞Ñ',
	      copy: 'Ï£ºÏùº???àÎ∞∞ ?êÎ¶¨?êÏÑú ?òÎÇò?òÏùÑ ?íÏù¥Í≥??úÎ°úÎ•?Í≤©Î†§?©Îãà?? Ï≤òÏùå ?§Ïã† Î∂ÑÎì§???∏Ïïà?òÍ≤å Ï∞∏Ïó¨?????àÎèÑÎ°??àÎÇ¥?©Îãà??',
	      meta: ['Ï£ºÏùº?àÎ∞∞', '?§Ï†Ñ 11:00 Î≥∏Îãπ', '?àÎ∞∞ ?àÎÇ¥'],
	      primary: 'Ï£ºÏùº?àÎ∞∞ Î≥¥Í∏∞',
	      secondary: '?§Ïãú??Í∏?
	    },
	    {
	      image: '/wp-content/themes/modu-theme/assets/images/generated/church-generated-03.jpg',
	      eyebrow: 'NEXT GENERATION ¬∑ FAITH',
	      title: '?§Ïùå ?∏Î?Í∞Ä Î≥µÏùå ?àÏóê??br />?êÎùº?òÎäî ÍµêÌöå',
	      copy: '?ÑÏù¥?§Í≥º Ï≤?Üå?? Ï≤?ÖÑ?§Ïù¥ ÎØøÏùåÍ≥??∂ÏùÑ ?®Íªò Î∞∞ÏõåÍ∞ëÎãà?? ?∏Î?Î•??áÎäî ?àÎ∞∞?Ä ÍµêÏú°???êÎ¶Ñ??ÎßåÎì§?¥Í∞ë?àÎã§.',
	      meta: ['?§Ïùå?∏Î?', 'ÍµêÏú°Í≥??àÎ∞∞', 'Í≥µÎèôÏ≤??¨Ïó≠'],
	      primary: '?§Ïùå?∏Î? Î≥¥Í∏∞',
	      secondary: 'Í≥µÎèôÏ≤??àÎÇ¥'
	    },
	    {
	      image: '/wp-content/themes/modu-theme/assets/images/generated/church-generated-15.jpg',
	      eyebrow: 'MISSION & SERVE ¬∑ LOCAL',
	      title: 'ÏßÄ??≥º ?∏ÏÉÅ???¨Í∏∞??br />?ëÏ? Î∞úÍ±∏??,
	      copy: 'Í∞Ä?âÍµê?åÎäî Î≥µÏùå??ÎßàÏùå?ºÎ°ú ?¥ÏõÉ???¨ÍπÅ?àÎã§. ?†Íµê?Ä ?¨Í????êÎ¶¨?êÏÑú ?®Íªò Í∏∞ÎèÑ?òÍ≥† ?ôÏó≠?©Îãà??',
	      meta: ['?†Íµê ?àÎÇ¥', 'ÏßÄ???¨Í?', '?ÑÏõêÍ≥??ôÏó≠'],
	      primary: '?†Íµê ?àÎÇ¥ Î≥¥Í∏∞',
	      secondary: '?¨Í? ?¨Ïó≠'
	    }
	  ];

	  var current = 0;
	  var timer = null;
	  var isAnimating = false;
	  var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	  var animated = [image, eyebrow, title, copy].concat(Array.prototype.slice.call(metaItems));

	  function setButtonLabel(button, label, preferLastNode) {
	    if (!button || !label) return;
	    var textNodes = Array.prototype.filter.call(button.childNodes, function (node) {
	      return node.nodeType === Node.TEXT_NODE && node.textContent.trim();
	    });
	    var target = preferLastNode ? textNodes[textNodes.length - 1] : textNodes[0];
	    if (target) {
	      target.textContent = label;
	    }
	  }

	  function applySlide(slide) {
	    image.src = slide.image;
	    if (eyebrow) {
	      var line = eyebrow.querySelector('span');
	      eyebrow.textContent = '';
	      if (line) eyebrow.appendChild(line);
	      eyebrow.appendChild(document.createTextNode(slide.eyebrow));
	    }
	    title.innerHTML = slide.title;
	    copy.textContent = slide.copy;
	    slide.meta.forEach(function (value, metaIndex) {
	      if (metaItems[metaIndex]) metaItems[metaIndex].textContent = value;
	    });
	    setButtonLabel(buttons[0], slide.primary, true);
	    setButtonLabel(buttons[1], slide.secondary, false);
	  }

	  function updatePager() {
	    pager.innerHTML = String(current + 1).padStart(2, '0') + ' <span class="w-10 h-px bg-white/40"></span> ' + String(slides.length).padStart(2, '0');
	  }

	  function renderSlide(index, immediate) {
	    if (isAnimating && !immediate) return;
	    current = (index + slides.length) % slides.length;
	    var slide = slides[current];
	    var targets = animated.filter(Boolean);

	    if (immediate || prefersReducedMotion || !window.gsap) {
	      applySlide(slide);
	      updatePager();
	      return;
	    }

	    isAnimating = true;
	    window.gsap.timeline({
	      defaults: { ease: 'power2.out' },
	      onComplete: function () {
	        isAnimating = false;
	      }
	    })
	      .to(targets, { opacity: 0, y: -8, duration: 0.18, stagger: 0.025, ease: 'power1.in' })
	      .add(function () {
	        applySlide(slide);
	        updatePager();
	      })
	      .fromTo(image, { scale: 1.04 }, { scale: 1, opacity: 1, duration: 0.72, ease: 'power2.out' })
	      .fromTo(targets, { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: 0.42, stagger: 0.045 }, '<0.08');
	  }

	  function start() {
	    window.clearInterval(timer);
	    if (prefersReducedMotion) return;
	    timer = window.setInterval(function () {
	      renderSlide(current + 1);
	    }, 6500);
	  }

	  previousButton.addEventListener('click', function (event) {
	    event.preventDefault();
	    renderSlide(current - 1);
	    start();
	  });

	  nextButton.addEventListener('click', function (event) {
	    event.preventDefault();
	    renderSlide(current + 1);
	    start();
	  });

	  hero.addEventListener('mouseenter', function () { window.clearInterval(timer); });
	  hero.addEventListener('mouseleave', start);
	  hero.addEventListener('focusin', function () { window.clearInterval(timer); });
	  hero.addEventListener('focusout', start);

	  renderSlide(0, true);
	  start();
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'modutheme_render_home_hero_slider_script', 20 );

function modutheme_enqueue_assets(): void {
	wp_enqueue_style(
		'modu-theme-pretendard',
		'https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/variable/pretendardvariable-dynamic-subset.min.css',
		array(),
		'1.3.9'
	);

	wp_enqueue_style(
		'modu-theme-style',
		get_stylesheet_uri(),
		array( 'modu-theme-pretendard' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'modutheme_enqueue_assets' );
add_action( 'enqueue_block_editor_assets', 'modutheme_enqueue_assets' );

function modutheme_enqueue_page_layout_settings(): void {
	$screen = get_current_screen();

	if ( ! $screen || 'post' !== $screen->base || 'page' !== $screen->post_type ) {
		return;
	}

	$script_path = get_theme_file_path( 'assets/js/page-layout-settings.js' );

	wp_enqueue_script(
		'modu-theme-page-layout-settings',
		get_theme_file_uri( 'assets/js/page-layout-settings.js' ),
		array( 'wp-components', 'wp-data', 'wp-edit-post', 'wp-element', 'wp-plugins' ),
		file_exists( $script_path ) ? (string) filemtime( $script_path ) : wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'modutheme_enqueue_page_layout_settings' );

function modutheme_enqueue_design_library_assets(): void {
	if ( is_admin() || ! is_page( 'design-library' ) ) {
		return;
	}

	$script_path = get_theme_file_path( 'assets/js/design-library.js' );

	wp_enqueue_script(
		'modu-theme-design-library',
		get_theme_file_uri( 'assets/js/design-library.js' ),
		array(),
		file_exists( $script_path ) ? (string) filemtime( $script_path ) : wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'modutheme_enqueue_design_library_assets' );
function modutheme_enqueue_ministry_contact_modal_assets(): void {
	if ( is_admin() ) {
		return;
	}

	$ministry_slugs = array( 'newcomers', 'small-groups', 'next-generation', 'youth-ministry', 'senior-ministry', 'community' );

	if ( ! is_page( $ministry_slugs ) ) {
		return;
	}

	$modal_path = get_theme_file_path( 'assets/js/ministry-contact-modal.js' );

	wp_enqueue_script(
		'modu-theme-ministry-contact-modal',
		get_theme_file_uri( 'assets/js/ministry-contact-modal.js' ),
		array(),
		file_exists( $modal_path ) ? (string) filemtime( $modal_path ) : wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'modutheme_enqueue_ministry_contact_modal_assets' );
