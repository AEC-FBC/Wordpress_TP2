<?php get_header(); ?>

<main class="a-propos">
    <?php while (have_posts()) : the_post(); ?>
        <header class="a-propos__bandeau">
            <?php the_post_thumbnail('full', array('class' => 'a-propos__bandeau-image')); ?>
            <h1 class="a-propos__titre"><?php the_title(); ?></h1>
        </header>

        <?php
        $valeurs = new WP_Query(array(
            'post_type' => 'page',
            'post_parent' => get_the_ID(),
            'orderby' => 'menu_order',
            'order' => 'ASC',
            'posts_per_page' => 3,
        ));
        ?>

        <div class="a-propos__valeurs">
            <?php while ($valeurs->have_posts()) : $valeurs->the_post(); ?>
                <?php get_template_part('template-parts/carte-valeur'); ?>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>

        <div class="a-propos__contenu">
            <?php the_content(); ?>
        </div>
    <?php endwhile; ?>

    <section class="a-propos__temoignages">
        <h2 class="a-propos__sous-titre">La confiance pour mieux réussir</h2>

        <?php
        $temoignages = new WP_Query(array(
            'category_name' => 'temoignages',
            'posts_per_page' => 4,
        ));
        ?>

        <div class="a-propos__grille">
            <?php while ($temoignages->have_posts()) : $temoignages->the_post(); ?>
                <?php get_template_part('template-parts/carte-temoignage'); ?>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>

        <a class="a-propos__bouton" href="<?php echo esc_url(get_category_link(get_category_by_slug('temoignages'))); ?>">Plus de témoignages</a>
    </section>

    <?php
    $benevolat = new WP_Query(array(
        'name' => 'benevolat',
        'posts_per_page' => 1,
    ));
    ?>

    <?php while ($benevolat->have_posts()) : $benevolat->the_post(); ?>
        <section class="a-propos__contenu">
            <h2><?php the_title(); ?></h2>
            <?php the_content(); ?>
        </section>
    <?php endwhile; ?>
    <?php wp_reset_postdata(); ?>
</main>

<?php get_footer(); ?>