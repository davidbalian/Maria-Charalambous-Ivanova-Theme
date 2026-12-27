document.addEventListener('DOMContentLoaded', function () {
	if (!window.lightGallery) return;
	document.querySelectorAll('.dac-views .gallery-grid, #page-gallery').forEach(function (grid) {
		window.lightGallery(grid, {
			selector: '.dac-photo',
			download: false,
			plugins: [window.lgZoom, window.lgThumbnail].filter(Boolean)
		});
	});
});
