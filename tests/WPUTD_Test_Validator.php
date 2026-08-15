<?php

use PHPUnit\Framework\TestCase;

/**
 * Tests for WPUTD_Validator — another plain PHPUnit\Framework\TestCase
 * example, this time leaning on @dataProvider for both valid and invalid
 * cases (see the note in WPUTD_Test_Pricing.php about why this project
 * uses the docblock form rather than the #[DataProvider] attribute).
 */
class WPUTD_Test_Validator extends TestCase {

	/** @var WPUTD_Validator */
	protected $validator;

	public function setUp(): void {
		parent::setUp();
		$this->validator = new WPUTD_Validator();
	}

	/**
	 * @dataProvider valid_isbn_provider
	 */
	public function test_valid_isbns_are_accepted( $isbn ) {
		$this->assertTrue( $this->validator->is_valid_isbn( $isbn ) );
	}

	public function valid_isbn_provider() {
		return array(
			'isbn-10 no dashes'   => array( '0306406152' ),
			'isbn-13 no dashes'   => array( '9780306406157' ),
			'isbn-13 with dashes' => array( '978-0-306-40615-7' ),
		);
	}

	/**
	 * @dataProvider invalid_isbn_provider
	 */
	public function test_invalid_isbns_are_rejected( $isbn ) {
		$this->assertFalse( $this->validator->is_valid_isbn( $isbn ) );
	}

	public function invalid_isbn_provider() {
		return array(
			'empty string'  => array( '' ),
			'letters'       => array( 'not-an-isbn' ),
			'too short'     => array( '12345' ),
			'wrong length'  => array( '123456789012' ),
		);
	}

	public function test_valid_email_is_accepted() {
		$this->assertTrue( $this->validator->is_valid_email( 'reader@example.com' ) );
	}

	public function test_invalid_email_is_rejected() {
		$this->assertFalse( $this->validator->is_valid_email( 'not-an-email' ) );
	}

	public function test_sanitize_title_input_trims_and_strips_tags() {
		$dirty  = "  <b>Some   Title</b>  \n";
		$result = $this->validator->sanitize_title_input( $dirty );

		$this->assertEquals( 'Some Title', $result );

		// assertNotEquals: confirm we actually changed something.
		$this->assertNotEquals( $dirty, $result );
	}

	public function test_sanitize_title_input_handles_empty_string() {
		$result = $this->validator->sanitize_title_input( '' );

		$this->assertEmpty( $result );
		$this->assertSame( '', $result );
	}
}
