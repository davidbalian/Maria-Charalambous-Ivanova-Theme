document.querySelectorAll('[data-film]').forEach(function (field) {
	const video = field.dataset.film === 'video';
	const button = field.querySelector('[data-pick]');
	function display(file) {
		field.querySelector('input').value = file ? file.id : 0;
		field.querySelector('p').textContent = file ? file.title : 'None selected';
		const preview = field.querySelector('.film-preview');
		preview.replaceChildren();
		if (!file) return;
		const node = document.createElement(video ? 'video' : 'img');
		node.width = 180;
		if (video) {
			node.controls = true;
			node.preload = 'none';
		} else node.alt = file.alt || '';
		node.src = file.url;
		preview.append(node);
	}
	button.addEventListener('click', function () {
		const frame = wp.media({
			title: button.textContent, multiple: false,
			library: {type: video ? 'video' : 'image'},
			button: {text: video ? 'Use video' : 'Use poster'}
		});
		frame.on('select', function () {
			display(frame.state().get('selection').first().toJSON());
		});
		frame.open();
	});
	field.querySelector('[data-clear]').addEventListener('click', function () { display(null); });
});
