<section class="accueil-actualites" aria-labelledby="actualites-titre">
    <div class="accueil-actualites__conteneur">
        <p class="accueil-actualites__surtitre">
            Actualités et récits
        </p>

        <h2 id="actualites-titre" class="accueil-actualites__titre">
            La vie de notre organisme
        </h2>

        <div class="accueil-actualites__grille">
            <article class="accueil-actualites__carte">
                <img class="accueil-actualites__image" src="<?php echo esc_url(
                        get_theme_file_uri('assets/images/accueil/actualites__rencontres-mentorat.webp')
                    ); ?>" alt="Un mentor et une jeune discutent dehors en hiver." width="375" height="155"
                    loading="lazy">

                <div class="accueil-actualites__contenu">
                    <h3 class="accueil-actualites__nom">
                        Des rencontres qui rassemblent
                    </h3>

                    <p class="accueil-actualites__description">
                        Découvrez les histoires, les initiatives et les moments
                        qui font rayonner notre communauté.
                    </p>

                    <a class="accueil-actualites__lien" href="#">
                        Découvrir ces rencontres
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </article>

            <article class="accueil-actualites__carte">
                <img class="accueil-actualites__image" src="<?php echo esc_url(
                        get_theme_file_uri('assets/images/accueil/actualites__communaute-engagee.webp')
                    ); ?>" alt="Des jeunes réunis, les bras autour des épaules, regardent le coucher du soleil."
                    width="375" height="155" loading="lazy">

                <div class="accueil-actualites__contenu">
                    <h3 class="accueil-actualites__nom">
                        Une communauté qui s'implique
                    </h3>

                    <p class="accueil-actualites__description">
                        Des personnes engagées qui contribuent à créer
                        de nouvelles possibilités pour les jeunes.
                    </p>

                    <a class="accueil-actualites__lien" href="#">
                        Découvrir ces initiatives
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>