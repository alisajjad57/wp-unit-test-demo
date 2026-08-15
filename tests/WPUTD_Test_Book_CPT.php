<?php
/**
 * Tests for WPUTD_Book_CPT.
 *
 * This extends WP_UnitTestCase, WordPress's own test base class. It gives
 * you a real, temporary WordPress + database, resets the database after
 * each test (wrapped in a transaction that's rolled back), and gives you
 * self::factory() to create posts/users/terms/etc on demand.
 */
class WPUTD_Test_Book_CPT extends WP_UnitTestCase {

	/** @var WPUTD_Book_CPT */
	protected $cpt;

	public function setUp(): void {
		parent::setUp();
		$this->cpt = new WPUTD_Book_CPT();
	}

	public function test_book_post_type_is_registered() {
		$this->assertTrue( post_type_exists( 'book' ) );
	}

	public function test_genre_taxonomy_is_registered() {
		$this->assertTrue( taxonomy_exists( 'genre' ) );
	}

	public function test_book_post_type_object_has_expected_settings() {
		$post_type_object = get_post_type_object( 'book' );

		// assertInstanceOf: confirm we got the right kind of object back.
		$this->assertInstanceOf( 'WP_Post_Type', $post_type_object );
		$this->assertTrue( $post_type_object->public );
		$this->assertTrue( $post_type_object->show_in_rest );
	}

	public function test_create_book_post_with_factory() {
		// The factory is the easiest way to create test data. This creates
		// a real post row in the temporary test database.
		$post_id = self::factory()->post->create(
			array(
				'post_type'  => 'book',
				'post_title' => 'The Pragmatic Programmer',
			)
		);

		$post = get_post( $post_id );

		$this->assertInstanceOf( 'WP_Post', $post );
		$this->assertEquals( 'book', $post->post_type );
		$this->assertEquals( 'The Pragmatic Programmer', $post->post_title );
	}

	public function test_get_price_defaults_to_zero_when_meta_not_set() {
		$post_id = self::factory()->post->create( array( 'post_type' => 'book' ) );

		$price = $this->cpt->get_price( $post_id );

		$this->assertSame( 0.0, $price );
	}

	public function test_set_and_get_price() {
		$post_id = self::factory()->post->create( array( 'post_type' => 'book' ) );

		$this->cpt->set_price( $post_id, 24.99 );

		$this->assertEqualsWithDelta( 24.99, $this->cpt->get_price( $post_id ), 0.001 );
	}

	public function test_get_isbn_returns_empty_string_when_not_set() {
		$post_id = self::factory()->post->create( array( 'post_type' => 'book' ) );

		$this->assertSame( '', $this->cpt->get_isbn( $post_id ) );
	}

	public function test_save_meta_ignores_data_without_valid_nonce() {
		$post_id = self::factory()->post->create( array( 'post_type' => 'book' ) );

		// No nonce set in $_POST, so save_meta() should refuse to save.
		$_POST['wputd_price'] = '99.99';

		$post = get_post( $post_id );
		$this->cpt->save_meta( $post_id, $post );

		$this->assertSame( 0.0, $this->cpt->get_price( $post_id ) );

		unset( $_POST['wputd_price'] );
	}

	public function test_save_meta_saves_data_with_valid_nonce() {
		$post_id = self::factory()->post->create( array( 'post_type' => 'book' ) );

		$_POST['wputd_meta_nonce'] = wp_create_nonce( 'wputd_save_meta' );
		$_POST['wputd_price']      = '15.50';
		$_POST['wputd_isbn']       = '9780306406157';

		$post = get_post( $post_id );
		$this->cpt->save_meta( $post_id, $post );

		$this->assertEqualsWithDelta( 15.50, $this->cpt->get_price( $post_id ), 0.001 );
		$this->assertSame( '9780306406157', $this->cpt->get_isbn( $post_id ) );

		unset( $_POST['wputd_meta_nonce'], $_POST['wputd_price'], $_POST['wputd_isbn'] );
	}

	public function test_book_can_be_assigned_a_genre_term() {
		$post_id = self::factory()->post->create( array( 'post_type' => 'book' ) );
		$term    = self::factory()->term->create(
			array(
				'taxonomy' => 'genre',
				'name'     => 'Science Fiction',
			)
		);

		wp_set_object_terms( $post_id, array( $term ), 'genre' );

		$terms = wp_get_post_terms( $post_id, 'genre' );

		$this->assertCount( 1, $terms );
		$this->assertEquals( 'Science Fiction', $terms[0]->name );
	}
}
