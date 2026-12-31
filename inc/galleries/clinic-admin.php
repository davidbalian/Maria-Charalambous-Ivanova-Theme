<?php
defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', static function () {
	$screen = add_submenu_page( 'edit.php?post_type=mci_gallery', 'Gallery videos', 'Gallery videos', 'manage_options', 'mci-film', 'mci_film_settings' );
	add_action( 'load-' . $screen, static function () {
		wp_enqueue_media();
		wp_enqueue_script( 'mci-film-picker', get_template_directory_uri() . '/assets/js/film-picker.js', array( 'media-editor' ), MCI_THEME_VERSION, true );
	} );
} );

function mci_film_settings() {
	$media = get_option( 'mci_clinic_film', array() );
	?>
	<div class="wrap">
		<h1>Gallery videos</h1>
		<?php if ( isset( $_GET['saved'] ) ) : ?>
			<div class="notice notice-success"><p>Gallery settings saved.</p></div>
		<?php endif; ?>
		<p>Both videos appear on the homepage and gallery in all three languages. Remove either independently. Library files are retained.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="mci_save_film">
			<?php wp_nonce_field( 'mci_save_film' ); ?>
			<?php foreach ( array( 'video' => 'Video 1', 'poster' => 'Poster 1', 'video2' => 'Video 2', 'poster2' => 'Poster 2' ) as $key => $label ) :
				$id = absint( $media[ $key ] ?? 0 );
				?>
				<fieldset data-film="<?php echo esc_attr( rtrim( $key, '2' ) ); ?>">
					<h2><?php echo esc_html( $label ); ?></h2>
					<input type="hidden" name="<?php echo esc_attr( $key ); ?>" value="<?php echo $id; ?>">
					<p aria-live="polite"><?php echo esc_html( $id ? get_the_title( $id ) : 'None selected' ); ?></p>
					<div class="film-preview">
						<?php if ( $id && 'poster' === rtrim( $key, '2' ) ) : ?>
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
	foreach ( array( 'video' => 'video', 'poster' => 'image', 'video2' => 'video', 'poster2' => 'image' ) as $key => $type ) {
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
