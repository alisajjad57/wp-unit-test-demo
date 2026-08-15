<?php
/**
 * Tests for WPUTD_Book_Repository.
 *
 * This is where the factory really shines: we build a small, realistic
 * dataset (several books, two genres, mixed prices) in setUp(), then
 * assert the repository's query methods return the right slices of it.
 */
class WPUTD_Test_Book_Repository extends WP_UnitTestCase {

	/** @var WPUTD_Book_Repository */
	protected $repository;

	/** @var WPUTD_Book_CPT */
	protected $cpt;

	protected $fiction_term_id;
	protected $nonfiction_term_id;

	public function setUp(): void {
		parent::setUp();

		$this->cpt        = new WPUTD_Book_CPT();
		$this->repository = new WPUTD_Book_Repository( $this->cpt );

		$this->fiction_term_id    = self::factory()->term->create(
			array( 'taxonomy' => 'genre', 'name' => 'Fiction' )
		);
		$this->nonfiction_term_id = self::factory()->term->create(
			array( 'taxonomy' => 'genre', 'name' => 'Non-Fiction' )
		);

		// Two fiction books.
		$this->create_book( 'Dune', $this->fiction_term_id, 12.00 );
		$this->create_book( 'Neuromancer', $this->fiction_term_id, 10.00 );

		// One non-fiction book.
		$this->create_book( 'Sapiens', $this->nonfiction_term_id, 18.00 );
	}

	/**
	 * Small helper used only inside this test file — not part of the
	 * plugin itself. Keeping test setup DRY is normal practice.
	 */
	protected function create_book( $title, $genre_term_id, $price ) {
		$post_id = self::factory()->post->create(
			array(
				'post_type'   => 'book',
				'post_title'  => $title,
				'post_status' => 'publish',
			)
		);

		wp_set_object_terms( $post_id, array( $genre_term_id ), 'genre' );
		$this->cpt->set_price( $post_id, $price );

		return $post_id;
	}

	public function test_get_books_by_genre_returns_only_matching_books() {
		$fiction_books = $this->repository->get_books_by_genre( 'fiction' );

		$this->assertCount( 2, $fiction_books );

		$titles = wp_list_pluck( $fiction_books, 'post_title' );
		$this->assertContains( 'Dune', $titles );
		$this->assertContains( 'Neuromancer', $titles );
		$this->assertNotContains( 'Sapiens', $titles );
	}

	public function test_get_books_by_genre_with_no_filter_returns_all() {
		$all_books = $this->repository->get_books_by_genre();

		$this->assertCount( 3, $all_books );
	}

	public function test_get_books_by_unknown_genre_returns_empty_array() {
		$books = $this->repository->get_books_by_genre( 'does-not-exist' );

		$this->assertIsArray( $books );
		$this->assertEmpty( $books );
	}

	public function test_get_average_price_for_genre() {
		// Fiction: (12.00 + 10.00) / 2 = 11.00
		$average = $this->repository->get_average_price( 'fiction' );

		$this->assertEqualsWithDelta( 11.00, $average, 0.001 );
	}

	public function test_get_average_price_across_all_books() {
		// (12 + 10 + 18) / 3 = 13.33
		$average = $this->repository->get_average_price();

		$this->assertEqualsWithDelta( 13.33, $average, 0.01 );
	}

	public function test_get_average_price_returns_zero_when_no_books() {
		$average = $this->repository->get_average_price( 'nonexistent-genre' );

		$this->assertSame( 0.0, $average );
	}

	public function test_search_by_title_finds_matching_book() {
		$results = $this->repository->search_by_title( 'Dune' );

		$this->assertGreaterThan( 0, count( $results ) );
		$this->assertEquals( 'Dune', $results[0]->post_title );
	}

	public function test_search_by_title_returns_empty_for_no_match() {
		$results = $this->repository->search_by_title( 'Nonexistent Book Title XYZ' );

		$this->assertEmpty( $results );
	}

	public function test_count_books() {
		$this->assertEquals( 3, $this->repository->count_books() );

		// Add one more and confirm the count updates.
		$this->create_book( 'Foundation', $this->fiction_term_id, 9.00 );

		$this->assertEquals( 4, $this->repository->count_books() );
	}
}
