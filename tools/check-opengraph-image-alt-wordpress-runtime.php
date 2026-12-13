<?php
/**
 * Run via WP-CLI eval-file with Polylang skipped for this process.
 * Exercise the selected image filter and native output without writing records.
 */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || function_exists( 'pll_default_language' ) ) {
	throw new RuntimeException( 'Requires WP-CLI with --skip-plugins=polylang.' );
}

if ( ! function_exists( 'pll_default_language' ) ) {
	function pll_default_language() {
		return 'en';
	}
	function pll_get_post_language( $id ) {
		return $GLOBALS['fixture_language'];
	}
	function pll_is_translated_post_type( $type ) {
		return $GLOBALS['fixture_media'];
	}
}

$page = new WP_Post( (object) array( 'ID' => 1, 'post_type' => 'page', 'post_status' => 'publish' ) );
$query = new WP_Query();
$query->parse_query( array( 'page_id' => $page->ID ) );
$query->queried_object = $query->post = $GLOBALS['post'] = $page;
$query->queried_object_id = $page->ID;
$GLOBALS['wp_query'] = $GLOBALS['wp_the_query'] = $query;
$GLOBALS['fixture_language'] = 'pl';
$GLOBALS['fixture_media'] = false;
$url = 'https://example.org/photo.webp';
$original = array( 'id' => 2, 'url' => $url, 'alt' => 'Library description', 'width' => 500, 'height' => 500 );
$custom = array();
add_filter(
	'get_post_metadata',
	static function ( $value, $id, $key ) use ( &$custom, &$original, $page ) {
		if ( $original['id'] === $id && '_wp_attachment_image_alt' === $key ) {
			return $original['alt'];
		}
		if ( $page->ID === $id ) {
			return $custom[ $key ] ?? '';
		}
		return $value;
	},
	10,
	3
);
$hook = 'rank_math/opengraph/facebook/image_array';
$cases = 0;
$check = static function ( $label, $html, $expected = null, $input = null ) use ( $hook, $page, &$original, &$cases ) {
	$page->post_content = $html;
	$input = $input ?? $original;
	$want = $input;
	if ( null !== $expected ) {
		$want['alt'] = $expected;
	}
	if ( $want !== apply_filters( $hook, $input ) ) {
		throw new RuntimeException( 'Unexpected image metadata for ' . $label );
	}
	++$cases;
};
$img = '<img src="' . $url . '" alt="Łódź &amp; &quot;Kraków&quot;">';
$local = 'Łódź & "Kraków"';
$other = '<img src="https://example.net/photo.webp" alt="Other">';
$check( 'local', $other . $img, $local );
$check( 'repeated', $img . $img, $local );
$check( 'unrelated', $other );
$check( 'conflict', $img . str_replace( 'Łódź', 'Gdańsk', $img ) );
foreach ( array( '', 'alt=""', 'alt=" "', 'alt="0"' ) as $attrs ) {
	$check( 'empty or missing', $img . '<img src="' . $url . '" ' . $attrs . '>' );
}
foreach ( array( 'hidden', 'role="presentation"', 'role="none"', 'aria-hidden="true"', 'role=" presentation "', 'role="none presentation"', 'aria-hidden=" TRUE "' ) as $attrs ) {
	$decorative = str_replace( '<img ', '<img ' . $attrs . ' ', $img );
	$check( $attrs, $decorative );
	$check( 'reused ' . $attrs, $img . $decorative );
}
$check( 'custom alt', $img, null, array_replace( $original, array( 'alt' => 'Explicit' ) ) );
$check( 'no native alt', $img, null, array( 'url' => $url ) );
$check( 'disabled', $img, null, false );
foreach ( array( 'rank_math_facebook_image_id' => 2, 'rank_math_facebook_image' => $url, 'rank_math_facebook_enable_image_overlay' => 'on' ) as $key => $value ) {
	$custom = array( $key => $value );
	$check( 'explicit ' . $key, $img );
}
$custom = array();
$GLOBALS['fixture_language'] = 'en';
$check( 'original', $img );
$GLOBALS['fixture_language'] = false;
$check( 'unassigned', $img );
$GLOBALS['fixture_language'] = 'fr';
$check( 'other translation', '<img src="' . $url . '" alt="Lyon">', 'Lyon' );
$GLOBALS['fixture_media'] = true;
$check( 'translated media', $img );
$GLOBALS['fixture_media'] = false;
$page->post_password = 'protected';
$check( 'protected', $img );
$page->post_password = '';
$query->is_singular = false;
$check( 'archive', $img );
$query->is_singular = true;

// Supply the selected attachment via the native action, without a database fixture.
$page->post_content = $img;
add_action( 'rank_math/opengraph/facebook/add_additional_images', static function ( $images ) use ( $original ) {
	$images->add_image( $original );
} );
add_filter( 'rank_math/opengraph/pre_set_content_image', '__return_true' );
$network = new RankMath\OpenGraph\Facebook();
ob_start();
$network->image();
$head = ob_get_clean();
$tags = new WP_HTML_Tag_Processor( $head );
$meta = array();
while ( $tags->next_tag( 'META' ) ) {
	$meta[ $tags->get_attribute( 'property' ) ] = $tags->get_attribute( 'content' );
}
if ( $url !== ( $meta['og:image'] ?? '' ) || $local !== ( $meta['og:image:alt'] ?? '' ) ) {
	throw new RuntimeException( 'Unexpected Open Graph output: ' . $head );
}
echo wp_json_encode( array( 'passed' => true, 'filter_cases' => $cases, 'output' => $meta ) ) . "\n";
