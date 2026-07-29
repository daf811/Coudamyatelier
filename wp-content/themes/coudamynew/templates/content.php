
<li <?php post_class('item glide__slide '); ?>>
	<figure>
		<span class="img-container">
			<?php
				if(has_post_thumbnail()):
			?>
					<img class="img-responsive" >
			<?php
				endif;
			?>
		</span>
		<figcaption class="caption">
			<?php if( get_field('date') ): ?>
				<p><?php the_field('date'); ?></p>
			<?php endif; ?>
			<h2 class="entry-title"><?php the_title(); ?></h2>
			<?php the_excerpt(); ?>

			<a href="<?php the_permalink(); ?>" class="cover-link" data-entry-id="<?php the_ID(); ?>" data-entry-type="post"></a>
    </figcaption>

	</figure>

</li>
