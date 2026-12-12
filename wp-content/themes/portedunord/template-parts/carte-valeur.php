<article class="carte-valeur">
    <?php the_post_thumbnail('full', array('class' => 'carte-valeur__icone')); ?>
    <h2 class="carte-valeur__titre"><?php the_title(); ?></h2>
    <div class="carte-valeur__texte"><?php the_content(); ?></div>
</article>