<?php
/**
 * Hero réutilisable.
 *
 * Paramètres :
 * surtitre, titre, description, image, image_alt et boutons.
 */

$surtitre = $args['surtitre'] ?? '';
$titre = $args['titre'] ?? '';
$description = $args['description'] ?? '';
$image = $args['image'] ?? '';
$image_alt = $args['image_alt'] ?? '';
$boutons = $args['boutons'] ?? [];

if ($titre === '') {
    return;
}
?>
<div class="hero-fond">
    <section class="hero">
        <div class="hero__contenu">
            <?php if ($surtitre !== '') : ?>
            <p class="hero__surtitre">
                <?php echo esc_html($surtitre); ?>
            </p>
            <?php endif; ?>

            <h1 class="hero__titre">
                <?php echo esc_html($titre); ?>
            </h1>

            <?php if ($description !== '') : ?>
            <p class="hero__description">
                <?php echo esc_html($description); ?>
            </p>
            <?php endif; ?>

            <?php if ($boutons !== []) : ?>
            <div class="hero__actions">
                <?php
                foreach ($boutons as $bouton) {
                    get_template_part('components/bouton', null, $bouton);
                }
                ?>
            </div>
            <?php endif; ?>
        </div>

        <?php if ($image !== '') : ?>
        <div class="hero__visuel">
            <img class="hero__image" src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($image_alt); ?>"
                fetchpriority="high">
        </div>
</div>
<?php endif; ?>
</section>