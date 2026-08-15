<?php
if (! defined('ABSPATH')) {
	exit;
}

/**
 * WPUTD_Book_Repository
 *
 * Query-focused class: everything here reads data back out of WordPress.
 * Great for demonstrating the unit test factory (creating posts/terms on
 * the fly) combined with assertions on query results.
 */
class WPUTD_Book_Repository
{

	/** @var WPUTD_Book_CPT */
	protected $cpt;

	public function __construct(?WPUTD_Book_CPT $cpt = null)
	{
		$this->cpt = $cpt ?: new WPUTD_Book_CPT();
	}

	/**
	 * Get all published books, optionally filtered by genre slug.
	 *
	 * @param string $genre_slug Optional genre term slug.
	 * @return WP_Post[]
	 */
	public function get_books_by_genre($genre_slug = '')
	{
		$args = array(
			'post_type'      => WPUTD_Book_CPT::POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => -1,
		);

		if ('' !== $genre_slug) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => WPUTD_Book_CPT::TAXONOMY,
					'field'    => 'slug',
					'terms'    => $genre_slug,
				),
			);
		}

		$query = new WP_Query($args);

		return $query->posts;
	}

	/**
	 * Average price of books, optionally filtered by genre.
	 *
	 * @param string $genre_slug
	 * @return float
	 */
	public function get_average_price($genre_slug = '')
	{
		$books = $this->get_books_by_genre($genre_slug);

		if (empty($books)) {
			return 0.0;
		}

		$total = 0.0;
		foreach ($books as $book) {
			$total += $this->cpt->get_price($book->ID);
		}

		return round($total / count($books), 2);
	}

	/**
	 * Search books by title substring.
	 *
	 * @param string $term
	 * @return WP_Post[]
	 */
	public function search_by_title($term)
	{
		$query = new WP_Query(
			array(
				'post_type'      => WPUTD_Book_CPT::POST_TYPE,
				'post_status'    => 'publish',
				's'              => $term,
				'posts_per_page' => -1,
			)
		);

		return $query->posts;
	}

	/**
	 * Count all published books.
	 *
	 * @return int
	 */
	public function count_books()
	{
		$query = new WP_Query(
			array(
				'post_type'      => WPUTD_Book_CPT::POST_TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		);

		return count($query->posts);
	}
}
