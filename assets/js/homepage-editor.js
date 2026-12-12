(function ($) {
	'use strict';

	$(document).on('click', '.selph-select-image', function (event) {
		event.preventDefault();
		const $control = $(this).closest('.selph-image-control');
		const frame = wp.media({
			title: 'Choose homepage image',
			button: { text: 'Use this image' },
			library: { type: 'image' },
			multiple: false
		});

		frame.on('select', function () {
			const attachment = frame.state().get('selection').first().toJSON();
			const preview = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
			$control.find('input[type="hidden"]').val(attachment.id);
			$control.find('.selph-image-control__preview').html($('<img>', {
				src: preview,
				alt: '',
				css: { maxWidth: '240px', height: 'auto', display: 'block', marginBottom: '8px' }
			}));
			$control.find('.selph-remove-image').prop('disabled', false);
		});
		frame.open();
	});

	$(document).on('click', '.selph-remove-image', function (event) {
		event.preventDefault();
		const $control = $(this).closest('.selph-image-control');
		$control.find('input[type="hidden"]').val('0');
		$control.find('.selph-image-control__preview').empty();
		$(this).prop('disabled', true);
	});
})(jQuery);
