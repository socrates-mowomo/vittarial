/**
 * Extiende bloques Gutenberg nativos con un color/clase extra de texto.
 * ES5 vanilla: sin JSX, sin import/export, sin arrow functions.
 */

( function() {
	'use strict';

	var addFilter = wp.hooks.addFilter;
	var createElement = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var createHigherOrderComponent = wp.compose.createHigherOrderComponent;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var RichTextToolbarButton = wp.blockEditor.RichTextToolbarButton;
	var registerFormatType = wp.richText.registerFormatType;
	var toggleFormat = wp.richText.toggleFormat;

	var PanelBody = wp.components.PanelBody;
	var ToggleControl = wp.components.ToggleControl;
	var TextControl = wp.components.TextControl;
	var FORMAT_NAME = 'mwm-blocks/text-emphasis';

	var TARGET_BLOCKS = [
		'core/heading',
		'core/paragraph',
		'core/list',
		'core/quote'
	];

	function isTargetBlock( blockName ) {
		return TARGET_BLOCKS.indexOf( blockName ) !== -1;
	}

	function isMwmBlock( blockName ) {
		return typeof blockName === 'string' && blockName.indexOf( 'mwm/' ) === 0;
	}

	function hasOwnHighlightControl( blockName ) {
		return blockName === 'mwm/cards-comunidad' || blockName === 'mwm/beneficios-categorias';
	}

	function isCssColorValue( value ) {
		var color = typeof value === 'string' ? value.trim() : '';

		return (
			color.indexOf( '#' ) === 0 ||
			color.indexOf( 'rgb' ) === 0 ||
			color.indexOf( 'hsl' ) === 0 ||
			color.indexOf( 'var(' ) === 0
		);
	}

	function getExtraColorValue( attributes ) {
		if ( ! attributes || ! attributes.enableExtraColor || ! attributes.extraColorText ) {
			return '';
		}

		return attributes.extraColorText.trim();
	}

	function mergeExtraClassName( currentClassName, extraClassName ) {
		if ( ! extraClassName ) {
			return currentClassName || '';
		}

		return currentClassName ? currentClassName + ' ' + extraClassName : extraClassName;
	}

	function applyExtraColorProps( props, value ) {
		var nextProps = Object.assign( {}, props );
		var style;

		if ( ! value ) {
			return nextProps;
		}

		if ( isCssColorValue( value ) ) {
			style = typeof nextProps.style === 'object' && nextProps.style !== null ? nextProps.style : {};
			nextProps.style = Object.assign( {}, style, { color: value } );
		} else {
			nextProps.className = mergeExtraClassName( nextProps.className, value );
		}

		return nextProps;
	}

	registerFormatType( FORMAT_NAME, {
		title: 'Énfasis verde',
		tagName: 'span',
		className: 'mwm-text-emphasis',
		edit: function( props ) {
			return createElement( RichTextToolbarButton, {
				icon: 'art',
				title: 'Énfasis verde',
				isActive: props.isActive,
				onClick: function() {
					props.onChange(
						toggleFormat( props.value, {
							type: FORMAT_NAME
						} )
					);
				}
			} );
		}
	} );

	addFilter(
		'blocks.registerBlockType',
		'mwm-blocks/extra-text-color-attributes',
		function( settings, name ) {
			if ( ! isTargetBlock( name ) && ! isMwmBlock( name ) ) {
				return settings;
			}

			settings.attributes = Object.assign(
				{},
				settings.attributes,
				isTargetBlock( name ) ? {
				enableExtraColor: {
					type: 'boolean',
					default: false
				},
				extraColorText: {
					type: 'string',
					default: ''
				}
				} : {},
				isMwmBlock( name ) ? {
					titleHighlight: {
						type: 'string',
						default: ''
					}
				} : {}
			);

			return settings;
		}
	);

	addFilter(
		'editor.BlockEdit',
		'mwm-blocks/extra-text-color-controls',
		createHigherOrderComponent( function( BlockEdit ) {
			return function( props ) {
				var attributes = props.attributes || {};
				var showTitleHighlightControl = isMwmBlock( props.name ) && ! hasOwnHighlightControl( props.name );

				if ( ! isTargetBlock( props.name ) && ! showTitleHighlightControl ) {
					return createElement( BlockEdit, props );
				}

				return createElement(
					Fragment,
					null,
					createElement( BlockEdit, props ),
					createElement(
						InspectorControls,
						null,
						showTitleHighlightControl ? createElement(
							PanelBody,
							{
								title: 'Título destacado',
								initialOpen: true
							},
							createElement( TextControl, {
								label: 'Texto destacado (color teal)',
								value: attributes.titleHighlight || '',
								onChange: function( value ) {
									props.setAttributes( {
										titleHighlight: value
									} );
								}
							} )
						) : null,
						isTargetBlock( props.name ) ? createElement(
							PanelBody,
							{
								title: 'Color de texto extra',
								initialOpen: false
							},
							createElement( ToggleControl, {
								label: 'Activar color extra',
								checked: !! attributes.enableExtraColor,
								onChange: function( value ) {
									props.setAttributes( {
										enableExtraColor: value
									} );
								}
							} ),
							attributes.enableExtraColor
								? createElement( TextControl, {
									label: 'Color CSS o clase',
									help: 'Ejemplos: #25DBBF, var(--vit-teal), rgb(37, 219, 191) o has-vit-teal-color.',
									value: attributes.extraColorText || '',
									onChange: function( value ) {
										props.setAttributes( {
											extraColorText: value
										} );
									}
								} )
								: null
						)
						: null
					)
				);
			};
		}, 'withExtraTextColorControls' )
	);

	addFilter(
		'editor.BlockListBlock',
		'mwm-blocks/extra-text-color-editor-preview',
		createHigherOrderComponent( function( BlockListBlock ) {
			return function( props ) {
				var value = getExtraColorValue( props.attributes );
				var wrapperProps;

				if ( ! isTargetBlock( props.name ) || ! value ) {
					return createElement( BlockListBlock, props );
				}

				wrapperProps = applyExtraColorProps( props.wrapperProps || {}, value );

				return createElement(
					BlockListBlock,
					Object.assign( {}, props, {
						wrapperProps: wrapperProps
					} )
				);
			};
		}, 'withExtraTextColorEditorPreview' )
	);

	addFilter(
		'blocks.getSaveContent.extraProps',
		'mwm-blocks/extra-text-color-save-props',
		function( extraProps, blockType, attributes ) {
			var value = getExtraColorValue( attributes );

			if ( ! blockType || ! isTargetBlock( blockType.name ) || ! value ) {
				return extraProps;
			}

			return applyExtraColorProps( extraProps, value );
		}
	);
}() );
