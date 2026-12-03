(function () {
	'use strict';

	var navigation = document.querySelector('.site-nav');
	var toggle = document.querySelector('.site-nav__toggle');
	var progressBar = document.querySelector('.roadbook-progress__bar');

	if (navigation && toggle) {
		toggle.addEventListener('click', function () {
			var isOpen = navigation.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
			toggle.querySelector('.site-nav__toggle-label').textContent = isOpen ? 'Cerrar menú' : 'Abrir menú';
		});

		navigation.addEventListener('click', function (event) {
			if (event.target.closest('a')) {
				navigation.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
				toggle.querySelector('.site-nav__toggle-label').textContent = 'Abrir menú';
			}
		});
	}

	if (progressBar) {
		var updateProgress = function () {
			var scrollable = document.documentElement.scrollHeight - window.innerHeight;
			var progress = scrollable > 0 ? (window.scrollY / scrollable) * 100 : 0;
			progressBar.style.width = Math.min(progress, 100) + '%';
		};

		window.addEventListener('scroll', updateProgress, { passive: true });
		window.addEventListener('resize', updateProgress);
		updateProgress();
	}
}());
