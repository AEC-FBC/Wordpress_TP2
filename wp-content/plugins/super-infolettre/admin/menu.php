<?php

if (!defined('ABSPATH')) {
    exit;
}

function si_register_admin_menu()
{
    add_menu_page(
        'Super Infolettre',
        'Super Infolettre',
        'manage_options',
        'super-infolettre',
        'si_render_admin_page',
        'dashicons-email-alt',
        26
    );
}

add_action('admin_menu', 'si_register_admin_menu');
function si_render_admin_page()
{
    if (!current_user_can('manage_options')) {
        wp_die('Accès non autorisé.');
    }

    $tabs = [
        'dashboard'     => 'Tableau de bord',
        'subscriptions' => 'Inscriptions',
        'settings'      => 'Personnalisation',
        'errors'        => 'Erreurs et diagnostic',
    ];

    $active_tab = isset($_GET['tab']) && is_string($_GET['tab'])
        ? sanitize_key(wp_unslash($_GET['tab']))
        : 'dashboard';

    if (!isset($tabs[$active_tab])) {
        $active_tab = 'dashboard';
    }

?>

    <div class="wrap">

        <h1>Super Infolettre</h1>

        <nav class="nav-tab-wrapper">

            <?php foreach ($tabs as $key => $label) : ?>

                <?php
                $url = add_query_arg(
                    [
                        'page' => 'super-infolettre',
                        'tab' => $key,
                    ],
                    admin_url('admin.php')
                );

                $class = $active_tab === $key
                    ? 'nav-tab nav-tab-active'
                    : 'nav-tab';
                ?>

                <a href="<?php echo esc_url($url); ?>"
                    class="<?php echo esc_attr($class); ?>">
                    <?php echo esc_html($label); ?>
                </a>

            <?php endforeach; ?>

        </nav>

        <div class="si-admin-content">
            <?php require SI_PATH . 'admin/' . $active_tab . '.php'; ?>
        </div>

    </div>

<?php
}
