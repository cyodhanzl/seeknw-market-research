<?php
/**
 * Database tables and migrations.
 *
 * @package SeekNW_Market_Research
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SeekNW_MR_DB {

	const DB_VERSION = 2;

	public static function table( $name ) {
		global $wpdb;
		return $wpdb->prefix . 'seeknw_mr_' . $name;
	}

	public static function install() {
		global $wpdb;
		$charset = $wpdb->get_charset_collate();
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$surveys = self::table( 'surveys' );
		$sql1    = "CREATE TABLE $surveys (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			title varchar(255) NOT NULL DEFAULT '',
			description text,
			status varchar(20) NOT NULL DEFAULT 'draft',
			settings longtext,
			thank_you text,
			opens_at datetime DEFAULT NULL,
			closes_at datetime DEFAULT NULL,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY status (status)
		) $charset;";

		$questions = self::table( 'questions' );
		$sql2      = "CREATE TABLE $questions (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			survey_id bigint(20) unsigned NOT NULL,
			sort_order int(11) NOT NULL DEFAULT 0,
			question_text text NOT NULL,
			question_type varchar(40) NOT NULL DEFAULT 'short_text',
			options longtext,
			is_required tinyint(1) NOT NULL DEFAULT 0,
			conditional longtext,
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY survey_id (survey_id)
		) $charset;";

		$responses = self::table( 'responses' );
		$sql3      = "CREATE TABLE $responses (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			survey_id bigint(20) unsigned NOT NULL,
			status varchar(20) NOT NULL DEFAULT 'complete',
			respondent_name varchar(191) DEFAULT NULL,
			respondent_business varchar(191) DEFAULT NULL,
			respondent_phone varchar(64) DEFAULT NULL,
			respondent_email varchar(191) DEFAULT NULL,
			respondent_meta longtext,
			ip_hash varchar(64) DEFAULT NULL,
			user_agent varchar(255) DEFAULT NULL,
			started_at datetime NOT NULL,
			completed_at datetime DEFAULT NULL,
			PRIMARY KEY  (id),
			KEY survey_id (survey_id),
			KEY status (status),
			KEY completed_at (completed_at),
			KEY respondent_email (respondent_email)
		) $charset;";

		$answers = self::table( 'answers' );
		$sql4    = "CREATE TABLE $answers (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			response_id bigint(20) unsigned NOT NULL,
			question_id bigint(20) unsigned NOT NULL,
			answer_value longtext,
			PRIMARY KEY  (id),
			KEY response_id (response_id),
			KEY question_id (question_id)
		) $charset;";

		$reports = self::table( 'reports' );
		$sql5    = "CREATE TABLE $reports (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			survey_id bigint(20) unsigned DEFAULT NULL,
			title varchar(255) NOT NULL DEFAULT '',
			content longtext,
			status varchar(20) NOT NULL DEFAULT 'draft',
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY survey_id (survey_id)
		) $charset;";

		$recs = self::table( 'recommendations' );
		$sql6 = "CREATE TABLE $recs (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			report_id bigint(20) unsigned DEFAULT NULL,
			category varchar(40) NOT NULL DEFAULT 'growth',
			title varchar(255) NOT NULL DEFAULT '',
			body longtext,
			evidence longtext,
			priority varchar(20) NOT NULL DEFAULT 'medium',
			status varchar(20) NOT NULL DEFAULT 'not_started',
			notes longtext,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY report_id (report_id),
			KEY category (category),
			KEY status (status)
		) $charset;";

		dbDelta( $sql1 );
		dbDelta( $sql2 );
		dbDelta( $sql3 );
		dbDelta( $sql4 );
		dbDelta( $sql5 );
		dbDelta( $sql6 );

		update_option( 'seeknw_mr_db_version', self::DB_VERSION );
	}

	public static function maybe_upgrade() {
		$v = (int) get_option( 'seeknw_mr_db_version', 0 );
		if ( $v < self::DB_VERSION ) {
			self::install();
		}
	}
}
