<?php

if (!defined('ABSPATH')) {
    exit;
}

function si_run_diagnostic()
{
    global $wpdb;
    $table_name = si_get_table_name();

    $table_exists = $wpdb->get_var(
        $wpdb->prepare(
            'SHOW TABLES LIKE %s',
            $wpdb->esc_like($table_name)
        )
    ) === $table_name;

    $columns = [];

    if ($table_exists) {
        $columns = $wpdb->get_col(
            $wpdb->prepare(
                'SHOW COLUMNS FROM %i',
                $table_name
            )
        );
    }

    $title = get_option('si_form_title');
    $background_color = get_option('si_background_color');
    $text_color = get_option('si_text_color');
    $checks = [
        'Extension chargée' => defined('SI_VERSION'),

        'Connexion à la base de données' =>
        $wpdb->get_var('SELECT 1') === '1',

        'Fichier du menu présent' =>
        is_readable(SI_PATH . 'admin/menu.php'),

        'Menu enregistré' =>
        has_action('admin_menu', 'si_register_admin_menu') !== false,

        'Fonction d’administration disponible' =>
        function_exists('si_render_admin_page'),

        'Tableau de bord disponible' =>
        is_readable(SI_PATH . 'admin/dashboard.php'),

        'Page des inscriptions disponible' =>
        is_readable(SI_PATH . 'admin/subscriptions.php'),

        'Page des paramètres disponible' =>
        is_readable(SI_PATH . 'admin/settings.php'),
        // Base de données.
        'Table des inscriptions présente' =>
            $table_exists,

        'Colonne ID présente' =>
            in_array('id', $columns, true),

        'Colonne du nom présente' =>
            in_array('name', $columns, true),

        'Colonne du courriel présente' =>
            in_array('email', $columns, true),

        'Colonne de date présente' =>
            in_array('created_at', $columns, true),

        // Options du formulaire.
        'Titre du formulaire configuré' =>
            is_string($title) && trim($title) !== '',

        'Couleur de fond configurée' =>
            $background_color !== false,

        'Couleur du texte configurée' =>
            $text_color !== false,

        // Validation des couleurs.
        'Couleur de fond valide' =>
            is_string($background_color)
            && !empty(sanitize_hex_color($background_color)),

        'Couleur du texte valide' =>
            is_string($text_color)
            && !empty(sanitize_hex_color($text_color)),
    ];

    return $checks;
}