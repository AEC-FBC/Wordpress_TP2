<?php get_header(); ?>

<main class="accueil">
    <?php
get_template_part('components/hero', null, [
    'surtitre' => 'Grands Frères Grandes Sœurs de la Porte du Nord',

    'titre' => "Une présence aujourd'hui.\nUn avenir plus grand.",

    'description' => 'Des liens de mentorat pour aider les jeunes à développer leur confiance et leur potentiel.',

    'image' => get_theme_file_uri(
        '/assets/images/accueil/hero__mentorat-accueil.webp'
    ),

    'image_alt' => 'Un mentor et un jeune partagent un moment de complicité.',

    'boutons' => [
        [
            'texte' => 'Devenir bénévole',
            'url' => '#',
            'variante' => 'principal',
            'fleche' => true,
        ],
        [
            'texte' => 'Pour mon enfant',
            'url' => '#',
            'variante' => 'contour',
            'fleche' => false,
        ],
    ],
]);
?>

    <?php get_template_part('template-parts/accueil/actions'); ?>
    <?php get_template_part('template-parts/accueil/mission'); ?>
    <?php get_template_part('template-parts/accueil/etapes'); ?>
    <?php get_template_part('template-parts/accueil/accroche'); ?>
    <?php get_template_part('template-parts/accueil/actualites'); ?>
    <?php get_template_part('template-parts/accueil/partenaires'); ?>
    <?php get_template_part('template-parts/accueil/invitation'); ?>
</main>

<?php get_footer(); ?>