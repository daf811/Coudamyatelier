<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">

    

   <nav class="site-header__nav">
    <div class="site-header__left">
        <a href="<?php echo home_url('/'); ?>">
            <img
            src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-left.jpeg"
            alt="Atelier">
        </a>
    </div>
    <button class="site-header__burger" type="button" aria-label="Ouvrir le menu">
    <span></span>
    <span></span>
    <span></span>
</button>
   <div class="site-header__links">


    <?php
    wp_nav_menu([
        'theme_location' => 'header-menu',
        'container'      => false,
        'menu_class'     => 'site-header__menu',
        'fallback_cb'    => false,
    ]);
    ?>


    <div class="site-header__right">

    <a href="<?php echo esc_url(home_url('/strange-rituals/')); ?>">

        <?php
        $strange_image = get_theme_mod('img_header_right');
        ?>

        <?php if ($strange_image) : ?>
            <img
                src="<?php echo esc_url($strange_image); ?>"
                alt="Strange Rituals"
            >
        <?php endif; ?>

    </a>

</div>

    </nav>
  
</header>