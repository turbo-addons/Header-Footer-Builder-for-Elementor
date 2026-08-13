/**
 * Mega Menu widget — click trigger, custom-width panel positioning, and
 * responsive hamburger toggle for mobile.
 *
 * Breakpoint switching is handled by CSS media queries (via the widget's
 * `tahefobu-mega-bp-*` prefix classes), so no JS width detection is needed —
 * the behavior is identical in the Elementor editor preview and the frontend.
 */
jQuery(function ($) {
  'use strict';

  // ── Hamburger toggle (mobile) ──────────────────────────────────────────
  $(document).on('click.tahefobuMegaToggle', '.tahefobu-mega-toggle', function (e) {
    e.preventDefault();
    e.stopPropagation();
    var $container = $(this).closest('.tahefobu-mega-menu-container');
    var $menu = $container.find('.tahefobu-mega-mobile-menu');
    var expanded = $(this).attr('aria-expanded') === 'true';

    if ($menu.length) {
      $menu.slideToggle(250);
    }
    $(this).attr('aria-expanded', expanded ? 'false' : 'true');
    $container.toggleClass('tahefobu-mega-open');
  });

  // Close the mobile menu when clicking a link inside it.
  $(document).on('click.tahefobuMegaToggle', '.tahefobu-mega-mobile-menu a', function () {
    var $container = $(this).closest('.tahefobu-mega-menu-container');
    var $toggle = $container.find('.tahefobu-mega-toggle');
    $container.find('.tahefobu-mega-mobile-menu').slideUp(200);
    $container.removeClass('tahefobu-mega-open');
    if ($toggle.length) {
      $toggle.attr('aria-expanded', 'false');
    }
  });

  // Mobile dropdown accordion for items with children.
  $(document).on('click.tahefobuMegaToggle', '.tahefobu-mega-mobile-menu .tahefobu-dropdown-toggle', function (e) {
    var $li = $(this).parent('li');
    var $sub = $li.children('.tahefobu-dropdown');
    if (!$sub.length) {
      return;
    }
    e.preventDefault();
    $li.toggleClass('tahefobu-mega-sub-open');
    $sub.slideToggle(200);
  });

  // ── Click-trigger mega menus (desktop) ─────────────────────────────────
  $(document).on('click.tahefobuMega', '.tahefobu-mega-trigger-click .tahefobu-megamenu-has > .tahefobu-menu-nav-link', function (e) {
    e.preventDefault();
    var $li = $(this).parent('li.tahefobu-megamenu-has');
    var $container = $li.closest('.tahefobu-mega-menu-container');
    $container.find('.tahefobu-megamenu-has').not($li).removeClass('tahefobu-mega-open');
    $li.toggleClass('tahefobu-mega-open');
  });

  $(document).on('click.tahefobuMega', function (e) {
    if (!$(e.target).closest('.tahefobu-mega-trigger-click').length) {
      $('.tahefobu-mega-trigger-click .tahefobu-megamenu-has').removeClass('tahefobu-mega-open');
    }
  });

  $(document).on('keyup.tahefobuMega', function (e) {
    if (e.key === 'Escape' || e.keyCode === 27) {
      $('.tahefobu-mega-trigger-click .tahefobu-megamenu-has').removeClass('tahefobu-mega-open');
    }
  });

  // ── Apply custom/full width from data-vertical-menu ────────────────────
  function tahefobuApplyMegaWidth() {
    $('.tahefobu-mega-menu-container .tahefobu-megamenu-has').each(function () {
      var $li = $(this);
      var width = $li.data('vertical-menu');
      var $panel = $li.children('.tahefobu-megamenu-panel');

      if (!$panel.length) {
        return;
      }

      if (typeof width === 'string' && width !== '') {
        // Custom width (e.g. "750px").
        $panel.css({ 'width': width, 'left': '0' });
      } else if ($li.hasClass('tahefobu-dropdown-menu-full_width')) {
        // Full width — handled in CSS (100vw). Leave inline clear.
        $panel.css({ 'width': '', 'left': '' });
      } else {
        // Default width — full width of the closest positioned ancestor (the container).
        $panel.css({ 'width': '', 'left': '' });
      }
    });
  }

  tahefobuApplyMegaWidth();
  $(window).on('resize.tahefobuMega', tahefobuApplyMegaWidth);
});
