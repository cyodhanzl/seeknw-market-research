<?php
/**
 * Core plugin bootstrap.
 *
 * @package SeekNW_Market_Research
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SeekNW_MR_Plugin {

	public static function init() {
		SeekNW_MR_DB::maybe_upgrade();
		SeekNW_MR_Admin::init();
		SeekNW_MR_Frontend::init();
		SeekNW_MR_AI::init();
		SeekNW_MR_Report::init();
	}

	public static function activate() {
		SeekNW_MR_DB::install();
		if ( class_exists( 'SeekNW_MR_Seeder' ) ) {
			SeekNW_MR_Seeder::seed_sample_survey();
		}
		flush_rewrite_rules();
	}

	public static function deactivate() {
		flush_rewrite_rules();
	}

	public static function colours() {
		return array(
			'navy' => '#102A43',
			'teal' => '#00A896',
		);
	}
}
