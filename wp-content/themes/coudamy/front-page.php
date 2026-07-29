<video id="video" class="video" autoplay="autoplay" loop="loop" muted="" width="300" height="150">
<?php
if ( wp_is_mobile() ) {
  /* Display and echo mobile specific stuff here */
  ?>
  <source src="https://coudamyarchitectures.com/video/small/coudamy-architecture.mp4" type="video/mp4" />
  <source src="https://coudamyarchitectures.com/video/small/coudamy-architecture.ogv" type="video/ogg" />
  <source src="https://coudamyarchitectures.com/video/small/coudamy-architecture.webm" type="video/webm" />
  <?php
} else {
  /* display normal sources  */
  ?>
  <source src="https://coudamyarchitectures.com/video/large/coudamy-architecture.mp4" type="video/mp4" />
  <source src="https://coudamyarchitectures.com/video/large/coudamy-architecture.ogv" type="video/ogg" />
  <source src="https://coudamyarchitectures.com/video/large/coudamy-architecture.webm" type="video/webm" />
  <?php
}
?>
  Your browser doesn't support HTML5 video. Here's a <a href="https://coudamyarchitectures.com/video/large/coudamy-architecture.mp4">link</a> to download the video.</video>
