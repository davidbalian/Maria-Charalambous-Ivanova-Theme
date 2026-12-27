<?php
defined( 'ABSPATH' ) || exit;

// Only the existing local plugin files can be imported. Never move or rename the originals.
function mci_copy_attachment( $file, $name, $title ) {
	$source = WP_PLUGIN_DIR . '/dac-gallery/' . $file;
	if ( ! is_readable( $source ) ) {
		throw new RuntimeException( 'Missing source ' . $file );
	}
	$files = get_option( 'mci_clinic_import_ids', array() );
	$id = $files[ $file ] ?? 0;
	if ( ! $id || ! wp_get_attachment_url( $id ) ) {
		$tmp = wp_tempnam( $file );
		if ( ! $tmp || ! copy( $source, $tmp ) ) {
			throw new RuntimeException( 'Unable to copy ' . $file );
		}
		$id = media_handle_sideload( array( 'name' => $name, 'tmp_name' => $tmp ), 0, $title );
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			throw new RuntimeException( $id->get_error_message() );
		}
		$files[ $file ] = $id;
		update_option( 'mci_clinic_import_ids', $files, false );
	}
	$dest = get_attached_file( $id );
	if ( ! is_readable( $dest ) || hash_file( 'sha256', $source ) !== hash_file( 'sha256', $dest ) ) {
		throw new RuntimeException( 'File verification failed for ' . $file );
	}
	return (int) $id;
}

function mci_import_gallery( $slug, $title, $numbers ) {
	$ids = get_posts( array(
		'post_type' => 'mci_gallery', 'post_status' => 'publish', 'fields' => 'ids',
		'meta_key' => MCI_Galleries_Constants::META_LOCATION, 'meta_value' => $slug,
		'numberposts' => 2,
	) );
	if ( count( $ids ) > 1 || ( ! $ids && 'page_before_after' === $slug ) ) {
		throw new RuntimeException( 'Check the gallery location ' . $slug );
	}
	$post_id = $ids[0] ?? wp_insert_post( array(
		'post_type' => 'mci_gallery', 'post_status' => 'publish',
		'post_title' => 'Gallery page — ' . $title,
		'meta_input' => array( MCI_Galleries_Constants::META_LOCATION => $slug ),
	) );
	if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
		throw new RuntimeException( 'Cannot edit ' . $title );
	}
	$add = array();
	foreach ( $numbers as $index => $number ) {
		$id = mci_copy_attachment( "view-$number.webp", "clinic-gallery-$number.webp", $title . ' ' . ( $index + 1 ) );
		$add[] = array( 'kind' => 'attachment', 'id' => $id );
		if ( 8 === $number ) {
			update_option( 'mci_migrated_comparison', $id, false );
		}
	}
	$key = MCI_Galleries_Constants::META_IMAGES;
	$old = get_post_meta( $post_id, $key, true );
	if ( '' === $old ) {
		$old = array();
	}
	if ( ! is_array( $old ) ) {
		throw new RuntimeException( 'Unexpected gallery data.' );
	}
	$existing = array_map( 'intval', array_column( $old, 'id' ) );
	$missing = array_filter( $add, static function ( $item ) use ( $existing ) {
		return ! in_array( $item['id'], $existing, true );
	} );
	if ( $missing ) {
		$new = array_merge( $missing, $old );
		update_post_meta( $post_id, $key, wp_slash( $new ), $old );
		if ( get_post_meta( $post_id, $key, true ) !== $new ) {
			throw new RuntimeException( 'Could not verify ' . $title );
		}
	}
}

function mci_import_clinic_media() {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	if ( ! add_option( 'mci_clinic_import_lock', time(), '', false ) ) {
		wp_die( 'An import is already running.' );
	}
	register_shutdown_function( 'delete_option', 'mci_clinic_import_lock' );
	try {
		mci_import_gallery( 'page_smiles', 'Smile gallery', array( 9, 7, 10, 3, 12, 11 ) );
		mci_import_gallery( 'page_clinical', 'Clinical close-ups', array( 13, 2, 1 ) );
		mci_import_gallery( 'page_models', 'Dental models', array( 5, 6, 4, 16, 14, 15 ) );
		mci_import_gallery( 'page_before_after', 'Before and after', array( 8 ) );
		$film = array(
			'video' => mci_copy_attachment( 'smiles.mp4', 'clinic-smiles.mp4', 'Smiles in motion' ),
			'poster' => mci_copy_attachment( 'poster.jpg', 'clinic-smiles-poster.jpg', 'Smiles in motion poster' ),
		);
		if ( ! get_option( 'mci_clinic_film' ) ) {
			update_option( 'mci_clinic_film', $film, false );
		}
		if ( get_option( 'mci_clinic_film' ) !== $film ) {
			throw new RuntimeException( 'Review existing film settings.' );
		}
		update_option( 'mci_media_imported', 1, false );
	} catch ( RuntimeException $error ) {
		wp_die( esc_html( $error->getMessage() ) );
	}
}
