<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Retourne le nom complet de la table des inscriptions.
 */
function si_get_table_name()
{
    global $wpdb;

    return $wpdb->prefix . 'super_infolettre_subscriptions';
}