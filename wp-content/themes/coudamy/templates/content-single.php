<?php
  use Roots\Sage\Extras;
  while (have_posts()) : the_post();
?>
  <article <?php post_class('item-content'); ?> data-prev-post="<?= Extras\get_neighbor_permalink('prev'); ?>" data-next-post="<?= Extras\get_neighbor_permalink('next'); ?>">
    <?php get_template_part('templates/slider'); ?>
    <button type="button" name="open__description">Informations</button>
<?php
if ( function_exists('yoast_breadcrumb') ) {
  yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
}
?>	  
    <div class="container">
      <button type="button" name="close__description">Fermer</button>
      <div class="inner">
        <header>
          <h1 class="entry-title"><?php the_title(); ?></h1>
        </header>
        <div class="entry-content clearfix">
            <?php $image = get_field('pictures');?>
            <?php if( get_field('programme') ): ?>
            	<div><?php the_field('programme'); ?></div>
            <?php endif; ?>
            <?php if( get_field('client') ): ?>
            	<div><?php the_field('client'); ?></div>
            <?php endif; ?>
            <?php if( get_field('lieu') ): ?>
            	<div><?php the_field('lieu'); ?></div>
            <?php endif; ?>
            <?php if( get_field('date') ): ?>
            	<div><?php the_field('date'); ?></div>
            <?php endif; ?>
            <?php if( get_field('surface') ): ?>
            	<div><?php the_field('surface'); ?></div>
            <?php endif; ?>
            <?php if( get_field('pictures') ): ?>
              <div class="hero">
              	<img src="<?php echo $image['url']; ?>" />
              </div>
            <?php endif; ?>
            <?php if( get_field('special_1') ): ?>
            	<div><?php the_field('special_1'); ?></div>
            <?php endif; ?>
            <?php if( get_field('special_2') ): ?>
            	<div><?php the_field('special_2'); ?></div>
            <?php endif; ?>
            <?php if( get_field('special_3') ): ?>
            	<div><?php the_field('special_3'); ?></div>
            <?php endif; ?>
            <?php if( get_field('special_4') ): ?>
            	<div><?php the_field('special_4'); ?></div>
            <?php endif; ?>
            <?php if( get_field('special_5') ): ?>
            	<div><?php the_field('special_5'); ?></div>
            <?php endif; ?>
            <?php the_content(); ?>
        </div>
      </div>
    </div>
  </article>
<?php endwhile; ?>
