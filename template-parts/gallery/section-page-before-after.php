<?php
/**
 * Gallery page: Before & After grid.
 *
 * Driven by the Galleries CPT (location = page_before_after).
 *
 * @package Maria_Charalambous_Ivanova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = MCI_Galleries_Repository::get_items_for_location( MCI_Galleries_Locations::PAGE_BEFORE_AFTER );
$legacy = mci_legacy_gallery_active();
if ( $legacy ) {
	$comparison = (int) get_option( 'mci_migrated_comparison' );
	$items = array_filter( $items, static function ( $row ) use ( $comparison ) {
		return ! $comparison || ( $row['id'] ?? 0 ) !== $comparison;
	} );
}
if ( empty( $items ) ) {
	return;
}
?>
<section class="gallery-section page-section page-section--footer">
	<div class="container">
		<h2 class="gallery-section__heading fade-in fade-in-delay-0"><?php echo mci_t( 'Before &amp; After' ); ?></h2>
		<div class="gallery-grid" id="page-gallery">
			<?php foreach ( $items as $index => $row ) : ?>
				<?php mci_clinic_photo( $row, mci_t( 'Before &amp; After' ) . ' ' . ( $index + 1 ), true ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
