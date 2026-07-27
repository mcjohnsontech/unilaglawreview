( function () {
	'use strict';

	const masthead = document.querySelector( '.mast' );
	const toggle = document.querySelector( '.mast-menu-toggle' );
	const navigation = document.getElementById( 'mast-navigation' );

	if ( ! masthead || ! toggle || ! navigation ) {
		return;
	}

	masthead.classList.add( 'has-navigation-js' );

	const mobileQuery = window.matchMedia( '(max-width: 980px)' );

	function setMenuState( isOpen, returnFocus ) {
		toggle.setAttribute( 'aria-expanded', String( isOpen ) );
		masthead.classList.toggle( 'is-menu-open', isOpen );

		if ( ! isOpen && returnFocus ) {
			toggle.focus();
		}
	}

	toggle.addEventListener( 'click', function () {
		setMenuState( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
	} );

	navigation.addEventListener( 'click', function ( event ) {
		if ( event.target.closest( 'a' ) && mobileQuery.matches ) {
			setMenuState( false );
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'Escape' && toggle.getAttribute( 'aria-expanded' ) === 'true' ) {
			setMenuState( false, true );
		}
	} );

	document.addEventListener( 'click', function ( event ) {
		if (
			mobileQuery.matches &&
			toggle.getAttribute( 'aria-expanded' ) === 'true' &&
			! masthead.contains( event.target )
		) {
			setMenuState( false );
		}
	} );

	function handleBreakpointChange( event ) {
		if ( ! event.matches ) {
			setMenuState( false );
		}
	}

	if ( mobileQuery.addEventListener ) {
		mobileQuery.addEventListener( 'change', handleBreakpointChange );
	} else {
		mobileQuery.addListener( handleBreakpointChange );
	}
}() );
