<?php

if (!defined('ABSPATH')) {
    exit;
}

if (!current_user_can('manage_options')) {
    wp_die('Accès non autorisé.');
}

$results = [];

if (isset($_POST['si_run_diagnostic'])) {
    check_admin_referer('si_diagnostic');

    $results = si_run_diagnostic();
}

?>

<h2>Erreurs et diagnostic</h2>

<p>
    Vérifiez le fonctionnement des composants de Super Infolettre.
</p>

<form method="post">

    <?php wp_nonce_field('si_diagnostic'); ?>

    <?php
    submit_button(
        'Lancer le diagnostic',
        'primary',
        'si_run_diagnostic'
    );
    ?>

</form>

<?php if (!empty($results)) : ?>

    <?php
    $errors = count(array_filter(
        $results,
        fn($result) => !$result
    ));
    ?>

    <?php if ($errors === 0) : ?>

        <div class="notice notice-success inline">
            <p>Toutes les vérifications effectuées ont réussi.</p>
        </div>

    <?php else : ?>

        <div class="notice notice-error inline">
            <p>
                <?php echo esc_html((string) $errors); ?>
                vérification(s) en échec.
            </p>
        </div>

    <?php endif; ?>

    <h3>Résultats du diagnostic</h3>

    <table class="widefat striped">

        <thead>
            <tr>
                <th>Vérification</th>
                <th>Statut</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($results as $label => $success) : ?>

                <tr>
                    <td><?php echo esc_html($label); ?></td>

                    <td>
                        <?php echo $success ? '✅ Conforme' : '❌ Erreur'; ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

<?php endif; ?>