/* global Swiper */
jQuery( function( $ ) {
	'use strict';

	// ------------------------------------------------------------
	// Woo: Single product gallery (mobile main Swiper + thumbs + main image swap)
	// ------------------------------------------------------------
	$( '.mwm-single-product__gallery' ).each( function() {
		var $root = $( this );

		// Mobile: main gallery swiper (big images).
		// Important: do NOT init Swiper while the element is `display:none` (desktop),
		// otherwise Swiper will compute wrong sizes and look "buggy" after resize.
		var mobileSwiperInstance = null;
		var $mobileSwiperEl = $root.find( '[data-mwm-product-mobile-gallery].swiper' ).first();
		var mobileMql = window.matchMedia ? window.matchMedia( '(max-width: 767px)' ) : null;

		function initMobileSwiper() {
			if ( mobileSwiperInstance || ! $mobileSwiperEl.length || typeof Swiper === 'undefined' ) {
				return;
			}

			var mobileOpts = {
				slidesPerView: 1,
				spaceBetween: 0,
				loop: false,
				watchOverflow: true,
				allowTouchMove: true,
				observer: true,
				observeParents: true,
				resizeObserver: true,
				updateOnWindowResize: true,
				breakpoints: {
					0: {
						slidesPerView: 1,
						spaceBetween: 0
					},
					480: {
						slidesPerView: 1,
						spaceBetween: 0
					},
					640: {
						slidesPerView: 1,
						spaceBetween: 0
					}
				}
			};

			var $paginationEl = $mobileSwiperEl.find( '.swiper-pagination' ).first();
			if ( $paginationEl.length ) {
				mobileOpts.pagination = {
					el: $paginationEl[ 0 ],
					clickable: true
				};
			}

			mobileSwiperInstance = new Swiper( $mobileSwiperEl[ 0 ], mobileOpts );

			// Ensure correct dimensions right after the breakpoint flip.
			window.requestAnimationFrame( function() {
				if ( mobileSwiperInstance ) {
					mobileSwiperInstance.update();
				}
			} );
		}

		function updateMobileSwiper() {
			if ( ! mobileSwiperInstance ) {
				return;
			}

			window.requestAnimationFrame( function() {
				if ( mobileSwiperInstance ) {
					mobileSwiperInstance.update();
				}
			} );
		}

		function destroyMobileSwiper() {
			if ( ! mobileSwiperInstance ) {
				return;
			}
			mobileSwiperInstance.destroy( true, true );
			mobileSwiperInstance = null;
		}

		function syncMobileSwiperToViewport() {
			var isMobile = mobileMql ? !! mobileMql.matches : ( window.innerWidth < 768 );
			if ( isMobile ) {
				initMobileSwiper();
			} else {
				destroyMobileSwiper();
			}
		}

		syncMobileSwiperToViewport();
		if ( mobileMql && typeof mobileMql.addEventListener === 'function' ) {
			mobileMql.addEventListener( 'change', syncMobileSwiperToViewport );
		} else {
			$( window ).on( 'resize orientationchange', syncMobileSwiperToViewport );
		}
		$( window ).on( 'load resize orientationchange', updateMobileSwiper );

		var $main = $root.find( '.mwm-single-product__main-image' ).first();
		if ( ! $main.length ) {
			return;
		}

		var $thumbSwiperEl = $root.find( '[data-mwm-thumbs-swiper].swiper' ).first();
		if ( $thumbSwiperEl.length && typeof Swiper !== 'undefined' ) {
			var prevSel = $thumbSwiperEl.attr( 'data-mwm-thumbs-prev' );
			var nextSel = $thumbSwiperEl.attr( 'data-mwm-thumbs-next' );

			var navPrev = prevSel ? document.querySelector( prevSel ) : null;
			var navNext = nextSel ? document.querySelector( nextSel ) : null;

			new Swiper( $thumbSwiperEl[ 0 ], {
				slidesPerView: 4,
				spaceBetween: 15,
				direction: 'horizontal',
				watchOverflow: true,
				allowTouchMove: true,
				observer: true,
				observeParents: true,
				navigation: ( navPrev && navNext ) ? {
					prevEl: navPrev,
					nextEl: navNext
				} : undefined,
				breakpoints: {
					768: {
						direction: 'vertical',
						slidesPerView: 4,
						spaceBetween: 15
					}
				}
			} );
		}

		var $buttons = $root.find( '[data-mwm-product-src]' );
		if ( ! $buttons.length ) {
			return;
		}

		function setActive( $activeBtn ) {
			$buttons.each( function() {
				var $btn = $( this );
				var isActive = $btn.is( $activeBtn );
				$btn.toggleClass( 'is-active', isActive );
				$btn.attr( 'aria-pressed', isActive ? 'true' : 'false' );
			} );
		}

		$buttons.on( 'click', function() {
			var $btn = $( this );
			var src = $btn.attr( 'data-mwm-product-src' );
			if ( ! src ) {
				return;
			}

			$main.attr( 'src', src );

			var srcset = $btn.attr( 'data-mwm-product-srcset' );
			var sizes = $btn.attr( 'data-mwm-product-sizes' );
			if ( srcset ) {
				$main.attr( 'srcset', srcset );
				if ( sizes ) {
					$main.attr( 'sizes', sizes );
				} else {
					$main.removeAttr( 'sizes' );
				}
			} else {
				$main.removeAttr( 'srcset' );
				$main.removeAttr( 'sizes' );
			}

			var alt = $btn.attr( 'data-mwm-product-alt' );
			if ( alt ) {
				$main.attr( 'alt', alt );
			}

			setActive( $btn );
		} );
	} );

	// ------------------------------------------------------------
	// Slider existente (mwm-slider-1)
	// ------------------------------------------------------------
	$( '.mwm-slider-1' ).each( function() {
		var $this = $( this );
		var swiperId = $this.find( '.swiper' ).attr( 'id' );
		if ( ! swiperId ) {
			return;
		}

		var swiperPrevId = swiperId + '-prev';
		var swiperNextId = swiperId + '-next';

		var swiper = new Swiper( '#' + swiperId, {
			loop: true,
			slidesPerView: 3,
			spaceBetween: 24,
            centeredSlides: true,
			autoplay: {
				delay: 4500,
				disableOnInteraction: false
			},
			navigation: {
				nextEl: '#' + swiperNextId,
				prevEl: '#' + swiperPrevId
			},
			// breakpoints: {
			// 	1024: {
			// 		slidesPerView: 3,
			// 		spaceBetween: 24
			// 	}
			// },
			on: {
				init: function( sw ) {
					updateCounter( sw );
				},
				slideChange: function( sw ) {
					updateCounter( sw );
				}
			}
		} );

		function updateCounter( sw ) {
			var currentSlide = ( sw && typeof sw.realIndex === 'number' ) ? ( sw.realIndex + 1 ) : 1;
			$this.find( '.mwm-slider-1__current' ).text( currentSlide );
		}
	} );

	// ------------------------------------------------------------
	// Bloque: Test Destacados (mwm/tests)
	// ------------------------------------------------------------
	$( '.wp-block-mwm-tests' ).each( function() {
		var $block = $( this );
		var $swiperEl = $block.find( '.mwm-tests__carousel.swiper' ).first();
		if ( ! $swiperEl.length ) {
			return;
		}

		var $prev = $block.find( '.mwm-tests__arrow--prev' ).first();
		var $next = $block.find( '.mwm-tests__arrow--next' ).first();
		var $bar  = $block.find( '.mwm-tests__progress-bar' ).first();

		function updateProgress( sw ) {
			if ( ! $bar.length || ! sw ) {
				return;
			}
			var total = sw.slides ? sw.slides.length : 0;
			var current = ( typeof sw.realIndex === 'number' ? sw.realIndex : sw.activeIndex ) + 1;
			if ( total < 1 ) {
				$bar.css( 'width', '0%' );
				return;
			}
			var pct = Math.min( 100, Math.max( 0, ( current / total ) * 100 ) );
			$bar.css( 'width', pct + '%' );
		}

		var sw = new Swiper( $swiperEl[ 0 ], {
			loop: false,
			slidesPerView: 1,
			spaceBetween: 24,
			centeredSlides: false,
			watchOverflow: true,
			navigation: ( $prev.length && $next.length ) ? {
				prevEl: $prev[ 0 ],
				nextEl: $next[ 0 ]
			} : undefined,
			breakpoints: {
				0:   { slidesPerView: 1, spaceBetween: 24 },
				768: { slidesPerView: 2, spaceBetween: 24 },
				1200:{ slidesPerView: 2.5, spaceBetween: 24 }
			},
			on: {
				init: function( s ) {
					updateProgress( s );
				},
				slideChange: function( s ) {
					updateProgress( s );
				},
				resize: function( s ) {
					updateProgress( s );
				}
			}
		} );

		// En algunos casos Swiper no dispara init si se crea en DOM ya visible.
		updateProgress( sw );
	} );

	// ------------------------------------------------------------
	// Bloque: Testimonio (mwm/testimonio)
	// ------------------------------------------------------------
	$( '.wp-block-mwm-testimonio' ).each( function() {
		var $block = $( this );
		var $swiperEl = $block.find( '.mwm-testimonio__carousel.swiper' ).first();
		if ( ! $swiperEl.length ) {
			return;
		}

		var $pagination = $block.find( '.swiper-pagination' ).first();

		var swiperInstance = null;
		var mqlDesktop = window.matchMedia( '(min-width: 1200px)' );

		function buildOpts( isDesktop ) {
			var opts = isDesktop ? {
				// Desktop (coverflow)
				initialSlide: 1,
				effect: 'coverflow',
				grabCursor: true,
				centeredSlides: true,
				centeredSlidesBounds: true,
				slidesPerView: 3,
				spaceBetween: 0,
				allowTouchMove: true,
				coverflowEffect: {
					rotate: 0,
					stretch: 50,
					depth: 100,
					modifier: 1,
					slideShadows: false
				}
			} : {
				// Móvil / Tablet (sin coverflow)
				effect: 'slide',
				loop: true,
				slidesPerView: 1,
				spaceBetween: 24,
				breakpoints: {
					768: {
						slidesPerView: 2,
						spaceBetween: 24
					}
				}
			};

			if ( $pagination.length ) {
				opts.pagination = { el: $pagination[ 0 ] };
			}

			return opts;
		}

		function initSwiper( isDesktop ) {
			if ( swiperInstance ) {
				swiperInstance.destroy( true, true );
				swiperInstance = null;
			}
			swiperInstance = new Swiper( $swiperEl[ 0 ], buildOpts( isDesktop ) );
		}

		// Init según viewport actual
		initSwiper( mqlDesktop.matches );

		// Re-init cuando cruza 1200px (Swiper no cambia `effect` confiablemente vía breakpoints)
		if ( typeof mqlDesktop.addEventListener === 'function' ) {
			mqlDesktop.addEventListener( 'change', function( e ) {
				initSwiper( e.matches );
			} );
		} else if ( typeof mqlDesktop.addListener === 'function' ) {
			mqlDesktop.addListener( function( e ) {
				initSwiper( e.matches );
			} );
		}
	} );

	// ------------------------------------------------------------
	// Woo: Productos relacionados (single product)
	// ------------------------------------------------------------
	$( '.mwm-related-products' ).each( function() {
		var $section = $( this );
		var $swiperEl = $section.find( '.mwm-related-products__carousel.swiper[data-mwm-related-products]' ).first();
		if ( ! $swiperEl.length ) {
			return;
		}

		var swiperInstance = null;
		var mqlDesktop = window.matchMedia( '(min-width: 1024px)' );

		function buildOpts( isDesktop ) {
			var opts = {
				loop: ! isDesktop,
				watchOverflow: true,
				centeredSlides: false,
				allowTouchMove: ! isDesktop,
				spaceBetween: 20,
				breakpoints: {
					0:    { slidesPerView: 1.1, spaceBetween: 20 },
					768:  { slidesPerView: 2,   spaceBetween: 20 },
					1024: { slidesPerView: 3,   spaceBetween: 20 },
					1200: { slidesPerView: 4,   spaceBetween: 20 }
				}
			};

			if ( ! isDesktop ) {
				opts.autoplay = {
					delay: 4500,
					disableOnInteraction: false
				};
			}

			return opts;
		}

		function initSwiper( isDesktop ) {
			if ( swiperInstance ) {
				swiperInstance.destroy( true, true );
				swiperInstance = null;
			}
			swiperInstance = new Swiper( $swiperEl[ 0 ], buildOpts( isDesktop ) );
		}

		initSwiper( mqlDesktop.matches );

		if ( typeof mqlDesktop.addEventListener === 'function' ) {
			mqlDesktop.addEventListener( 'change', function( e ) {
				initSwiper( e.matches );
			} );
		} else if ( typeof mqlDesktop.addListener === 'function' ) {
			mqlDesktop.addListener( function( e ) {
				initSwiper( e.matches );
			} );
		}
	} );
} );
