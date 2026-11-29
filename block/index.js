/**
 * The For Your Show block's editor: options in the sidebar, a live preview
 * rendered by the server (the same output visitors get). Plain JavaScript on
 * WordPress's globals, so there's no build step.
 */
( function ( blocks, element, blockEditor, components, serverSideRender, i18n ) {
	var el = element.createElement;
	var __ = i18n.__;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = components.PanelBody;
	var CheckboxControl = components.CheckboxControl;
	var RangeControl = components.RangeControl;
	var SelectControl = components.SelectControl;
	var TextControl = components.TextControl;

	var SECTIONS = [
		[ 'shows', __( 'Current & upcoming shows', 'for-your-show' ) ],
		[ 'past', __( 'Past productions', 'for-your-show' ) ],
		[ 'auditions', __( 'Open auditions', 'for-your-show' ) ],
		[ 'opportunities', __( 'Opportunities', 'for-your-show' ) ],
	];
	var CATEGORIES = [
		[ 'volunteer', __( 'Volunteer', 'for-your-show' ) ],
		[ 'crew', __( 'Crew', 'for-your-show' ) ],
	];

	function toggle( list, value, checked ) {
		var without = ( list || [] ).filter( function ( item ) {
			return item !== value;
		} );
		return checked ? without.concat( [ value ] ) : without;
	}

	blocks.registerBlockType( 'foryourshow/embed', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;

			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'What to show', 'for-your-show' ) },
						SECTIONS.map( function ( section ) {
							return el( CheckboxControl, {
								__nextHasNoMarginBottom: true,
								key: section[ 0 ],
								label: section[ 1 ],
								checked: ( a.sections || [] ).indexOf( section[ 0 ] ) !== -1,
								onChange: function ( checked ) {
									set( { sections: toggle( a.sections, section[ 0 ], checked ) } );
								},
							} );
						} ),
						( a.sections || [] ).indexOf( 'opportunities' ) !== -1 &&
							CATEGORIES.map( function ( category ) {
								return el( CheckboxControl, {
								__nextHasNoMarginBottom: true,
									key: category[ 0 ],
									label: category[ 1 ],
									checked: ( a.category || [] ).indexOf( category[ 0 ] ) !== -1,
									onChange: function ( checked ) {
										set( { category: toggle( a.category, category[ 0 ], checked ) } );
									},
								} );
							} ),
						el( RangeControl, {
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
							label: __( 'How many of each', 'for-your-show' ),
							min: 1,
							max: 20,
							value: a.limit,
							onChange: function ( value ) {
								set( { limit: value } );
							},
						} ),
						el( SelectControl, {
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
							label: __( 'Layout', 'for-your-show' ),
							value: a.layout,
							options: [
								{ value: 'list', label: __( 'List', 'for-your-show' ) },
								{ value: 'grid', label: __( 'Grid', 'for-your-show' ) },
								{ value: 'compact', label: __( 'Compact', 'for-your-show' ) },
							],
							onChange: function ( value ) {
								set( { layout: value } );
							},
						} ),
						el( SelectControl, {
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
							label: __( 'Colours', 'for-your-show' ),
							value: a.theme,
							options: [
								{ value: 'light', label: __( 'Light', 'for-your-show' ) },
								{ value: 'dark', label: __( 'Dark', 'for-your-show' ) },
								{ value: 'auto', label: __( 'Follow the visitor\'s light or dark mode', 'for-your-show' ) },
							],
							onChange: function ( value ) {
								set( { theme: value } );
							},
						} ),
						el( TextControl, {
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
							label: __( 'Embed key (optional)', 'for-your-show' ),
							help: __( 'Leave empty to use the key from Settings → For Your Show.', 'for-your-show' ),
							value: a.key,
							onChange: function ( value ) {
								set( { key: value } );
							},
						} )
					)
				),
				el( serverSideRender, { block: 'foryourshow/embed', attributes: a } )
			);
		},
		save: function () {
			return null;
		},
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.serverSideRender,
	window.wp.i18n
);
