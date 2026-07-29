<?php $id = $post->ID; ?>
<div <?php post_class('item'); ?> data-id="<?= $id; ?>">
<figure class="preload" data-background-src="<?php echo get_the_post_thumbnail_url($post->ID, 'full');?>">
    <figcaption class="caption">
      <h2 class="entry-title"> <?= get_the_title($id); ?></h2>
      <div class="excerpt">
        <?php if( get_field('baseline') ): ?>
          <div><?php the_field('baseline'); ?></div>
        <?php endif; ?>
      </div>
      <a href="<?= get_the_permalink(); ?>" class="cover-link" data-entry-id="<?= $id; ?>" data-entry-type="post"></a>
    </figcaption>
  </figure>
</div>
