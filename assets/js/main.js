// /**
//  * SG Fluide - Main JavaScript
//  */

// (function($) {
//     'use strict';

//     // DOM Ready
//     $(document).ready(function() {
        
//         // ==================== STICKY HEADER ====================
//         const header = $('#main-header');
//         let lastScroll = 0;
        
//         $(window).scroll(function() {
//             const currentScroll = $(this).scrollTop();
            
//             if (currentScroll > 50) {
//                 header.addClass('shadow-lg bg-white/95');
//                 header.removeClass('bg-white/80');
//             } else {
//                 header.removeClass('shadow-lg bg-white/95');
//                 header.addClass('bg-white/80');
//             }
            
//             lastScroll = currentScroll;
//         });

//         // ==================== MOBILE MENU TOGGLE ====================
//         $('#menu-toggle').on('click', function(e) {
//             e.preventDefault();
//             e.stopPropagation();
            
//             const $this = $(this);
//             const $mobileMenu = $('#mobile-menu');
//             const $hamburger = $('.hamburger');
            
//             $mobileMenu.toggleClass('hidden');
//             $hamburger.toggleClass('active');
            
//             const isExpanded = $this.attr('aria-expanded') === 'true';
//             $this.attr('aria-expanded', !isExpanded);
            
//             // Toggle body overflow
//             $('body').css('overflow', !isExpanded ? 'hidden' : '');
//         });

//         // Close mobile menu when clicking outside
//         $(document).on('click', function(e) {
//             if (!$(e.target).closest('#menu-toggle, #mobile-menu').length) {
//                 $('#mobile-menu').addClass('hidden');
//                 $('.hamburger').removeClass('active');
//                 $('#menu-toggle').attr('aria-expanded', 'false');
//                 $('body').css('overflow', '');
//             }
//         });

//         // Close mobile menu when clicking links
//         $('.mobile-nav-link').on('click', function() {
//             $('#mobile-menu').addClass('hidden');
//             $('.hamburger').removeClass('active');
//             $('#menu-toggle').attr('aria-expanded', 'false');
//             $('body').css('overflow', '');
//         });

//         // ==================== SMOOTH SCROLL ====================
//         $('a[href^="#"]').on('click', function(e) {
//             const href = $(this).attr('href');
            
//             if (href === '#' || href === '#!') return;
            
//             const target = $(href);
//             if (target.length) {
//                 e.preventDefault();
                
//                 // Close mobile menu if open
//                 if ($('#menu-toggle').attr('aria-expanded') === 'true') {
//                     $('#mobile-menu').addClass('hidden');
//                     $('.hamburger').removeClass('active');
//                     $('#menu-toggle').attr('aria-expanded', 'false');
//                     $('body').css('overflow', '');
//                 }
                
//                 const headerHeight = $('#main-header').outerHeight();
//                 const scrollTo = target.offset().top - headerHeight - 20;
                
//                 $('html, body').animate({
//                     scrollTop: scrollTo
//                 }, 600);
//             }
//         });

//         // ==================== BACK TO TOP ====================
//         $('#back-to-top').on('click', function(e) {
//             e.preventDefault();
//             $('html, body').animate({
//                 scrollTop: 0
//             }, 600);
//         });

//         // Show/hide back to top button
//         $(window).scroll(function() {
//             if ($(this).scrollTop() > 500) {
//                 $('#back-to-top').fadeIn();
//             } else {
//                 $('#back-to-top').fadeOut();
//             }
//         });

//         // ==================== FORM SUBMISSION ====================
//         $('#contact-form').on('submit', function(e) {
//             e.preventDefault();
            
//             const form = $(this);
//             const formData = form.serialize();
            
//             // Add AJAX action and nonce
//             const data = formData + '&action=submit_contact_form&nonce=' + theme_ajax.nonce;
            
//             const submitBtn = form.find('button[type="submit"]');
//             const originalText = submitBtn.html();
            
//             // Show loading state
//             submitBtn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Envoi en cours...');
//             submitBtn.prop('disabled', true);
            
//             $.ajax({
//                 url: theme_ajax.ajax_url,
//                 type: 'POST',
//                 data: data,
//                 success: function(response) {
//                     if (response.success) {
//                         form.prepend(
//                             '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">' +
//                             '<i class="fas fa-check-circle mr-2"></i>' + 
//                             response.data.message +
//                             '</div>'
//                         );
//                         form[0].reset();
//                     } else {
//                         form.prepend(
//                             '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">' +
//                             '<i class="fas fa-exclamation-circle mr-2"></i>' + 
//                             response.data.message +
//                             '</div>'
//                         );
//                     }
//                 },
//                 error: function() {
//                     form.prepend(
//                         '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">' +
//                         '<i class="fas fa-exclamation-circle mr-2"></i>' + 
//                         'Une erreur est survenue. Veuillez réessayer.' +
//                         '</div>'
//                     );
//                 },
//                 complete: function() {
//                     submitBtn.html(originalText);
//                     submitBtn.prop('disabled', false);
                    
//                     // Remove message after 5 seconds
//                     setTimeout(function() {
//                         form.find('.bg-green-100, .bg-red-100').fadeOut(300, function() {
//                             $(this).remove();
//                         });
//                     }, 5000);
//                 }
//             });
//         });

//         // ==================== PROJECT FILTERING ====================
//         $('.filter-btn').on('click', function() {
//             const filter = $(this).data('filter');
            
//             // Update active button
//             $('.filter-btn').removeClass('active');
//             $(this).addClass('active');
            
//             // Filter projects
//             $('.project-card').each(function() {
//                 const category = $(this).data('category');
                
//                 if (filter === 'all' || category === filter) {
//                     $(this).show().css({
//                         'opacity': '1',
//                         'transform': 'translateY(0)'
//                     });
//                 } else {
//                     $(this).css({
//                         'opacity': '0',
//                         'transform': 'translateY(20px)'
//                     }).hide();
//                 }
//             });
//         });

//         // ==================== IMAGE LAZY LOADING ====================
//         if ('IntersectionObserver' in window) {
//             const lazyImages = document.querySelectorAll('img[loading="lazy"]');
//             const imageObserver = new IntersectionObserver((entries) => {
//                 entries.forEach(entry => {
//                     if (entry.isIntersecting) {
//                         const img = entry.target;
//                         img.src = img.dataset.src || img.src;
//                         img.classList.remove('opacity-0');
//                         imageObserver.unobserve(img);
//                     }
//                 });
//             }, {
//                 rootMargin: '50px 0px',
//                 threshold: 0.1
//             });
            
//             lazyImages.forEach(img => imageObserver.observe(img));
//         }

//     }); // End DOM Ready

//     // ==================== WINDOW LOAD ====================
//     $(window).on('load', function() {
//         // Remove preloader if exists
//         $('.preloader').fadeOut(300);
//     });

// })(jQuery);