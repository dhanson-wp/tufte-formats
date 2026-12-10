<?php
declare(strict_types=1);

// The main feed carries notes; archive feeds and the blog loop don't. Untitled
// notes get a feed title from their Jetpack SEO title, else their first words.
$tf_cat   = wp_insert_term( 't-notes-feed-cat', 'category' );
$tf_essay = wp_insert_post( array( 'post_title' => 't-nf-essay', 'post_status' => 'publish', 'post_type' => 'post' ) );
$tf_note  = wp_insert_post( array( 'post_title' => '', 'post_content' => "<!-- wp:paragraph -->\n<p>Just migrated from Arc to <strong>Dia</strong> last night and the morning brief surprised me in a good way.</p>\n<!-- /wp:paragraph -->", 'post_status' => 'publish', 'post_type' => 'post' ) );
set_post_format( $tf_note, 'status' );
foreach ( array( $tf_essay, $tf_note ) as $tf_id ) {
	wp_set_object_terms( $tf_id, array( (int) $tf_cat['term_id'] ), 'category' );
}
$tf_both = array( $tf_essay, $tf_note );
sort( $tf_both );

/**
 * Run a main query, returning the ids of our two test posts it matched.
 */
$tf_main = static function ( array $vars ) use ( $tf_both ): array {
	$q                       = new WP_Query();
	$GLOBALS['wp_the_query'] = $GLOBALS['wp_query'] = $q;
	$ids                     = array_values( array_intersect( array_map( 'intval', wp_list_pluck( $q->query( $vars + array( 'posts_per_page' => 50 ) ), 'ID' ) ), $tf_both ) );
	sort( $ids );
	return $ids;
};

$tf_cat_slug = get_term( (int) $tf_cat['term_id'], 'category' )->slug;

tufte_formats_assert_same( true, tufte_formats_notes_in_main_feed(), 'main feed: carries notes by default' );
tufte_formats_assert_same( $tf_both, $tf_main( array( 'feed' => 'rss2' ) ), 'main feed: lists the note and the essay' );
tufte_formats_assert_same( array( $tf_essay ), $tf_main( array( 'feed' => 'rss2', 'category_name' => $tf_cat_slug ) ), 'category feed: leaves the note out' );
tufte_formats_assert_same( array( $tf_essay ), $tf_main( array() ), 'blog loop: still leaves the note out' );

add_filter( 'tufte_formats_notes_in_main_feed', '__return_false' );
tufte_formats_assert_same( array( $tf_essay ), $tf_main( array( 'feed' => 'rss2' ) ), 'filter: false keeps notes out of the main feed' );
remove_filter( 'tufte_formats_notes_in_main_feed', '__return_false' );

// Feed titles.
tufte_formats_assert_same( 'Just migrated from Arc to Dia last night and the…', tufte_formats_note_feed_title( $tf_note ), 'feed title: first words without an SEO title' );
update_post_meta( $tf_note, 'jetpack_seo_html_title', 'Dia Browser Morning Brief: A Daily Digest' );
tufte_formats_assert_same( 'Dia Browser Morning Brief: A Daily Digest', tufte_formats_note_feed_title( $tf_note ), 'feed title: the Jetpack SEO title wins' );
tufte_formats_assert_same( '', tufte_formats_note_feed_title( $tf_essay ), 'feed title: essays are left alone' );

$GLOBALS['post'] = get_post( $tf_note );
tufte_formats_assert_same( 'Dia Browser Morning Brief: A Daily Digest', tufte_formats_notes_feed_title( '' ), 'the_title_rss: fills an empty title' );
update_post_meta( $tf_note, 'jetpack_seo_html_title', 'Tom & Jerry' );
tufte_formats_assert_same( 'Tom &#38; Jerry', tufte_formats_notes_feed_title( '' ), 'the_title_rss: escapes for XML' );
tufte_formats_assert_same( 'Kept', tufte_formats_notes_feed_title( 'Kept' ), 'the_title_rss: an existing title is kept' );
unset( $GLOBALS['post'] );

$tf_titled = wp_insert_post( array( 'post_title' => 'A titled quote', 'post_status' => 'publish', 'post_type' => 'post' ) );
set_post_format( $tf_titled, 'quote' );
tufte_formats_assert_same( '', tufte_formats_note_feed_title( $tf_titled ), 'feed title: a note with its own title keeps it' );

$GLOBALS['wp_the_query'] = $GLOBALS['wp_query'] = new WP_Query();
foreach ( array( $tf_essay, $tf_note, $tf_titled ) as $tf_id ) {
	wp_delete_post( $tf_id, true );
}
wp_delete_term( (int) $tf_cat['term_id'], 'category' );
