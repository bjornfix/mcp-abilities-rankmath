<?php
/**
 * Preserve local image descriptions in Rank Math image and sharing metadata.
 *
 * @package MCP_Abilities_RankMath
 */

defined( 'ABSPATH' ) || exit;

/**
 * Use the translation's own description for a shared Open Graph image.
 *
 * Rank Math supplies the selected attachment before escaping the tags. Only
 * replace its library text when every occurrence of this URL agrees.
 *
 * @param mixed $image Rank Math image metadata, or a disabled image.
 * @return mixed
 */
function mcp_rankmath_translated_image_alt( $image ) {
	if ( ! is_array( $image ) || empty( $image['url'] ) || empty( $image['id'] ) || empty( $image['alt'] )
		|| ! is_singular() || ! function_exists( 'pll_get_post_language' ) || pll_is_translated_post_type( 'attachment' ) ) {
		return $image;
	}

	$post = get_queried_object();
	if ( ! ( $post instanceof WP_Post ) || '' !== $post->post_password ) {
		return $image;
	}

	$language = pll_get_post_language( $post->ID );
	$default  = pll_default_language();
	if ( ! $language || ! $default || $language === $default
		|| get_post_meta( $post->ID, 'rank_math_facebook_image_id', true )
		|| get_post_meta( $post->ID, 'rank_math_facebook_image', true )
		|| get_post_meta( $post->ID, 'rank_math_facebook_enable_image_overlay', true )
		|| $image['alt'] !== get_post_meta( $image['id'], '_wp_attachment_image_alt', true ) ) {
		return $image;
	}

	$tags  = new WP_HTML_Tag_Processor( $post->post_content );
	$local = null;
	while ( $tags->next_tag( 'IMG' ) ) {
		if ( $image['url'] !== $tags->get_attribute( 'src' ) ) {
			continue;
		}

		$alt = $tags->get_attribute( 'alt' );
		$alt = is_string( $alt ) ? trim( $alt ) : '';
		if ( empty( $alt ) || ( null !== $local && $local !== $alt )
			|| preg_match( '/(?:^|\s)(?:none|presentation)(?:\s|$)/i', (string) $tags->get_attribute( 'role' ) )
			|| 'true' === strtolower( trim( (string) $tags->get_attribute( 'aria-hidden' ) ) )
			|| null !== $tags->get_attribute( 'hidden' ) ) {
			return $image;
		}
		$local = $alt;
	}

	if ( null !== $local ) {
		$image['alt'] = $local;
	}
	return $image;
}

add_filter( 'rank_math/opengraph/facebook/image_array', 'mcp_rankmath_translated_image_alt', 20 );

/**
 * Escape attributes using the document's HTML5 entity set.
 *
 * Rank Math extracts encoded attribute strings and passes them to esc_attr().
 * WordPress's default HTML 4.01 entity set double-encodes valid HTML5 references
 * such as &apos; whenever Rank Math adds a missing alt or title. This filter
 * changes only that serialization call's entity set; other escape filters still
 * run normally and native Rank Math owns all image selection and title formats.
 *
 * @param string $escaped Default escaped attribute.
 * @param string $text    Attribute passed to esc_attr().
 * @return string
 */
function mcp_rankmath_escape_html5_image_attribute( $escaped, $text ): string {
	return htmlspecialchars(
		wp_check_invalid_utf8( $text ),
		ENT_QUOTES | ENT_HTML5,
		get_option( 'blog_charset', 'UTF-8' ),
		false
	);
}

/** Adapt the native image callbacks after Rank Math registers them. */
function mcp_rankmath_register_image_attribute_compatibility(): void {
	global $wp_filter;

	foreach ( array( 'the_content', 'post_thumbnail_html', 'woocommerce_single_product_image_thumbnail_html' ) as $hook ) {
		foreach ( $wp_filter[ $hook ]->callbacks[11] ?? array() as $entry ) {
			$callback = $entry['function'];
			if ( ! is_array( $callback ) || ! ( $callback[0] instanceof \RankMath\Image_Seo\Add_Attributes ) || 'add_img_attributes' !== $callback[1] ) {
				continue;
			}
			remove_filter( $hook, $callback, 11 );
			add_filter(
				$hook,
				static function ( $content, $post_id = null ) use ( $callback ) {
					add_filter( 'attribute_escape', 'mcp_rankmath_escape_html5_image_attribute', PHP_INT_MIN, 2 );
					try {
						return call_user_func( $callback, $content, $post_id );
					} finally {
						remove_filter( 'attribute_escape', 'mcp_rankmath_escape_html5_image_attribute', PHP_INT_MIN );
					}
				},
				11,
				$entry['accepted_args']
			);
		}
	}
}

add_action( 'wp', 'mcp_rankmath_register_image_attribute_compatibility', 10000 );
add_action( 'rest_api_init', 'mcp_rankmath_register_image_attribute_compatibility', 11 );
