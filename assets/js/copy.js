(function () {
	'use strict';

	// Term rows can be added or replaced by WordPress without a page reload.
	document.addEventListener('click', async event => {
		const cell = event.target.closest('.termsnap-copy');
		if (!cell) return;

		const input = cell.querySelector('input');
		if (event.target === input) {
			input.select();
			return;
		}
		const button = event.target.closest('button');
		if (!button) return;

		const status = cell.querySelector('[role="status"]');
		let copied = false;
		try {
			await navigator.clipboard.writeText(input.value);
			copied = true;
		} catch {
			input.focus();
			input.select();
			try {
				copied = document.execCommand('copy');
			} catch {
				// Keep the shortcode selected for manual copying.
			}
		}
		status.textContent = copied ? button.dataset.success : button.dataset.manual;
		if (copied) {
			button.focus();
			window.setTimeout(() => { status.textContent = ''; }, 2500);
		}
	});
})();
