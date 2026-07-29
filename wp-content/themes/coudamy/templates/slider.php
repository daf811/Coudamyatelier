<?php
use Roots\Sage\Extras;

$attachments = get_children([
	'post_parent' => $post->ID,
	'post_status' => 'inherit',
	'post_type' => 'attachment',
	'post_mime_type' => 'image',
	'order' => 'ASC',
	'orderby' => 'menu_order ID',
]);
$nbImages = count($attachments);
if ($nbImages >= 1) { ?>
	<div id="glide" class="slider single__slider glide">
	    <div class="glide__arrows">
	        <button class="glide__arrow prev" data-glide-dir="<">
	        	Photo Précedente
	        </button>
	        <button class="glide__arrow next" data-glide-dir=">">
	        	Photo Suivante
	        </button>
	    </div>

	    <div class="glide__wrapper">
	        <ul class="glide__track">
	    		<?php
	          foreach ($attachments as $attachment) :
           ?>
					<li class="glide__slide">
            <?php echo wp_get_attachment_image( $attachment->ID, 'full', "", ["class" => "background preload"] ); ?>
						<!--  -->
					</li>
				<?php	endforeach; ?>
	        </ul>
	    </div>
	    <div class="glide__bullets"></div>
	</div>
<?php
} ?>
