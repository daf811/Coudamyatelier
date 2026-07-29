<?php use Roots\Sage\Extras; ?>
<header class="banner" role="banner">
  <div class="nav-container">
    <?php // get_template_part('templates/searchform'); ?>
    <nav role="navigation">
      <?php
      if (has_nav_menu('primary_navigation')) :
        wp_nav_menu([
            'theme_location' => 'primary_navigation',
            'container' => '',
            'menu_class' => 'nav'
        ]);
      endif;
      ?>
      <div class="language__chooser">
      <a href="<?php echo get_bloginfo('url') ?>/fr/">fr</a> - <a href="<?php echo get_bloginfo('url') ?>/en/">en</a>
      </div>
    </nav>
  </div>
</header>
<div class="brand">
  <a class="brand-link logo_trigger" href="#">
    <?= Extras\get_svg('logo-coudamy-svgo'); ?>
  </a>
</div>
