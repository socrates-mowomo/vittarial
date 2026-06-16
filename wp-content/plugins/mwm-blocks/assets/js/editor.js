/**
 * editor.js — Bloques mwm
 * ES5 vanilla: sin JSX, sin import/export, sin arrow functions.
 */

( function() {
	'use strict';

	var registerBlockType   = wp.blocks.registerBlockType;
	var createElement       = wp.element.createElement;
	var Fragment            = wp.element.Fragment;
	var ServerSideRender    = wp.serverSideRender;
	var InspectorControls   = wp.blockEditor.InspectorControls;
	var useBlockProps       = wp.blockEditor.useBlockProps;
	var RichText            = wp.blockEditor.RichText;
	var useState            = wp.element.useState;
	var useEffect           = wp.element.useEffect;
	var apiFetch            = wp.apiFetch;

	var mwmIconUrl = window.MWM_BLOCKS && window.MWM_BLOCKS.iconUrl ? window.MWM_BLOCKS.iconUrl : '';
	var mwmBlockIcon = mwmIconUrl
		? createElement( 'img', { src: mwmIconUrl, width: 60, height: 35, style: { width: '60px', height: '35px', objectFit: 'contain' } } )
		: 'admin-generic';

	var _components         = wp.components;
	var PanelBody           = _components.PanelBody;
	var TextControl         = _components.TextControl;
	var TextareaControl     = _components.TextareaControl;
	var ToggleControl       = _components.ToggleControl;
	var RangeControl        = _components.RangeControl;
	var Button              = _components.Button;
	var Notice              = _components.Notice;
	var Spinner             = _components.Spinner;
	var MediaUpload         = wp.blockEditor.MediaUpload;
	var MediaUploadCheck    = wp.blockEditor.MediaUploadCheck;

	// ----------------------------------------------------------------
	// Helpers
	// ----------------------------------------------------------------

	/**
	 * Selector de imagen individual.
	 *
	 * @param {string}   label
	 * @param {string}   value     URL actual
	 * @param {Function} onChange  Recibe la nueva URL
	 */
	function imageSelectorControl( label, value, onChange ) {
		return createElement(
			'div',
			{ style: { marginBottom: '16px' } },
			createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600 } }, label ),
			value
				? createElement(
					'div',
					{ style: { marginBottom: '8px' } },
					createElement( 'img', { src: value, style: { maxWidth: '100%', display: 'block', marginBottom: '6px' } } ),
					createElement(
						Button,
						{ variant: 'secondary', isDestructive: true, onClick: function() { onChange( '' ); } },
						'Eliminar imagen'
					)
				)
				: null,
			createElement(
				MediaUploadCheck,
				null,
				createElement(
					MediaUpload,
					{
						onSelect: function( media ) { onChange( media.url ); },
						allowedTypes: [ 'image' ],
						value: value,
						render: function( ref ) {
							return createElement(
								Button,
								{ variant: 'primary', onClick: ref.open },
								value ? 'Cambiar imagen' : 'Seleccionar imagen'
							);
						}
					}
				)
			)
		);
	}

	/**
	 * Selector de imagen que devuelve ID (y opcionalmente URL para preview).
	 *
	 * @param {string}   label
	 * @param {number}   idValue
	 * @param {string}   urlValue
	 * @param {Function} onChange  Recibe { id, url }
	 */
	function imageIdSelectorControl( label, idValue, urlValue, onChange ) {
		return createElement(
			'div',
			{ style: { marginBottom: '16px' } },
			createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600 } }, label ),
			urlValue
				? createElement(
					'div',
					{ style: { marginBottom: '8px' } },
					createElement( 'img', { src: urlValue, style: { maxWidth: '100%', display: 'block', marginBottom: '6px' } } ),
					createElement(
						Button,
						{
							variant: 'secondary',
							isDestructive: true,
							onClick: function() { onChange( { id: 0, url: '' } ); }
						},
						'Eliminar imagen'
					)
				)
				: null,
			createElement(
				MediaUploadCheck,
				null,
				createElement(
					MediaUpload,
					{
						onSelect: function( media ) { onChange( { id: media && media.id ? media.id : 0, url: media && media.url ? media.url : '' } ); },
						allowedTypes: [ 'image' ],
						value: idValue || 0,
						render: function( ref ) {
							return createElement(
								Button,
								{ variant: 'primary', onClick: ref.open },
								urlValue ? 'Cambiar imagen' : 'Seleccionar imagen'
							);
						}
					}
				)
			)
		);
	}

	/**
	 * Selector de galería (múltiples imágenes).
	 *
	 * @param {string}   label
	 * @param {Array}    list      Array de { url, id }
	 * @param {Function} onChange
	 * @param {string}   helpText  Opcional
	 */
	function mediaCollectionControl( label, list, onChange, helpText ) {
		list = Array.isArray( list ) ? list : [];

		return createElement(
			'div',
			{ style: { marginBottom: '16px' } },
			createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600 } }, label ),
			helpText ? createElement( 'p', { style: { fontSize: '12px', color: '#757575', margin: '0 0 8px' } }, helpText ) : null,
			list.length
				? createElement(
					'div',
					{ style: { display: 'flex', flexWrap: 'wrap', gap: '8px', marginBottom: '8px' } },
					list.map( function( img, i ) {
						return createElement(
							'div',
							{ key: i, style: { position: 'relative', width: '60px', height: '60px' } },
							createElement( 'img', { src: img.url, style: { width: '60px', height: '60px', objectFit: 'cover', display: 'block' } } ),
							createElement(
								Button,
								{
									style: { position: 'absolute', top: 0, right: 0, padding: '2px 4px', minHeight: 0, background: 'rgba(0,0,0,0.6)', color: '#fff', border: 'none', cursor: 'pointer' },
									onClick: function() {
										var next = list.filter( function( _, idx ) { return idx !== i; } );
										onChange( next );
									}
								},
								'×'
							)
						);
					} )
				)
				: null,
			createElement(
				MediaUploadCheck,
				null,
				createElement(
					MediaUpload,
					{
						onSelect: function( medias ) {
							var next = medias.map( function( m ) { return { id: m.id, url: m.url }; } );
							onChange( next );
						},
						allowedTypes: [ 'image' ],
						multiple: true,
						gallery: true,
						value: list.map( function( img ) { return img.id; } ),
						render: function( ref ) {
							return createElement(
								Button,
								{ variant: 'primary', onClick: ref.open },
								list.length ? 'Editar galería' : 'Seleccionar imágenes'
							);
						}
					}
				)
			)
		);
	}

	/**
	 * Preview server-side del bloque envuelto en el wrapper con blockProps.
	 * useBlockProps añade los event handlers necesarios para selección en el editor.
	 */
	function renderServerPreview( name, attributes ) {
		var blockProps = useBlockProps();
		return createElement(
			'div',
			blockProps,
			createElement( ServerSideRender, { block: name, attributes: attributes } )
		);
	}

	/**
	 * Orden visual del CPT team: si no hay IDs guardados, el de la API (fecha);
	 * si hay, respeta esos IDs y cola el resto al final.
	 */
	function mwmEquipoComputeDisplayOrder( posts, orderedIds ) {
		posts = Array.isArray( posts ) ? posts.slice() : [];
		orderedIds = Array.isArray( orderedIds )
			? orderedIds.map( function( id ) { return parseInt( id, 10 ) || 0; } ).filter( function( id ) { return id > 0; } )
			: [];
		var byId = {};
		posts.forEach( function( p ) { byId[ p.id ] = p; } );
		if ( ! orderedIds.length ) {
			return posts;
		}
		var out = [];
		var seen = {};
		orderedIds.forEach( function( id ) {
			if ( byId[ id ] && ! seen[ id ] ) {
				out.push( byId[ id ] );
				seen[ id ] = true;
			}
		} );
		posts.forEach( function( p ) {
			if ( ! seen[ p.id ] ) {
				out.push( p );
				seen[ p.id ] = true;
			}
		} );
		return out;
	}

	function MwmEquipoInspectorPanel( props ) {
		var at = props.at;
		var set = props.set;
		var postsSt = useState( [] );
		var posts = postsSt[ 0 ];
		var setPosts = postsSt[ 1 ];
		var loadSt = useState( true );
		var loading = loadSt[ 0 ];
		var setLoading = loadSt[ 1 ];
		var errSt = useState( '' );
		var err = errSt[ 0 ];
		var setErr = errSt[ 1 ];

		useEffect( function() {
			apiFetch( { path: '/wp/v2/team?per_page=100&status=publish' } )
				.then( function( data ) {
					setPosts( Array.isArray( data ) ? data : [] );
					setErr( '' );
				} )
				.catch( function( e ) {
					setErr( ( e && e.message ) ? e.message : 'No se pudo cargar el equipo.' );
				} )
				.then( function() {
					setLoading( false );
				} );
		}, [] );

		var orderedIds = Array.isArray( at.orderedTeamMemberIds ) ? at.orderedTeamMemberIds : [];
		var orderedPosts = mwmEquipoComputeDisplayOrder( posts, orderedIds );

		function moveIndex( from, to ) {
			if ( from < 0 || to < 0 || from >= orderedPosts.length || to >= orderedPosts.length || from === to ) {
				return;
			}
			var next = orderedPosts.slice();
			var tmp = next[ from ];
			next[ from ] = next[ to ];
			next[ to ] = tmp;
			set( 'orderedTeamMemberIds', next.map( function( p ) { return p.id; } ) );
		}

		function resetOrder() {
			set( 'orderedTeamMemberIds', [] );
		}

		function postTitle( p ) {
			var title = '';
			if ( p.title && p.title.rendered ) {
				title = p.title.rendered;
			} else if ( typeof p.title === 'string' ) {
				title = p.title;
			}
			if ( title.indexOf( '<' ) !== -1 ) {
				title = title.replace( /<[^>]+>/g, '' );
			}
			return title || ( '#' + p.id );
		}

		if ( loading ) {
			return createElement( PanelBody, { title: 'Equipo', initialOpen: true },
				createElement( Spinner, null )
			);
		}

		if ( err ) {
			return createElement( PanelBody, { title: 'Equipo', initialOpen: true },
				createElement( Notice, { status: 'error', isDismissible: false }, err )
			);
		}

		return createElement(
			PanelBody,
			{ title: 'Equipo', initialOpen: true },
			createElement( Notice, { status: 'info', isDismissible: false },
				'Las tarjetas salen del menú «Equipo». Puedes cambiar solo el orden en esta página; los miembros nuevos se muestran al final hasta que los muevas.'
			),
			! orderedPosts.length
				? createElement( 'p', { className: 'components-base-control__help', style: { marginTop: '8px' } }, 'No hay entradas publicadas en Equipo.' )
				: createElement(
					'div',
					{ style: { marginTop: '12px' } },
					orderedPosts.map( function( p, i ) {
						return createElement(
							'div',
							{
								key: p.id,
								style: {
									display: 'flex',
									alignItems: 'center',
									gap: '8px',
									marginBottom: '8px',
									padding: '8px',
									border: '1px solid #dcdcde',
									borderRadius: '4px',
									background: '#fff'
								}
							},
							createElement( 'span', { style: { flex: 1, fontSize: '13px' } }, postTitle( p ) ),
							createElement(
								Button,
								{
									variant: 'secondary',
									disabled: i === 0,
									onClick: function() { moveIndex( i, i - 1 ); },
									'aria-label': 'Subir'
								},
								'↑'
							),
							createElement(
								Button,
								{
									variant: 'secondary',
									disabled: i === orderedPosts.length - 1,
									onClick: function() { moveIndex( i, i + 1 ); },
									'aria-label': 'Bajar'
								},
								'↓'
							)
						);
					} ),
					createElement(
						Button,
						{
							variant: 'tertiary',
							onClick: resetOrder,
							style: { marginTop: '8px' }
						},
						'Restaurar orden por fecha'
					)
				)
		);
	}

	// ----------------------------------------------------------------
	// Controles por bloque
	// Añadir un bloque `if` por cada bloque nuevo.
	// ----------------------------------------------------------------

	function controlsForBlock( name, at, set ) {

		if ( name === 'mwm/tests' ) {
			var tsItems = Array.isArray( at.items ) ? at.items : [];
			var setTsItems = function( next ) { set( 'items', next ); };
			var updateTsItem = function( idx, field, value ) {
				var next = tsItems.slice();
				var cur  = next[ idx ] || { category: '', name: '', description: '', price: '', imageUrl: '', btnText: '', btnUrl: '#', tags: '', stars: 5 };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setTsItems( next );
			};
			var addTsItem    = function() { setTsItems( tsItems.concat( [ { category: '', name: '', description: '', price: '', imageUrl: '', btnText: 'Más información', btnUrl: '#', tags: '', stars: 5 } ] ) ); };
			var dupTsItem    = function( i ) { var next = tsItems.slice(); next.splice( i + 1, 0, Object.assign( {}, tsItems[ i ] ) ); setTsItems( next ); };
			var remTsItem    = function( i ) { var next = tsItems.slice(); next.splice( i, 1 ); setTsItems( next ); };

			return createElement( PanelBody, { title: 'Test Destacados', initialOpen: true },
				createElement( TextControl,    { label: 'Título sección', value: at.title    || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( TextareaControl, { label: 'Subtítulo',      value: at.subtitle || '', onChange: function( v ) { set( 'subtitle', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextControl, { label: 'Texto ayuda (bottom)', value: at.helpText    || '', onChange: function( v ) { set( 'helpText', v ); } } ),
				createElement( TextControl, { label: 'CTA ayuda texto',      value: at.helpCtaText || '', onChange: function( v ) { set( 'helpCtaText', v ); } } ),
				createElement( TextControl, { label: 'CTA ayuda URL',        value: at.helpCtaUrl  || '', onChange: function( v ) { set( 'helpCtaUrl', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement(
					'div', null,
					createElement(
						'div',
						{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
						createElement( 'p', { style: { margin: 0, fontWeight: 600 } }, 'Tarjetas' ),
						createElement( Button, { variant: 'primary', onClick: addTsItem }, 'Añadir tarjeta' )
					),
					! tsItems.length
						? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin tarjetas. Pulsa "Añadir tarjeta".' )
						: null,
					tsItems.map( function( item, i ) {
						return createElement(
							'div',
							{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
							createElement(
								'div',
								{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
								createElement( 'strong', null, 'Tarjeta ' + ( i + 1 ) ),
								createElement( 'div', { style: { display: 'flex', gap: '8px' } },
									createElement( Button, { variant: 'tertiary', onClick: function() { dupTsItem( i ); } }, 'Duplicar' ),
									createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remTsItem( i ); } }, 'Eliminar' )
								)
							),
							imageSelectorControl( 'Imagen', item.imageUrl || '', function( v ) { updateTsItem( i, 'imageUrl', v ); } ),
							createElement( TextControl, { label: 'Categoría',    value: item.category    || '', onChange: function( v ) { updateTsItem( i, 'category', v ); } } ),
							createElement( TextControl, { label: 'Nombre test',  value: item.name        || '', onChange: function( v ) { updateTsItem( i, 'name', v ); } } ),
							createElement( 'div', { style: { marginBottom: '16px' } },
								createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
								createElement( RichText, {
									tagName: 'p',
									value: item.description || '',
									onChange: function( v ) { updateTsItem( i, 'description', v ); },
									placeholder: 'Escribe la descripción...',
									allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
									style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
								} )
							),
							createElement( TextControl, { label: 'Precio',       value: item.price       || '', onChange: function( v ) { updateTsItem( i, 'price', v ); } } ),
							createElement( RangeControl, { label: 'Estrellas (1-5)', value: item.stars || 5, min: 1, max: 5, step: 1, onChange: function( v ) { updateTsItem( i, 'stars', v ); } } ),
							createElement( TextControl, { label: 'Tags (separados por coma)', value: item.tags || '', onChange: function( v ) { updateTsItem( i, 'tags', v ); } } ),
							createElement( TextControl, { label: 'Texto botón',  value: item.btnText     || '', onChange: function( v ) { updateTsItem( i, 'btnText', v ); } } ),
							createElement( TextControl, { label: 'URL botón',    value: item.btnUrl      || '', onChange: function( v ) { updateTsItem( i, 'btnUrl', v ); } } )
						);
					} )
				)
			);
		}

		if ( name === 'mwm/logros' ) {
			var lgStats = Array.isArray( at.stats ) ? at.stats : [];
			var setLgStats = function( next ) { set( 'stats', next ); };
			var updateLgStat = function( index, field, value ) {
				var next = lgStats.slice();
				var cur  = next[ index ] || { number: '', label: '' };
				next[ index ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setLgStats( next );
			};
			var addLgStat = function() { setLgStats( lgStats.concat( [ { number: '', label: '' } ] ) ); };
			var dupLgStat = function( i ) {
				var next = lgStats.slice();
				next.splice( i + 1, 0, Object.assign( {}, lgStats[ i ] || { number: '', label: '' } ) );
				setLgStats( next );
			};
			var remLgStat = function( i ) {
				var next = lgStats.slice(); next.splice( i, 1 ); setLgStats( next );
			};

			return createElement( PanelBody, { title: 'Logros Credibilidad', initialOpen: true },
				createElement( TextControl,    { label: 'Título',      value: at.title       || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				imageSelectorControl( 'Imagen ancha', at.imageUrl || '', function( v ) { set( 'imageUrl', v ); } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement(
					'div', null,
					createElement(
						'div',
						{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
						createElement( 'p', { style: { margin: 0, fontWeight: 600 } }, 'Estadísticas' ),
						createElement( Button, { variant: 'primary', onClick: addLgStat }, 'Añadir stat' )
					),
					! lgStats.length
						? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin estadísticas. Pulsa "Añadir stat".' )
						: null,
					lgStats.map( function( stat, i ) {
						return createElement(
							'div',
							{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
							createElement(
								'div',
								{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
								createElement( 'strong', null, 'Stat ' + ( i + 1 ) ),
								createElement( 'div', { style: { display: 'flex', gap: '8px' } },
									createElement( Button, { variant: 'tertiary', onClick: function() { dupLgStat( i ); } }, 'Duplicar' ),
									createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remLgStat( i ); } }, 'Eliminar' )
								)
							),
							createElement( TextControl, { label: 'Número / Cifra', value: stat.number || '', onChange: function( v ) { updateLgStat( i, 'number', v ); } } ),
							createElement( TextControl, { label: 'Etiqueta',        value: stat.label  || '', onChange: function( v ) { updateLgStat( i, 'label',  v ); } } )
						);
					} )
				)
			);
		}

		if ( name === 'mwm/propuesta-valor' ) {
			var pvItems = Array.isArray( at.items ) ? at.items : [];
			var setPvItems = function( next ) { set( 'items', next ); };
			var updatePvItem = function( index, field, value ) {
				var next = pvItems.slice();
				var cur  = next[ index ] || { title: '', desc: '', imageUrl: '' };
				next[ index ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setPvItems( next );
			};
			var addPvItem = function() {
				setPvItems( pvItems.concat( [ { title: '', desc: '', imageUrl: '' } ] ) );
			};
			var dupPvItem = function( index ) {
				var src  = pvItems[ index ] || { title: '', desc: '', imageUrl: '' };
				var next = pvItems.slice();
				next.splice( index + 1, 0, Object.assign( {}, src ) );
				setPvItems( next );
			};
			var remPvItem = function( index ) {
				var next = pvItems.slice();
				next.splice( index, 1 );
				setPvItems( next );
			};

			return createElement( PanelBody, { title: 'Propuesta de Valor', initialOpen: true },
				createElement( TextControl, { label: 'Título sección', value: at.title || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( TextControl, { label: 'Texto CTA', value: at.ctaText || '', onChange: function( v ) { set( 'ctaText', v ); } } ),
				createElement( TextControl, { label: 'URL CTA', value: at.ctaUrl || '', onChange: function( v ) { set( 'ctaUrl', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement(
					'div',
					{ style: { marginTop: '8px' } },
					createElement(
						'div',
						{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
						createElement( 'p', { style: { margin: 0, fontWeight: 600 } }, 'Tarjetas' ),
						createElement( Button, { variant: 'primary', onClick: addPvItem }, 'Añadir tarjeta' )
					),
					! pvItems.length
						? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin tarjetas. Pulsa "Añadir tarjeta".' )
						: null,
					pvItems.map( function( item, index ) {
						return createElement(
							'div',
							{ key: index, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
							createElement(
								'div',
								{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
								createElement( 'strong', null, 'Tarjeta ' + ( index + 1 ) ),
								createElement(
									'div',
									{ style: { display: 'flex', gap: '8px' } },
									createElement( Button, { variant: 'tertiary', onClick: function() { dupPvItem( index ); } }, 'Duplicar' ),
									createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remPvItem( index ); } }, 'Eliminar' )
								)
							),
							imageSelectorControl( 'Imagen de fondo', item.imageUrl || '', function( v ) { updatePvItem( index, 'imageUrl', v ); } ),
							createElement( TextControl, { label: 'Título tarjeta', value: item.title || '', onChange: function( v ) { updatePvItem( index, 'title', v ); } } ),
							createElement( 'div', { style: { marginBottom: '16px' } },
								createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
								createElement( RichText, {
									tagName: 'p',
									value: item.desc || '',
									onChange: function( v ) { updatePvItem( index, 'desc', v ); },
									placeholder: 'Escribe la descripción...',
									allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
									style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
								} )
							)
						);
					} )
				)
			);
		}

		if ( name === 'mwm/servicios' ) {
			var svItems = Array.isArray( at.items ) ? at.items : [];
			var setSvItems = function( next ) { set( 'items', next ); };
			var updateSvItem = function( idx, field, value ) {
				var next = svItems.slice();
				var cur  = next[ idx ] || { name: '', description: '', price: '', imageUrl: '', duration: '', sessions: '', btnText: 'Reservar sesión', btnUrl: '#', tags: '' };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setSvItems( next );
			};
			var addSvItem = function() { setSvItems( svItems.concat( [ { name: '', description: '', price: '', imageUrl: '', duration: '', sessions: '', btnText: 'Reservar sesión', btnUrl: '#', tags: '' } ] ) ); };
			var dupSvItem = function( i ) { var next = svItems.slice(); next.splice( i + 1, 0, Object.assign( {}, svItems[ i ] ) ); setSvItems( next ); };
			var remSvItem = function( i ) { var next = svItems.slice(); next.splice( i, 1 ); setSvItems( next ); };

			return createElement( PanelBody, { title: 'Carousel de Servicios', initialOpen: true },
				createElement( TextControl,    { label: 'Título sección', value: at.title    || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( TextareaControl, { label: 'Subtítulo',      value: at.subtitle || '', onChange: function( v ) { set( 'subtitle', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement(
					'div', null,
					createElement(
						'div',
						{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
						createElement( 'p', { style: { margin: 0, fontWeight: 600 } }, 'Tarjetas' ),
						createElement( Button, { variant: 'primary', onClick: addSvItem }, 'Añadir tarjeta' )
					),
					! svItems.length
						? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin tarjetas. Pulsa "Añadir tarjeta".' )
						: null,
					svItems.map( function( item, i ) {
						return createElement(
							'div',
							{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
							createElement(
								'div',
								{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
								createElement( 'strong', null, 'Tarjeta ' + ( i + 1 ) ),
								createElement( 'div', { style: { display: 'flex', gap: '8px' } },
									createElement( Button, { variant: 'tertiary', onClick: function() { dupSvItem( i ); } }, 'Duplicar' ),
									createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remSvItem( i ); } }, 'Eliminar' )
								)
							),
							imageSelectorControl( 'Imagen', item.imageUrl || '', function( v ) { updateSvItem( i, 'imageUrl', v ); } ),
							createElement( TextControl,    { label: 'Nombre servicio', value: item.name        || '', onChange: function( v ) { updateSvItem( i, 'name', v ); } } ),
							createElement( 'div', { style: { marginBottom: '16px' } },
								createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
								createElement( RichText, {
									tagName: 'p',
									value: item.description || '',
									onChange: function( v ) { updateSvItem( i, 'description', v ); },
									placeholder: 'Escribe la descripción...',
									allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
									style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
								} )
							),
							createElement( TextControl, { label: 'Precio',            value: item.price    || '', onChange: function( v ) { updateSvItem( i, 'price',    v ); } } ),
							createElement( TextControl, { label: 'Duración',          value: item.duration || '', onChange: function( v ) { updateSvItem( i, 'duration', v ); } } ),
							createElement( TextControl, { label: 'Sesiones',          value: item.sessions || '', onChange: function( v ) { updateSvItem( i, 'sessions', v ); } } ),
							createElement( TextControl, { label: 'Tags (coma)',        value: item.tags     || '', onChange: function( v ) { updateSvItem( i, 'tags',     v ); } } ),
							createElement( TextControl, { label: 'Texto botón',       value: item.btnText  || '', onChange: function( v ) { updateSvItem( i, 'btnText',  v ); } } ),
							createElement( TextControl, { label: 'URL botón',         value: item.btnUrl   || '', onChange: function( v ) { updateSvItem( i, 'btnUrl',   v ); } } )
						);
					} )
				)
			);
		}

		if ( name === 'mwm/plan-estrella' ) {
			return createElement( PanelBody, { title: 'Plan Estrella', initialOpen: true },
				createElement( TextControl,    { label: 'Badge (etiqueta superior)', value: at.badge  || '', onChange: function( v ) { set( 'badge', v ); } } ),
				createElement( TextareaControl, { label: 'Título',                   value: at.title  || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Tarjeta "Lo que incluye" (teal)' ),
				createElement( TextControl,    { label: 'Título tarjeta',   value: at.includesTitle || '', onChange: function( v ) { set( 'includesTitle', v ); } } ),
				createElement( TextareaControl, { label: 'Texto (un ítem por línea)', value: at.includesText  || '', onChange: function( v ) { set( 'includesText', v ); }, rows: 6 } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Tarjeta "Ideal para" (oscura)' ),
				createElement( TextControl,    { label: 'Título tarjeta',   value: at.idealTitle || '', onChange: function( v ) { set( 'idealTitle', v ); } } ),
				createElement( TextareaControl, { label: 'Texto (un ítem por línea)', value: at.idealText  || '', onChange: function( v ) { set( 'idealText', v ); }, rows: 6 } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				imageSelectorControl( 'Imagen de fondo', at.imageUrl || '', function( v ) { set( 'imageUrl', v ); } ),
				createElement( TextControl, { label: 'Precio', value: at.price || '', onChange: function( v ) { set( 'price', v ); } } ),
				createElement( TextControl, { label: 'Texto CTA principal', value: at.ctaText || '', onChange: function( v ) { set( 'ctaText', v ); } } ),
				createElement( TextControl, { label: 'URL CTA principal',   value: at.ctaUrl  || '', onChange: function( v ) { set( 'ctaUrl',  v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextControl,    { label: 'Label CTA alternativo',  value: at.altCtaLabel || '', onChange: function( v ) { set( 'altCtaLabel', v ); } } ),
				createElement( TextControl,    { label: 'Texto CTA alternativo',  value: at.altCtaText  || '', onChange: function( v ) { set( 'altCtaText',  v ); } } ),
				createElement( TextControl,    { label: 'URL CTA alternativo',    value: at.altCtaUrl   || '', onChange: function( v ) { set( 'altCtaUrl',   v ); } } )
			);
		}

		if ( name === 'mwm/testimonio' ) {
			var tCards = Array.isArray( at.cards ) ? at.cards : [];
			var setTCards = function( next ) { set( 'cards', next ); };
			var updateTCard = function( idx, field, value ) {
				var next = tCards.slice();
				var cur  = next[ idx ] || { imageId: 0, imageUrl: '', name: '', emphasis: '', sections: [] };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setTCards( next );
			};
			var addTCard = function() {
				setTCards( tCards.concat( [ { imageId: 0, imageUrl: '', name: '', emphasis: '', sections: [] } ] ) );
			};
			var dupTCard = function( i ) {
				var next = tCards.slice();
				next.splice( i + 1, 0, Object.assign( {}, tCards[ i ] || { imageId: 0, imageUrl: '', name: '', emphasis: '', sections: [] } ) );
				setTCards( next );
			};
			var remTCard = function( i ) {
				var next = tCards.slice();
				next.splice( i, 1 );
				setTCards( next );
			};

			var updateTCardSection = function( cardIdx, secIdx, field, value ) {
				var nextCards = tCards.slice();
				var card = nextCards[ cardIdx ] || { sections: [] };
				var sections = Array.isArray( card.sections ) ? card.sections.slice() : [];
				var cur = sections[ secIdx ] || { sectionTitle: '', sectionText: '' };
				sections[ secIdx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				nextCards[ cardIdx ] = Object.assign( {}, card, { sections: sections } );
				setTCards( nextCards );
			};
			var addTCardSection = function( cardIdx ) {
				var nextCards = tCards.slice();
				var card = nextCards[ cardIdx ] || { sections: [] };
				var sections = Array.isArray( card.sections ) ? card.sections.slice() : [];
				sections.push( { sectionTitle: '', sectionText: '' } );
				nextCards[ cardIdx ] = Object.assign( {}, card, { sections: sections } );
				setTCards( nextCards );
			};
			var dupTCardSection = function( cardIdx, secIdx ) {
				var nextCards = tCards.slice();
				var card = nextCards[ cardIdx ] || { sections: [] };
				var sections = Array.isArray( card.sections ) ? card.sections.slice() : [];
				var src = sections[ secIdx ] || { sectionTitle: '', sectionText: '' };
				sections.splice( secIdx + 1, 0, Object.assign( {}, src ) );
				nextCards[ cardIdx ] = Object.assign( {}, card, { sections: sections } );
				setTCards( nextCards );
			};
			var remTCardSection = function( cardIdx, secIdx ) {
				var nextCards = tCards.slice();
				var card = nextCards[ cardIdx ] || { sections: [] };
				var sections = Array.isArray( card.sections ) ? card.sections.slice() : [];
				sections.splice( secIdx, 1 );
				nextCards[ cardIdx ] = Object.assign( {}, card, { sections: sections } );
				setTCards( nextCards );
			};

			var useTCards = at.useBlockCards !== false;

			var cardsPanel = createElement(
				'div',
				null,
				createElement(
					'div',
					{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
					createElement( 'p', { style: { margin: 0, fontWeight: 600 } }, 'Cartas' ),
					createElement( Button, { variant: 'primary', onClick: addTCard }, 'Añadir carta' )
				),
				! tCards.length
					? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin cartas. Pulsa "Añadir carta".' )
					: null,
				tCards.map( function( card, i ) {
					var sections = Array.isArray( card.sections ) ? card.sections : [];
					return createElement(
						'div',
						{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
						createElement(
							'div',
							{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
							createElement( 'strong', null, 'Carta ' + ( i + 1 ) ),
							createElement( 'div', { style: { display: 'flex', gap: '8px' } },
								createElement( Button, { variant: 'tertiary', onClick: function() { dupTCard( i ); } }, 'Duplicar' ),
								createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remTCard( i ); } }, 'Eliminar' )
							)
						),
						imageIdSelectorControl(
							'Imagen fondo carta (ID)',
							card.imageId || 0,
							card.imageUrl || '',
							function( img ) {
								updateTCard( i, 'imageId', img.id || 0 );
								updateTCard( i, 'imageUrl', img.url || '' );
							}
						),
						createElement( TextControl, { label: 'Nombre', value: card.name || '', onChange: function( v ) { updateTCard( i, 'name', v ); } } ),
						createElement( TextControl, { label: 'Texto énfasis (badge)', value: card.emphasis || '', onChange: function( v ) { updateTCard( i, 'emphasis', v ); } } ),
						createElement(
							'div',
							{ style: { marginTop: '8px' } },
							createElement(
								'div',
								{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
								createElement( 'p', { style: { margin: 0, fontWeight: 600 } }, 'Bloques (repetidor interno)' ),
								createElement( Button, { variant: 'secondary', onClick: function() { addTCardSection( i ); } }, 'Añadir bloque' )
							),
							! sections.length
								? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin bloques. Pulsa "Añadir bloque".' )
								: null,
							sections.map( function( sec, si ) {
								return createElement(
									'div',
									{ key: si, style: { border: '1px dashed #dcdcde', borderRadius: '8px', padding: '10px', marginBottom: '10px', background: '#fafafa' } },
									createElement(
										'div',
										{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
										createElement( 'strong', null, 'Bloque ' + ( si + 1 ) ),
										createElement( 'div', { style: { display: 'flex', gap: '8px' } },
											createElement( Button, { variant: 'tertiary', onClick: function() { dupTCardSection( i, si ); } }, 'Duplicar' ),
											createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remTCardSection( i, si ); } }, 'Eliminar' )
										)
									),
									createElement( TextControl, { label: 'Título', value: sec.sectionTitle || '', onChange: function( v ) { updateTCardSection( i, si, 'sectionTitle', v ); } } ),
									createElement( 'div', { style: { marginBottom: '16px' } },
										createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
										createElement( RichText, {
											tagName: 'p',
											value: sec.sectionText || '',
											onChange: function( v ) { updateTCardSection( i, si, 'sectionText', v ); },
											placeholder: 'Escribe la descripción...',
											allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
											style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
										} )
									)
								);
							} )
						)
					);
				} )
			);

			var shortcodePanel = createElement(
				Fragment,
				null,
				createElement( Notice, { status: 'info', isDismissible: false }, 'La vista previa del editor puede no coincidir con el front para algunos shortcodes.' ),
				createElement( TextareaControl, {
					label: 'Shortcode o HTML',
					help: 'Pega aquí el shortcode (por ejemplo [mi_shortcode]).',
					value: at.shortcodeContent || '',
					onChange: function( v ) { set( 'shortcodeContent', v ); },
					rows: 5
				} )
			);

			return createElement( PanelBody, { title: 'Testimonio', initialOpen: true },
				createElement( TextControl,    { label: 'Título sección', value: at.title    || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( TextareaControl, { label: 'Área de texto (subtítulo)', value: at.subtitle || '', onChange: function( v ) { set( 'subtitle', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( ToggleControl, {
					label: 'Usar cartas del bloque (desactivar para shortcode)',
					checked: useTCards,
					onChange: function( v ) { set( 'useBlockCards', !! v ); }
				} ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				useTCards ? cardsPanel : shortcodePanel
			);
		}

		if ( name === 'mwm/proceso' ) {
			var prSteps = Array.isArray( at.steps ) ? at.steps : [];
			var setPrSteps = function( next ) { set( 'steps', next ); };
			var updatePrStep = function( idx, field, value ) {
				var next = prSteps.slice();
				var cur  = next[ idx ] || { stepTitle: '', stepDescription: '' };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setPrSteps( next );
			};
			var addPrStep = function() { setPrSteps( prSteps.concat( [ { stepTitle: '', stepDescription: '' } ] ) ); };
			var dupPrStep = function( i ) { var next = prSteps.slice(); next.splice( i + 1, 0, Object.assign( {}, prSteps[ i ] ) ); setPrSteps( next ); };
			var remPrStep = function( i ) { var next = prSteps.slice(); next.splice( i, 1 ); setPrSteps( next ); };

			return createElement( PanelBody, { title: 'Proceso de trabajo', initialOpen: true },
				createElement( TextControl, { label: 'Título sección', value: at.title || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Pasos del proceso' ),
				! prSteps.length
					? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin pasos. Pulsa "Añadir paso".' )
					: null,
				prSteps.map( function( step, i ) {
					return createElement(
						'div',
						{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
						createElement(
							'div',
							{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
							createElement( 'strong', null, 'Paso ' + ( i + 1 ) ),
							createElement( 'div', { style: { display: 'flex', gap: '8px' } },
								createElement( Button, { variant: 'tertiary', onClick: function() { dupPrStep( i ); } }, 'Duplicar' ),
								createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remPrStep( i ); } }, 'Eliminar' )
							)
						),
						createElement( TextControl,    { label: 'Título paso',   value: step.stepTitle       || '', onChange: function( v ) { updatePrStep( i, 'stepTitle', v ); } } ),
						createElement( 'div', { style: { marginBottom: '16px' } },
							createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
							createElement( RichText, {
								tagName: 'p',
								value: step.stepDescription || '',
								onChange: function( v ) { updatePrStep( i, 'stepDescription', v ); },
								placeholder: 'Escribe la descripción...',
								allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
								style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
							} )
						)
					);
				} ),
				createElement( Button, { variant: 'primary', onClick: addPrStep, style: { marginBottom: '16px' } }, 'Añadir paso' ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'CTA (aparece en el último paso)' ),
				createElement( TextControl, { label: 'Texto CTA', value: at.ctaText || '', onChange: function( v ) { set( 'ctaText', v ); } } ),
				createElement( TextControl, { label: 'URL CTA',   value: at.ctaUrl  || '', onChange: function( v ) { set( 'ctaUrl',  v ); } } )
			);
		}

		if ( name === 'mwm/trabajamos-contigo' ) {
			var tcSteps = Array.isArray( at.steps ) ? at.steps : [];
			var setTcSteps = function( next ) { set( 'steps', next ); };
			var updateTcStep = function( idx, field, value ) {
				var next = tcSteps.slice();
				var cur = next[ idx ] || {
					stepTitle: '',
					stepMeta: '',
					stepDescription: '',
					ctaPrimaryText: '',
					ctaPrimaryUrl: '',
					ctaSecondaryText: '',
					ctaSecondaryUrl: ''
				};
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setTcSteps( next );
			};
			var addTcStep = function() {
				setTcSteps( tcSteps.concat( [ {
					stepTitle: '',
					stepMeta: '',
					stepDescription: '',
					ctaPrimaryText: '',
					ctaPrimaryUrl: '',
					ctaSecondaryText: '',
					ctaSecondaryUrl: ''
				} ] ) );
			};
			var dupTcStep = function( i ) { var next = tcSteps.slice(); next.splice( i + 1, 0, Object.assign( {}, tcSteps[ i ] ) ); setTcSteps( next ); };
			var remTcStep = function( i ) { var next = tcSteps.slice(); next.splice( i, 1 ); setTcSteps( next ); };

			return createElement( PanelBody, { title: 'Trabajamos contigo', initialOpen: true },
				createElement( TextControl, { label: 'Eyebrow', value: at.eyebrow || '', onChange: function( v ) { set( 'eyebrow', v ); } } ),
				createElement( TextControl, { label: 'Título sección', value: at.title || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Fases / pasos' ),
				! tcSteps.length
					? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin pasos. Pulsa "Añadir paso".' )
					: null,
				tcSteps.map( function( step, i ) {
					return createElement(
						'div',
						{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
						createElement(
							'div',
							{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
							createElement( 'strong', null, 'Paso ' + ( i + 1 ) ),
							createElement( 'div', { style: { display: 'flex', gap: '8px' } },
								createElement( Button, { variant: 'tertiary', onClick: function() { dupTcStep( i ); } }, 'Duplicar' ),
								createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remTcStep( i ); } }, 'Eliminar' )
							)
						),
						createElement( TextControl,    { label: 'Título paso',  value: step.stepTitle || '', onChange: function( v ) { updateTcStep( i, 'stepTitle', v ); } } ),
						createElement( TextControl,    { label: 'Meta (duración/modalidad)', value: step.stepMeta || '', onChange: function( v ) { updateTcStep( i, 'stepMeta', v ); } } ),
						createElement( 'div', { style: { marginBottom: '16px' } },
							createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
							createElement( RichText, {
								tagName: 'p',
								value: step.stepDescription || '',
								onChange: function( v ) { updateTcStep( i, 'stepDescription', v ); },
								placeholder: 'Escribe la descripción...',
								allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
								style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
							} )
						),
						createElement( 'hr', { style: { margin: '10px 0' } } ),
						createElement( TextControl, { label: 'CTA principal — Texto', value: step.ctaPrimaryText || '', onChange: function( v ) { updateTcStep( i, 'ctaPrimaryText', v ); } } ),
						createElement( TextControl, { label: 'CTA principal — URL',   value: step.ctaPrimaryUrl  || '', onChange: function( v ) { updateTcStep( i, 'ctaPrimaryUrl',  v ); } } ),
						createElement( TextControl, { label: 'CTA secundario — Texto', value: step.ctaSecondaryText || '', onChange: function( v ) { updateTcStep( i, 'ctaSecondaryText', v ); } } ),
						createElement( TextControl, { label: 'CTA secundario — URL',   value: step.ctaSecondaryUrl  || '', onChange: function( v ) { updateTcStep( i, 'ctaSecondaryUrl',  v ); } } )
					);
				} ),
				createElement( Button, { variant: 'primary', onClick: addTcStep, style: { marginBottom: '0' } }, 'Añadir paso' )
			);
		}

		if ( name === 'mwm/confianza' ) {
			var cfCards = Array.isArray( at.cards ) ? at.cards : [];
			var setCfCards = function( next ) { set( 'cards', next ); };
			var updateCfCard = function( idx, field, value ) {
				var next = cfCards.slice();
				var cur  = next[ idx ] || { cardTitle: '', cardDescription: '' };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setCfCards( next );
			};
			var addCfCard = function() { setCfCards( cfCards.concat( [ { cardTitle: '', cardDescription: '' } ] ) ); };
			var dupCfCard = function( i ) { var next = cfCards.slice(); next.splice( i + 1, 0, Object.assign( {}, cfCards[ i ] ) ); setCfCards( next ); };
			var remCfCard = function( i ) { var next = cfCards.slice(); next.splice( i, 1 ); setCfCards( next ); };

			var cfFeats = Array.isArray( at.features ) ? at.features : [];
			var setCfFeats = function( next ) { set( 'features', next ); };
			var updateCfFeat = function( idx, value ) {
				var next = cfFeats.slice();
				next[ idx ] = { label: value };
				setCfFeats( next );
			};
			var addCfFeat = function() { setCfFeats( cfFeats.concat( [ { label: '' } ] ) ); };
			var remCfFeat = function( i ) { var next = cfFeats.slice(); next.splice( i, 1 ); setCfFeats( next ); };

			return createElement( PanelBody, { title: 'Por qué confiar', initialOpen: true },
				createElement( TextControl,    { label: 'Título sección', value: at.title    || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( TextareaControl, { label: 'Subtítulo',      value: at.subtitle || '', onChange: function( v ) { set( 'subtitle', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Tarjetas de valores' ),
				! cfCards.length
					? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin tarjetas. Pulsa "Añadir".' )
					: null,
				cfCards.map( function( card, i ) {
					return createElement(
						'div',
						{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
						createElement(
							'div',
							{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
							createElement( 'strong', null, 'Tarjeta ' + ( i + 1 ) ),
							createElement( 'div', { style: { display: 'flex', gap: '8px' } },
								createElement( Button, { variant: 'tertiary', onClick: function() { dupCfCard( i ); } }, 'Duplicar' ),
								createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remCfCard( i ); } }, 'Eliminar' )
							)
						),
						createElement( TextControl,    { label: 'Título tarjeta', value: card.cardTitle       || '', onChange: function( v ) { updateCfCard( i, 'cardTitle', v ); } } ),
						createElement( 'div', { style: { marginBottom: '16px' } },
							createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
							createElement( RichText, {
								tagName: 'p',
								value: card.cardDescription || '',
								onChange: function( v ) { updateCfCard( i, 'cardDescription', v ); },
								placeholder: 'Escribe la descripción...',
								allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
								style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
							} )
						)
					);
				} ),
				createElement( Button, { variant: 'primary', onClick: addCfCard, style: { marginBottom: '16px' } }, 'Añadir tarjeta' ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextControl,    { label: 'Título bloque inferior',    value: at.bottomTitle    || '', onChange: function( v ) { set( 'bottomTitle', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción bloque inferior' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.bottomSubtitle || '',
						onChange: function( v ) { set( 'bottomSubtitle', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Features (con icono)' ),
				! cfFeats.length
					? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin features. Pulsa "Añadir".' )
					: null,
				cfFeats.map( function( feat, i ) {
					return createElement(
						'div',
						{ key: i, style: { display: 'flex', gap: '8px', alignItems: 'flex-end', marginBottom: '8px' } },
						createElement( TextControl, { label: 'Feature ' + ( i + 1 ), value: feat.label || '', onChange: function( v ) { updateCfFeat( i, v ); }, style: { flex: 1 } } ),
						createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remCfFeat( i ); } }, '×' )
					);
				} ),
				createElement( Button, { variant: 'secondary', onClick: addCfFeat }, 'Añadir feature' )
			);
		}

		if ( name === 'mwm/hero-informacion' ) {
			return createElement( PanelBody, { title: 'Hero información', initialOpen: true },
				createElement( TextControl,     { label: 'Título',       value: at.title       || '', onChange: function(v){ set('title', v);       } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function(v){ set('description', v); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( TextControl,     { label: 'Texto CTA',    value: at.ctaText     || '', onChange: function(v){ set('ctaText', v);      } } ),
				createElement( TextControl,     { label: 'URL CTA',      value: at.ctaUrl      || '', onChange: function(v){ set('ctaUrl', v);       } } ),
				imageSelectorControl( 'Imagen panorámica', at.imageUrl, function(v){ set('imageUrl', v); } )
			);
		}

		if ( name === 'mwm/hero-comunidad' ) {
			return createElement( PanelBody, { title: 'Hero', initialOpen: true },
				createElement( TextControl,     { label: 'Título',       value: at.title       || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( TextControl,     { label: 'Texto CTA',    value: at.ctaText     || '', onChange: function( v ) { set( 'ctaText', v ); } } ),
				createElement( TextControl,     { label: 'URL CTA',      value: at.ctaUrl      || '', onChange: function( v ) { set( 'ctaUrl', v ); } } ),
				imageSelectorControl( 'Imagen panorámica', at.imageUrl || '', function( v ) { set( 'imageUrl', v ); } )
			);
		}

		if ( name === 'mwm/nuestra-mision' ) {
			var nmItems = Array.isArray( at.items ) ? at.items : [];
			var setNmItems = function( next ) { set( 'items', next ); };
			var updateNmItem = function( idx, field, value ) {
				var next = nmItems.slice();
				var cur  = next[ idx ] || { itemTitle: '', itemDesc: '' };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setNmItems( next );
			};
			var addNmItem = function() { setNmItems( nmItems.concat( [ { itemTitle: '', itemDesc: '' } ] ) ); };
			var remNmItem = function( i ) { var next = nmItems.slice(); next.splice( i, 1 ); setNmItems( next ); };

			return createElement( PanelBody, { title: 'Nuestra misión', initialOpen: true },
				createElement( TextControl,    { label: 'Título',       value: at.title       || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				imageSelectorControl( 'Imagen', at.imageUrl || '', function( v ) { set( 'imageUrl', v ); } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, marginBottom: '8px' } }, 'Items del acordeón' ),
				! nmItems.length ? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin items. Pulsa "Añadir".' ) : null,
				nmItems.map( function( item, i ) {
					return createElement( 'div', { key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
						createElement( 'div', { style: { display: 'flex', justifyContent: 'space-between', marginBottom: '8px' } },
							createElement( 'strong', null, 'Item ' + ( i + 1 ) ),
							createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remNmItem( i ); } }, 'Eliminar' )
						),
						createElement( TextControl,    { label: 'Título',      value: item.itemTitle || '', onChange: function( v ) { updateNmItem( i, 'itemTitle', v ); } } ),
						createElement( 'div', { style: { marginBottom: '16px' } },
							createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
							createElement( RichText, {
								tagName: 'p',
								value: item.itemDesc || '',
								onChange: function( v ) { updateNmItem( i, 'itemDesc', v ); },
								placeholder: 'Escribe la descripción...',
								allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
								style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
							} )
						)
					);
				} ),
				createElement( Button, { variant: 'primary', onClick: addNmItem }, 'Añadir item' )
			);
		}

		if ( name === 'mwm/equipo' ) {
			return createElement( MwmEquipoInspectorPanel, { at: at, set: set } );
		}

		if ( name === 'mwm/origen' ) {
			var orBullets = Array.isArray( at.bullets ) ? at.bullets : [];
			var setOrBullets = function( next ) { set( 'bullets', next ); };
			var updateOrBullet = function( idx, value ) {
				var next = orBullets.slice();
				next[ idx ] = { text: value };
				setOrBullets( next );
			};
			var addOrBullet = function() { setOrBullets( orBullets.concat( [ { text: '' } ] ) ); };
			var remOrBullet = function( i ) { var next = orBullets.slice(); next.splice( i, 1 ); setOrBullets( next ); };

			return createElement( PanelBody, { title: 'El origen de Vittarial', initialOpen: true },
				createElement( TextControl, { label: 'Título sección',      value: at.sectionTitle || '', onChange: function( v ) { set( 'sectionTitle', v ); } } ),
				imageSelectorControl( 'Imagen hero (grande)',  at.heroImageUrl || '', function( v ) { set( 'heroImageUrl', v ); } ),
				createElement( TextareaControl, { label: 'Texto historia (panel glassmorphism)', value: at.storyText  || '', rows: 8, onChange: function( v ) { set( 'storyText', v ); } } ),
				createElement( TextareaControl, { label: 'Frase en itálica (dentro del texto)', value: at.storyQuote || '', onChange: function( v ) { set( 'storyQuote', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				imageSelectorControl( 'Imagen columna izquierda', at.imageUrl || '', function( v ) { set( 'imageUrl', v ); } ),
				createElement( TextareaControl, { label: 'Párrafo 1 (columna dcha)', value: at.text1 || '', rows: 4, onChange: function( v ) { set( 'text1', v ); } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '8px 0 4px' } }, 'Bullets' ),
				orBullets.map( function( b, i ) {
					return createElement( 'div', { key: i, style: { display: 'flex', gap: '8px', alignItems: 'flex-end', marginBottom: '8px' } },
						createElement( TextControl, { label: 'Bullet ' + ( i + 1 ), value: b.text || '', onChange: function( v ) { updateOrBullet( i, v ); }, style: { flex: 1 } } ),
						createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remOrBullet( i ); } }, '×' )
					);
				} ),
				createElement( Button, { variant: 'secondary', onClick: addOrBullet }, 'Añadir bullet' ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextareaControl, { label: 'Párrafo 2', value: at.text2 || '', rows: 3, onChange: function( v ) { set( 'text2', v ); } } ),
				createElement( TextareaControl, { label: 'Texto panel enlace', value: at.linkText || '', onChange: function( v ) { set( 'linkText', v ); } } ),
				createElement( TextControl,    { label: 'URL panel enlace',    value: at.linkUrl  || '', onChange: function( v ) { set( 'linkUrl', v ); } } )
			);
		}

		if ( name === 'mwm/servicios-destacados' ) {
			var sdServices = Array.isArray( at.services ) ? at.services : [];
			var setSdServices = function( next ) { set( 'services', next ); };
			var updateSdService = function( idx, field, value ) {
				var next = sdServices.slice();
				var cur  = next[ idx ] || { imageUrl: '', title: '', desc: '', features: [], ctaText: '', ctaUrl: '#' };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setSdServices( next );
			};
			var addSdService = function() { setSdServices( sdServices.concat( [ { imageUrl: '', title: '', desc: '', features: [], ctaText: 'Más información', ctaUrl: '#' } ] ) ); };
			var remSdService = function( i ) { var next = sdServices.slice(); next.splice( i, 1 ); setSdServices( next ); };
			var updateSdFeature = function( sIdx, fIdx, value ) {
				var next = sdServices.slice();
				var feats = ( next[ sIdx ].features || [] ).slice();
				feats[ fIdx ] = value;
				next[ sIdx ] = Object.assign( {}, next[ sIdx ], { features: feats } );
				setSdServices( next );
			};
			var addSdFeature = function( sIdx ) {
				var next = sdServices.slice();
				var feats = ( next[ sIdx ].features || [] ).concat( [''] );
				next[ sIdx ] = Object.assign( {}, next[ sIdx ], { features: feats } );
				setSdServices( next );
			};
			var remSdFeature = function( sIdx, fIdx ) {
				var next = sdServices.slice();
				var feats = ( next[ sIdx ].features || [] ).slice();
				feats.splice( fIdx, 1 );
				next[ sIdx ] = Object.assign( {}, next[ sIdx ], { features: feats } );
				setSdServices( next );
			};

			return createElement( PanelBody, { title: 'Servicios destacados', initialOpen: true },
				createElement( TextControl,    { label: 'Título sección',      value: at.sectionTitle || '', onChange: function( v ) { set( 'sectionTitle', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción sección' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.sectionDesc || '',
						onChange: function( v ) { set( 'sectionDesc', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				! sdServices.length ? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin servicios. Pulsa "Añadir".' ) : null,
				sdServices.map( function( svc, i ) {
					var svcFeats = Array.isArray( svc.features ) ? svc.features : [];
					return createElement( 'div', { key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
						createElement( 'div', { style: { display: 'flex', justifyContent: 'space-between', marginBottom: '8px' } },
							createElement( 'strong', null, 'Servicio ' + ( i + 1 ) ),
							createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remSdService( i ); } }, 'Eliminar' )
						),
						imageSelectorControl( 'Imagen', svc.imageUrl || '', function( v ) { updateSdService( i, 'imageUrl', v ); } ),
						createElement( TextControl,    { label: 'Título',      value: svc.title   || '', onChange: function( v ) { updateSdService( i, 'title', v ); } } ),
						createElement( 'div', { style: { marginBottom: '16px' } },
							createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
							createElement( RichText, {
								tagName: 'p',
								value: svc.desc || '',
								onChange: function( v ) { updateSdService( i, 'desc', v ); },
								placeholder: 'Escribe la descripción...',
								allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
								style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
							} )
						),
						createElement( 'p', { style: { fontWeight: 600, margin: '8px 0 4px', fontSize: '12px' } }, 'Bullets del servicio' ),
						svcFeats.map( function( feat, fi ) {
							return createElement( 'div', { key: fi, style: { display: 'flex', gap: '8px', alignItems: 'flex-end', marginBottom: '6px' } },
								createElement( TextControl, { label: 'Feature ' + ( fi + 1 ), value: feat || '', onChange: function( v ) { updateSdFeature( i, fi, v ); }, style: { flex: 1 } } ),
								createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remSdFeature( i, fi ); } }, '×' )
							);
						} ),
						createElement( Button, { variant: 'secondary', onClick: function() { addSdFeature( i ); } }, 'Añadir bullet' ),
						createElement( 'hr', { style: { margin: '8px 0' } } ),
						createElement( TextControl, { label: 'Texto CTA', value: svc.ctaText || '', onChange: function( v ) { updateSdService( i, 'ctaText', v ); } } ),
						createElement( TextControl, { label: 'URL CTA',   value: svc.ctaUrl  || '', onChange: function( v ) { updateSdService( i, 'ctaUrl', v ); } } )
					);
				} ),
				createElement( Button, { variant: 'primary', onClick: addSdService }, 'Añadir servicio' )
			);
		}

		if ( name === 'mwm/faq-qs' || name === 'mwm/faqs-categorias' ) {
			var fqItems = Array.isArray( at.items ) ? at.items : [];
			var setFqItems = function( next ) { set( 'items', next ); };
			var updateFqItem = function( idx, field, value ) {
				var next = fqItems.slice();
				var cur  = next[ idx ] || { question: '', answer: '' };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setFqItems( next );
			};
			var addFqItem = function() { setFqItems( fqItems.concat( [ { question: '', answer: '' } ] ) ); };
			var remFqItem = function( i ) { var next = fqItems.slice(); next.splice( i, 1 ); setFqItems( next ); };

			return createElement( PanelBody, { title: name === 'mwm/faqs-categorias' ? 'FAQs Categorías' : 'Preguntas frecuentes QS', initialOpen: true },
				createElement( 'p', { style: { marginBottom: '6px', fontWeight: 600 } }, 'Título (WYSIWYG)' ),
				createElement( RichText, {
					tagName: 'div',
					value: at.title || '',
					onChange: function( v ) { set( 'title', v ); },
					placeholder: 'Escribe el título…'
				} ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				! fqItems.length ? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin preguntas. Pulsa "Añadir".' ) : null,
				fqItems.map( function( item, i ) {
					return createElement( 'div', { key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
						createElement( 'div', { style: { display: 'flex', justifyContent: 'space-between', marginBottom: '8px' } },
							createElement( 'strong', null, 'Pregunta ' + ( i + 1 ) ),
							createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remFqItem( i ); } }, 'Eliminar' )
						),
						createElement( TextareaControl, { label: 'Pregunta',  value: item.question || '', onChange: function( v ) { updateFqItem( i, 'question', v ); } } ),
						createElement( TextareaControl, { label: 'Respuesta', value: item.answer   || '', onChange: function( v ) { updateFqItem( i, 'answer', v ); } } )
					);
				} ),
				createElement( Button, { variant: 'primary', onClick: addFqItem }, 'Añadir pregunta' ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextControl,    { label: '¿Tienes más preguntas? (texto)', value: at.moreText || '', onChange: function( v ) { set( 'moreText', v ); } } ),
				createElement( TextControl,    { label: 'Texto CTA',                      value: at.ctaText  || '', onChange: function( v ) { set( 'ctaText', v ); } } ),
				createElement( TextControl,    { label: 'URL CTA',                         value: at.ctaUrl   || '', onChange: function( v ) { set( 'ctaUrl', v ); } } )
			);
		}

		if ( name === 'mwm/te-atendemos' ) {
			var cvCards = Array.isArray( at.cards ) ? at.cards : [];
			var setCvCards = function( next ) { set( 'cards', next ); };
			var updateCvCard = function( idx, field, value ) {
				var next = cvCards.slice();
				var cur  = next[ idx ] || { cardTitle: '', cardDesc: '', ctaText: '', ctaUrl: '', iconId: 0, iconUrl: '' };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setCvCards( next );
			};
			var addCvCard = function() { setCvCards( cvCards.concat( [ { cardTitle: '', cardDesc: '', ctaText: '', ctaUrl: '#', iconId: 0, iconUrl: '' } ] ) ); };
			var dupCvCard = function( i ) { var next = cvCards.slice(); next.splice( i + 1, 0, Object.assign( {}, cvCards[ i ] ) ); setCvCards( next ); };
			var remCvCard = function( i ) { var next = cvCards.slice(); next.splice( i, 1 ); setCvCards( next ); };

			return createElement( PanelBody, { title: 'Vías de contacto', initialOpen: true },
				createElement( TextControl, { label: 'Título (H2)', value: at.title || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				! cvCards.length
					? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin tarjetas. Pulsa "Añadir".' )
					: null,
				cvCards.map( function( card, i ) {
					return createElement(
						'div',
						{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
						createElement(
							'div',
							{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
							createElement( 'strong', null, 'Tarjeta ' + ( i + 1 ) ),
							createElement( 'div', { style: { display: 'flex', gap: '8px' } },
								createElement( Button, { variant: 'tertiary', onClick: function() { dupCvCard( i ); } }, 'Duplicar' ),
								createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remCvCard( i ); } }, 'Eliminar' )
							)
						),
						imageIdSelectorControl(
							'Icono (imagen)',
							card.iconId || 0,
							card.iconUrl || '',
							function( nextImg ) {
								updateCvCard( i, 'iconId', nextImg && nextImg.id ? nextImg.id : 0 );
								updateCvCard( i, 'iconUrl', nextImg && nextImg.url ? nextImg.url : '' );
							}
						),
						createElement( TextControl,    { label: 'Título',     value: card.cardTitle || '', onChange: function( v ) { updateCvCard( i, 'cardTitle', v ); } } ),
						createElement( 'div', { style: { marginBottom: '16px' } },
							createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
							createElement( RichText, {
								tagName: 'p',
								value: card.cardDesc || '',
								onChange: function( v ) { updateCvCard( i, 'cardDesc', v ); },
								placeholder: 'Escribe la descripción...',
								allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
								style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
							} )
						),
						createElement( TextControl,    { label: 'Texto CTA',  value: card.ctaText   || '', onChange: function( v ) { updateCvCard( i, 'ctaText', v ); } } ),
						createElement( TextControl,    { label: 'URL CTA',    value: card.ctaUrl    || '', onChange: function( v ) { updateCvCard( i, 'ctaUrl', v ); } } )
					);
				} ),
				createElement( Button, { variant: 'primary', onClick: addCvCard }, 'Añadir tarjeta' )
			);
		}

		if ( name === 'mwm/contacto-cf7' ) {
			return createElement( PanelBody, { title: 'Cuéntanos qué necesitas', initialOpen: true },
				createElement( TextControl,    { label: 'Título',        value: at.title      || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( TextareaControl, { label: 'Subtítulo',    value: at.subtitle   || '', onChange: function( v ) { set( 'subtitle', v ); } } ),
				createElement( TextControl,    { label: 'Título panel',  value: at.formTitle  || '', onChange: function( v ) { set( 'formTitle', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextControl,    { label: 'ID formulario CF7', value: at.formId || '', onChange: function( v ) { set( 'formId', v ); } } ),
				createElement( 'p', { style: { fontSize: '12px', color: '#757575', margin: '-8px 0 8px' } }, 'Introduce el ID numérico del formulario Contact Form 7.' ),
				createElement( TextareaControl, { label: 'Texto legal',  value: at.legalText  || '', onChange: function( v ) { set( 'legalText', v ); } } )
			);
		}

		if ( name === 'mwm/prefooter' ) {
			return createElement( PanelBody, { title: 'Prefooter CTA', initialOpen: true },
				imageSelectorControl( 'Imagen de fondo', at.imageUrl || '', function( v ) { set( 'imageUrl', v ); } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextControl,    { label: 'Título',       value: at.title       || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( TextareaControl, { label: 'Texto feature chip', value: at.featureText || '', onChange: function( v ) { set( 'featureText', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'CTA Primario' ),
				createElement( TextControl, { label: 'Texto', value: at.cta1Text || '', onChange: function( v ) { set( 'cta1Text', v ); } } ),
				createElement( TextControl, { label: 'URL',   value: at.cta1Url  || '', onChange: function( v ) { set( 'cta1Url', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'CTA Secundario' ),
				createElement( TextControl, { label: 'Texto', value: at.cta2Text || '', onChange: function( v ) { set( 'cta2Text', v ); } } ),
				createElement( TextControl, { label: 'URL',   value: at.cta2Url  || '', onChange: function( v ) { set( 'cta2Url', v ); } } )
			);
		}

		if ( name === 'mwm/cta-2' ) {
			return createElement( PanelBody, { title: 'CTA 2', initialOpen: true },
				imageSelectorControl( 'Imagen de fondo', at.imageUrl || '', function( v ) { set( 'imageUrl', v ); } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextControl,     { label: 'Título (H2)',  value: at.title || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'CTA Primario' ),
				createElement( TextControl, { label: 'Texto', value: at.ctaText || '', onChange: function( v ) { set( 'ctaText', v ); } } ),
				createElement( TextControl, { label: 'URL',   value: at.ctaUrl  || '', onChange: function( v ) { set( 'ctaUrl', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'CTA Secundario' ),
				createElement( TextControl, { label: 'Texto', value: at.cta2Text || '', onChange: function( v ) { set( 'cta2Text', v ); } } ),
				createElement( TextControl, { label: 'URL',   value: at.cta2Url  || '', onChange: function( v ) { set( 'cta2Url', v ); } } )
			);
		}

		if ( name === 'mwm/informacion-comunidad-cta' ) {
			var icItems = Array.isArray( at.items ) ? at.items : [];
			var setIcItems = function( next ) { set( 'items', next ); };
			var updateIcItem = function( idx, value ) {
				var next = icItems.slice();
				var cur  = next[ idx ] || { text: '' };
				next[ idx ] = Object.assign( {}, cur, { text: value } );
				setIcItems( next );
			};
			var addIcItem = function() { setIcItems( icItems.concat( [ { text: '' } ] ) ); };
			var dupIcItem = function( i ) { var next = icItems.slice(); next.splice( i + 1, 0, Object.assign( {}, icItems[ i ] ) ); setIcItems( next ); };
			var remIcItem = function( i ) { var next = icItems.slice(); next.splice( i, 1 ); setIcItems( next ); };

			return createElement( PanelBody, { title: 'Información Comunidad CTA', initialOpen: true },
				imageSelectorControl( 'Imagen de fondo', at.imageUrl || '', function( v ) { set( 'imageUrl', v ); } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextControl,     { label: 'Título (H2)',  value: at.title || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'CTA Primario' ),
				createElement( TextControl, { label: 'Texto', value: at.ctaText || '', onChange: function( v ) { set( 'ctaText', v ); } } ),
				createElement( TextControl, { label: 'URL',   value: at.ctaUrl  || '', onChange: function( v ) { set( 'ctaUrl', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Bloque informativo' ),
				createElement( TextareaControl, { label: 'Título (texto)', value: at.infoTitle || '', onChange: function( v ) { set( 'infoTitle', v ); } } ),
				createElement( TextControl, { label: 'Título (highlight)', value: at.infoTitleHighlight || '', onChange: function( v ) { set( 'infoTitleHighlight', v ); } } ),
				createElement( TextControl, { label: 'Título (sufijo)', value: at.infoTitleSuffix || '', onChange: function( v ) { set( 'infoTitleSuffix', v ); } } ),
				createElement( TextareaControl, { label: 'Texto intro', value: at.infoIntro || '', onChange: function( v ) { set( 'infoIntro', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement(
					'div', null,
					createElement(
						'div',
						{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
						createElement( 'p', { style: { margin: 0, fontWeight: 600 } }, 'Items' ),
						createElement( Button, { variant: 'primary', onClick: addIcItem }, 'Añadir item' )
					),
					! icItems.length
						? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin items. Pulsa "Añadir item".' )
						: null,
					icItems.map( function( item, i ) {
						return createElement(
							'div',
							{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
							createElement(
								'div',
								{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
								createElement( 'strong', null, 'Item ' + ( i + 1 ) ),
								createElement( 'div', { style: { display: 'flex', gap: '8px' } },
									createElement( Button, { variant: 'tertiary', onClick: function() { dupIcItem( i ); } }, 'Duplicar' ),
									createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remIcItem( i ); } }, 'Eliminar' )
								)
							),
							createElement( TextareaControl, { label: 'Texto', value: ( item && item.text ) ? item.text : '', onChange: function( v ) { updateIcItem( i, v ); } } )
						);
					} )
				)
			);
		}

		if ( name === 'mwm/faq' ) {
			var faqItems = Array.isArray( at.items ) ? at.items : [];
			var setFaqItems = function( next ) { set( 'items', next ); };
			var updateFaqItem = function( idx, field, value ) {
				var next = faqItems.slice();
				var cur  = next[ idx ] || { question: '', answer: '' };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setFaqItems( next );
			};
			var addFaqItem = function() { setFaqItems( faqItems.concat( [ { question: '', answer: '' } ] ) ); };
			var dupFaqItem = function( i ) { var next = faqItems.slice(); next.splice( i + 1, 0, Object.assign( {}, faqItems[ i ] ) ); setFaqItems( next ); };
			var remFaqItem = function( i ) { var next = faqItems.slice(); next.splice( i, 1 ); setFaqItems( next ); };

			return createElement( PanelBody, { title: 'Preguntas Frecuentes', initialOpen: true },
				createElement( TextControl,    { label: 'Título',    value: at.title    || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( TextControl,    { label: 'Subtítulo', value: at.subtitle || '', onChange: function( v ) { set( 'subtitle', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				! faqItems.length
					? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin preguntas. Pulsa "Añadir".' )
					: null,
				faqItems.map( function( item, i ) {
					return createElement(
						'div',
						{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
						createElement(
							'div',
							{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
							createElement( 'strong', null, 'Pregunta ' + ( i + 1 ) ),
							createElement( 'div', { style: { display: 'flex', gap: '8px' } },
								createElement( Button, { variant: 'tertiary', onClick: function() { dupFaqItem( i ); } }, 'Duplicar' ),
								createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remFaqItem( i ); } }, 'Eliminar' )
							)
						),
						createElement( TextareaControl, { label: 'Pregunta', value: item.question || '', onChange: function( v ) { updateFaqItem( i, 'question', v ); } } ),
						createElement( TextareaControl, { label: 'Respuesta', value: item.answer   || '', onChange: function( v ) { updateFaqItem( i, 'answer', v ); } } )
					);
				} ),
				createElement( Button, { variant: 'primary', onClick: addFaqItem, style: { marginBottom: '16px' } }, 'Añadir pregunta' ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextControl, { label: 'Texto "más preguntas"', value: at.moreText || '', onChange: function( v ) { set( 'moreText', v ); } } ),
				createElement( TextControl, { label: 'Texto CTA',  value: at.ctaText || '', onChange: function( v ) { set( 'ctaText', v ); } } ),
				createElement( TextControl, { label: 'URL CTA',    value: at.ctaUrl  || '', onChange: function( v ) { set( 'ctaUrl', v ); } } )
			);
		}

		if ( name === 'mwm/comunidad' ) {
			var comCards = Array.isArray( at.cards ) ? at.cards : [];
			var setComCards = function( next ) { set( 'cards', next ); };
			var updateComCard = function( idx, field, value ) {
				var next = comCards.slice();
				var cur  = next[ idx ] || { cardTitle: '', cardDescription: '', cardIconUrl: '', cardIconAlt: '' };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setComCards( next );
			};
			var addComCard = function() { setComCards( comCards.concat( [ { cardTitle: '', cardDescription: '', cardIconUrl: '', cardIconAlt: '' } ] ) ); };
			var remComCard = function( i ) { var next = comCards.slice(); next.splice( i, 1 ); setComCards( next ); };

			var comPerks = Array.isArray( at.perks ) ? at.perks : [];
			var setComPerks = function( next ) { set( 'perks', next ); };
			var updateComPerk = function( idx, value ) {
				var next = comPerks.slice();
				next[ idx ] = { label: value };
				setComPerks( next );
			};
			var addComPerk = function() { setComPerks( comPerks.concat( [ { label: '' } ] ) ); };
			var remComPerk = function( i ) { var next = comPerks.slice(); next.splice( i, 1 ); setComPerks( next ); };

			var comAnnualPerks = Array.isArray( at.annualPerks ) ? at.annualPerks : [];
			var setComAnnualPerks = function( next ) { set( 'annualPerks', next ); };
			var updateComAnnualPerk = function( idx, value ) {
				var next = comAnnualPerks.slice();
				next[ idx ] = { label: value };
				setComAnnualPerks( next );
			};
			var addComAnnualPerk = function() { setComAnnualPerks( comAnnualPerks.concat( [ { label: '' } ] ) ); };
			var remComAnnualPerk = function( i ) { var next = comAnnualPerks.slice(); next.splice( i, 1 ); setComAnnualPerks( next ); };

			return createElement( PanelBody, { title: 'Comunidad y Recursos', initialOpen: true },
				createElement( TextControl,    { label: 'Título',    value: at.title    || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( TextareaControl, { label: 'Subtítulo', value: at.subtitle || '', onChange: function( v ) { set( 'subtitle', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Tarjetas de servicios' ),
				! comCards.length
					? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin tarjetas. Pulsa "Añadir".' )
					: null,
				comCards.map( function( card, i ) {
					return createElement(
						'div',
						{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
						createElement(
							'div',
							{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
							createElement( 'strong', null, 'Tarjeta ' + ( i + 1 ) ),
							createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remComCard( i ); } }, 'Eliminar' )
						),
						imageSelectorControl( 'Icono (imagen)', card.cardIconUrl || '', function( v ) { updateComCard( i, 'cardIconUrl', v ); } ),
						createElement( TextControl, { label: 'Texto alternativo del icono', help: 'Accesibilidad; deja vacío si el icono es puramente decorativo.', value: card.cardIconAlt || '', onChange: function( v ) { updateComCard( i, 'cardIconAlt', v ); } } ),
						createElement( TextControl,    { label: 'Título',      value: card.cardTitle       || '', onChange: function( v ) { updateComCard( i, 'cardTitle', v ); } } ),
						createElement( 'div', { style: { marginBottom: '16px' } },
							createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
							createElement( RichText, {
								tagName: 'p',
								value: card.cardDescription || '',
								onChange: function( v ) { updateComCard( i, 'cardDescription', v ); },
								placeholder: 'Escribe la descripción...',
								allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
								style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
							} )
						)
					);
				} ),
				createElement( Button, { variant: 'primary', onClick: addComCard, style: { marginBottom: '16px' } }, 'Añadir tarjeta' ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Plan mensual' ),
				createElement( TextControl, { label: 'Precio',              value: at.price        || '', onChange: function( v ) { set( 'price', v ); } } ),
				createElement( TextControl, { label: 'Etiqueta facturación', value: at.billingLabel || '', onChange: function( v ) { set( 'billingLabel', v ); } } ),
				createElement( TextControl, { label: 'Nota permanencia',    value: at.billingNote  || '', onChange: function( v ) { set( 'billingNote', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Perks incluidos (mensual)' ),
				! comPerks.length
					? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin perks. Pulsa "Añadir".' )
					: null,
				comPerks.map( function( perk, i ) {
					return createElement(
						'div',
						{ key: i, style: { display: 'flex', gap: '8px', alignItems: 'flex-end', marginBottom: '8px' } },
						createElement( TextControl, { label: 'Perk ' + ( i + 1 ), value: perk.label || '', onChange: function( v ) { updateComPerk( i, v ); }, style: { flex: 1 } } ),
						createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remComPerk( i ); } }, '×' )
					);
				} ),
				createElement( Button, { variant: 'secondary', onClick: addComPerk, style: { marginBottom: '16px' } }, 'Añadir perk' ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'CTA Principal (mensual)' ),
				createElement( TextControl, { label: 'Texto CTA',     value: at.ctaText || '', onChange: function( v ) { set( 'ctaText', v ); } } ),
				createElement( TextControl, { label: 'URL CTA',       value: at.ctaUrl  || '', onChange: function( v ) { set( 'ctaUrl', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'CTA Secundario (mensual)' ),
				createElement( TextControl, { label: 'Texto CTA secundario', value: at.altCtaText || '', onChange: function( v ) { set( 'altCtaText', v ); } } ),
				createElement( TextControl, { label: 'URL CTA secundario',   value: at.altCtaUrl  || '', onChange: function( v ) { set( 'altCtaUrl', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Plan anual' ),
				createElement( TextControl, { label: 'Precio',              value: at.annualPrice        || '', onChange: function( v ) { set( 'annualPrice', v ); } } ),
				createElement( TextControl, { label: 'Etiqueta facturación', value: at.annualBillingLabel || '', onChange: function( v ) { set( 'annualBillingLabel', v ); } } ),
				createElement( TextControl, { label: 'Nota permanencia',    value: at.annualBillingNote  || '', onChange: function( v ) { set( 'annualBillingNote', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Perks incluidos (anual)' ),
				! comAnnualPerks.length
					? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin perks. Pulsa "Añadir".' )
					: null,
				comAnnualPerks.map( function( perk, i ) {
					return createElement(
						'div',
						{ key: 'a' + i, style: { display: 'flex', gap: '8px', alignItems: 'flex-end', marginBottom: '8px' } },
						createElement( TextControl, { label: 'Perk ' + ( i + 1 ), value: perk.label || '', onChange: function( v ) { updateComAnnualPerk( i, v ); }, style: { flex: 1 } } ),
						createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remComAnnualPerk( i ); } }, '×' )
					);
				} ),
				createElement( Button, { variant: 'secondary', onClick: addComAnnualPerk, style: { marginBottom: '16px' } }, 'Añadir perk' ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'CTA Principal (anual)' ),
				createElement( TextControl, { label: 'Texto CTA',     value: at.annualCtaText || '', onChange: function( v ) { set( 'annualCtaText', v ); } } ),
				createElement( TextControl, { label: 'URL CTA',       value: at.annualCtaUrl  || '', onChange: function( v ) { set( 'annualCtaUrl', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'CTA Secundario (anual)' ),
				createElement( TextControl, { label: 'Texto CTA secundario', value: at.annualAltCtaText || '', onChange: function( v ) { set( 'annualAltCtaText', v ); } } ),
				createElement( TextControl, { label: 'URL CTA secundario',   value: at.annualAltCtaUrl  || '', onChange: function( v ) { set( 'annualAltCtaUrl', v ); } } )
			);
		}

		if ( name === 'mwm/refuerzo-suero' ) {
			var rfFeats = Array.isArray( at.features ) ? at.features : [];
			var setRfFeats = function( next ) { set( 'features', next ); };
			var updateRfFeat = function( idx, value ) {
				var next = rfFeats.slice();
				next[ idx ] = { label: value };
				setRfFeats( next );
			};
			var addRfFeat = function() { setRfFeats( rfFeats.concat( [ { label: '' } ] ) ); };
			var remRfFeat = function( i ) { var next = rfFeats.slice(); next.splice( i, 1 ); setRfFeats( next ); };

			return createElement( PanelBody, { title: 'Refuerzo Suero', initialOpen: true },
				imageSelectorControl( 'Imagen', at.imageUrl || '', function( v ) { set( 'imageUrl', v ); } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextControl,    { label: 'Título',      value: at.title       || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Beneficios' ),
				! rfFeats.length
					? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin beneficios. Pulsa "Añadir".' )
					: null,
				rfFeats.map( function( feat, i ) {
					return createElement(
						'div',
						{ key: i, style: { display: 'flex', gap: '8px', alignItems: 'flex-end', marginBottom: '8px' } },
						createElement( TextControl, { label: 'Beneficio ' + ( i + 1 ), value: feat.label || '', onChange: function( v ) { updateRfFeat( i, v ); }, style: { flex: 1 } } ),
						createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remRfFeat( i ); } }, '×' )
					);
				} ),
				createElement( Button, { variant: 'secondary', onClick: addRfFeat, style: { marginBottom: '16px' } }, 'Añadir beneficio' ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'CTA Primario' ),
				createElement( TextControl, { label: 'Texto CTA primario', value: at.cta1Text || '', onChange: function( v ) { set( 'cta1Text', v ); } } ),
				createElement( TextControl, { label: 'URL CTA primario',   value: at.cta1Url  || '', onChange: function( v ) { set( 'cta1Url', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'CTA Secundario' ),
				createElement( TextControl, { label: 'Texto CTA secundario', value: at.cta2Text || '', onChange: function( v ) { set( 'cta2Text', v ); } } ),
				createElement( TextControl, { label: 'URL CTA secundario',   value: at.cta2Url  || '', onChange: function( v ) { set( 'cta2Url', v ); } } )
			);
		}

		if ( name === 'mwm/hero' ) {
			return createElement( PanelBody, { title: 'Contenido Hero', initialOpen: true },
				createElement( TextareaControl, { label: 'Título H1', value: at.title || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Subtítulo' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.subtitle || '',
						onChange: function( v ) { set( 'subtitle', v ); },
						placeholder: 'Escribe el subtítulo...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '60px', background: '#fff' }
					} )
				),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'CTA Primario' ),
				createElement( TextControl, { label: 'Texto botón primario', value: at.cta1Text || '', onChange: function( v ) { set( 'cta1Text', v ); } } ),
				createElement( TextControl, { label: 'URL botón primario', value: at.cta1Url || '', onChange: function( v ) { set( 'cta1Url', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'CTA Secundario' ),
				createElement( TextControl, { label: 'Texto botón secundario', value: at.cta2Text || '', onChange: function( v ) { set( 'cta2Text', v ); } } ),
				createElement( TextControl, { label: 'URL botón secundario', value: at.cta2Url || '', onChange: function( v ) { set( 'cta2Url', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				imageSelectorControl( 'Imagen hero', at.imageUrl || '', function( v ) { set( 'imageUrl', v ); } )
			);
		}

		if ( name === 'mwm/refuerzo-sueroterapias' ) {
			var rsFeatures    = Array.isArray( at.features ) ? at.features : [];
			var setRsFeatures = function( next ) { set( 'features', next ); };
			var updateRsFeat  = function( idx, value ) {
				var next = rsFeatures.slice();
				next[ idx ] = { text: value };
				setRsFeatures( next );
			};
			var addRsFeat  = function() { setRsFeatures( rsFeatures.concat( [ { text: '' } ] ) ); };
			var dupRsFeat  = function( i ) { var next = rsFeatures.slice(); next.splice( i + 1, 0, Object.assign( {}, rsFeatures[ i ] ) ); setRsFeatures( next ); };
			var remRsFeat  = function( i ) { var next = rsFeatures.slice(); next.splice( i, 1 ); setRsFeatures( next ); };

			return createElement( PanelBody, { title: 'Contenido', initialOpen: true },
				createElement( TextControl,    { label: 'Título',          value: at.title       || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( TextControl,    { label: 'Texto CTA',       value: at.ctaText     || '', onChange: function( v ) { set( 'ctaText', v ); } } ),
				createElement( TextControl,    { label: 'URL CTA',         value: at.ctaUrl      || '', onChange: function( v ) { set( 'ctaUrl', v ); } } ),
				createElement( TextareaControl, { label: 'Texto de cierre', value: at.bottomText  || '', onChange: function( v ) { set( 'bottomText', v ); } } ),
				imageSelectorControl( 'Imagen', at.imageUrl || '', function( v ) { set( 'imageUrl', v ); } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement(
					'div', null,
					createElement(
						'div',
						{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
						createElement( 'p', { style: { margin: 0, fontWeight: 600 } }, 'Recursos (features)' ),
						createElement( Button, { variant: 'primary', onClick: addRsFeat }, 'Añadir recurso' )
					),
					! rsFeatures.length
						? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin recursos. Pulsa "Añadir recurso".' )
						: null,
					rsFeatures.map( function( feat, i ) {
						return createElement(
							'div',
							{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
							createElement(
								'div',
								{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
								createElement( 'strong', null, 'Recurso ' + ( i + 1 ) ),
								createElement( 'div', { style: { display: 'flex', gap: '8px' } },
									createElement( Button, { variant: 'tertiary', onClick: function() { dupRsFeat( i ); } }, 'Duplicar' ),
									createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remRsFeat( i ); } }, 'Eliminar' )
								)
							),
							createElement( TextareaControl, { label: 'Texto', value: ( feat && feat.text ) ? feat.text : '', onChange: function( v ) { updateRsFeat( i, v ); } } )
						);
					} )
				)
			);
		}

		if ( name === 'mwm/comunidad-plan-mensual' ) {
			var pmFeatures    = Array.isArray( at.features ) ? at.features : [];
			var setPmFeatures = function( next ) { set( 'features', next ); };
			var updatePmFeat  = function( idx, value ) {
				var next = pmFeatures.slice();
				next[ idx ] = { text: value };
				setPmFeatures( next );
			};
			var addPmFeat  = function() { setPmFeatures( pmFeatures.concat( [ { text: '' } ] ) ); };
			var dupPmFeat  = function( i ) { var next = pmFeatures.slice(); next.splice( i + 1, 0, Object.assign( {}, pmFeatures[ i ] ) ); setPmFeatures( next ); };
			var remPmFeat  = function( i ) { var next = pmFeatures.slice(); next.splice( i, 1 ); setPmFeatures( next ); };

			return createElement( PanelBody, { title: 'Contenido', initialOpen: true },
				imageSelectorControl( 'Imagen', at.imageUrl || '', function( v ) { set( 'imageUrl', v ); } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextControl,    { label: 'Título',          value: at.title      || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( TextareaControl, { label: 'Texto de cierre', value: at.bottomText  || '', onChange: function( v ) { set( 'bottomText', v ); } } ),
				createElement( TextControl,    { label: 'Texto CTA',       value: at.ctaText    || '', onChange: function( v ) { set( 'ctaText', v ); } } ),
				createElement( TextControl,    { label: 'URL CTA',         value: at.ctaUrl     || '', onChange: function( v ) { set( 'ctaUrl', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement(
					'div', null,
					createElement(
						'div',
						{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
						createElement( 'p', { style: { margin: 0, fontWeight: 600 } }, 'Recursos (features)' ),
						createElement( Button, { variant: 'primary', onClick: addPmFeat }, 'Añadir recurso' )
					),
					! pmFeatures.length
						? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin recursos. Pulsa "Añadir recurso".' )
						: null,
					pmFeatures.map( function( feat, i ) {
						return createElement(
							'div',
							{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
							createElement(
								'div',
								{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
								createElement( 'strong', null, 'Recurso ' + ( i + 1 ) ),
								createElement( 'div', { style: { display: 'flex', gap: '8px' } },
									createElement( Button, { variant: 'tertiary', onClick: function() { dupPmFeat( i ); } }, 'Duplicar' ),
									createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remPmFeat( i ); } }, 'Eliminar' )
								)
							),
							createElement( TextareaControl, { label: 'Texto', value: ( feat && feat.text ) ? feat.text : '', onChange: function( v ) { updatePmFeat( i, v ); } } )
						);
					} )
				)
			);
		}

		if ( name === 'mwm/planes' ) {
			var planesItems = Array.isArray( at.plans ) ? at.plans : [];
			var setPlanesItems = function( next ) { set( 'plans', next ); };
			var updatePlan = function( idx, field, value ) {
				var next = planesItems.slice();
				var cur = next[ idx ] || { title: '', price: '', period: '', description: '', features: '', ctaText: 'Obtener plan', ctaUrl: '#', variant: 'teal' };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setPlanesItems( next );
			};
			var addPlan = function() { setPlanesItems( planesItems.concat( [ { title: '', price: '', period: '', description: '', features: '', ctaText: 'Obtener plan', ctaUrl: '#', variant: 'teal' } ] ) ); };
			var dupPlan = function( i ) { var next = planesItems.slice(); next.splice( i + 1, 0, Object.assign( {}, planesItems[ i ] ) ); setPlanesItems( next ); };
			var remPlan = function( i ) { var next = planesItems.slice(); next.splice( i, 1 ); setPlanesItems( next ); };

			return createElement( PanelBody, { title: 'Planes', initialOpen: true },
				createElement( TextControl, { label: 'Título', value: at.title || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement(
					'div',
					null,
					createElement(
						'div',
						{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
						createElement( 'p', { style: { margin: 0, fontWeight: 600 } }, 'Tarjetas de planes' ),
						createElement( Button, { variant: 'primary', onClick: addPlan }, 'Añadir plan' )
					),
					! planesItems.length
						? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin planes. Se mostrarán los planes por defecto.' )
						: null,
					planesItems.map( function( item, i ) {
						return createElement(
							'div',
							{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
							createElement(
								'div',
								{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
								createElement( 'strong', null, 'Plan ' + ( i + 1 ) ),
								createElement( 'div', { style: { display: 'flex', gap: '8px' } },
									createElement( Button, { variant: 'tertiary', onClick: function() { dupPlan( i ); } }, 'Duplicar' ),
									createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remPlan( i ); } }, 'Eliminar' )
								)
							),
							createElement( TextControl, { label: 'Título del plan', value: item.title || '', onChange: function( v ) { updatePlan( i, 'title', v ); } } ),
							createElement( TextControl, { label: 'Precio', value: item.price || '', onChange: function( v ) { updatePlan( i, 'price', v ); } } ),
							createElement( TextControl, { label: 'Periodo', value: item.period || '', help: 'Ejemplo: mes. Déjalo vacío si no aplica.', onChange: function( v ) { updatePlan( i, 'period', v ); } } ),
							createElement( 'div', { style: { marginBottom: '8px' } },
							createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción corta' ),
							createElement( RichText, {
								tagName: 'p',
								value: item.description || '',
								onChange: function( v ) { updatePlan( i, 'description', v ); },
								placeholder: 'Escribe la descripción...',
								allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
								style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '60px', background: '#fff' }
							} )
						),
							createElement( TextareaControl, { label: 'Características', value: item.features || '', help: 'Una característica por línea.', onChange: function( v ) { updatePlan( i, 'features', v ); } } ),
							createElement( TextControl, { label: 'Texto CTA', value: item.ctaText || '', onChange: function( v ) { updatePlan( i, 'ctaText', v ); } } ),
							createElement( TextControl, { label: 'URL CTA', value: item.ctaUrl || '', onChange: function( v ) { updatePlan( i, 'ctaUrl', v ); } } ),
							createElement( ToggleControl, { label: 'Tarjeta oscura', checked: item.variant === 'dark', onChange: function( v ) { updatePlan( i, 'variant', v ? 'dark' : 'teal' ); } } )
						);
					} )
				)
			);
		}

		if ( name === 'mwm/comunidad-propuesta' ) {
			var cpItems    = Array.isArray( at.items ) ? at.items : [];
			var setCpItems = function( next ) { set( 'items', next ); };
			var updateCp   = function( idx, field, value ) {
				var next = cpItems.slice();
				var cur  = next[ idx ] || { label: '', imageUrl: '' };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setCpItems( next );
			};
			var addCp  = function() { setCpItems( cpItems.concat( [ { label: '', imageUrl: '' } ] ) ); };
			var dupCp  = function( i ) { var next = cpItems.slice(); next.splice( i + 1, 0, Object.assign( {}, cpItems[ i ] ) ); setCpItems( next ); };
			var remCp  = function( i ) { var next = cpItems.slice(); next.splice( i, 1 ); setCpItems( next ); };

			return createElement( PanelBody, { title: 'Contenido', initialOpen: true },
				createElement( TextControl,    { label: 'Título',      value: at.title       || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement(
					'div', null,
					createElement(
						'div',
						{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
						createElement( 'p', { style: { margin: 0, fontWeight: 600 } }, 'Tarjetas de contenido' ),
						createElement( Button, { variant: 'primary', onClick: addCp }, 'Añadir tarjeta' )
					),
					! cpItems.length
						? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin tarjetas. Pulsa "Añadir tarjeta".' )
						: null,
					cpItems.map( function( item, i ) {
						return createElement(
							'div',
							{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
							createElement(
								'div',
								{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
								createElement( 'strong', null, 'Tarjeta ' + ( i + 1 ) ),
								createElement( 'div', { style: { display: 'flex', gap: '8px' } },
									createElement( Button, { variant: 'tertiary', onClick: function() { dupCp( i ); } }, 'Duplicar' ),
									createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remCp( i ); } }, 'Eliminar' )
								)
							),
							imageSelectorControl( 'Imagen de fondo', item.imageUrl || '', function( v ) { updateCp( i, 'imageUrl', v ); } ),
							createElement( TextControl, { label: 'Etiqueta', value: item.label || '', onChange: function( v ) { updateCp( i, 'label', v ); } } )
						);
					} )
				)
			);
		}

		if ( name === 'mwm/comunidad-director' ) {
			return createElement( PanelBody, { title: 'Contenido', initialOpen: true },
				createElement( TextControl,    { label: 'Título',       value: at.title      || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				imageSelectorControl( 'Foto del director', at.imageUrl || '', function( v ) { set( 'imageUrl', v ); } ),
				createElement( TextControl,    { label: 'Nombre',       value: at.personName || '', onChange: function( v ) { set( 'personName', v ); } } ),
				createElement( TextareaControl, { label: 'Biografía',    value: at.personBio  || '', onChange: function( v ) { set( 'personBio', v ); } } )
			);
		}

		if ( name === 'mwm/beneficios-categorias' ) {
			return createElement( PanelBody, { title: 'Beneficios categorías', initialOpen: true },
				createElement( TextControl, {
					label: 'Título destacado (color teal)',
					value: at.titleHighlight || '',
					onChange: function( v ) { set( 'titleHighlight', v ); },
					help: 'Se muestra al inicio del título principal (p. ej. una palabra clave).'
				} ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { marginBottom: '6px', fontWeight: 600 } }, 'Título (WYSIWYG, colores)' ),
				createElement( RichText, {
					tagName: 'div',
					multiline: false,
					value: at.title || '',
					onChange: function( v ) { set( 'title', v ); },
					placeholder: 'Escribe el título…',
					allowedFormats: [ 'core/bold', 'core/italic', 'core/link', 'core/text-color' ]
				} ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextControl, { label: 'Subtítulo', value: at.subtitle || '', onChange: function( v ) { set( 'subtitle', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( TextareaControl, {
					label: 'Texto destacado',
					value: at.highlightText || '',
					onChange: function( v ) { set( 'highlightText', v ); },
					help: 'Párrafo aparte bajo la descripción; no forma parte del encabezado.'
				} )
			);
		}

		if ( name === 'mwm/indicaciones-beneficios' ) {
			return createElement( PanelBody, { title: 'Indicaciones y beneficios', initialOpen: true },
				createElement( TextControl, { label: 'Título sección', value: at.title || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextControl, { label: 'Título columna izquierda', value: at.indicadaTitle || '', onChange: function( v ) { set( 'indicadaTitle', v ); } } ),
				createElement( TextareaControl, { label: 'Texto columna izquierda (1 ítem por línea)', value: at.indicadaText || '', onChange: function( v ) { set( 'indicadaText', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextControl, { label: 'Título columna derecha', value: at.beneficiosTitle || '', onChange: function( v ) { set( 'beneficiosTitle', v ); } } ),
				createElement( TextareaControl, { label: 'Texto columna derecha (1 ítem por línea)', value: at.beneficiosText || '', onChange: function( v ) { set( 'beneficiosText', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( TextControl, { label: 'CTA texto', value: at.ctaText || '', onChange: function( v ) { set( 'ctaText', v ); } } ),
				createElement( TextControl, { label: 'CTA URL', value: at.ctaUrl || '', onChange: function( v ) { set( 'ctaUrl', v ); } } )
			);
		}

		if ( name === 'mwm/ayudanos-a-mejorar' ) {
			var aamItems    = Array.isArray( at.items ) ? at.items : [];
			var setAamItems = function( next ) { set( 'items', next ); };
			var updateAam   = function( idx, field, value ) {
				var next = aamItems.slice();
				var cur  = next[ idx ] || { label: '' };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setAamItems( next );
			};
			var addAam = function() { setAamItems( aamItems.concat( [ { label: '' } ] ) ); };
			var dupAam = function( i ) { var next = aamItems.slice(); next.splice( i + 1, 0, Object.assign( {}, aamItems[ i ] ) ); setAamItems( next ); };
			var remAam = function( i ) { var next = aamItems.slice(); next.splice( i, 1 ); setAamItems( next ); };

			return createElement(
				Fragment,
				null,
				createElement( PanelBody, { title: 'Ayúdanos a mejorar', initialOpen: true },
					createElement( TextControl, { label: 'Título', value: at.title || '', onChange: function( v ) { set( 'title', v ); } } ),
					createElement( TextareaControl, { label: 'Texto destacado', value: at.introText || '', onChange: function( v ) { set( 'introText', v ); } } ),
					createElement( 'hr', { style: { margin: '12px 0' } } ),
					createElement( TextControl, { label: 'CTA texto', value: at.ctaText || '', onChange: function( v ) { set( 'ctaText', v ); } } ),
					createElement( TextControl, { label: 'CTA URL', value: at.ctaUrl || '', onChange: function( v ) { set( 'ctaUrl', v ); } } )
				),
				createElement( PanelBody, { title: 'Áreas', initialOpen: true },
					createElement(
						'div',
						null,
						createElement(
							'div',
							{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
							createElement( 'p', { style: { margin: 0, fontWeight: 600 } }, 'Listado' ),
							createElement( Button, { variant: 'primary', onClick: addAam }, 'Añadir ítem' )
						),
						! aamItems.length
							? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin ítems. Pulsa \"Añadir ítem\".' )
							: null,
						aamItems.map( function( item, i ) {
							return createElement(
								'div',
								{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
								createElement(
									'div',
									{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
									createElement( 'strong', null, 'Ítem ' + ( i + 1 ) ),
									createElement( 'div', { style: { display: 'flex', gap: '8px' } },
										createElement( Button, { variant: 'tertiary', onClick: function() { dupAam( i ); } }, 'Duplicar' ),
										createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remAam( i ); } }, 'Eliminar' )
									)
								),
								createElement( TextControl, { label: 'Texto', value: ( item && item.label ) ? item.label : '', onChange: function( v ) { updateAam( i, 'label', v ); } } )
							);
						} )
					)
				)
			);
		}

		if ( name === 'mwm/categorias-blog' ) {
			var cbItems    = Array.isArray( at.items ) ? at.items : [];
			var setCbItems = function( next ) { set( 'items', next ); };
			var updateCb   = function( idx, field, value ) {
				var next = cbItems.slice();
				var cur  = next[ idx ] || { label: '', url: '#', imageUrl: '' };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setCbItems( next );
			};
			var addCb      = function() { setCbItems( cbItems.concat( [ { label: '', url: '#', imageUrl: '' } ] ) ); };
			var dupCb      = function( i ) { var next = cbItems.slice(); next.splice( i + 1, 0, Object.assign( {}, cbItems[ i ] ) ); setCbItems( next ); };
			var remCb      = function( i ) { var next = cbItems.slice(); next.splice( i, 1 ); setCbItems( next ); };

			return createElement( PanelBody, { title: 'Contenido', initialOpen: true },
				createElement( TextControl, { label: 'Título sección', value: at.title || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement(
					'div', null,
					createElement(
						'div',
						{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
						createElement( 'p', { style: { margin: 0, fontWeight: 600 } }, 'Categorías' ),
						createElement( Button, { variant: 'primary', onClick: addCb }, 'Añadir categoría' )
					),
					! cbItems.length
						? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin categorías. Pulsa "Añadir categoría".' )
						: null,
					cbItems.map( function( item, i ) {
						return createElement(
							'div',
							{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
							createElement(
								'div',
								{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
								createElement( 'strong', null, 'Categoría ' + ( i + 1 ) ),
								createElement( 'div', { style: { display: 'flex', gap: '8px' } },
									createElement( Button, { variant: 'tertiary', onClick: function() { dupCb( i ); } }, 'Duplicar' ),
									createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remCb( i ); } }, 'Eliminar' )
								)
							),
							imageSelectorControl( 'Imagen de fondo', item.imageUrl || '', function( v ) { updateCb( i, 'imageUrl', v ); } ),
							createElement( TextControl, { label: 'Nombre categoría', value: item.label || '', onChange: function( v ) { updateCb( i, 'label', v ); } } ),
							createElement( TextControl, { label: 'URL categoría', value: item.url || '', onChange: function( v ) { updateCb( i, 'url', v ); } } )
						);
					} )
				)
			);
		}

		if ( name === 'mwm/hero-blog' ) {
			return createElement( PanelBody, { title: 'Contenido', initialOpen: true },
				createElement( TextareaControl, { label: 'Título H1', value: at.title || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				imageSelectorControl( 'Imagen', at.imageUrl || '', function( v ) { set( 'imageUrl', v ); } )
			);
		}

		if ( name === 'mwm/post-featured' ) {
			return createElement( PanelBody, { title: 'Contenido', initialOpen: true },
				createElement( TextControl, { label: 'Título de sección', value: at.title || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Texto introductorio' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				)
			);
		}

		if ( name === 'mwm/imagen-texto' ) {
			return createElement( PanelBody, { title: 'Imagen + texto', initialOpen: true },
				imageSelectorControl( 'Imagen principal', at.imageUrl || '', function( v ) { set( 'imageUrl', v ); } ),
				createElement( TextControl, { label: 'Alt imagen principal', value: at.imageAlt || '', onChange: function( v ) { set( 'imageAlt', v ); } } ),
				createElement( TextControl, { label: 'Texto destacado', value: at.eyebrow || '', onChange: function( v ) { set( 'eyebrow', v ); } } ),
				createElement( TextControl, { label: 'Título', value: at.title || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( TextareaControl, { label: 'Texto', value: at.text || '', onChange: function( v ) { set( 'text', v ); } } ),
				createElement( 'hr', { style: { margin: '16px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Tarjeta lateral (opcional)' ),
				imageSelectorControl( 'Imagen tarjeta', at.cardImageUrl || '', function( v ) { set( 'cardImageUrl', v ); } ),
				createElement( TextControl, { label: 'Alt imagen tarjeta', value: at.cardImageAlt || '', onChange: function( v ) { set( 'cardImageAlt', v ); } } ),
				createElement( TextControl, { label: 'Título tarjeta', value: at.cardTitle || '', onChange: function( v ) { set( 'cardTitle', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción tarjeta' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.cardDescription || '',
						onChange: function( v ) { set( 'cardDescription', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( TextControl, { label: 'Precio tarjeta', value: at.cardPrice || '', onChange: function( v ) { set( 'cardPrice', v ); } } ),
				createElement( TextControl, { label: 'CTA tarjeta (texto)', value: at.cardCtaText || '', onChange: function( v ) { set( 'cardCtaText', v ); } } ),
				createElement( TextControl, { label: 'CTA tarjeta (URL)', value: at.cardCtaUrl || '', onChange: function( v ) { set( 'cardCtaUrl', v ); } } ),
				createElement( TextControl, {
					label: 'Etiquetas tarjeta',
					help: 'Separadas por comas (ej.: Fatiga crónica, Inmunidad)',
					value: at.cardTags || '',
					onChange: function( v ) { set( 'cardTags', v ); }
				} ),
				createElement( 'hr', { style: { margin: '16px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Modo centrado (opcional)' ),
				createElement( 'p', { style: { fontSize: '12px', margin: '0 0 8px', color: '#646970' } }, 'Solo si rellenas énfasis o descripción HTML; si no, usa los campos de arriba.' ),
				createElement( TextControl, { label: 'Énfasis (centrado)', value: at.emphasis || '', onChange: function( v ) { set( 'emphasis', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción HTML (centrado)' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				)
			);
		}

		if ( name === 'mwm/cards-comunidad' ) {
			var ccCards = Array.isArray( at.cards ) ? at.cards : [];
			var setCcCards = function( next ) { set( 'cards', next ); };
			var updateCcCard = function( idx, field, value ) {
				var next = ccCards.slice();
				var cur  = next[ idx ] || { imageId: 0, imageUrl: '', title: '', description: '', iconKey: 'acompanamiento' };
				next[ idx ] = Object.assign( {}, cur, ( function() { var o = {}; o[ field ] = value; return o; } )() );
				setCcCards( next );
			};
			var setCcCardImage = function( idx, img ) {
				var next = ccCards.slice();
				var cur  = next[ idx ] || { imageId: 0, imageUrl: '', title: '', description: '', iconKey: 'acompanamiento' };
				var nextImg = img || { id: 0, url: '' };
				next[ idx ] = Object.assign( {}, cur, { imageId: nextImg.id || 0, imageUrl: nextImg.url || '' } );
				setCcCards( next );
			};
			var addCcCard = function() { setCcCards( ccCards.concat( [ { imageId: 0, imageUrl: '', title: '', description: '', iconKey: 'acompanamiento' } ] ) ); };
			var remCcCard = function( i ) { var next = ccCards.slice(); next.splice( i, 1 ); setCcCards( next ); };

			return createElement( PanelBody, { title: 'Cards Comunidad', initialOpen: true },
				createElement( TextControl, { label: 'Título', value: at.title || '', onChange: function( v ) { set( 'title', v ); } } ),
				createElement( TextControl, { label: 'Texto destacado (color teal)', value: at.titleHighlight || '', onChange: function( v ) { set( 'titleHighlight', v ); } } ),
				createElement( 'div', { style: { marginBottom: '16px' } },
					createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
					createElement( RichText, {
						tagName: 'p',
						value: at.description || '',
						onChange: function( v ) { set( 'description', v ); },
						placeholder: 'Escribe la descripción...',
						allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
						style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
					} )
				),
				createElement( 'hr', { style: { margin: '12px 0' } } ),
				createElement( 'p', { style: { fontWeight: 600, margin: '0 0 8px' } }, 'Tarjetas' ),
				! ccCards.length
					? createElement( Notice, { status: 'info', isDismissible: false }, 'Sin tarjetas. Pulsa "Añadir".' )
					: null,
				ccCards.map( function( card, i ) {
					return createElement(
						'div',
						{ key: i, style: { border: '1px solid #dcdcde', borderRadius: '8px', padding: '12px', marginBottom: '12px', background: '#fff' } },
						createElement(
							'div',
							{ style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
							createElement( 'strong', null, 'Tarjeta ' + ( i + 1 ) ),
							createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function() { remCcCard( i ); } }, 'Eliminar' )
						),
						imageIdSelectorControl( 'Imagen (opcional)', card.imageId || 0, card.imageUrl || '', function( v ) { setCcCardImage( i, v ); } ),
						createElement( TextControl, { label: 'Icon key', help: 'acompanamiento | comunidad | recursos | bienestar', value: card.iconKey || '', onChange: function( v ) { updateCcCard( i, 'iconKey', v ); } } ),
						createElement( TextControl, { label: 'Título', value: card.title || '', onChange: function( v ) { updateCcCard( i, 'title', v ); } } ),
						createElement( 'div', { style: { marginBottom: '8px' } },
							createElement( 'p', { style: { marginBottom: '4px', fontWeight: 600, fontSize: '11px', textTransform: 'uppercase', color: '#1e1e1e' } }, 'Descripción' ),
							createElement( RichText, {
								tagName: 'p',
								value: card.description || '',
								onChange: function( v ) { updateCcCard( i, 'description', v ); },
								placeholder: 'Escribe la descripción...',
								allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
								style: { border: '1px solid #949494', borderRadius: '2px', padding: '8px', minHeight: '80px', background: '#fff' }
							} )
						)
					);
				} ),
				createElement( Button, { variant: 'primary', onClick: addCcCard, style: { marginBottom: '16px' } }, 'Añadir tarjeta' )
			);
		}

		return null;
	}

	// ----------------------------------------------------------------
	// Registro de bloques
	// Cada entrada incluye sus atributos para no depender de getBlockType.
	// ----------------------------------------------------------------

	var mwmBlocks = [
		{
			name:  'mwm/hero',
			title: 'mwm Hero',
			attributes: {
				title:       { type: 'string',  default: 'Recupera tu vitalidad con medicina integrativa y nutrición personalizada' },
				subtitle:    { type: 'string',  default: '' },
				description: { type: 'string',  default: '' },
				cta1Text:    { type: 'string',  default: 'Reserva tu primera consulta' },
				cta1Url:     { type: 'string',  default: '#' },
				cta2Text:    { type: 'string',  default: 'Cómo podemos ayudarte' },
				cta2Url:     { type: 'string',  default: '#' },
				imageUrl:    { type: 'string',  default: '' }
			}
		},
		{
			name:     'mwm/breadcrumbs',
			title:    'mwm Breadcrumbs',
			category: 'mwm',
			attributes: {}
		},
		{
			name:  'mwm/cta-2',
			title: 'mwm CTA 2',
			attributes: {
				imageUrl:    { type: 'string', default: '' },
				title:       { type: 'string', default: '¿Lista para empezar a sentirte mejor?' },
				description: { type: 'string', default: 'Cuéntanos tu caso y te ayudamos a identificar el mejor siguiente paso.' },
				ctaText:     { type: 'string', default: 'Reserva tu primera consulta' },
				ctaUrl:      { type: 'string', default: '#' },
				cta2Text:    { type: 'string', default: 'Cuéntanos tu caso' },
				cta2Url:     { type: 'string', default: '#' }
			}
		},
		{
			name:     'mwm/informacion-comunidad-cta',
			title:    'mwm Información Comunidad CTA',
			category: 'vittarial-comunidad',
			attributes: {
				imageUrl:    { type: 'string', default: '' },
				title:       { type: 'string', default: 'Una comunidad para quienes buscan bienestar real' },
				description: { type: 'string', default: 'Un espacio pensado para aprender a cuidar tu salud, conocerte mejor y avanzar hacia un bienestar duradero y sostenible, con apoyo profesional y conexión constante.' },
				ctaText:     { type: 'string', default: 'Únete a la comunidad' },
				ctaUrl:      { type: 'string', default: '#' },
				infoTitle:          { type: 'string', default: '¿Qué no podrás encontrar en la comunidad' },
				infoTitleHighlight: { type: 'string', default: 'Vittarial' },
				infoTitleSuffix:    { type: 'string', default: '?' },
				infoIntro:          { type: 'string', default: 'Para obtener un tratamiento, diagnóstico o seguimiento personalizado, te recomendamos agendar una consulta en la Clínica Vittarial.' },
				items:              { type: 'array',  default: [] }
			}
		},
		{
			name:  'mwm/propuesta-valor',
			title: 'mwm Propuesta de Valor',
			attributes: {
				title:   { type: 'string', default: 'Tres pilares para tu transformación' },
				ctaText: { type: 'string', default: 'Solicita tu plan integrativo personalizado' },
				ctaUrl:  { type: 'string', default: '#' },
				items:   { type: 'array',  default: [] }
			}
		},
		{
			name:  'mwm/tests',
			title: 'mwm Test Destacados',
			attributes: {
				title:       { type: 'string', default: 'Test funcionales avanzados que dan con el origen de tu problema' },
				subtitle:    { type: 'string', default: '' },
				items:       { type: 'array',  default: [] },
				helpText:    { type: 'string', default: '¿No sabes por dónde empezar?' },
				helpCtaText: { type: 'string', default: 'Te ayudamos a descubrir el test ideal para tu caso' },
				helpCtaUrl:  { type: 'string', default: '#' }
			}
		},
		{
			name:  'mwm/logros',
			title: 'mwm Logros Credibilidad',
			attributes: {
				title:       { type: 'string', default: 'Resultados que avalan nuestra experiencia clínica' },
				description: { type: 'string', default: '' },
				imageUrl:    { type: 'string', default: '' },
				stats:       { type: 'array',  default: [] }
			}
		},
		{
			name:  'mwm/servicios',
			title: 'mwm Carousel de Servicios',
			attributes: {
				title:    { type: 'string', default: 'Sueroterapias y tratamientos avanzados' },
				subtitle: { type: 'string', default: 'Tratamientos intravenosos de alta concentración para potenciar tu salud desde dentro.' },
				items:    { type: 'array',  default: [] }
			}
		},
		{
			name:  'mwm/plan-estrella',
			title: 'mwm Plan Estrella',
			attributes: {
				badge:         { type: 'string', default: 'Plan premium' },
				title:         { type: 'string', default: 'Un programa integral para recuperar tu energía y bienestar' },
				includesTitle: { type: 'string', default: 'Lo que incluye' },
				includesText:  { type: 'string', default: 'Consulta inicial de medicina integrativa (90 min)\nConsultas de seguimiento nutricional y médico\nPlan alimentario personalizado y adaptable\nPauta de suplementación individualizada\nSoporte por e-mail entre consultas' },
				idealTitle:    { type: 'string', default: 'Este plan es ideal si experimentas' },
				idealText:     { type: 'string', default: 'Consulta inicial de medicina integrativa (90 min)\nConsultas de seguimiento nutricional y médico\nPlan alimentario personalizado y adaptable\nPauta de suplementación individualizada\nSoporte por e-mail entre consultas' },
				imageUrl:      { type: 'string', default: '' },
				price:         { type: 'string', default: 'Desde 45\u20ac/mes' },
				ctaText:       { type: 'string', default: 'Quiero recuperar mi vitalidad' },
				ctaUrl:        { type: 'string', default: '#' },
				altCtaLabel:   { type: 'string', default: '\u00bfNecesitas algo m\u00e1s espec\u00edfico?' },
				altCtaText:    { type: 'string', default: 'Consulta otras opciones' },
				altCtaUrl:     { type: 'string', default: '#' }
			}
		},
		{
			name:  'mwm/testimonio',
			title: 'mwm Testimonio',
			attributes: {
				title:    { type: 'string', default: 'Historias de recuperación real' },
				subtitle: { type: 'string', default: 'Cada historia es un ejemplo real de que un enfoque integrativo se centra en la causa, no en los meros síntomas.' },
				useBlockCards:    { type: 'boolean', default: true },
				shortcodeContent: { type: 'string',  default: '' },
				cards:    { type: 'array',  default: [
					{
						imageId: 0,
						imageUrl: '',
						name: 'Clara R.',
						emphasis: 'Paciente verificada',
						sections: [
							{ sectionTitle: 'Problema', sectionText: 'Alta concentración de vitamina C con efecto antioxidante y antiinflamatorio para fortalecer las defensas y combatir la fatiga' },
							{ sectionTitle: 'Solución', sectionText: 'Alta concentración de vitamina C con efecto antioxidante y antiinflamatorio para fortalecer las defensas y combatir la fatiga' }
						]
					},
					{
						imageId: 0,
						imageUrl: '',
						name: 'Clara R.',
						emphasis: 'Paciente verificada',
						sections: [
							{ sectionTitle: 'Problema', sectionText: 'Alta concentración de vitamina C con efecto antioxidante y antiinflamatorio para fortalecer las defensas y combatir la fatiga' },
							{ sectionTitle: 'Solución', sectionText: 'Alta concentración de vitamina C con efecto antioxidante y antiinflamatorio para fortalecer las defensas y combatir la fatiga' }
						]
					},
					{
						imageId: 0,
						imageUrl: '',
						name: 'Clara R.',
						emphasis: 'Paciente verificada',
						sections: [
							{ sectionTitle: 'Problema', sectionText: 'Alta concentración de vitamina C con efecto antioxidante y antiinflamatorio para fortalecer las defensas y combatir la fatiga' },
							{ sectionTitle: 'Solución', sectionText: 'Alta concentración de vitamina C con efecto antioxidante y antiinflamatorio para fortalecer las defensas y combatir la fatiga' }
						]
					}
				] }
			}
		},
		{
			name:  'mwm/proceso',
			title: 'mwm Proceso de trabajo',
			attributes: {
				title:   { type: 'string', default: 'Cómo trabajamos contigo' },
				steps:   { type: 'array',  default: [] },
				ctaText: { type: 'string', default: 'Habla con nuestro equipo' },
				ctaUrl:  { type: 'string', default: '#' }
			}
		},
		{
			name:     'mwm/trabajamos-contigo',
			title:    'mwm Trabajamos contigo',
			category: 'vittarial-categorias',
			attributes: {
				eyebrow: { type: 'string', default: 'Tu proceso paso a paso' },
				title:   { type: 'string', default: 'Cómo trabajamos contigo' },
				steps:   { type: 'array',  default: [] }
			}
		},
		{
			name:  'mwm/confianza',
			title: 'mwm Por qué confiar',
			attributes: {
				title:          { type: 'string', default: 'Por qué confiar en Vittarial' },
				subtitle:       { type: 'string', default: 'Más que una clínica, somos un equipo comprometido con tu bienestar a largo plazo' },
				cards:          { type: 'array',  default: [] },
				bottomTitle:    { type: 'string', default: 'Tu salud merece un enfoque que te ponga en el centro' },
				bottomSubtitle: { type: 'string', default: 'En Vittarial, no trabajamos con protocolos estándar, sino que ofrecemos soluciones únicas para cada persona' },
				features:       { type: 'array',  default: [] }
			}
		},
		{
			name:  'mwm/prefooter',
			title: 'mwm Prefooter CTA',
			attributes: {
				imageUrl:    { type: 'string', default: '' },
				title:       { type: 'string', default: 'Da el primer paso hacia tu recuperación' },
				description: { type: 'string', default: 'No mereces vivir con síntomas que limitan tu día a día. En Vittarial, encontramos respuestas donde otros no las ven para ayudarte a entender el origen del problema y a recuperar el equilibrio de tu cuerpo desde la raíz.' },
				featureText: { type: 'string', default: 'Evaluación integral en tu primera visita para realizar las pruebas posteriores que necesites' },
				cta1Text:    { type: 'string', default: 'Empieza a sentirte mejor' },
				cta1Url:     { type: 'string', default: '#' },
				cta2Text:    { type: 'string', default: 'Cuéntanos tu caso' },
				cta2Url:     { type: 'string', default: '#' }
			}
		},
		{
			name:  'mwm/faq',
			title: 'mwm Preguntas Frecuentes',
			attributes: {
				title:    { type: 'string', default: 'Preguntas frecuentes' },
				subtitle: { type: 'string', default: 'Resolvemos tus dudas antes de dar el primer paso' },
				items:    { type: 'array',  default: [] },
				moreText: { type: 'string', default: '¿Tienes más preguntas?' },
				ctaText:  { type: 'string', default: 'Habla con nuestro equipo' },
				ctaUrl:   { type: 'string', default: '#' }
			}
		},
		{
			name:  'mwm/comunidad',
			title: 'mwm Comunidad y Recursos',
			attributes: {
				title:        { type: 'string', default: 'Únete a nuestra comunidad de bienestar' },
				subtitle:     { type: 'string', default: 'Accede a acompañamiento experto, recursos exclusivos y una comunidad activa por solo 10€/mes. Sin permanencia, cancela cuando quieras.' },
				cards:        { type: 'array',  default: [] },
				price:        { type: 'string', default: '10€/mes' },
				billingLabel: { type: 'string', default: 'Facturación mensual' },
				billingNote:  { type: 'string', default: 'Sin permanencia · Cancela antes del día 25 de cada mes' },
				perks:        { type: 'array',  default: [] },
				ctaText:      { type: 'string', default: 'Unirme a la comunidad' },
				ctaUrl:       { type: 'string', default: '#' },
				altCtaText:   { type: 'string', default: 'Descubre todo lo que incluye tu suscripción' },
				altCtaUrl:    { type: 'string', default: '#' },
				annualPrice:        { type: 'string', default: '96€/año' },
				annualBillingLabel: { type: 'string', default: 'Facturación anual' },
				annualBillingNote:  { type: 'string', default: 'Ahorra frente al plan mensual · Renovación automática cada 12 meses' },
				annualPerks:        { type: 'array',  default: [] },
				annualCtaText:      { type: 'string', default: 'Unirme a la comunidad' },
				annualCtaUrl:       { type: 'string', default: '#' },
				annualAltCtaText:   { type: 'string', default: 'Descubre todo lo que incluye tu suscripción' },
				annualAltCtaUrl:    { type: 'string', default: '#' }
			}
		},
		{
			name:  'mwm/refuerzo-suero',
			title: 'mwm Refuerzo Suero',
			attributes: {
				imageUrl:    { type: 'string', default: '' },
				title:       { type: 'string', default: '¿No sabes qué sueroterapia elegir?' },
				description: { type: 'string', default: 'Cada cuerpo es diferente. En Vittarial analizamos tu caso de forma individualizada para recomendarte el tratamiento intravenoso más adecuado a tu objetivo.' },
				features:    { type: 'array',  default: [] },
				cta1Text:    { type: 'string', default: 'Consultar mi caso sin compromiso' },
				cta1Url:     { type: 'string', default: '#' },
				cta2Text:    { type: 'string', default: 'Ver todas las sueroterapias' },
				cta2Url:     { type: 'string', default: '#' }
			}
		},
		{
			name:     'mwm/te-atendemos',
			title:    'mwm Te atendemos',
			category: 'vittarial-contacto',
			attributes: {
				title: { type: 'string', default: '' },
				cards: { type: 'array',  default: [] }
			}
		},
		{
			name:     'mwm/hero-informacion',
			title:    'mwm Hero información',
			category: 'vittarial-quienes-somos',
			attributes: {
				title:       { type: 'string', default: 'Bienestar que se siente' },
				description: { type: 'string', default: 'Una comunidad online donde aprender, compartir y cuidar la salud con apoyo profesional, recursos prácticos y contenidos que inspiran cambios reales.' },
				ctaText:     { type: 'string', default: 'Descubre nuestra comunidad' },
				ctaUrl:      { type: 'string', default: '#' },
				imageUrl:    { type: 'string', default: '' }
			}
		},
		{
			name:     'mwm/hero-comunidad',
			title:    'mwm Hero Comunidad',
			category: 'vittarial-comunidad',
			attributes: {
				title:       { type: 'string', default: 'Bienestar que se siente' },
				description: { type: 'string', default: 'Una comunidad online donde aprender, compartir y cuidar la salud con apoyo profesional, recursos prácticos y contenidos que inspiran cambios reales.' },
				ctaText:     { type: 'string', default: 'Descubre nuestra comunidad' },
				ctaUrl:      { type: 'string', default: '#' },
				imageUrl:    { type: 'string', default: '' }
			}
		},
		{
			name:     'mwm/cards-comunidad',
			title:    'mwm Cards Comunidad',
			category: 'vittarial-comunidad',
			attributes: {
				title:          { type: 'string', default: 'Lo que encontrarás en la comunidad' },
				titleHighlight: { type: 'string', default: 'Vittarial' },
				description:    { type: 'string', default: 'Formar parte de esta comunidad significa acompañamiento, aprendizaje y bienestar compartido.' },
				cards:          { type: 'array',  default: [
					{
						imageId: 0,
						imageUrl: '',
						title: 'Acompañamiento experto',
						description: 'Contenidos validados por profesionales en nutrición y medicina integrativa, con orientación clara y práctica',
						iconKey: 'acompanamiento'
					},
					{
						imageId: 0,
						imageUrl: '',
						title: 'Comunidad activa',
						description: 'Un espacio donde compartir experiencias, resolver dudas y avanzar junto a otras personas con intereses similares',
						iconKey: 'comunidad'
					},
					{
						imageId: 0,
						imageUrl: '',
						title: 'Recursos útiles y aplicables',
						description: 'Material descargable, vídeos, recetas y guías, todo ello diseñado para ayudarte a incorporar hábitos sostenibles',
						iconKey: 'recursos'
					},
					{
						imageId: 0,
						imageUrl: '',
						title: 'Bienestar real y alcanzable',
						description: 'Sin modas ni extremos; solo pasos concretos hacia una vida más equilibrada y consciente',
						iconKey: 'bienestar'
					}
				] }
			}
		},
		{
			name:     'mwm/nuestra-mision',
			title:    'mwm Nuestra misión',
			category: 'vittarial-quienes-somos',
			attributes: {
				title:       { type: 'string', default: 'Nuestra misión' },
				description: { type: 'string', default: '' },
				imageUrl:    { type: 'string', default: '' },
				items:       { type: 'array',  default: [] }
			}
		},
		{
			name:     'mwm/equipo',
			title:    'mwm Equipo',
			category: 'vittarial-quienes-somos',
			attributes: {
				orderedTeamMemberIds: { type: 'array', default: [] }
			}
		},
		{
			name:     'mwm/origen',
			title:    'mwm El origen de Vittarial',
			category: 'vittarial-quienes-somos',
			attributes: {
				sectionTitle: { type: 'string', default: 'El origen de Vittarial' },
				heroImageUrl: { type: 'string', default: '' },
				storyText:    { type: 'string', default: '' },
				storyQuote:   { type: 'string', default: '' },
				imageUrl:     { type: 'string', default: '' },
				text1:        { type: 'string', default: '' },
				text2:        { type: 'string', default: '' },
				bullets:      { type: 'array',  default: [] },
				linkText:     { type: 'string', default: '' },
				linkUrl:      { type: 'string', default: '#' }
			}
		},
		{
			name:     'mwm/servicios-destacados',
			title:    'mwm Servicios destacados',
			category: 'vittarial-quienes-somos',
			attributes: {
				sectionTitle: { type: 'string', default: 'Nuestros servicios' },
				sectionDesc:  { type: 'string', default: '' },
				services:     { type: 'array',  default: [] }
			}
		},
		{
			name:     'mwm/faq-qs',
			title:    'mwm Preguntas frecuentes QS',
			category: 'vittarial-quienes-somos',
			attributes: {
				title:    { type: 'string', default: 'Preguntas frecuentes' },
				subtitle: { type: 'string', default: '' },
				items:    { type: 'array',  default: [] },
				moreText: { type: 'string', default: '¿Tienes más preguntas?' },
				ctaText:  { type: 'string', default: 'Habla con nuestro equipo' },
				ctaUrl:   { type: 'string', default: '#' }
			}
		},
		{
			name:     'mwm/faqs-categorias',
			title:    'mwm FAQs Categorías',
			category: 'vittarial-categorias',
			attributes: {
				title:    { type: 'string', default: 'Preguntas frecuentes' },
				items:    { type: 'array',  default: [] },
				moreText: { type: 'string', default: '¿Tienes más preguntas?' },
				ctaText:  { type: 'string', default: 'Habla con nuestro equipo' },
				ctaUrl:   { type: 'string', default: '#' }
			}
		},
		{
			name:     'mwm/contacto-cf7',
			title:    'mwm Cuéntanos qué necesitas',
			category: 'vittarial-contacto',
			attributes: {
				title:      { type: 'string', default: 'Cuéntanos qué necesitas' },
				subtitle:   { type: 'string', default: 'Nuestro equipo te ayudará a resolver tus dudas, orientarte sobre el tipo de consulta que más te conviene o coordinar tu primera cita.' },
				formTitle:  { type: 'string', default: 'Danos más detalles' },
				formId:     { type: 'string', default: '' },
				legalText:  { type: 'string', default: 'Al hacer clic en el botón a continuación, aceptas nuestros Términos y condiciones' }
			}
		},
		{
			name:     'mwm/hero-blog',
			title:    'mwm Hero Blog',
			category: 'vittarial-blog',
			attributes: {
				title:       { type: 'string', default: 'Tu espacio de información sobre salud funcional y nutrición' },
				description: { type: 'string', default: 'Aquí encontrarás información sobre medicina integrativa, nutrición y bienestar con explicaciones sencillas y prácticas. Este es un espacio donde la ciencia y la experiencia clínica se fusionan con el cuidado personal.' },
				imageUrl:    { type: 'string', default: '' }
			}
		},
		{
			name:     'mwm/post-featured',
			title:    'mwm Post destacado especialidades',
			category: 'vittarial-blog',
			attributes: {
				title:          { type: 'string', default: '' },
				description:    { type: 'string', default: '' }
			}
		},
		{
			name:     'mwm/beneficios-categorias',
			title:    'mwm Beneficios Categorías',
			category: 'vittarial-categorias',
			attributes: {
				title:         { type: 'string', default: 'Vittarial: un espacio para recuperar tu bienestar' },
				subtitle:      { type: 'string', default: 'Más que una clínica, un acompañamiento hacia tu equilibrio' },
				description:   { type: 'string', default: '' },
				highlightText: { type: 'string', default: '' }
			}
		},
		{
			name:     'mwm/indicaciones-beneficios',
			title:    'mwm Indicaciones y beneficios',
			category: 'vittarial-categorias',
			attributes: {
				title:          { type: 'string', default: 'Indicaciones y beneficios de la medicina integrativa' },
				indicadaTitle:  { type: 'string', default: 'Indicada para:' },
				indicadaText:   { type: 'string', default: 'Trastornos digestivos complejos\nFatiga crónica y baja energía\nEnfermedades autoinmunes (Hashimoto, celiaquía, etc.)\nDesequilibrios hormonales (tiroides, SOP, perimenopausia…)\nDolor crónico / fibromialgia\nSíntomas multisistémicos sin diagnóstico claro\nRevisión de pruebas clínicas / estudios avanzados' },
				beneficiosTitle:{ type: 'string', default: 'Beneficios de la medicina integrativa' },
				beneficiosText: { type: 'string', default: 'Diagnóstico más preciso y personalizado\nPlan terapéutico adaptado a tu biología\nEnfoque preventivo y funcional\nAcompañamiento médico continuo\nRecuperación del equilibrio físico y emocional' },
				ctaText:        { type: 'string', default: 'Consulta si tu caso es adecuado' },
				ctaUrl:         { type: 'string', default: '#' }
			}
		},
		{
			name:     'mwm/ayudanos-a-mejorar',
			title:    'mwm Ayúdanos a mejorar',
			category: 'vittarial-categorias',
			attributes: {
				title:     { type: 'string', default: 'Áreas en las que te ayudamos a mejorar' },
				introText: { type: 'string', default: 'En nuestra clínica cada plan se adapta a ti, a tu cuerpo y a tu estilo de vida, para que experimentes mejoras reales y sostenibles.' },
				ctaText:   { type: 'string', default: 'Infórmate y pide cita' },
				ctaUrl:    { type: 'string', default: '#' },
				items:     { type: 'array',  default: [] }
			}
		},
		{
			name:     'mwm/imagen-texto',
			title:    'mwm Imagen + texto',
			category: 'vittarial-categorias',
			attributes: {
				eyebrow:         { type: 'string',  default: '' },
				title:           { type: 'string',  default: '' },
				text:            { type: 'string',  default: '' },
				imageUrl:        { type: 'string',  default: '' },
				imageAlt:        { type: 'string',  default: '' },
				ctaText:         { type: 'string',  default: '' },
				ctaUrl:          { type: 'string',  default: '' },
				reverse:         { type: 'boolean', default: false },
				sectionTitle:    { type: 'string',  default: '' },
				storyTitle:      { type: 'string',  default: '' },
				storyText:       { type: 'string',  default: '' },
				storyImageUrl:   { type: 'string',  default: '' },
				storyImageAlt:   { type: 'string',  default: '' },
				cardImageUrl:    { type: 'string',  default: '' },
				cardImageAlt:    { type: 'string',  default: '' },
				cardTitle:       { type: 'string',  default: '' },
				cardDescription: { type: 'string',  default: '' },
				cardPrice:       { type: 'string',  default: '' },
				cardCtaText:     { type: 'string',  default: '' },
				cardCtaUrl:      { type: 'string',  default: '' },
				cardTags:        { type: 'string',  default: '' },
				emphasis:        { type: 'string',  default: '' },
				description:     { type: 'string',  default: '' }
			}
		},
		{
			name:     'mwm/categorias-blog',
			title:    'mwm Categorías Blog',
			category: 'vittarial-blog',
			attributes: {
				title: { type: 'string', default: '¿Qué te gustaría descubrir hoy?' },
				items: { type: 'array',  default: [] }
			}
		},
		{
			name:     'mwm/comunidad-director',
			title:    'mwm Comunidad Director',
			category: 'vittarial-comunidad',
			attributes: {
				title:       { type: 'string', default: 'Conocimiento y experiencia a tu lado' },
				description: { type: 'string', default: '' },
				imageUrl:    { type: 'string', default: '' },
				personName:  { type: 'string', default: 'Jaume Fontanals' },
				personBio:   { type: 'string', default: '' }
			}
		},
		{
			name:     'mwm/comunidad-propuesta',
			title:    'mwm Comunidad Propuesta de Valor',
			category: 'vittarial-comunidad',
			attributes: {
				title:       { type: 'string', default: 'Un espacio pensado para cuidar la salud desde el conocimiento y la práctica' },
				description: { type: 'string', default: '' },
				items:       { type: 'array',  default: [] }
			}
		},
		{
			name:     'mwm/comunidad-plan-mensual',
			title:    'mwm Comunidad Plan Mensual',
			category: 'vittarial-comunidad',
			attributes: {
				title:       { type: 'string', default: 'Un plan mensual para cuidar tu bienestar' },
				description: { type: 'string', default: '' },
				features:    { type: 'array',  default: [] },
				bottomText:  { type: 'string', default: '' },
				ctaText:     { type: 'string', default: 'Descubre cómo empezar' },
				ctaUrl:      { type: 'string', default: '#' },
				imageUrl:    { type: 'string', default: '' }
			}
		},
		{
			name:     'mwm/planes',
			title:    'mwm Planes',
			category: 'vittarial-comunidad',
			attributes: {
				title:       { type: 'string', default: 'Accede a todos los recursos desde el primer día' },
				description: { type: 'string', default: 'Elige la modalidad que mejor se adapte a tus necesidades y empieza a cuidar tu bienestar hoy mismo.' },
				plans:      { type: 'array',  default: [
					{
						title: 'Suscripción mensual',
						price: '10€',
						period: 'mes',
						description: 'Cancelación flexible',
						features: 'Guía de bienvenida descargable\nAcceso inmediato a +50 recursos\nSoporte directo del equipo',
						ctaText: 'Obtener plan',
						ctaUrl: '#',
						variant: 'teal'
					},
					{
						title: 'Suscripción anual',
						price: '100€',
						period: '',
						description: 'Más contenidos a menor precio',
						features: 'Guía de bienvenida descargable\nAcceso inmediato a +50 recursos\nSoporte directo del equipo',
						ctaText: 'Obtener plan',
						ctaUrl: '#',
						variant: 'dark'
					}
				] }
			}
		},
		{
			name:     'mwm/refuerzo-sueroterapias',
			title:    'mwm Refuerzo Sueroterapias',
			category: 'mwm',
			attributes: {
				title:       { type: 'string', default: 'Un plan mensual para cuidar tu bienestar' },
				description: { type: 'string', default: '' },
				ctaText:     { type: 'string', default: 'Descubre cómo empezar' },
				ctaUrl:      { type: 'string', default: '#' },
				features:    { type: 'array',  default: [] },
				bottomText:  { type: 'string', default: '' },
				imageUrl:    { type: 'string', default: '' }
			}
		},
	];

	mwmBlocks.forEach( function( block ) {
		registerBlockType( block.name, {
			title:      block.title,
			category:   block.category || 'mwm',
			icon:       mwmBlockIcon,
			attributes: block.attributes,

			edit: function( props ) {
				var at  = props.attributes;
				var set = function( key, val ) {
					var patch = {};
					patch[ key ] = val;
					props.setAttributes( patch );
				};

				var controls = controlsForBlock( block.name, at, set );
				var isFaqsCategorias = block.name === 'mwm/faqs-categorias';

				if ( isFaqsCategorias ) {
					var fqItemsCanvas = Array.isArray( at.items ) ? at.items : [];
					var arrowSvg = '<svg class="mwm-faq__arrow-icon" width="14" height="24" viewBox="0 0 14 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M14 16C13.258 16 12.15 16.733 11.22 17.475C10.02 18.429 8.973 19.569 8.174 20.876C7.575 21.856 7 23.044 7 24M7 24C7 23.044 6.425 21.855 5.826 20.876C5.026 19.569 3.979 18.429 2.781 17.475C1.85 16.733 0.74 16 0 16M7 24L7 0" stroke="#102E3E" stroke-width="1"/></svg>';

					return createElement(
						Fragment,
						null,
						controls ? createElement( InspectorControls, null, controls ) : null,
						createElement(
							'section',
							Object.assign(
								{},
								useBlockProps( { className: 'wp-block-mwm-faq-qs wp-block-mwm-faqs-categorias' } )
							),
							createElement(
								'div',
								{ className: 'mwm-faq-qs__inner mwm-max-1' },
								createElement(
									'div',
									{ className: 'mwm-faq-qs__header' },
									createElement( RichText, {
										tagName: 'h2',
										className: 'mwm-faq-qs__title is-style-h2',
										value: at.title || '',
										onChange: function( v ) { set( 'title', v ); },
										placeholder: 'Escribe el título…'
									} )
								),
								createElement(
									'div',
									{ className: 'mwm-faq-qs__list' },
									( fqItemsCanvas.length ? fqItemsCanvas : [ { question: 'Añade preguntas desde la barra lateral', answer: '' } ] ).map( function( item, i ) {
										var hasAnswer = item && item.answer;
										return createElement(
											'details',
											{
												className: 'mwm-faq-qs__item',
												key: i,
												open: i === 0 && !! hasAnswer,
											},
											createElement(
												'summary',
												{ className: 'mwm-faq-qs__question' },
												createElement( 'h3', { className: 'is-style-h3' }, item && item.question ? item.question : '' ),
												createElement( 'span', { className: 'mwm-faq-qs__icon', 'aria-hidden': true, dangerouslySetInnerHTML: { __html: arrowSvg } } )
											),
											createElement(
												'div',
												{ className: 'mwm-faq-qs__panel' },
												createElement(
													'div',
													{ className: 'mwm-faq-qs__panel-inner' },
													hasAnswer
														? createElement(
															'div',
															{ className: 'mwm-faq-qs__answer' },
															createElement( 'p', null, item.answer )
														)
														: null
												)
											)
										);
									} )
								)
							)
						)
					);
				}

				return createElement(
					Fragment,
					null,
					controls ? createElement( InspectorControls, null, controls ) : null,
					renderServerPreview( block.name, at )
				);
			},

			save: function() {
				return null; // Bloque dinámico — PHP genera el HTML
			},
		} );
	} );

}() );
