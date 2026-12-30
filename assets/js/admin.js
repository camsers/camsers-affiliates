(() => {
	const field = document.getElementById('camsers-affiliate-shortcode');
	const button = document.getElementById('camsers-affiliate-copy');
	const status = document.getElementById('camsers-affiliate-copy-status');
	if (!field || !button || !status) return;

	button.addEventListener('click', async () => {
		status.textContent = '';
		try {
			await navigator.clipboard.writeText(field.value);
			status.textContent = button.dataset.copied;
		} catch {
			field.focus();
			field.select();
			let copied = false;
			try {
				copied = document.execCommand('copy');
			} catch {
				// Leave the shortcode selected for manual copying.
			}
			if (copied) {
				button.focus();
			}
			status.textContent = copied ? button.dataset.copied : button.dataset.copyManually;
		}
	});

	button.hidden = false;
})();
