<?php
namespace LPB;

if ( !defined( 'ABSPATH' ) ) { exit; }

if( !class_exists( 'LPB\Mimes' ) ){
	/**
	 * Lets users who can upload files add Lottie animations (.json and .lottie) to the media library.
	 *
	 * The file content is checked before WordPress accepts it: a .json file must be a Lottie
	 * animation and a .lottie file must be a zip archive. Anything else is refused.
	 */
	class Mimes {
		const MIME = 'application/json';

		public function __construct() {
			add_filter( 'upload_mimes', [$this, 'uploadMimes'] );
			add_filter( 'wp_check_filetype_and_ext', [$this, 'checkFileTypeAndExt'], 10, 5 );
		}

		/**
		 * Adds the Lottie extensions to the allowed upload types.
		 *
		 * @param array $mimes Allowed mime types keyed by extension.
		 * @return array
		 */
		public function uploadMimes( $mimes ) {
			$mimes['json'] = self::MIME;
			$mimes['lottie'] = self::MIME;
			return $mimes;
		}

		/**
		 * Confirms the type of a .json or .lottie upload from its content.
		 *
		 * @param array       $data     Values for the extension, mime type, and corrected filename.
		 * @param string      $file     Full path to the uploaded file.
		 * @param string      $filename The name of the file.
		 * @param array|null  $mimes    Allowed mime types keyed by extension.
		 * @param string|bool $realMime The actual mime type or false if the type cannot be determined.
		 * @return array
		 */
		public function checkFileTypeAndExt( $data, $file, $filename, $mimes, $realMime = null ) {
			$ext = strtolower( pathinfo( (string) $filename, PATHINFO_EXTENSION ) );

			if ( !in_array( $ext, [ 'json', 'lottie' ], true ) ) {
				return $data;
			}

			// Not a real Lottie animation, so refuse the upload.
			if ( !self::isLottieFile( $file, $ext ) ) {
				return [
					'ext'             => false,
					'type'            => false,
					'proper_filename' => false
				];
			}

			return [
				'ext'             => $ext,
				'type'            => self::MIME,
				'proper_filename' => false
			];
		}

		/**
		 * Checks that the file really is a Lottie animation.
		 *
		 * @param string $file Full path to the uploaded file.
		 * @param string $ext  File extension, json or lottie.
		 * @return bool
		 */
		public static function isLottieFile( $file, $ext ) {
			if ( !is_string( $file ) || '' === $file || !is_readable( $file ) ) {
				return false;
			}

			if ( 'lottie' === $ext ) {
				// A .lottie file is a zip archive.
				$handle = fopen( $file, 'rb' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
				if ( !$handle ) {
					return false;
				}
				$signature = fread( $handle, 4 ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fread
				fclose( $handle ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose

				return "PK\x03\x04" === $signature;
			}

			// A Lottie JSON animation is an object with layers and a frame range.
			$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

			return is_array( $data ) && isset( $data['layers'], $data['op'] ) && is_array( $data['layers'] );
		}
	}
	new Mimes();
}
