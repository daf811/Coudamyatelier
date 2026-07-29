<div class="cat_wrapper">

<?php
  // Item size (set here the number of posts for each group)
  if(wp_is_mobile()){
    $i = 1;
  } else {
    $i = 4;
  }


  // Set the arguments for the query
  global $post;
  $args = array(
    'numberposts'   => -1, // -1 is for all
    'post_type'     => 'post', // or 'post', 'page'
    'orderby'       => 'date', // or 'date', 'rand'
    'order' 	      => 'DESC', // or 'DESC'
  );

  // Get the posts
  $myposts = get_posts($args);

  // If there are posts
  if($myposts):
    foreach($myposts as $post):setup_postdata($post);
      get_template_part('templates/item');
    endforeach;
  wp_reset_postdata();
  endif;
  ?>
</div>