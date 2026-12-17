/**
 * Reveal-on-scroll: elements with [data-reveal] fade up once when they enter
 * the viewport. CSS (sections.css) only hides them under .js and
 * prefers-reduced-motion: no-preference, so no-JS and reduced-motion
 * visitors always see the content.
 */
export function initReveal() {
	const items = document.querySelectorAll('[data-reveal]');
	if (!items.length) return;

	if (!('IntersectionObserver' in window)) {
		items.forEach((el) => el.classList.add('is-visible'));
		return;
	}

	const io = new IntersectionObserver(
		(entries) => {
			entries.forEach((entry) => {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					io.unobserve(entry.target);
				}
			});
		},
		{ rootMargin: '0px 0px -8% 0px', threshold: 0.1 }
	);
	items.forEach((el) => io.observe(el));
}
