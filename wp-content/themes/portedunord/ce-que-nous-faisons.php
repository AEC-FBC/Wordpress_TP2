<?php
/* Template Name: Ce que nous faisons */

get_header();

$bienfaits = [
    [
       'titre' =>'De nouvelles possibilités',
       'image' =>'https://grandsfreresgrandessoeurs.ca/wp-content/uploads/2017/08/InSchool-image.jpg',
        'description' => 'Le mentorat encourage les jeunes à poursuivre leurs ambitions, à développer leurs compétences et à persévérer dans leurs études. Ces acquis peuvent leur ouvrir davantage de possibilités professionnelles et améliorer leurs perspectives d\'avenir.'    ],
    [
       'titre' =>'Croire en soi',
       'image' =>'https://grandsfreresgrandessoeurs.ca/wp-content/uploads/2017/08/GameOn-image.jpg',
       'description' => 'Grâce à une relation de confiance, les jeunes apprennent à reconnaître leurs forces, à surmonter les obstacles et à croire en leurs capacités. Chaque encouragement contribue à construire une image plus positive d\'eux-mêmes.'
    ],
    [
       'titre' =>'Grandir et réussir',
       'image' =>'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=900&q=85',
       'description' => 'Le soutien d\'un mentor aide les jeunes à définir leurs objectifs et à persévérer pour les atteindre. Les réussites scolaires, personnelles et sociales renforcent leur confiance et leur motivation.'
    ],
    [
       'titre' =>'Se sentir bien',
       'image' =>'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=900&q=85',
       'description' => 'Une relation bienveillante offre aux jeunes un espace où ils peuvent s\'exprimer, être écoutés et apprendre à traverser les défis du quotidien. Ce soutien peut favoriser leur bien-être et leur résilience.'
    ],
    [
       'titre' =>'Trouver sa place',
       'image' =>'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=900&q=85',
       'description' => 'Les relations de mentorat permettent aux jeunes de créer des liens significatifs, de découvrir leur communauté et de développer un sentiment d\'appartenance. Ils peuvent se sentir acceptés, soutenus et valorisés.'
    ],
];
?>

<main id="contenu-principal" class="what-we-do">

    <!-- Bannière principale -->
    <section class="what-we-do__banner" aria-labelledby="what-we-do-title">
        <h1 id="what-we-do-title">Ce que nous faisons</h1>
    </section>

    <!-- Introduction -->
    <section class="what-we-do__intro" aria-labelledby="what-we-do-intro-title">
        <div class="what-we-do__intro-copy">

            <h2 id="what-we-do-intro-title">Parfois, une seule personne peut tout changer.</h2>

            <p>Grandir n'est pas toujours facile. Chaque jeune mérite d'avoir quelqu'un à ses côtés pour l'écouter,
                l'encourager et lui rappeler tout ce dont il est capable.</p>

            <p>Grâce au mentorat individuel ou de groupe, nous créons des liens significatifs entre des jeunes qui
                affrontent l'adversité et des personnes mentores adultes formées et accompagnées.</p>
        </div>

        <div class="what-we-do__intro-image">
            <img src="https://grandsfreresgrandessoeurs.ca/wp-content/uploads/2017/08/bigbrothers-image.jpg"
                alt="Un mentor partage un moment avec un jeune" fetchpriority="high">
        </div>
    </section>

    <!-- Les bénéfices -->
    <section class="what-we-do__benefits" aria-labelledby="what-we-do-benefits-title">
        <div class="what-we-do__section-heading">
            <h2 id="what-we-do-benefits-title">Ce qu'une relation de confiance peut changer</h2>
            <p>Un lien significatif peut faire une différence bien au-delà du moment partagé.</p>
        </div>

        <ul class="what-we-do__benefit-grid">
            <?php foreach ($bienfaits as $index => $bienfait) :
                $id_fenetre ='wwd-benefit-' . ($index + 1);
                $id_titre = $id_fenetre .'-title';
                $id_description = $id_fenetre .'-description';
            ?>
            <li>
                <article class="what-we-do__benefit-card">
                    <img src="<?php echo esc_url($bienfait['image']); ?>" alt="" loading="lazy">

                    <div class="what-we-do__benefit-bar">
                        <h3><?php echo esc_html($bienfait['titre']); ?></h3>

                        <button type="button" class="what-we-do__benefit-plus"
                            popovertarget="<?php echo esc_attr($id_fenetre); ?>"
                            aria-label="<?php echo esc_attr('En savoir plus :' . $bienfait['titre']); ?>">
                            <span aria-hidden="true">+</span>
                        </button>
                    </div>
                </article>

                <div id="<?php echo esc_attr($id_fenetre); ?>" class="what-we-do__benefit-popup" popover="auto"
                    role="dialog" aria-labelledby="<?php echo esc_attr($id_titre); ?>"
                    aria-describedby="<?php echo esc_attr($id_description); ?>">
                    <div class="what-we-do__benefit-popup-inner">
                        <button type="button" class="what-we-do__benefit-close"
                            popovertarget="<?php echo esc_attr($id_fenetre); ?>" popovertargetaction="hide"
                            aria-label="Fermer la fenêtre">&times;</button>

                        <img src="<?php echo esc_url($bienfait['image']); ?>" alt="" loading="lazy">

                        <div class="what-we-do__benefit-popup-copy">
                            <h3 id="<?php echo esc_attr($id_titre); ?>">
                                <?php echo esc_html($bienfait['titre']); ?>
                            </h3>

                            <p id="<?php echo esc_attr($id_description); ?>">
                                <?php echo esc_html($bienfait['description']); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- L'impact de l'inaction -->
    <section class="what-we-do__impact" aria-labelledby="what-we-do-impact-title">
        <div class="what-we-do__impact-image">
            <img src="https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=1400&q=85"
                alt="Un jeune profite d'un moment de réflexion en plein air" loading="lazy">
        </div>

        <div class="what-we-do__impact-copy">

            <h2 id="what-we-do-impact-title">Derrière chaque jeune, il y a un potentiel à révéler.</h2>

            <p>Les difficultés familiales, sociales ou scolaires peuvent fragiliser le parcours d'un jeune. Lorsqu'il
                manque de soutien, il peut devenir plus difficile de surmonter les obstacles et d'imaginer un avenir qui
                lui ressemble.</p>

            <p>Personne ne devrait avoir à traverser ces défis en pensant qu'il est seul.</p>

            <p>Une présence stable, une écoute attentive et des encouragements peuvent contribuer à ouvrir de nouvelles
                perspectives.</p>
        </div>
    </section>

    <!-- Le rôle du mentor -->
    <section class="what-we-do__confidence" aria-labelledby="what-we-do-confidence-title">
        <div class="what-we-do__confidence-copy">

            <h2 id="what-we-do-confidence-title">Pas besoin d'avoir toutes les réponses. Il suffit parfois d'être là.
            </h2>

            <p>Un mentor n'a pas besoin de résoudre chaque problème. Il peut simplement écouter, partager une activité,
                encourager une nouvelle idée ou aider un jeune à voir une situation autrement.</p>

            <p>Au fil des rencontres, une relation se construit. La confiance grandit, les intérêts se découvrent et les
                petits moments deviennent des occasions d'apprendre.</p>

            <p>C'est cette présence régulière, soutenue par notre équipe, qui donne toute sa valeur au mentorat.</p>
        </div>

        <div class="what-we-do__confidence-image">
            <img src="https://images.unsplash.com/photo-1472162072942-cd5147eb3902?auto=format&fit=crop&w=1200&q=85"
                alt="Des jeunes partagent une activité et un moment de complicité" loading="lazy">
        </div>
    </section>

    <!-- Le parcours du mentorat -->
    <section class="what-we-do__steps" aria-labelledby="what-we-do-steps-title">
        <div class="what-we-do__section-heading">

            <h2 id="what-we-do-steps-title">Créer un lien, ça se prépare.</h2>

            <p>Chaque jumelage est réfléchi et accompagné pour favoriser une relation positive, durable et sécuritaire.
            </p>
        </div>

        <ol class="what-we-do__step-list">
            <li>
                <span class="what-we-do__step-number">01</span>
                <h3>Le recrutement</h3>
                <p>Nous rencontrons des personnes qui souhaitent consacrer du temps à un jeune et faire une différence
                    dans sa vie.</p>
            </li>

            <li>
                <span class="what-we-do__step-number">02</span>
                <h3>La sélection</h3>
                <p>Nous évaluons les candidatures afin de favoriser un environnement de mentorat sécuritaire.</p>
            </li>

            <li>
                <span class="what-we-do__step-number">03</span>
                <h3>La préparation</h3>
                <p>Les personnes mentores reçoivent une préparation adaptée à leur rôle et aux besoins des jeunes.</p>
            </li>

            <li>
                <span class="what-we-do__step-number">04</span>
                <h3>Le jumelage</h3>
                <p>Nous cherchons à réunir des personnes qui pourront développer une relation basée sur la confiance et
                    des intérêts communs.</p>
            </li>

            <li>
                <span class="what-we-do__step-number">05</span>
                <h3>Le soutien continu</h3>
                <p>Notre équipe accompagne le jumelage pour soutenir le développement de la relation au fil du temps.
                </p>
            </li>
        </ol>
    </section>

    <!-- Les programmes -->
    <section class="what-we-do__programs" aria-labelledby="what-we-do-programs-title">
        <div class="what-we-do__section-heading">

            <h2 id="what-we-do-programs-title">Chaque jeune est différent. Le mentorat aussi.</h2>

            <p>Nos programmes proposent différentes façons de développer la confiance, de découvrir ses forces et de
                créer des relations significatives.</p>
        </div>

        <div class="what-we-do__program-list">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="what-we-do__program-card">
                <div class="what-we-do__program-image">
                    <img src="https://grandsfreresgrandessoeurs.ca/wp-content/uploads/2017/08/bigbrothers-image.jpg"
                        alt="Un mentor et un jeune partagent un moment ensemble" loading="lazy">
                </div>

                <div class="what-we-do__program-copy">
                    <h3>Mentorat individuel</h3>
                    <p>Une relation personnelle qui se développe au fil des rencontres, des activités et des intérêts
                        partagés.</p>
                    <span class="what-we-do__program-link">Découvrir le programme <span
                            aria-hidden="true">↗</span></span>
                </div>
            </a>

            <a href="<?php echo esc_url(home_url('/')); ?>" class="what-we-do__program-card">
                <div class="what-we-do__program-image">
                    <img src="https://grandsfreresgrandessoeurs.ca/wp-content/uploads/2017/08/InSchool-image.jpg"
                        alt="Des jeunes participent à une activité en milieu scolaire" loading="lazy">
                </div>

                <div class="what-we-do__program-copy">
                    <h3>Mentorat à l'école</h3>
                    <p>Un accompagnement dans le milieu scolaire pour échanger, apprendre et vivre des expériences
                        positives.</p>
                    <span class="what-we-do__program-link">Découvrir le programme <span
                            aria-hidden="true">↗</span></span>
                </div>
            </a>

            <a href="<?php echo esc_url(home_url('/')); ?>" class="what-we-do__program-card">
                <div class="what-we-do__program-image">
                    <img src="https://grandsfreresgrandessoeurs.ca/wp-content/uploads/2017/08/GameOn-image.jpg"
                        alt="Des jeunes prennent part à une activité de groupe" loading="lazy">
                </div>

                <div class="what-we-do__program-copy">
                    <h3>Mentorat de groupe</h3>
                    <p>Des activités et des échanges qui encouragent l'estime de soi, les habiletés sociales et le
                        sentiment d'appartenance.</p>
                    <span class="what-we-do__program-link">Découvrir le programme <span
                            aria-hidden="true">↗</span></span>
                </div>
            </a>
        </div>
    </section>

    <!-- Conclusion -->
    <section class="what-we-do__closing" aria-labelledby="what-we-do-closing-title">
        <div class="what-we-do__closing-image">
            <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1600&q=85"
                alt="Des amis partagent un moment de complicité en plein air" loading="lazy">
        </div>

        <div class="what-we-do__closing-copy">

            <h2 id="what-we-do-closing-title">Chaque jeune mérite de savoir que quelqu'un croit en lui.</h2>

            <p>Une relation peut commencer par une conversation, une activité ou quelques heures consacrées à quelqu'un.
                Avec le temps, elle peut devenir un repère précieux.</p>

            <p>Ensemble, nous pouvons contribuer à créer un avenir où davantage de jeunes se sentent soutenus, confiants
                et capables d'aller plus loin.</p>
        </div>
    </section>

</main>

<?php get_footer(); ?>