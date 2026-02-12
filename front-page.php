<?php
/**
 * Home Page Template
 *
 * @package SG_Fluide
 * @since 1.0.0
 */

get_header();
?>

<?php get_template_part('template-parts/hero', 'section'); ?>
<?php get_template_part('template-parts/sections/services'); ?>
<?php get_template_part('template-parts/sections/about'); ?>
<?php get_template_part('template-parts/sections/projects'); ?>
<?php get_template_part('template-parts/sections/contact'); ?>

<!-- Add other sections here -->

<?php
get_footer();