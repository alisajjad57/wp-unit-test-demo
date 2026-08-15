<?php
if (! defined('ABSPATH')) {
	exit;
}

/**
 * WPUTD_Shortcodes
 *
 * Renders [wputd_book_list] — a simple HTML list of book titles, optionally
 * filtered by genre. Good for demonstrating do_shortcode() based testing
 * with string assertions.
 */
class WPUTD_Shortcodes
{

	/** @var WPUTD_Book_Repository */
	protected $repository;

	public function __construct(?WPUTD_Book_Repository $repository = null)
	{
		$this->repository = $repository ?: new WPUTD_Book_Repository();
	}

	public function hooks()
	{
		add_shortcode('wputd_book_list', array($this, 'render_book_list'));
	}

	/**
	 * [wputd_book_list genre="fiction"]
	 *
	 * @param array $atts
	 * @return string
	 */
	public function render_book_list($atts)
	{
		$atts = shortcode_atts(
			array(
				'genre' => '',
			),
			$atts,
			'wputd_book_list'
		);

		$books = $this->repository->get_books_by_genre($atts['genre']);

		if (empty($books)) {
			return '<p class="wputd-empty">' . esc_html__('No books found.', 'wputd') . '</p>';
		}

		$html = '<ul class="wputd-book-list">';
		foreach ($books as $book) {
			$html .= sprintf(
				'<li class="wputd-book" data-id="%d">%s</li>',
				(int) $book->ID,
				esc_html(get_the_title($book))
			);
		}
		$html .= '</ul>';

		return $html;
	}
}
