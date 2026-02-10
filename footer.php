<?php
/**
 * The footer for SG Fluide theme
 *
 * @package SG_Fluide
 * @since 1.0.0
 */

// Security check
if (!defined('ABSPATH')) {
    exit;
}
?>

</main><!-- #main-content -->

<!-- Footer -->
<footer class="bg-dark text-white relative" role="contentinfo"
    aria-label="<?php esc_attr_e('Site footer', 'sg-fluide'); ?>">

    <!-- Decorative Wave -->
    <div class="footer-wave" aria-hidden="true">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path
                d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"
                class="shape-fill"></path>
        </svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-8">

        <!-- Footer Widgets Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">

            <!-- Column 1: About -->
            <div class="animate-slideUp">
                <?php if (has_custom_logo()): ?>
                <div class="mb-6">
                    <?php the_custom_logo(); ?>
                </div>
                <?php else: ?>
                <h3 class="font-heading text-xl font-bold text-white mb-6">
                    <?php bloginfo('name'); ?>
                </h3>
                <?php endif; ?>

                <p class="text-gray-400 mb-6 text-sm leading-relaxed">
                    <?php 
                    $description = get_bloginfo('description');
                    echo $description ? esc_html($description) : esc_html__('Expert en plomberie, climatisation, piscines et fluides industriels au Maroc depuis 2010.', 'sg-fluide');
                    ?>
                </p>

                <!-- Social Media Links -->
                <div class="flex space-x-4">
                    <?php 
                    $social_links = array(
                        'facebook'  => get_theme_mod('sg_fluide_facebook', '#'),
                        'instagram' => get_theme_mod('sg_fluide_instagram', '#'),
                        'linkedin'  => get_theme_mod('sg_fluide_linkedin', '#'),
                        'youtube'   => get_theme_mod('sg_fluide_youtube', '#'),
                    );
                    
                    foreach ($social_links as $platform => $url):
                        if ($url && $url !== '#'):
                    ?>
                    <a href="<?php echo esc_url($url); ?>" class="text-gray-400 hover:text-secondary transition-colors"
                        target="_blank" rel="noopener noreferrer"
                        aria-label="<?php echo esc_attr(ucfirst($platform)); ?>">
                        <i class="fab fa-<?php echo esc_attr($platform); ?> text-lg" aria-hidden="true"></i>
                    </a>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </div>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="animate-slideUp delay-100">
                <h4 class="font-heading text-lg font-bold text-white mb-6">
                    <?php esc_html_e('Navigation', 'sg-fluide'); ?>
                </h4>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'menu_class'     => 'space-y-3',
                    'container'      => 'nav',
                    'fallback_cb'    => false,
                    'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                ));
                ?>
            </div>

            <!-- Column 3: Services -->
            <div class="animate-slideUp delay-200">
                <h4 class="font-heading text-lg font-bold text-white mb-6">
                    <?php esc_html_e('Nos Services', 'sg-fluide'); ?>
                </h4>
                <ul class="space-y-3">
                    <?php 
                    $services = array(
                        array('icon' => 'faucet', 'text' => __('Plomberie & Sanitaires', 'sg-fluide')),
                        array('icon' => 'thermometer-half', 'text' => __('Climatisation & Chauffage', 'sg-fluide')),
                        array('icon' => 'swimming-pool', 'text' => __('Piscines & Spas', 'sg-fluide')),
                        array('icon' => 'industry', 'text' => __('Fluides Industriels', 'sg-fluide')),
                    );
                    
                    foreach ($services as $service):
                    ?>
                    <li class="text-gray-400 flex items-center">
                        <i class="fa-solid fa-<?php echo esc_attr($service['icon']); ?> text-xs mr-2 text-primary"
                            aria-hidden="true"></i>
                        <?php echo esc_html($service['text']); ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Column 4: Contact Info -->
            <div class="animate-slideUp delay-300">
                <h4 class="font-heading text-lg font-bold text-white mb-6">
                    <?php esc_html_e('Contactez-nous', 'sg-fluide'); ?>
                </h4>
                <ul class="space-y-4">
                    <?php 
                    $contact_info = array(
                        array(
                            'icon' => 'map-marker-alt',
                            'html' => get_theme_mod('sg_fluide_address', 'Zone Industrielle Sidi Bernoussi<br>Casablanca, Maroc'),
                        ),
                        array(
                            'icon' => 'phone',
                            'link' => 'tel:' . str_replace(' ', '', get_theme_mod('sg_fluide_phone', '+212522312345')),
                            'text' => get_theme_mod('sg_fluide_phone', '+212 522 31 23 45'),
                        ),
                        array(
                            'icon' => 'envelope',
                            'link' => 'mailto:' . get_theme_mod('sg_fluide_email', 'contact@sgfluide.ma'),
                            'text' => get_theme_mod('sg_fluide_email', 'contact@sgfluide.ma'),
                        ),
                        array(
                            'icon' => 'whatsapp',
                            'icon_prefix' => 'fab',
                            'link' => 'https://wa.me/' . str_replace(['+', ' '], '', get_theme_mod('sg_fluide_whatsapp', '+212661234567')),
                            'text' => __('Urgence: ', 'sg-fluide') . get_theme_mod('sg_fluide_whatsapp', '+212 661 23 45 67'),
                            'target' => '_blank',
                        ),
                    );
                    
                    foreach ($contact_info as $info):
                        $icon_prefix = isset($info['icon_prefix']) ? $info['icon_prefix'] : 'fa-solid';
                    ?>
                    <li class="text-gray-400 flex items-start">
                        <i class="<?php echo esc_attr($icon_prefix); ?> fa-<?php echo esc_attr($info['icon']); ?> text-primary mr-3 mt-1"
                            aria-hidden="true"></i>
                        <?php if (isset($info['link'])): ?>
                        <a href="<?php echo esc_url($info['link']); ?>" class="hover:text-secondary transition-colors"
                            <?php echo isset($info['target']) ? 'target="' . esc_attr($info['target']) . '" rel="noopener noreferrer"' : ''; ?>>
                            <?php echo wp_kses_post($info['text']); ?>
                        </a>
                        <?php else: ?>
                        <span><?php echo wp_kses_post($info['html']); ?></span>
                        <?php endif; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Separator Line -->
        <div class="border-t border-gray-800 my-8"></div>

        <!-- Bottom Footer -->
        <div class="flex flex-col md:flex-row justify-between items-center pt-6">
            <div class="mb-4 md:mb-0">
                <p class="text-gray-400 text-sm text-center md:text-left">
                    &copy; <?php echo date('Y'); ?>
                    <span class="text-white font-medium"><?php bloginfo('name'); ?></span>.
                    <?php esc_html_e('Tous droits réservés.', 'sg-fluide'); ?>
                </p>
                <p class="text-gray-500 text-xs mt-1 text-center md:text-left">
                    <?php esc_html_e('Société spécialisée en plomberie, climatisation et fluides industriels', 'sg-fluide'); ?>
                </p>
            </div>

            <!-- Legal Links -->
            <div class="flex flex-wrap justify-center md:justify-end gap-4 md:gap-6">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'legal',
                    'menu_class'     => 'flex flex-wrap gap-4 md:gap-6',
                    'container'      => false,
                    'fallback_cb'    => false,
                    'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                ));
                ?>
            </div>
        </div>

        <!-- Certifications Badge -->
        <?php if (get_theme_mod('sg_fluide_show_certifications', true)): ?>
        <div class="mt-8 pt-6 border-t border-gray-800">
            <div class="flex flex-wrap justify-center items-center gap-4">
                <div class="flex items-center bg-gray-900 px-3 py-1 rounded-full">
                    <i class="fa-solid fa-shield-alt text-green-500 mr-2" aria-hidden="true"></i>
                    <span class="text-xs text-gray-300"><?php esc_html_e('Qualibat RGE', 'sg-fluide'); ?></span>
                </div>
                <div class="flex items-center bg-gray-900 px-3 py-1 rounded-full">
                    <i class="fa-solid fa-award text-yellow-500 mr-2" aria-hidden="true"></i>
                    <span class="text-xs text-gray-300"><?php esc_html_e('Artisan Qualifié', 'sg-fluide'); ?></span>
                </div>
                <div class="flex items-center bg-gray-900 px-3 py-1 rounded-full">
                    <i class="fa-solid fa-check-circle text-blue-500 mr-2" aria-hidden="true"></i>
                    <span class="text-xs text-gray-300"><?php esc_html_e('Assurance RC Pro', 'sg-fluide'); ?></span>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Back to Top Button -->
        <div class="text-center mt-8">
            <a href="#" id="back-to-top"
                class="inline-flex items-center justify-center w-10 h-10 bg-primary rounded-full hover:bg-blue-700 transition-colors"
                aria-label="<?php esc_attr_e('Retour en haut', 'sg-fluide'); ?>">
                <i class="fa-solid fa-chevron-up text-white" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

<!-- Footer JavaScript -->
<script>
(function() {
    'use strict';

    // Mobile menu toggle
    const menuToggle = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const hamburger = document.querySelector('.hamburger');

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            mobileMenu.classList.toggle('hidden');
            hamburger.classList.toggle('active');
            const isExpanded = !mobileMenu.classList.contains('hidden');
            menuToggle.setAttribute('aria-expanded', isExpanded);
        });

        // Close mobile menu when clicking nav links
        const mobileNavLinks = mobileMenu.querySelectorAll('a');
        mobileNavLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                mobileMenu.classList.add('hidden');
                hamburger.classList.remove('active');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!menuToggle.contains(e.target) && !mobileMenu.contains(e.target)) {
                mobileMenu.classList.add('hidden');
                hamburger.classList.remove('active');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Sticky header on scroll
    const header = document.getElementById('main-header');
    if (header) {
        let lastScroll = 0;
        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;
            header.classList.toggle('shadow-lg', currentScroll > 50);
            lastScroll = currentScroll;
        }, {
            passive: true
        });
    }

    // Back to top button
    const backToTop = document.getElementById('back-to-top');
    if (backToTop) {
        backToTop.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '#main-content') {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
})();
</script>

</body>

</html>