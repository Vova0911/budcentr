( function ( $ ) {

	if ( 'undefined' === typeof webshopInfiniteLoadParams ) {
		return;
	}

	let infiniteLoadParams = webshopInfiniteLoadParams; // Localized data.

	let infiniteTotal       = parseInt(infiniteLoadParams['infiniteTotal']),
		infiniteCount       = parseInt(infiniteLoadParams['infiniteCount']),
		ajaxUrl             = infiniteLoadParams['ajaxUrl'],
		infiniteNonce       = infiniteLoadParams['infiniteNonce'],
		pagination          = infiniteLoadParams['pagination'],
		loadStatus          = true,
		infiniteLoadEvent   = infiniteLoadParams['infiniteLoadEvent'],
		message             = infiniteLoadParams['allPostsLoadedMessage'];

	function loadArticles( pageNumber ) {

		let data = {
				action : 'webshop_infinite_load',
				page_no: pageNumber,
				nonce: infiniteNonce,
				query_vars: infiniteLoadParams['queryVars'],
			},
			loadMore = $( '.ws-load-more' );

		loadMore.addClass( 'loading' );

		$.post( ajaxUrl, data, function( data ) {
			let posts = $( data );

			loadMore.removeClass( 'loading' );

			$( '#primary > .ws-posts' ).append( posts );

			if( infiniteCount > infiniteTotal ) {
				loadMore.addClass( 'ws-no-more-post' );
				loadMore.html( '<span class="ws-no-more-post-text">' + message + '</span>' );
			}

			loadStatus = true;
		} );
	}

	function inViewPort( el, callback, options = {} ) {

		return new IntersectionObserver( function( entries ) {

				entries.forEach( function( entry ) {
						callback( entry );
					}
				);
			},
			options
		).observe( document.querySelector( el ) );
	}

	if ( 'infinite-load' === pagination ) {

		switch ( infiniteLoadEvent ) {

			case 'button':
				$( document ).on( 'click', '.ws-load-more-btn', function( e ) {

					e.preventDefault();

					if( infiniteCount && infiniteTotal ) {

						if ( infiniteCount > infiniteTotal ) {
							return false;
						}

						loadArticles( infiniteCount );
						infiniteCount++;
					}
				} );

				break;
			case 'scroll' :
				if ( $( '#primary .ws-posts' ).find( 'article:last' ).length > 0 ) {

					if ( infiniteCount > infiniteTotal ) {
						return false;
					}

					inViewPort( '.ws-infinite-pagination', function( element ) {

						if ( element.isIntersecting ) {

							if ( loadStatus ) {
								loadArticles( infiniteCount );
								infiniteCount++;
								loadStatus = false;
							}
						}
					}, {} );
				}

				break;
		}
	}
} )( jQuery );
