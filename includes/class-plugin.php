<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WPUTD_Plugin
 *
 * Singleton bootstrap. This is the class you'd normally reach with
 * $this->method_name() inside — here it just wires the other classes
 * to their hooks.
 */
class WPUTD_Plugin {

	/** @var WPUTD_Plugin|null */
	protected static $instance = null;

	/** @var WPUTD_Book_CPT */
	public $cpt;

	/** @var WPUTD_Book_Repository */
	public $repository;

	/** @var WPUTD_Shortcodes */
	public $shortcodes;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	protected function __construct() {
		$this->cpt         = new WPUTD_Book_CPT();
		$this->repository  = new WPUTD_Book_Repository( $this->cpt );
		$this->shortcodes  = new WPUTD_Shortcodes( $this->repository );

		$this->cpt->hooks();
		$this->shortcodes->hooks();
	}

	public static function activate() {
		// Registering here so the CPT exists before we flush rewrite rules.
		$cpt = new WPUTD_Book_CPT();
		$cpt->register_post_type();
		$cpt->register_taxonomy();

		flush_rewrite_rules();
	}

	public static function deactivate() {
		flush_rewrite_rules();
	}
}
