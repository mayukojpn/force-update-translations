<?php
/**
 * Force update translations for themes.
 *
 * @package Force_Update_Translations
 * @author mayukojpn
 * @license GPL-2.0+
 */

/**
 * Theme translation update handler class.
 */
class Theme_Force_Update_Translations extends Force_Update_Translations {
	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'admin_menu' ) );
	}


	/**
	 * Generate theme translation update option.
	 */
	public function admin_menu() {
		// Add theme translation option if user Locale is not 'en_US'.
		// Checked here, not in the constructor: when plugins load, the current user is not set yet,
		// so get_user_locale() would return the site locale instead.
		if ( get_user_locale() === 'en_US' ) {
			return;
		}

		$theme_page = add_theme_page(
			esc_html__( 'Update translation', 'force-update-translations' ),
			esc_html__( 'Update translation', 'force-update-translations' ),
			'edit_theme_options',
			'force_translate',
			array( $this, 'get_theme_translations' )
		);
	}

	/**
	 * Get theme translations and handle update requests.
	 *
	 * @return void
	 */
	public function get_theme_translations() {

		// Get current theme data.
		$current_theme = wp_get_theme();

		// Add current theme.
		$themes[ $current_theme->get_stylesheet() ] = $current_theme;

		// Get parent theme data.
		$parent_theme = $current_theme->parent();

		// Check if has a parent theme and it exists.
		if ( $parent_theme && $parent_theme->exists() ) {
			// Add parent theme.
			$themes[ $parent_theme->get_stylesheet() ] = $parent_theme;
		}

		$projects = array();

		foreach ( $themes as $stylesheet => $theme ) {

			// Ask GlotPress, not the theme directory: a theme can be translated there before it is listed
			// (e.g. a new default theme before its WordPress release). Only a 404 hides the theme;
			// on a network error the button stays and the download reports the problem.
			$response = wp_remote_head(
				$this->get_source_path( 'wp-themes/' . $theme->get( 'TextDomain' ), get_user_locale() ),
				array( 'redirection' => 5 )
			);
			if ( 404 === wp_remote_retrieve_response_code( $response ) ) {
				continue;
			}

			$projects[ $stylesheet ] = array(
				'type'        => 'theme',
				'sub_project' => array(
					'slug' => $theme->get( 'TextDomain' ),
					'name' => $theme->get( 'Name' ),
				),
			);
		}

		// Check if form was submitted.
		$show_results = false;
		if ( isset( $_POST['force_translate_themes'] ) ) {
			// Verify nonce for CSRF protection.
			if ( ! isset( $_POST['force_translate_themes_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['force_translate_themes_nonce'] ) ), 'force_translate_themes' ) ) {
				wp_die( esc_html__( 'Security verification failed. Please refresh the page and try again.', 'force-update-translations' ) );
			}

			// Check user permission.
			if ( ! current_user_can( 'edit_theme_options' ) ) {
				wp_die( esc_html__( 'You do not have permission to update translation files.', 'force-update-translations' ) );
			}

			// Get projects translation files.
			parent::get_files( $projects );
			$show_results = true;
		}

		?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Update translation', 'force-update-translations' ); ?></h1>
		<p>
			<?php
			// Check if has a parent theme and it exists.
			if ( $parent_theme && $parent_theme->exists() ) {
				esc_html_e( 'Translation updates for your active child and parent themes.', 'force-update-translations' );
			} else {
				esc_html_e( 'Translation updates for your active theme.', 'force-update-translations' );
			}
			?>
		</p>

		<?php if ( ! empty( $projects ) ) : ?>
			<form method="post" action="">
				<?php wp_nonce_field( 'force_translate_themes', 'force_translate_themes_nonce' ); ?>
				<?php submit_button( __( 'Update translation', 'force-update-translations' ), 'primary', 'force_translate_themes' ); ?>
			</form>
		<?php else : ?>
			<p><?php esc_html_e( 'Your active theme is not available on WordPress.org. Only themes from WordPress.org support translation updates.', 'force-update-translations' ); ?></p>
		<?php endif; ?>

		<?php if ( $show_results ) : ?>
			<div class="update-messages">
			<!-- Results are displayed via admin_notices in parent class -->
		</div>
		<?php endif; ?>
	</div>
		<?php
	}
}

new Theme_Force_Update_Translations();
