<?php
declare(strict_types=1);

namespace Starter\Core;

/**
 * Works with ACF and Secure Custom Fields (SCF). Field groups are saved as
 * JSON in /acf-json so they are version controlled.
 */
final class Acf implements Module {

	public function register(): void {
		add_filter( 'acf/settings/save_json', array( $this, 'save_path' ) );
		add_filter( 'acf/settings/load_json', array( $this, 'load_paths' ) );
		add_action( 'acf/init', array( $this, 'options_pages' ) );
	}

	/**
	 * wp-admin screens for content that lives in templates rather than in a post.
	 * Field groups target them by menu_slug (see acf-json/group_starter_home_hero.json).
	 */
	public function options_pages(): void {
		if ( ! function_exists( 'acf_add_options_page' ) ) {
			return;
		}

		acf_add_options_page(
			array(
				'page_title' => __( 'Homepage Hero', 'starter' ),
				'menu_title' => __( 'Homepage', 'starter' ),
				'menu_slug'  => 'starter-home-hero',
				'capability' => 'edit_pages',
				'icon_url'   => 'dashicons-admin-home',
				'position'   => 21,
				'redirect'   => false,
			)
		);
	}

	public function save_path(): string {
		return get_theme_file_path( 'acf-json' );
	}

	/**
	 * @param string[] $paths
	 * @return string[]
	 */
	public function load_paths( array $paths ): array {
		unset( $paths[0] );
		$paths[] = get_theme_file_path( 'acf-json' );
		return $paths;
	}
}
