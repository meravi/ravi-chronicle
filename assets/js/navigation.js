( function() {
	var container = document.getElementById( 'masthead' );

	if ( ! container ) {
		return;
	}

	var button = container.querySelector( '.menu-toggle' );
	var navigation = container.querySelector( '.main-navigation' );

	if ( ! button || ! navigation ) {
		return;
	}

	button.addEventListener( 'click', function() {
		var expanded = this.getAttribute( 'aria-expanded' ) === 'true';
		this.setAttribute( 'aria-expanded', expanded ? 'false' : 'true' );
		navigation.classList.toggle( 'is-open' );
	} );

	document.addEventListener( 'keyup', function( event ) {
		if ( event.key === 'Escape' && navigation.classList.contains( 'is-open' ) ) {
			navigation.classList.remove( 'is-open' );
			button.setAttribute( 'aria-expanded', 'false' );
			button.focus();
		}
	} );
}() );
