/**
 * Main Theme JavaScript
 *
 * @package YourTheme
 */

(function($) {
  'use strict';

  /**
   * Mobile Menu Toggle
   */
  function initMobileMenu() {
    const menuToggle = $('.menu-toggle');
    const navMenu = $('.nav-menu');

    menuToggle.on('click', function() {
      $(this).toggleClass('active');
      navMenu.toggleClass('active');

      // Update ARIA attributes
      const expanded = $(this).attr('aria-expanded') === 'true';
      $(this).attr('aria-expanded', !expanded);
    });

    // Close menu when clicking outside
    $(document).on('click', function(e) {
      if (!$(e.target).closest('.main-navigation').length) {
        menuToggle.removeClass('active');
        navMenu.removeClass('active');
        menuToggle.attr('aria-expanded', 'false');
      }
    });

    // Close menu on ESC key
    $(document).on('keydown', function(e) {
      if (e.key === 'Escape') {
        menuToggle.removeClass('active');
        navMenu.removeClass('active');
        menuToggle.attr('aria-expanded', 'false');
      }
    });
  }

  /**
   * Smooth Scroll for Anchor Links
   */
  function initSmoothScroll() {
    $('a[href*="#"]').not('[href="#"]').not('[href="#0"]').on('click', function(e) {
      if (location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') &&
        location.hostname === this.hostname) {

        let target = $(this.hash);
        target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');

        if (target.length) {
          e.preventDefault();
          const headerHeight = $('.site-header').outerHeight() || 0;

          $('html, body').animate({
            scrollTop: target.offset().top - headerHeight
          }, 800);
        }
      }
    });
  }

  /**
   * Add accessible dropdown support
   */
  function initAccessibleDropdowns() {
    // Add dropdown toggle buttons to menu items with children
    $('.menu-item-has-children').each(function() {
      const $this = $(this);
      const $link = $this.children('a').first();
      const $submenu = $this.children('.sub-menu').first();

      // Create toggle button
      const $toggle = $('<button>', {
        'class': 'submenu-toggle',
        'aria-expanded': 'false',
        'aria-label': 'Expand submenu'
      }).insertAfter($link);

      // Toggle submenu on button click
      $toggle.on('click', function(e) {
        e.preventDefault();
        const expanded = $(this).attr('aria-expanded') === 'true';
        $(this).attr('aria-expanded', !expanded);
        $submenu.toggleClass('active');
      });
    });

    // Close dropdowns when clicking outside
    $(document).on('click', function(e) {
      if (!$(e.target).closest('.menu-item-has-children').length) {
        $('.submenu-toggle').attr('aria-expanded', 'false');
        $('.sub-menu').removeClass('active');
      }
    });
  }

  /**
   * Sticky Header on Scroll
   */
  function initStickyHeader() {
    const header = $('.site-header');
    let lastScroll = 0;

    $(window).on('scroll', function() {
      const currentScroll = $(this).scrollTop();

      if (currentScroll > 100) {
        header.addClass('scrolled');

        // Optional: Hide header when scrolling down, show when scrolling up
        if (currentScroll > lastScroll && currentScroll > 200) {
          header.addClass('header-hidden');
        } else {
          header.removeClass('header-hidden');
        }
      } else {
        header.removeClass('scrolled');
        header.removeClass('header-hidden');
      }

      lastScroll = currentScroll;
    });
  }

  /**
   * Initialize Lazy Loading for Images
   */
  function initLazyLoading() {
    if ('IntersectionObserver' in window) {
      const lazyImages = document.querySelectorAll('img[loading="lazy"]');

      const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const img = entry.target;
            img.classList.add('loaded');
            observer.unobserve(img);
          }
        });
      });

      lazyImages.forEach(img => imageObserver.observe(img));
    }
  }

  /**
   * Form Validation Helper
   */
  function initFormValidation() {
    $('form[data-validate]').on('submit', function(e) {
      let valid = true;

      $(this).find('[required]').each(function() {
        if (!$(this).val()) {
          valid = false;
          $(this).addClass('error');
        } else {
          $(this).removeClass('error');
        }
      });

      if (!valid) {
        e.preventDefault();
        alert('Please fill in all required fields.');
      }
    });
  }

  /**
   * Back to Top Button
   */
  function initBackToTop() {
    // Create back to top button if it doesn't exist
    if (!$('.back-to-top').length) {
      $('body').append('<button class="back-to-top" aria-label="Back to top">↑</button>');
    }

    const $backToTop = $('.back-to-top');

    $(window).on('scroll', function() {
      if ($(this).scrollTop() > 300) {
        $backToTop.addClass('visible');
      } else {
        $backToTop.removeClass('visible');
      }
    });

    $backToTop.on('click', function() {
      $('html, body').animate({ scrollTop: 0 }, 600);
    });
  }

  /**
   * AJAX Load More Posts (if needed)
   */
  function initAjaxLoadMore() {
    $('.load-more-posts').on('click', function(e) {
      e.preventDefault();

      const $button = $(this);
      const page = $button.data('page') || 1;
      const maxPages = $button.data('max-pages') || 1;

      $button.addClass('loading').text('Loading...');

      $.ajax({
        url: themeData.ajaxUrl,
        type: 'POST',
        data: {
          action: 'load_more_posts',
          page: page,
          nonce: themeData.nonce
        },
        success: function(response) {
          if (response.success) {
            $('.posts-container').append(response.data.html);

            const nextPage = page + 1;
            $button.data('page', nextPage);

            if (nextPage > maxPages) {
              $button.remove();
            } else {
              $button.removeClass('loading').text('Load More');
            }
          }
        },
        error: function() {
          $button.removeClass('loading').text('Error - Try Again');
        }
      });
    });
  }

  /**
   * Document Ready
   */
  $(document).ready(function() {
    initMobileMenu();
    initSmoothScroll();
    initAccessibleDropdowns();
    initStickyHeader();
    initLazyLoading();
    initFormValidation();
    initBackToTop();
    initAjaxLoadMore();

    // Trigger custom event for theme loaded
    $(document).trigger('themeLoaded');
  });

  /**
   * Window Load
   */
  $(window).on('load', function() {
    // Remove preloader if exists
    $('.preloader').fadeOut();
  });

})(jQuery);
