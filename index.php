<?php
/**
 * The main template file
 *
 * @package SG_Fluide
 * @since 1.0.0
 */

if (!defined('ABSPATH')) exit;

get_header();
?>

<div class="container mx-auto px-4 py-16">
    <?php if (have_posts()) : ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>"
            <?php post_class('bg-white rounded-lg shadow-card overflow-hidden hover:shadow-magical transition-all'); ?>>
            <?php if (has_post_thumbnail()) : ?>
            <div class="aspect-video overflow-hidden">
                <?php the_post_thumbnail('large', array('class' => 'w-full h-full object-cover')); ?>
            </div>
            <?php endif; ?>

            <div class="p-6">
                <h2 class="font-heading text-2xl font-bold text-dark mb-3 hover:text-primary transition-colors">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h2>

                <div class="text-sm text-graytext mb-4">
                    <time datetime="<?php echo get_the_date('c'); ?>">
                        <?php echo get_the_date(); ?>
                    </time>
                </div>

                <div class="text-graytext mb-4">
                    <?php the_excerpt(); ?>
                </div>

                <a href="<?php the_permalink(); ?>"
                    class="inline-flex items-center text-primary font-medium hover:text-blue-700 transition-colors">
                    <?php _e('Lire la suite', 'sg-fluide'); ?>
                    <i class="fa-solid fa-arrow-right ml-2 text-sm"></i>
                </a>
            </div>
        </article>
        <?php endwhile; ?>
    </div>

    <?php
        // Pagination
        the_posts_pagination(array(
            'mid_size'  => 2,
            'prev_text' => __('&laquo; Précédent', 'sg-fluide'),
            'next_text' => __('Suivant &raquo;', 'sg-fluide'),
            'class'     => 'mt-12',
        ));
        ?>

    <?php else : ?>
    <div class="text-center py-16">
        <h2 class="font-heading text-3xl font-bold text-dark mb-4">
            <?php _e('Aucun contenu trouvé', 'sg-fluide'); ?>
        </h2>
        <p class="text-graytext mb-6">
            <?php _e('Désolé, aucun contenu ne correspond à votre recherche.', 'sg-fluide'); ?>
        </p>
        <a href="<?php echo esc_url(home_url('/')); ?>"
            class="inline-block bg-primary text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
            <?php _e('Retour à l\'accueil', 'sg-fluide'); ?>
        </a>
    </div>
    <?php endif; ?>
</div>

<?php
get_footer();