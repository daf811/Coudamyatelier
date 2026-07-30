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

    <div class="site-header__left">
        <a href="<?php echo home_url(); ?>">
            Atelier
        </a>
    </div>

    <nav class="site-header__nav">

        <a href="#">Work</a>
        <a href="#">Manifesto</a>
        <a href="#">Contact</a>

    </nav>
  <div class="site-header__right">

 <a href="#">
            Strange<br>
            Rituals
    </a>
</header>