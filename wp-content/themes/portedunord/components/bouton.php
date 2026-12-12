<?php
/**
 * Lien présenté comme un bouton.
 *
 * Paramètres : texte, url, variante et fleche.
 */

$texte = $args['texte'] ?? '';
$url = $args['url'] ?? '#';
$variante = $args['variante'] ?? 'principal';
$fleche = $args['fleche'] ?? true;

$variantes = ['principal', 'jaune', 'contour'];

if (!in_array($variante, $variantes, true)) {
    $variante = 'principal';
}

if ($texte === '') {
    return;
}
?>

<a class="bouton bouton--<?php echo esc_attr($variante); ?>" href="<?php echo esc_url($url); ?>">
    <span class="bouton__texte">
        <?php echo esc_html($texte); ?>
    </span>

    <?php if ($fleche) : ?>
    <img class="bouton__icone" src="<?php echo esc_url(
        get_theme_file_uri('/assets/icons/shared/fleche-droite.svg')
    ); ?>" alt="" width="20" height="20" aria-hidden="true">
    <?php endif; ?>
</a>