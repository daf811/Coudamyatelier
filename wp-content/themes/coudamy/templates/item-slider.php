<?php $id = $post->ID; ?>
<div <?php post_class(''); ?> data-id="<?= $id; ?>">
  <figure>
    <?php get_template_part('templates/mask'); ?>
    <div class="img-container">
      <figcaption class="caption">
        <?php if( get_field('date') ): ?>
  				<p><?php the_field('date'); ?></p>
  			<?php endif; ?>
        <h2 class="entry-title"> <?= get_the_title($id); ?></h2>
        <a href="<?= get_the_permalink(); ?>" class="cover-link" data-entry-id="<?= $id; ?>" data-entry-type="post"></a>
      </figcaption>
    </div>
  </figure>
</div>
