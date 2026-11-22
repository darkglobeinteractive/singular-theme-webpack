/*
MATCH HEIGHTS HELPER -------------------------------------------------
Sets every element in a set to the min-height of the tallest one, so
side-by-side items (cards, CTAs, columns) line up. Recalculates on
window resize (debounced). At or below `breakpoint`, where the items
are assumed to be stacked, any min-height is cleared instead.

Usage:

  SingularHelpers.matchHeights($('.my-card .wrap', $container), 781);

Arguments:
  elements     - jQuery object, DOM element(s), or selector string of
                 the items to compare. Scope it to a single container so
                 that separate instances on the page are matched
                 independently.
  breakpoint   - Optional. Viewport width in px (inclusive) at or below
                 which the items stack and heights are not matched. Uses
                 a `max-width` media query, so it lines up with the
                 theme's CSS breakpoints (e.g. 781 for core Columns
                 stacking). A number or numeric string (e.g. "781").
                 Leave it out to match heights at every width.
  resize_delay - Optional. Milliseconds to wait after the last resize
                 event before recalculating. Defaults to 250.

Heights are calculated immediately, again once the window's `load`
event fires (so late-loading images are accounted for), and again on
every resize.

Returns a function that re-runs the calculation on demand, e.g. after
content inside the items changes. That function also has a `destroy()`
method that removes the event handlers. Handlers also remove themselves
once none of the elements are in the document anymore (e.g. after the
block editor re-renders a block), so they don't pile up in the editor.

This file has no build-time dependencies (no import/export). Add it to
the relevant webpack entry array(s) *before* any script that calls
`SingularHelpers.matchHeights`.
*/
(function(window, $) {

  // Gives each call its own event namespace, so destroying one instance
  // doesn't remove another instance's handlers
  var instance_count = 0;

  function matchHeights(elements, breakpoint, resize_delay) {

    var $elements = $(elements);

    if (!$elements.length) {
      var noop = function() {};
      noop.destroy = function() {};
      return noop;
    }

    resize_delay = resize_delay || 250;

    var namespace = '.matchHeights' + (++instance_count);

    // Use the window the elements actually live in, so this also works
    // inside the block editor's canvas iframe
    var view = $elements[0].ownerDocument.defaultView || window;

    // Accept numeric strings too (e.g. from a data attribute). Only check
    // for stacking when a valid breakpoint was given.
    breakpoint = parseInt(breakpoint, 10);
    var stacked_query = !isNaN(breakpoint) ? view.matchMedia('(max-width: ' + breakpoint + 'px)') : null;

    var resize_timer;

    function destroy() {
      clearTimeout(resize_timer);
      $(view).off(namespace);
    }

    function update() {

      // The elements were removed from the page (e.g. re-rendered by the
      // block editor), so stop listening for events
      var still_connected = $elements.filter(function() {
        return this.isConnected;
      }).length;

      if (!still_connected) {
        destroy();
        return;
      }

      // Clear any previous value so items can be measured at their natural height
      $elements.css('min-height', '');

      // Items are stacked, so leave them at their natural height
      if (stacked_query && stacked_query.matches) {
        return;
      }

      var max_height = 0;

      $elements.each(function() {
        // outerHeight() matches min-height under `box-sizing: border-box`
        max_height = Math.max(max_height, $(this).outerHeight());
      });

      $elements.css('min-height', max_height + 'px');

    }

    $(view).on('resize' + namespace, function() {
      clearTimeout(resize_timer);
      resize_timer = setTimeout(update, resize_delay);
    });

    // Recalculate once images and fonts have loaded. If the page has
    // already loaded this never fires, which is fine.
    $(view).on('load' + namespace, update);

    update();

    update.destroy = destroy;

    return update;

  }

  window.SingularHelpers = window.SingularHelpers || {};
  window.SingularHelpers.matchHeights = matchHeights;

})(window, jQuery);
