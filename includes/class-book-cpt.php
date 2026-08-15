<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WPUTD_Book_CPT
 *
 * Registers the "book" custom post type and "genre" taxonomy, and handles
 * saving/reading two meta fields: price and isbn.
 *
 * This class is "WordPress-aware" — its methods call register_post_type(),
 * get_post_meta(), etc, so it must be tested with WP_UnitTestCase, which
 * boots a real (temporary) WordPress + database per test run.
 */
class WPUTD_Book_CPT {

	const POST_TYPE     = 'book';
	const TAXONOMY      = 'genre';
	const META_PRICE    = 'wputd_price';
	const META_ISBN     = 'wputd_isbn';

	public function hooks() {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'init', array( $this, 'register_taxonomy' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( $this, 'save_meta' ), 10, 2 );
	}

	public function register_post_type() {
		register_post_type(
			self::POST_TYPE,
			array(
				'label'        => __( 'Books', 'wputd' ),
				'public'       => true,
				'show_in_rest' => true,
				'supports'     => array( 'title', 'editor', 'custom-fields' ),
				'has_archive'  => true,
			)
		);
	}

	public function register_taxonomy() {
		register_taxonomy(
			self::TAXONOMY,
			self::POST_TYPE,
			array(
				'label'        => __( 'Genres', 'wputd' ),
				'public'       => true,
				'hierarchical' => true,
				'show_in_rest' => true,
			)
		);
	}

	/**
	 * Save price + isbn meta on save_post_book. Includes a nonce check
	 * so you can see how to test both "with valid nonce" and
	 * "without nonce" code paths.
	 *
	 * @param int     $post_id
	 * @param WP_Post $post
	 */
	public function save_meta( $post_id, $post ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! isset( $_POST['wputd_meta_nonce'] ) ||
			! wp_verify_nonce( $_POST['wputd_meta_nonce'], 'wputd_save_meta' ) ) {
			return;
		}

		if ( isset( $_POST['wputd_price'] ) ) {
			update_post_meta( $post_id, self::META_PRICE, (float) $_POST['wputd_price'] );
		}

		if ( isset( $_POST['wputd_isbn'] ) ) {
			update_post_meta( $post_id, self::META_ISBN, sanitize_text_field( $_POST['wputd_isbn'] ) );
		}
	}

	/**
	 * Get the price for a book, defaults to 0.0 if not set.
	 *
	 * @param int $post_id
	 * @return float
	 */
	public function get_price( $post_id ) {
		$price = get_post_meta( $post_id, self::META_PRICE, true );

		return '' === $price ? 0.0 : (float) $price;
	}

	/**
	 * Directly set price meta (used by admin UI or programmatically,
	 * bypassing the nonce-guarded save_meta — handy in tests/imports).
	 *
	 * @param int   $post_id
	 * @param float $price
	 */
	public function set_price( $post_id, $price ) {
		update_post_meta( $post_id, self::META_PRICE, (float) $price );
	}

	/**
	 * Get the ISBN for a book.
	 *
	 * @param int $post_id
	 * @return string
	 */
	public function get_isbn( $post_id ) {
		return (string) get_post_meta( $post_id, self::META_ISBN, true );
	}
}
