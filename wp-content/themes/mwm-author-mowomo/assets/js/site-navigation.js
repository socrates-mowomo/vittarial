( function () {
	function initNavigation() {
		var header = document.getElementById( 'site-header' );
		if ( ! header ) {
			return;
		}

		function setHeaderHeightVar() {
			document.documentElement.style.setProperty( '--mwm-header-height', header.offsetHeight + 'px' );
		}

		function setHeaderScrollState() {
			header.classList.toggle( 'is-scrolled', window.scrollY > 10 );
		}

		setHeaderHeightVar();
		setHeaderScrollState();
		window.addEventListener( 'scroll', setHeaderScrollState, { passive: true } );

		var toggleButton = header.querySelector( '.site-header__menu-toggle' );
		var navigation = header.querySelector( '.site-navigation--primary' );
		var toggleSrText = toggleButton ? toggleButton.querySelector( '.screen-reader-text' ) : null;

		if ( ! toggleButton || ! navigation ) {
			return;
		}

		function setToggleA11y( isOpen ) {
			toggleButton.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
			if ( toggleSrText ) {
				toggleSrText.textContent = isOpen ? 'Cerrar menú principal' : 'Abrir menú principal';
			}
		}

		function closeMenu() {
			header.classList.remove( 'is-menu-open' );
			document.body.classList.remove( 'has-mobile-menu-open' );
			setToggleA11y( false );
		}

		function closeDesktopSubmenus( exceptItem ) {
			if ( window.innerWidth <= 1350 ) {
				return;
			}

			var openItems = navigation.querySelectorAll( '.menu-item-has-children.is-submenu-open' );
			openItems.forEach( function ( item ) {
				if ( exceptItem && item === exceptItem ) {
					return;
				}
				item.classList.remove( 'is-submenu-open' );
			} );
		}

		toggleButton.addEventListener( 'click', function () {
			var isOpen = ! header.classList.contains( 'is-menu-open' );

			header.classList.toggle( 'is-menu-open', isOpen );
			document.body.classList.toggle( 'has-mobile-menu-open', isOpen );
			setToggleA11y( isOpen );
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' ) {
				closeMenu();
				closeDesktopSubmenus();
			}
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( window.innerWidth <= 1350 ) {
				return;
			}

			if ( ! navigation.contains( event.target ) ) {
				closeDesktopSubmenus();
			}
		} );

		navigation.addEventListener( 'click', function ( event ) {
			var link = event.target.closest( 'a' );
			if ( ! link ) {
				return;
			}

			if ( window.innerWidth > 1350 ) {
				var menuItem = link.closest( '.menu-item-has-children' );
				if ( ! menuItem || ! menuItem.contains( link ) ) {
					return;
				}

				var submenu = menuItem.querySelector( '.sub-menu' );
				if ( ! submenu ) {
					return;
				}

				if ( ! menuItem.classList.contains( 'is-submenu-open' ) ) {
					event.preventDefault();
					closeDesktopSubmenus( menuItem );
					menuItem.classList.add( 'is-submenu-open' );
				}
				return;
			}

			closeMenu();
		} );

		window.addEventListener( 'resize', function () {
			setHeaderHeightVar();
			if ( window.innerWidth > 1350 ) {
				closeMenu();
			} else {
				closeDesktopSubmenus();
			}
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initNavigation );
	} else {
		initNavigation();
	}
} )();
