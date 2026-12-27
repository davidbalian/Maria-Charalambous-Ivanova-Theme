<?php
defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', static function () {
	$screen = add_submenu_page( 'edit.php?post_type=mci_gallery', 'Gallery video', 'Gallery video', 'manage_options', 'mci-film', 'mci_film_settings' );
	add_action( 'load-' . $screen, static function () {
		wp_enqueue_media();
		wp_enqueue_script( 'mci-film-picker', get_template_directory_uri() . '/assets/js/film-picker.js', array( 'media-editor' ), MCI_THEME_VERSION, true );
	} );
} );

function mci_film_settings() {
	$media = get_option( 'mci_clinic_film', array() );
	?>
	<div class="wrap">
		<h1>Gallery video</h1>
		<?php if ( isset( $_GET['saved'] ) ) : ?>
			<div class="notice notice-success"><p>Gallery settings saved.</p></div>
		<?php endif; ?>
		<?php if ( mci_legacy_gallery_active() ) : ?>
			<?php if ( get_option( 'mci_media_imported' ) ) : ?>
				<p>Import complete. 16 photos, one video and one poster copied. Deactivate Dental Art Clinic Gallery Film and Hero to use the theme.</p>
			<?php else : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="mci_import_media">
					<?php wp_nonce_field( 'mci_import_media' ); ?>
					<p>Copy the current plugin media into the Media Library and create editable gallery entries. The original files stay in place.</p>
					<?php submit_button( 'Import clinic media' ); ?>
				</form>
			<?php endif; ?>
		<?php endif; ?>
		<p>This video appears on the homepage and gallery in all three languages. Removing the video hides both players. Library files are retained.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="mci_save_film">
			<?php wp_nonce_field( 'mci_save_film' ); ?>
			<?php foreach ( array( 'video' => 'Video', 'poster' => 'Poster image' ) as $key => $label ) :
				$id = absint( $media[ $key ] ?? 0 );
				?>
				<fieldset data-film="<?php echo esc_attr( $key ); ?>">
					<h2><?php echo esc_html( $label ); ?></h2>
					<input type="hidden" name="<?php echo esc_attr( $key ); ?>" value="<?php echo $id; ?>">
					<p aria-live="polite"><?php echo esc_html( $id ? get_the_title( $id ) : 'None selected' ); ?></p>
					<div class="film-preview">
						<?php if ( $id && 'poster' === $key ) : ?>
							<?php echo wp_get_attachment_image( $id, 'medium' ); ?>
						<?php elseif ( $id ) : ?>
							<video width="180" controls preload="none" src="<?php echo esc_url( wp_get_attachment_url( $id ) ); ?>"></video>
						<?php endif; ?>
					</div>
					<button type="button" class="button" data-pick>Choose <?php echo esc_html( strtolower( $label ) ); ?></button>
					<button type="button" class="button" data-clear>Remove <?php echo esc_html( strtolower( $label ) ); ?></button>
				</fieldset>
			<?php endforeach; ?>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

function mci_film_authorize( $action ) {
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'upload_files' ) ) {
		wp_die( 'Access denied.' );
	}
	check_admin_referer( $action );
}

function mci_film_return() {
	wp_safe_redirect( admin_url( 'edit.php?post_type=mci_gallery&page=mci-film&saved=1' ) );
	exit;
}

add_action( 'admin_post_mci_save_film', static function () {
	mci_film_authorize( 'mci_save_film' );
	$settings = array();
	foreach ( array( 'video' => 'video', 'poster' => 'image' ) as $key => $type ) {
		if ( ! isset( $_POST[ $key ] ) || ! ctype_digit( (string) $_POST[ $key ] ) ) {
			wp_die( 'Invalid selection.' );
		}
		$id = absint( $_POST[ $key ] );
		if ( $id && ( ! wp_attachment_is( $type, $id ) || ! current_user_can( 'read_post', $id ) || ! wp_get_attachment_url( $id ) ) ) {
			wp_die( 'Invalid media type or inaccessible attachment.' );
		}
		$settings[ $key ] = $id;
	}
	update_option( 'mci_clinic_film', $settings, false );
	mci_film_return();
} );

add_action( 'admin_post_mci_import_media', static function () {
	mci_film_authorize( 'mci_import_media' );
	if ( ! mci_legacy_gallery_active() || get_option( 'mci_media_imported' ) ) {
		wp_die( 'Migration not required.' );
	}
	require_once __DIR__ . '/import-clinic-media.php';
	mci_import_clinic_media();
	mci_film_return();
} );
