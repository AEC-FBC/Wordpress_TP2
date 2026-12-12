<?php

/**
 * Active les images mises en avant pour les articles et les pages.
 */
add_theme_support('post-thumbnails');

/* Styles du site */

function portedunord_styles()
{
    // Polices Oswald et Merriweather depuis Google Fonts.
    wp_enqueue_style(
        'portedunord-polices',
        'https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Merriweather:wght@400;700&display=swap'
    );

    wp_enqueue_style(
        'portedunord-main',
        get_theme_file_uri('assets/css/main.css')
    );

    wp_enqueue_style(
        'portedunord-header',
        get_theme_file_uri('assets/css/header.css')
    );

    wp_enqueue_style(
        'portedunord-footer',
        get_theme_file_uri('assets/css/footer.css')
    );
}
add_action('wp_enqueue_scripts', 'portedunord_styles');


/* Styles de la page Ce que nous faisons */

function portedunord_styles_mentorat()
{
    if (!is_page('ce-que-nous-faisons') && !is_page_template('ce-que-nous-faisons.php')) {
        return;
    }

    $chemin = get_theme_file_path('assets/css/ce-que-nous-faisons.css');
    $version = file_exists($chemin) ? filemtime($chemin) : wp_get_theme()->get('Version');

    wp_enqueue_style(
        'portedunord-ce-que-nous-faisons',
        get_theme_file_uri('assets/css/ce-que-nous-faisons.css'),
        array(),
        $version
    );
}
add_action('wp_enqueue_scripts', 'portedunord_styles_mentorat', 20);


/* Styles de la page Qui sommes-nous */

function portedunord_styles_a_propos()
{
    if (!is_page('a-propos')) {
        return;
    }

    wp_enqueue_style(
        'portedunord-a-propos',
        get_theme_file_uri('assets/css/a-propos.css')
    );
}
add_action('wp_enqueue_scripts', 'portedunord_styles_a_propos');
/* Styles des composants partagés et de l’accueil */

function portedunord_styles_accueil_composants()
{
    wp_enqueue_style(
        'portedunord-bouton',
        get_theme_file_uri('/assets/css/components/bouton.css'),
        [],
        filemtime(get_theme_file_path('/assets/css/components/bouton.css'))
    );

    wp_enqueue_style(
        'portedunord-hero',
        get_theme_file_uri('/assets/css/components/hero.css'),
        ['portedunord-bouton'],
        filemtime(get_theme_file_path('/assets/css/components/hero.css'))
    );

    if (is_front_page()) {
        wp_enqueue_style(
            'portedunord-poppins',
            'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap',
            [],
            null
        );

        wp_enqueue_style(
            'portedunord-accueil',
            get_theme_file_uri('/assets/css/accueil.css'),
            ['portedunord-hero', 'portedunord-poppins'],
            filemtime(get_theme_file_path('/assets/css/accueil.css'))
        );
    }
}

add_action(
    'wp_enqueue_scripts',
    'portedunord_styles_accueil_composants',
    20
);