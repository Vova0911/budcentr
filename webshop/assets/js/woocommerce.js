jQuery( document ).ready( function( $ ) {

	let filterSidebar        = $( '.ws-filter-sidebar' ),
		openFilterSidebar    = $( '.ws-filter-sidebar-toggle' ),
		closeFilterSidebar   = $( '.ws-close-filter-sidebar' ),
		filterSidebarOverlay = $( '.ws-filter-sidebar-overlay' ),
		stickyCart           = $( '.ws-sticky-panel-add-to-cart' ),
		addToCartButton      = $( '.single_add_to_cart_button' ),
		stickyCheckout       = $( '.ws-sticky-panel-checkout' ),
		variationBtn         = $( '.ws-scroll-to-variable' );

	let throttle = function( fn, threshold, scope ) {

		threshold || ( threshold = 250 );

		let last,
			deferTimer;

		return function () {
			let context = scope || this;

			let now  = +new Date,
				args = arguments;

			if ( last && now < last + threshold ) {

				clearTimeout( deferTimer );

				deferTimer = setTimeout( function () {
					last = now;

					fn.apply( context, args );
				}, threshold );
			} else {
				last = now;

				fn.apply( context, args );
			}
		};
	}

	if ( filterSidebar.length > 0 && openFilterSidebar.length > 0 ) {

		let toggleFilterSidebar = function ( e ) {
			e.preventDefault();
			filterSidebar.toggleClass( 'toggled' );
			filterSidebarOverlay.toggleClass( 'toggled' );
		}

		openFilterSidebar.on( 'click', toggleFilterSidebar );
		filterSidebarOverlay.on( 'click', toggleFilterSidebar );
		closeFilterSidebar.on( 'click', toggleFilterSidebar );
	}

	if (  stickyCart.length > 0 ) {

		let triggerStickyCart = function() {

			if ( addToCartButton.length > 0 ) {
				let buttonBtm = addToCartButton[0].getBoundingClientRect().bottom;

				if ( 0 > buttonBtm ) {
					stickyCart.addClass( 'show' );
				} else {
					stickyCart.removeClass( 'show' );
				}
			}
		}

		$( window ).on( 'load scroll', throttle( triggerStickyCart, 250 ) );

		if ( variationBtn.length > 0 ) {

			variationBtn.on( 'click', function( e ) {
				e.preventDefault();

				let offset = 0,
					adminBar = $( '#wpadminbar' );

				if ( adminBar.length ) {
					offset = offset + adminBar.outerHeight();
				}

				$( 'html, body' ).animate( {
					scrollTop: $( '.variations' ).offset().top - offset
				}, 500 );
			} );
		}
	}

	if ( stickyCheckout.length > 0 ) {

		let triggerStickyCheckout = function() {

			stickyCheckout.addClass( 'show' );

			$( document ).on( 'click', '.ws-continue-shopping > a', function( e ) {
				e.preventDefault();
				stickyCheckout.removeClass( 'show' );
			} );

			$( window ).on( 'scroll', throttle( function() {
				stickyCheckout.removeClass( 'show' );
			}, 250 ) )
		}

		$( document.body ).on( 'added_to_cart', triggerStickyCheckout );
	}
} );
