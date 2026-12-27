<?php
defined( 'ABSPATH' ) || exit;

// Allow a staged cutover or rollback without duplicating sections.
function mci_legacy_gallery_active() {
	return function_exists( 'dac_photo_sections' );
}

function mci_clinic_labels() {
	$labels = array(
		'en' => array( 'Smile gallery', 'Clinical close-ups', 'Dental models', 'Smiles in motion', 'Open photo' ),
		'el' => array( 'Χαμόγελα', 'Κλινικές λήψεις', 'Οδοντικά εκμαγεία', 'Χαμόγελα σε κίνηση', 'Άνοιγμα φωτογραφίας' ),
		'ru' => array( 'Галерея улыбок', 'Клинические снимки', 'Модели зубов', 'Улыбки в движении', 'Открыть фото' ),
	);
	return $labels[ mci_get_current_lang() ] ?? $labels['en'];
}

function mci_clinic_photo( $row, $fallback, $fade = false ) {
	$alt = trim( $row['alt'] ) ?: $fallback;
	?>
	<a class="gallery-grid__item dac-photo<?php echo $fade ? ' fade-in' : ''; ?>"
		href="<?php echo esc_url( $row['original'] ?? $row['url'] ); ?>"
		aria-label="<?php echo esc_attr( mci_clinic_labels()[4] . ' — ' . $alt ); ?>">
		<img src="<?php echo esc_url( $row['thumb_url'] ?: $row['url'] ); ?>"
			alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" decoding="async">
	</a>
	<?php
}

function mci_clinic_groups() {
	if ( mci_legacy_gallery_active() ) {
		return;
	}
	foreach ( array( 'page_smiles', 'page_clinical', 'page_models' ) as $index => $location ) {
		$items = MCI_Galleries_Repository::get_items_for_location( $location );
		if ( ! $items ) {
			continue;
		}
		$title = mci_clinic_labels()[ $index ];
		?>
		<section class="dac-views">
			<h2 class="gallery-section__heading"><?php echo esc_html( $title ); ?></h2>
			<div class="gallery-grid">
				<?php foreach ( $items as $number => $row ) : ?>
					<?php mci_clinic_photo( $row, $title . ' ' . ( $number + 1 ) ); ?>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}

function mci_clinic_film() {
	if ( mci_legacy_gallery_active() ) {
		return;
	}
	$media = get_option( 'mci_clinic_film', array() );
	$url = wp_get_attachment_url( $media['video'] ?? 0 );
	if ( empty( $media['video'] ) || ! $url ) {
		return;
	}
	$poster = ! empty( $media['poster'] ) ? wp_get_attachment_image_url( $media['poster'], 'full' ) : false;
	$meta = wp_get_attachment_metadata( $media['video'] );
	?>
	<section id="dac-film" aria-labelledby="dac-film-title">
		<h2 id="dac-film-title"><?php echo esc_html( mci_clinic_labels()[3] ); ?></h2>
		<video controls playsinline preload="none" loading="lazy" aria-labelledby="dac-film-title"
			width="<?php echo absint( $meta['width'] ?? 576 ); ?>" height="<?php echo absint( $meta['height'] ?? 1024 ); ?>"
			<?php if ( $poster ) : ?>poster="<?php echo esc_url( $poster ); ?>"<?php endif; ?>
			src="<?php echo esc_url( $url ); ?>"></video>
	</section>
	<?php
}
