<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Crée la table des inscriptions.
 */
function si_create_subscriptions_table()
{
    global $wpdb;

    $table_name = si_get_table_name();
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        name varchar(100) NOT NULL,
        email varchar(254) NOT NULL,
        created_at datetime NOT NULL,
        PRIMARY KEY  (id),
        UNIQUE KEY email (email)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    dbDelta($sql);
}
/**
 * Initialise les options du formulaire.
 */
function si_create_default_options()
{
    add_option('si_form_title', 'Restons en contact !');
    add_option('si_background_color', '#006B54');
    add_option('si_text_color', '#FFFFFF');
}
/**
 * Initialise l'extension lors de son activation.
 */
function si_activate()
{
    si_create_subscriptions_table();
    si_create_default_options();
}