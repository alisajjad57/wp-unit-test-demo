<?php
/**
 * Tests for WPUTD_Shortcodes.
 *
 * Demonstrates testing rendered HTML output via do_shortcode(), which is
 * how a real page render would invoke it.
 */
class WPUTD_Test_Shortcodes extends WP_UnitTestCase {

	protected $repository;
	protected $cpt;

	public function setUp(): void {
		parent::setUp();

		$this->cpt        = new WPUTD_Book_CPT();
		$this->repository = new WPUTD_Book_Repository( $this->cpt );

		// Re-register the shortcode fresh for each test in case a previous
		// test's hooks were removed/altered — normally not needed since
		// the plugin registers it on load, but shown here for clarity.
		$shortcodes = new WPUTD_Shortcodes( $this->repository );
		$shortcodes->hooks();
	}

	public function test_shortcode_shows_empty_message_when_no_books() {
		$output = do_shortcode( '[wputd_book_list]' );

		$this->assertStringContainsString( 'No books found', $output );
	}

	public function test_shortcode_lists_book_titles() {
		$post_id = self::factory()->post->create(
			array(
				'post_type'   => 'book',
				'post_title'  => 'Foundation',
				'post_status' => 'publish',
			)
		);

		$output = do_shortcode( '[wputd_book_list]' );

		$this->assertStringContainsString( 'Foundation', $output );
		$this->assertStringContainsString( '<ul class="wputd-book-list">', $output );
		$this->assertStringContainsString( 'data-id="' . $post_id . '"', $output );
	}

	public function test_shortcode_filters_by_genre_attribute() {
		$term = self::factory()->term->create( array( 'taxonomy' => 'genre', 'name' => 'Poetry' ) );

		$matching_id = self::factory()->post->create(
			array( 'post_type' => 'book', 'post_title' => 'Leaves of Grass', 'post_status' => 'publish' )
		);
		wp_set_object_terms( $matching_id, array( $term ), 'genre' );

		self::factory()->post->create(
			array( 'post_type' => 'book', 'post_title' => 'Unrelated Book', 'post_status' => 'publish' )
		);

		$output = do_shortcode( '[wputd_book_list genre="poetry"]' );

		$this->assertStringContainsString( 'Leaves of Grass', $output );
		$this->assertStringNotContainsString( 'Unrelated Book', $output );
	}
}
