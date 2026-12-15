/* BLOCK MAX WIDTH ----------------------------------------------- */
// Adds a "Max Width" dropdown to the sidebar of selected core blocks.
// The chosen value is stored as a `max-width-xxx` class in the block's
// className, styled by block-patterns/scss/blocks/block-patterns-base.scss.
// No custom attribute or save() change, so existing content stays valid.

const { addFilter } = wp.hooks;
const { createHigherOrderComponent } = wp.compose;
const { createElement: el, Fragment } = wp.element;
const { InspectorControls } = wp.blockEditor;
const { PanelBody, SelectControl } = wp.components;

// Blocks that get the dropdown
const MAX_WIDTH_BLOCKS = [
  'core/group',
  'core/columns',
  'core/heading',
  'core/paragraph',
  'core/list',
];

// Must match the classes defined in block-patterns-base.scss
const MAX_WIDTH_VALUES = [ 1600, 1450, 1200, 1024, 1000, 800, 768, 600 ];

const MAX_WIDTH_OPTIONS = [
  { label: 'None', value: '' },
  ...MAX_WIDTH_VALUES.map( ( width ) => ( { label: width + 'px', value: 'max-width-' + width } ) ),
];

const MAX_WIDTH_REGEX = /(^|\s)max-width-\d+(?=\s|$)/g;

// Returns the current max-width-xxx class, or '' if none is set
function getMaxWidthClass( className ) {
  const match = ( className || '' ).match( /(?:^|\s)(max-width-\d+)(?=\s|$)/ );
  return match ? match[1] : '';
}

// Removes any existing max-width-xxx class and adds the new one (if any)
function setMaxWidthClass( className, newClass ) {
  const classes = ( className || '' ).replace( MAX_WIDTH_REGEX, ' ' ).split( /\s+/ ).filter( Boolean );
  if ( newClass ) {
    classes.push( newClass );
  }
  return classes.length ? classes.join( ' ' ) : undefined;
}

const withMaxWidthControl = createHigherOrderComponent( ( BlockEdit ) => {
  return ( props ) => {
    if ( !MAX_WIDTH_BLOCKS.includes( props.name ) ) {
      return el( BlockEdit, props );
    }

    const { attributes, setAttributes } = props;
    const current = getMaxWidthClass( attributes.className );

    // Keep a value that isn't in the list (e.g. typed by hand) selectable
    const options = current && !MAX_WIDTH_OPTIONS.some( ( option ) => option.value === current )
      ? [ ...MAX_WIDTH_OPTIONS, { label: current.replace( 'max-width-', '' ) + 'px (custom)', value: current } ]
      : MAX_WIDTH_OPTIONS;

    return el(
      Fragment,
      null,
      el( BlockEdit, props ),
      el(
        InspectorControls,
        null,
        el(
          PanelBody,
          { title: 'Max Width', initialOpen: !!current },
          el( SelectControl, {
            label: 'Maximum width',
            value: current,
            options: options,
            onChange: ( value ) => setAttributes( { className: setMaxWidthClass( attributes.className, value ) } ),
            help: 'Limits how wide this block can get. Combine with the "margin-center" class to center it.',
            __nextHasNoMarginBottom: true,
          } )
        )
      )
    );
  };
}, 'withMaxWidthControl' );

addFilter( 'editor.BlockEdit', 'singular-theme/max-width-control', withMaxWidthControl );
