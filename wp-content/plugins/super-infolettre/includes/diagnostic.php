<?php

if (!defined('ABSPATH')) {
    exit;
}

function si_run_diagnostic()
{
    global $wpdb;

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
    ];

    return $checks;
}
