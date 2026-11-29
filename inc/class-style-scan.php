<?php
/**
 * DBCM_Style_Scan — Rilevamento di servizi esterni negli stili registrati (3.9.2).
 *
 * Logica pura, senza dipendenze da WordPress, usata dallo scanner
 * (DBCM_Scanner::detect_google_fonts_from_styles) e testabile in isolamento.
 *
 * @package DBCM
 * @since 3.9.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'DBCM_Style_Scan' ) ) {

	/**
	 * Analisi degli stili registrati.
	 */
	class DBCM_Style_Scan {

		/**
		 * Handle degli stili che caricano Google Fonts, esclusi quelli ignorati.
		 *
		 * @param array    $registered Mappa handle => oggetto con proprietà src (WP_Styles::$registered).
		 * @param string[] $ignore     Handle da escludere (es. gli stili di default del core).
		 * @return string[]
		 */
		public static function google_fonts_handles( $registered, $ignore = array() ) {
			$ignore = array_flip( array_map( 'strval', (array) $ignore ) );
			$found  = array();
			foreach ( (array) $registered as $handle => $style ) {
				if ( isset( $ignore[ (string) $handle ] ) ) {
					continue;
				}
				$src = is_object( $style ) && isset( $style->src ) ? (string) $style->src : '';
				if ( false !== stripos( $src, 'fonts.googleapis.com' ) || false !== stripos( $src, 'fonts.gstatic.com' ) ) {
					$found[] = (string) $handle;
				}
			}
			return $found;
		}
	}
}
