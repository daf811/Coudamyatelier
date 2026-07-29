<?php
/**
 * Template Name: no text
 */
?>
<?php
  use Roots\Sage\Extras; ?>

<?php while (have_posts()) : the_post(); ?>

<article <?php post_class('item-content'); ?> data-prev-post="<?= Extras\get_neighbor_permalink('prev'); ?>" data-next-post="<?= Extras\get_neighbor_permalink('next'); ?>">
  <?php get_template_part('templates/slider'); ?>
</article>
<?php endwhile; ?>
