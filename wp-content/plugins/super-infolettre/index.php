<?php

/**
 * Plugin Name: Super Infolettre
 * Description: Permet de gérer les inscriptions à une infolettre grâce à un formulaire personnalisable et à une interface d'administration.
 * Version: 1.0.0
 * Author: Frédérik Beausoleil-Cormier
 * Text Domain: super-infolettre
 */

// exit, if the costant ABSPATH has not been defined
if (!defined('ABSPATH')) {
    exit;
}
// Définition des constantes de l'extension.
define('SI_PATH', plugin_dir_path(__FILE__));
define('SI_URL', plugin_dir_url(__FILE__));
define('SI_VERSION', '1.0.0');

// Chargement des fonctionnalités.
require_once SI_PATH . 'includes/database.php';
require_once SI_PATH . 'includes/activation.php';
require_once SI_PATH . 'includes/diagnostic.php';

// Initialisation de l'extension.
register_activation_hook(__FILE__, 'si_activate');

// Chargement de l'administration.
if (is_admin()) {
    require_once SI_PATH . 'admin/menu.php';
}