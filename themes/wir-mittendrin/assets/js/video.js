/**
 * Hintergrundvideos anhalten und fortsetzen (A11.11, WCAG 2.2.2).
 * Bei „Bewegung reduzieren“ bleibt das Video angehalten (CSS blendet es zusätzlich aus).
 */
const reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' );

for ( const button of document.querySelectorAll( '.wm-video-toggle' ) ) {
	const video = button
		.closest( '.wp-block-cover' )
		?.querySelector( '.wp-block-cover__video-background' );
	if ( ! video ) {
		continue;
	}
	const update = () => {
		button.textContent = video.paused
			? button.dataset.labelPlay
			: button.dataset.labelPause;
	};
	if ( reduce.matches ) {
		video.pause();
		video.removeAttribute( 'autoplay' );
		continue;
	}
	button.hidden = false;
	button.addEventListener( 'click', () => {
		if ( video.paused ) {
			video.play();
		} else {
			video.pause();
		}
	} );
	video.addEventListener( 'play', update );
	video.addEventListener( 'pause', update );
	update();
}
