<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body id="top" <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="site-header">
        <a class="site-header__brand" href="<?php echo esc_url(home_url('/')); ?>">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/images/logo.jpg')); ?>"
                alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
        </a>

        <nav class="site-header__nav" aria-label="Navigation principale">
            <ul class="site-header__menu">
                <?php
            wp_list_pages(array(
                'title_li' => '',
                'depth'    => 1,
            ));
?>
            </ul>
        </nav>

        <div class="site-header__extras">
            <!-- Social Media to add. -->
            <span class="site-header__language">ENGLISH</span>
        </div>
        <div class="site-header__actions">
            <a href="#">Faire un don</a>
            <a href="#">Abonnez-vous</a>
        </div>
    </header>