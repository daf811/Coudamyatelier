<?php
  use Roots\Sage\Extras; ?>
<article <?php post_class('item-content'); ?> data-prev-post="<?= Extras\get_neighbor_permalink('prev'); ?>" data-next-post="<?= Extras\get_neighbor_permalink('next'); ?>">
  <?php get_template_part('templates/slider'); ?>
  <div class="container visible">
    <div class="inner visible">
      <header>
        <h1 class="entry-title"><?php the_title(); ?></h1>
      </header>
      <div class="entry-content clearfix">
          <?php the_content(); ?>
      </div>
    </div>
  </div>
</article>
