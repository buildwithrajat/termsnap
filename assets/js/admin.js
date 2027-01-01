(function ($, wp) {
	'use strict';
	const search = document.getElementById('termsnap-search');
	if (search) {
		const rows = document.querySelectorAll('.termsnap-choice');
		search.addEventListener('input', () => {
			const query = search.value.trim().toLocaleLowerCase();
			let matches = 0;
			rows.forEach(row => {
				row.hidden = !row.textContent.toLocaleLowerCase().includes(query);
				if (!row.hidden) matches++;
			});
			document.getElementById('termsnap-empty').hidden = matches > 0;
		});
	}

	$('.termsnap-picker').each(function () {
		const picker = $(this);
		const input = picker.find('input');
		const preview = picker.children('div');
		const remove = picker.find('.termsnap-remove');
		function clear() {
			input.val(0);
			preview.empty();
			remove.hide();
		}
		remove.toggle(!!Number(input.val())).on('click', clear);
		picker.find('.termsnap-select').on('click', function () {
			const frame = wp.media({ library: { type: 'image' }, multiple: false });
			frame.on('select', function () {
				const image = frame.state().get('selection').first().toJSON();
				const limit = Number($('#termsnap-limit').val() ?? picker.data('limit'));
				if (limit && image.filesizeInBytes > limit * 1024) {
					window.alert(picker.data('error'));
					return;
				}
				input.val(image.id);
				preview.empty().append($('<img>', { alt: '', src: image.sizes?.thumbnail?.url || image.url }));
				remove.show();
			});
			frame.open();
		});
		if (picker.closest('#addtag').length) {
			$(document).ajaxSuccess(function (event, xhr, settings) {
				if (/(^|&)action=add-tag(&|$)/.test(settings.data) && $(xhr.responseXML).find('term').length) {
					clear();
				}
			});
		}
	});
})(jQuery, window.wp);
