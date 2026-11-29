<?php
/**
 * Test unit di DBCM_Style_Scan: rilevamento di Google Fonts dagli stili registrati (3.9.2).
 *
 * Il core di WordPress registra sempre "open-sans" e "wp-editor-font" da
 * fonts.googleapis.com (admin ed editor). Prima della 3.9.2 lo scanner li
 * contava e segnalava Google Fonts su qualunque sito, facendo dichiarare
 * alla Cookie Policy un trasferimento a Google inesistente.
 *
 * @package DBCM\Tests
 */

use PHPUnit\Framework\TestCase;

final class StyleScanTest extends TestCase {

	/**
	 * Registro finto: handle => oggetto con src, come WP_Styles::$registered.
	 */
	private function registry( array $map ) {
		$out = array();
		foreach ( $map as $handle => $src ) {
			$out[ $handle ] = (object) array( 'src' => $src );
		}
		return $out;
	}

	public function test_core_handles_are_ignored(): void {
		$registered = $this->registry(
			array(
				'open-sans'      => 'https://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic',
				'wp-editor-font' => 'https://fonts.googleapis.com/css?family=Noto+Serif',
				'dashicons'      => '/wp-includes/css/dashicons.min.css',
			)
		);
		$this->assertSame( array(), DBCM_Style_Scan::google_fonts_handles( $registered, array( 'open-sans', 'wp-editor-font', 'dashicons' ) ) );
	}

	public function test_theme_style_with_google_fonts_is_detected(): void {
		$registered = $this->registry(
			array(
				'open-sans'   => 'https://fonts.googleapis.com/css?family=Open+Sans',
				'theme-fonts' => 'https://fonts.googleapis.com/css2?family=Raleway&display=swap',
				'theme-style' => 'https://example.com/wp-content/themes/t/style.css',
			)
		);
		$this->assertSame( array( 'theme-fonts' ), DBCM_Style_Scan::google_fonts_handles( $registered, array( 'open-sans' ) ) );
	}

	public function test_gstatic_and_case_are_detected(): void {
		$registered = $this->registry(
			array(
				'font-face' => 'https://FONTS.GSTATIC.COM/s/raleway/v28/font.woff2',
			)
		);
		$this->assertSame( array( 'font-face' ), DBCM_Style_Scan::google_fonts_handles( $registered ) );
	}

	public function test_local_fonts_and_bad_entries_are_not_detected(): void {
		$registered = array(
			'local-fonts' => (object) array( 'src' => '/wp-content/themes/t/fonts/raleway.css' ),
			'inline-only' => (object) array( 'src' => false ),
			'no-src'      => (object) array(),
			'not-object'  => 'https://fonts.googleapis.com/css?family=X',
		);
		$this->assertSame( array(), DBCM_Style_Scan::google_fonts_handles( $registered ) );
	}

	public function test_numeric_handles_in_ignore_list(): void {
		$registered = $this->registry( array( '123' => 'https://fonts.googleapis.com/css?family=Y' ) );
		$this->assertSame( array(), DBCM_Style_Scan::google_fonts_handles( $registered, array( 123 ) ) );
	}
}
