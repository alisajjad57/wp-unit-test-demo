<?php
if (! defined('ABSPATH')) {
	exit;
}

/**
 * WPUTD_Validator
 *
 * Another "pure" class — plain string/data validation with no WordPress
 * calls. Good for showing data-provider based tests.
 */
class WPUTD_Validator
{

	/**
	 * Validate an ISBN-10 or ISBN-13 string (digits and optional dashes).
	 *
	 * This is a simplified/educational check (length + digit-only after
	 * stripping dashes), not a full checksum validator.
	 *
	 * @param string $isbn
	 * @return bool
	 */
	public function is_valid_isbn($isbn)
	{
		if (! is_string($isbn) || '' === trim($isbn)) {
			return false;
		}

		$stripped = str_replace('-', '', $isbn);

		if (! ctype_digit($stripped)) {
			return false;
		}

		return in_array(strlen($stripped), array(10, 13), true);
	}

	/**
	 * Validate an email address.
	 *
	 * @param string $email
	 * @return bool
	 */
	public function is_valid_email($email)
	{
		if (! is_string($email)) {
			return false;
		}

		return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
	}

	/**
	 * Clean up a raw title string: trim whitespace, collapse internal
	 * whitespace, strip tags.
	 *
	 * @param string $title
	 * @return string
	 */
	public function sanitize_title_input($title)
	{
		$title = strip_tags((string) $title);
		$title = preg_replace('/\s+/', ' ', $title);

		return trim($title);
	}
}
