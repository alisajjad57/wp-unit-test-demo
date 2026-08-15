<?php
if (! defined('ABSPATH')) {
	exit;
}

/**
 * WPUTD_Pricing
 *
 * A deliberately "pure" class: no calls to WordPress functions.
 * This is the easiest kind of class to unit test because you don't
 * need a database or a loaded WordPress at all — plain PHPUnit is enough.
 */
class WPUTD_Pricing
{

	/**
	 * Apply a percentage discount to a price.
	 *
	 * @param float $price   Original price, must be >= 0.
	 * @param float $percent Discount percentage, 0-100.
	 * @return float Discounted price, rounded to 2 decimals.
	 * @throws InvalidArgumentException If arguments are out of range.
	 */
	public function calculate_discount($price, $percent)
	{
		if ($price < 0) {
			throw new InvalidArgumentException('Price cannot be negative.');
		}
		if ($percent < 0 || $percent > 100) {
			throw new InvalidArgumentException('Percent must be between 0 and 100.');
		}

		$discounted = $price - ($price * ($percent / 100));

		return round($discounted, 2);
	}

	/**
	 * Calculate tax amount for a price.
	 *
	 * @param float $price    Price before tax.
	 * @param float $tax_rate Tax rate expressed as a decimal (e.g. 0.17 for 17%).
	 * @return float Tax amount, rounded to 2 decimals.
	 */
	public function calculate_tax($price, $tax_rate = 0.0)
	{
		if ($tax_rate < 0) {
			throw new InvalidArgumentException('Tax rate cannot be negative.');
		}

		return round($price * $tax_rate, 2);
	}

	/**
	 * Calculate a final total: apply discount, then add tax.
	 *
	 * @param float $price            Original price.
	 * @param float $discount_percent Discount percentage 0-100.
	 * @param float $tax_rate         Tax rate as a decimal.
	 * @return float Final total, rounded to 2 decimals.
	 */
	public function calculate_total($price, $discount_percent = 0, $tax_rate = 0.0)
	{
		$discounted = $this->calculate_discount($price, $discount_percent);
		$tax        = $this->calculate_tax($discounted, $tax_rate);

		return round($discounted + $tax, 2);
	}

	/**
	 * Format a numeric amount as a display price string.
	 *
	 * @param float  $amount   Amount to format.
	 * @param string $currency Currency symbol, defaults to '$'.
	 * @return string e.g. "$12.50"
	 */
	public function format_price($amount, $currency = '$')
	{
		return $currency . number_format((float) $amount, 2);
	}
}
