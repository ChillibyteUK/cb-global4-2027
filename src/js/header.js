/**
 * Fixed header: transparent over the opening dark band, solid navy once scrolled.
 * If the page does not open with a dark band, the header is solid from the start.
 */
export function initHeader() {
	const header = document.getElementById('masthead');
	if (!header) return;

	const first = document.querySelector('#main > *');
	const darkTop = first && first.matches('.cb-hero, .page-header, .section--dark');
	if (!darkTop) {
		header.classList.add('is-solid');
		document.body.classList.add('has-solid-header');
	}

	const update = () => header.classList.toggle('is-scrolled', window.scrollY > 24);
	update();
	window.addEventListener('scroll', update, { passive: true });
}
