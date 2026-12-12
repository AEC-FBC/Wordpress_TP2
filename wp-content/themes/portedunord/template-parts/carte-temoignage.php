<article class="carte-temoignage">
    <a class="carte-temoignage__lien" href="<?php the_permalink(); ?>">
        <?php the_post_thumbnail('medium', array('class' => 'carte-temoignage__image')); ?>
        <span class="carte-temoignage__action">Lire l'histoire</span>
        <h3 class="carte-temoignage__titre"><?php the_title(); ?></h3>
    </a>
</article>