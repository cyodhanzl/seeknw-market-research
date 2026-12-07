<?php
/**
 * PDF report generation (Phase 3 foundation).
 * Stores and displays reports; PDF export can be extended with Dompdf or similar.
 *
 * @package SeekNW_Market_Research
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SeekNW_MR_Report {

	public static function init() {
		add_action( 'admin_post_seeknw_mr_print_report', array( __CLASS__, 'print_report' ) );
	}

	public static function print_report() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Forbidden' );
		}
		$id = (int) ( $_GET['id'] ?? 0 );
		check_admin_referer( 'seeknw_mr_print_' . $id );
		global $wpdb;
		$row = $wpdb->get_row(
			$wpdb->prepare( 'SELECT * FROM ' . SeekNW_MR_DB::table( 'reports' ) . ' WHERE id = %d', $id ),
			ARRAY_A
		);
		if ( ! $row ) {
			wp_die( 'Report not found' );
		}
		header( 'Content-Type: text/html; charset=utf-8' );
		?>
		<!DOCTYPE html>
		<html>
		<head>
			<meta charset="utf-8">
			<title><?php echo esc_html( $row['title'] ); ?></title>
			<style>
				body { font-family: system-ui, sans-serif; max-width: 800px; margin: 40px auto; color: #102A43; line-height: 1.5; }
				h1 { color: #102A43; }
				h2 { color: #00A896; border-bottom: 2px solid #00A896; padding-bottom: 4px; }
				.meta { color: #64748b; margin-bottom: 24px; }
				@media print { .no-print { display: none; } }
			</style>
		</head>
		<body>
			<p class="no-print"><button onclick="window.print()">Print / Save as PDF</button></p>
			<h1><?php echo esc_html( $row['title'] ); ?></h1>
			<p class="meta">SeekNW · Get found. Get chosen. · <?php echo esc_html( $row['created_at'] ); ?></p>
			<?php echo wp_kses_post( wpautop( $row['content'] ) ); ?>
		</body>
		</html>
		<?php
		exit;
	}
}
