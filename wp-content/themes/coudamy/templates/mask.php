<?php
  $id = is_single() ? '' : get_the_ID();
  $svg = svg_get_meta('svg_path');
?>
<svg viewBox="0 0 960 475" class="svg_single"  preserveAspectRatio="xMidYMid slice">
    <defs>
      <?php
      if($svg){
        echo '<path fill="none" id="premier'.$id.'" class="st1" d="' . $svg . '" />';
      } else {
        echo '<path fill="none" id="premier'.$id.'" class="st1" d="M481,477.042l-0.266,0.011L155.646,1h650.709l-0.343,0.104L481,477.042z" />';
      }
       ?>
      <path fill="none" id="second<?= $id; ?>" class="st1" d="M0 1h960v475H0z"/>
      <clipPath id="svgPath<?= $id; ?>" >
        <use xlink:href="#premier<?= $id; ?>" />
      </clipPath>
    </defs>

    <image clip-path="url(#svgPath<?= $id; ?>)" xlink:href="<?= get_the_post_thumbnail_url($post->ID, 'full');?>" x="0" y="0" width="100%" height="100%"
    preserveAspectRatio="xMinYMin slice"></image>
</svg>
