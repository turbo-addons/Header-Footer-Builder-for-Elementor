jQuery(function ($) {
  // Skip behavior inside Elementor preview / our CPT editors
  if (
    $('body').is('.tahefobu-header-template-editor, .tahefobu-footer-template-editor') ||
    window.location.search.indexOf('elementor-preview') !== -1
  ) return;

  // Prefer the new wrapper if present, else fall back to your existing class
  var $wrap = $('#tahefobu-header');
  if (!$wrap.length) {
    $wrap = $('.turbo-header-template').first();
    if (!$wrap.length) return;
  }
  $wrap.addClass('tahefobu-ready');

  // Read sticky/animation flags from data attributes
  var sticky = $wrap.data('sticky');
  var anim   = $wrap.data('animation');
  // Back-compat if data-* not present: infer from classes
  sticky = String(sticky === undefined ? $wrap.hasClass('ta-sticky-header') : sticky) === '1';
  anim   = String(anim   === undefined ? $wrap.hasClass('ta-header-scroll-animation') : anim) === '1';

  // Admin-bar offset
  var adminBarH = $('#wpadminbar').length ? $('#wpadminbar').outerHeight() : 0;
  $wrap.css('--ta-sticky-top', adminBarH + 'px');

  // When the admin bar is present and the header is neither sticky nor animated
  // (plain static header), compensate for the body margin-top gap.
  if (adminBarH > 0 && !sticky && !anim) {
    $wrap.css('margin-top', '-' + adminBarH + 'px');
  }

  // ── Animation-only mode ──────────────────────────────────────────────────
  // When only scroll animation is enabled (no sticky), the header still needs
  // position:sticky so that transform-based hide/show works without leaving a
  // blank gap in the layout. Force it here via inline style so it takes effect
  // regardless of which CSS classes are present.
  // Also apply a negative margin-top equal to the admin bar height so the
  // header sits flush against the admin bar (same gap fix as static headers).
  if (anim && !sticky) {
    $wrap.css({
      position: 'sticky',
      top: adminBarH + 'px',
      'margin-top': adminBarH > 0 ? '-' + adminBarH + 'px' : ''
    });
  }

  // ── Sticky-only mode ─────────────────────────────────────────────────────
  // Same gap fix for sticky-only (no animation). The fixed fallback
  // (ta-sticky-active) uses top:var(--ta-sticky-top) which already accounts
  // for the admin bar, but before it goes fixed the header also needs the
  // negative margin so it starts flush.
  if (sticky && !anim && adminBarH > 0) {
    $wrap.css('margin-top', '-' + adminBarH + 'px');
  }

  var $spacer = null, headerTop = 0, headerH = 0;

  function recalc() {
    headerH   = $wrap.outerHeight();
    headerTop = ($spacer && $spacer.is(':visible')) ? $spacer.offset().top : $wrap.offset().top;
  }

  function onScrollSticky() {
    var sc = window.pageYOffset || document.documentElement.scrollTop;

    // Fixed fallback when scrolled past the original top
    if (sc > headerTop) {
      if (!$wrap.hasClass('ta-sticky-active')) {
        headerH = $wrap.outerHeight();
        if (!$spacer) $spacer = $('<div class="ta-header-spacer" />').insertBefore($wrap).hide();
        $spacer.height(headerH).show();   // prevent layout jump
        $wrap.addClass('ta-sticky-active');
      }
    } else {
      if ($wrap.hasClass('ta-sticky-active')) {
        $wrap.removeClass('ta-sticky-active');
        if ($spacer) $spacer.hide();
      }
    }
  }

  if (sticky) {
    recalc();
    $(window).on('scroll.taSticky resize.taSticky', function () {
      recalc();
      onScrollSticky();
    });
    onScrollSticky();
  }

  // ── Scroll animation ─────────────────────────────────────────────────────
  if (anim) {
    var lastY = window.pageYOffset || document.documentElement.scrollTop;
    var hideThreshold  = 80;   // px scrolled down before hiding
    var showThreshold  = 10;   // px scrolled up before showing again

    // Start fully visible
    $wrap.removeClass('ta-scroll-down ta-header-hide ta-header-hidden')
         .addClass('ta-scroll-up ta-header-show');

    $(window).on('scroll.taAnim', function () {
      var y    = window.pageYOffset || document.documentElement.scrollTop;
      var diff = y - lastY;

      if (diff > 0 && y > hideThreshold) {
        // Scrolling DOWN — hide header
        $wrap.addClass('ta-scroll-down ta-header-hide ta-header-hidden')
             .removeClass('ta-scroll-up ta-header-show');
      } else if (diff < 0) {
        // Scrolling UP — show header
        $wrap.addClass('ta-scroll-up ta-header-show')
             .removeClass('ta-scroll-down ta-header-hide ta-header-hidden');
      }

      lastY = y;
    });
  }
});
