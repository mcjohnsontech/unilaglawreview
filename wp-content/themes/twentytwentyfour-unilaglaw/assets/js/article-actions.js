( function () {
	'use strict';

	const status = document.querySelector( '[data-article-action-status]' );

	function announce( message ) {
		if ( status ) {
			status.textContent = '';
			window.requestAnimationFrame( function () {
				status.textContent = message;
			} );
		}
	}

	document.addEventListener( 'click', async function ( event ) {
		const copyButton = event.target.closest( '[data-copy-citation]' );
		if ( copyButton ) {
			const citation = copyButton.getAttribute( 'data-copy-citation' ) || '';

			try {
				if ( ! navigator.clipboard || ! window.isSecureContext ) {
					throw new Error( 'Clipboard API unavailable' );
				}
				await navigator.clipboard.writeText( citation );
				announce( copyButton.getAttribute( 'data-success-message' ) || 'Citation copied.' );
			} catch ( error ) {
				announce( copyButton.getAttribute( 'data-error-message' ) || 'Citation could not be copied. Please select and copy it manually.' );
			}
			return;
		}

		if ( event.target.closest( '[data-print-article]' ) ) {
			window.print();
		}
	} );
}() );
