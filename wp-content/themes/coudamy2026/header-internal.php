<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="internal-header">

    <a
        href="<?php echo esc_url(home_url('/')); ?>"
        class="internal-header__logo-link"
    >
        <img
            class="internal-header__logo"
            src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo-left.jpeg"
            alt="Atelier Coudamy"
        >
    </a>

</header>