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
					$img_url = wp_get_attachment_image_url($attachment->ID, array(1920, 1080));
					$img_srcset = wp_get_attachment_image_srcset($attachment->ID, array(1920, 1080) );
	                $full_img_url = wp_get_attachment_image_src($attachment->ID, array(1920, 1080));
	                $img_title = apply_filters('the_title', $attachment->post_title);
	                ?>
					<li class="glide__slide">
						<img class="background preload" src="<?php echo esc_url( $img_url ); ?>"
						srcset="<?php echo esc_attr( $img_srcset ); ?>"
						sizes="(max-width: 50em) 87vw, 680px" alt="<?= $img_title;?>">
						<!--  -->
					</li>
				<?php	endforeach; ?>
	        </ul>
	    </div>
	    <div class="glide__bullets"></div>
	</div>
<?php
} ?>
