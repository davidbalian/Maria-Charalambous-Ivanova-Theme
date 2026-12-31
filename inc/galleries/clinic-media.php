<?php
defined( 'ABSPATH' ) || exit;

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
			<?php if ( ! $fade && ! empty( $row['width'] ) && ! empty( $row['height'] ) ) : ?>
				width="<?php echo absint( $row['width'] ); ?>" height="<?php echo absint( $row['height'] ); ?>"
			<?php endif; ?>
			alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" decoding="async">
	</a>
	<?php
}

function mci_clinic_groups() {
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
	$media = get_option( 'mci_clinic_film', array() );
	$films = array();
	foreach ( array( '2', '' ) as $suffix ) {
		$id = absint( $media[ 'video' . $suffix ] ?? 0 );
		$url = $id ? wp_get_attachment_url( $id ) : false;
		if ( ! $url ) {
			continue;
		}
		$meta = wp_get_attachment_metadata( $id );
		$poster_id = absint( $media[ 'poster' . $suffix ] ?? 0 );
		$films[] = array(
			'url'    => $url,
			'poster' => $poster_id ? wp_get_attachment_image_url( $poster_id, 'full' ) : false,
			'width'  => absint( $meta['width'] ?? 576 ),
			'height' => absint( $meta['height'] ?? 1024 ),
		);
	}
	if ( ! $films ) {
		return;
	}
	$title = mci_clinic_labels()[3];
	?>
	<section id="dac-film" aria-labelledby="dac-film-title">
		<h2 id="dac-film-title"><?php echo esc_html( $title ); ?></h2>
		<div class="mci-films">
			<?php foreach ( $films as $i => $film ) : ?>
				<video controls playsinline preload="none" loading="lazy"
					class="<?php echo $film['width'] > $film['height'] ? 'wide' : 'portrait'; ?>"
					aria-label="<?php echo esc_attr( $title . ' ' . ( $i + 1 ) ); ?>"
					width="<?php echo $film['width']; ?>" height="<?php echo $film['height']; ?>"
					<?php if ( $film['poster'] ) : ?>poster="<?php echo esc_url( $film['poster'] ); ?>"<?php endif; ?>
					src="<?php echo esc_url( $film['url'] ); ?>"></video>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
}
