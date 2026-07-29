<?php

use Roots\Sage\Config;
use Roots\Sage\Wrapper;
use Roots\Sage\Extras;
if(!Extras\is_ajax_request()):
?>
<!doctype html>
<html class="no-js" <?php language_attributes(); ?>>
  <?php get_template_part('templates/head'); ?>
  <body class='loading <?php if(wp_is_mobile()){ echo 'is_mobil '; }?>'>
    <div class="loader-overlay"><div class="loader"><div id="inTurnBlurringTextG"><div id="inTurnBlurringTextG_1" class="inTurnBlurringTextG">L</div><div id="inTurnBlurringTextG_2" class="inTurnBlurringTextG">o</div><div id="inTurnBlurringTextG_3" class="inTurnBlurringTextG">a</div><div id="inTurnBlurringTextG_4" class="inTurnBlurringTextG">d</div><div id="inTurnBlurringTextG_5" class="inTurnBlurringTextG">i</div><div id="inTurnBlurringTextG_6" class="inTurnBlurringTextG">n</div><div id="inTurnBlurringTextG_7" class="inTurnBlurringTextG">g</div></div></div></div>
    <!--[if lt IE 9]>
      <div class="alert alert-warning">
        <?php _e('You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.', 'sage'); ?>
      </div>
    <![endif]-->
    <?php
      do_action('get_header');
      get_template_part('templates/header');
    ?>
    <div class="wrap" role="document">
      <div class="content clearfix">
        <main role="main" id="main">
        <?php
          endif;
          include Wrapper\template_path();
          if(!Extras\is_ajax_request()):
        ?>
        </main><!-- /.main -->
      </div><!-- /.content -->
    </div><!-- /.wrap -->

    <?php
      do_action('get_footer');
      get_template_part('templates/footer');
      wp_footer();
    ?>

  </body>
</html>
<?php
endif;
?>
