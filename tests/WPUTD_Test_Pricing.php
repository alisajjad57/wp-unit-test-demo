<?php

use PHPUnit\Framework\TestCase;

/**
 * Tests for WPUTD_Pricing.
 *
 * NOTE: this extends plain PHPUnit\Framework\TestCase, not WP_UnitTestCase,
 * because WPUTD_Pricing never calls a WordPress function. This means these
 * tests run instantly with no database — a good habit: keep "pure logic"
 * classes pure so their tests stay fast.
 *
 * This project currently targets PHPUnit 9.6 (see composer.json — WordPress
 * core's own test suite isn't compatible with PHPUnit 10+ yet), so data
 * providers use the classic "@dataProvider foo" docblock form below rather
 * than the #[DataProvider('foo')] PHP attribute, which PHPUnit only started
 * reading as of version 10.
 */
class WPUTD_Test_Pricing extends TestCase {

	/** @var WPUTD_Pricing */
	protected $pricing;

	// setUp() runs before EACH test method. Use it to get a fresh object
	// so tests can't accidentally leak state into each other.
	public function setUp(): void {
		parent::setUp();
		$this->pricing = new WPUTD_Pricing();
	}

	public function test_calculate_discount_returns_correct_value() {
		$result = $this->pricing->calculate_discount( 100, 20 );

		// assertEquals: value equality (loose-ish, good for numbers).
		$this->assertEquals( 80.0, $result );
	}

	public function test_calculate_discount_with_zero_percent_returns_same_price() {
		$result = $this->pricing->calculate_discount( 50, 0 );

		// assertSame: strict equality, checks type too (50.0 === 50.0).
		$this->assertSame( 50.0, $result );
	}

	public function test_calculate_discount_throws_exception_for_negative_price() {
		// expectException: assert that the code inside throws.
		$this->expectException( InvalidArgumentException::class );

		$this->pricing->calculate_discount( -10, 20 );
	}

	public function test_calculate_discount_throws_exception_for_percent_over_100() {
		$this->expectException( InvalidArgumentException::class );

		$this->pricing->calculate_discount( 100, 150 );
	}

	/**
	 * Data providers let you run the same test logic against many inputs
	 * without copy-pasting the test method. Each array below becomes one
	 * test run, with values passed as method arguments in order.
	 *
	 * @dataProvider tax_rate_provider
	 */
	public function test_calculate_tax_with_various_rates( $price, $rate, $expected ) {
		$result = $this->pricing->calculate_tax( $price, $rate );

		// assertEqualsWithDelta: use this for floats instead of assertEquals,
		// to avoid failures from tiny floating point rounding differences.
		$this->assertEqualsWithDelta( $expected, $result, 0.001 );
	}

	public function tax_rate_provider() {
		return array(
			'no tax'        => array( 100, 0.0, 0.0 ),
			'ten percent'   => array( 100, 0.10, 10.0 ),
			'odd price'     => array( 19.99, 0.17, 3.4 ),
			'seventeen pct' => array( 250, 0.17, 42.5 ),
		);
	}

	public function test_calculate_total_applies_discount_then_tax() {
		// $100 - 10% = $90, then +17% tax on $90 = $15.30, total $105.30
		$result = $this->pricing->calculate_total( 100, 10, 0.17 );

		$this->assertEqualsWithDelta( 105.30, $result, 0.01 );
	}

	public function test_format_price_default_currency() {
		$result = $this->pricing->format_price( 9.5 );

		$this->assertIsString( $result );
		$this->assertStringContainsString( '9.50', $result );
		$this->assertStringStartsWith( '$', $result );
	}

	public function test_format_price_custom_currency() {
		$result = $this->pricing->format_price( 12, '€' );

		$this->assertSame( '€12.00', $result );
	}
}
