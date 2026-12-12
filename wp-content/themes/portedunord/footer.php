<footer class="site-footer" id="site-footer">
    <a class="site-footer__back-to-top" href="#top" aria-label="Retour en haut de la page">
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
            <path d="m5 14 7-7 7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>

    </a>
    <div class="site-footer__inner">
        <section class="site-footer__column">
            <h2 class="site-footer__title">Liens utiles</h2>

            <nav aria-label="Navigation du pied de page">
                <ul class="site-footer__links">
                    <?php
                    wp_list_pages(array(
                        'title_li' => '',
                        'depth'    => 1,
                    ));
                    ?>
                </ul>
            </nav>
        </section>

        <section class="site-footer__column">
            <h2 class="site-footer__title">Nous joindre</h2>
            <p><strong><?php bloginfo('name'); ?></strong></p>
            <p>770, rue Labelle, <br>Saint-Jérôme (Québec) J7Z 5M3</p>
            <p>
                Par email: <a
                    href="mailto:info.portedunord@grandsfreresgrandessoeurs.ca">info.portedunord@grandsfreresgrandessoeurs.ca</a>
            </p>
            <p> Par téléphone
                <a href="telto:4505654562">(450) 565-4562</a> <br>
                Téléc.: (450) 436-9735

            </p>
        </section>

        <section class="site-footer__column">
            <h2 class="site-footer__title">Droits d’auteur</h2>
            <p>
                © <?php echo esc_html(date_i18n('Y')); ?>
                <?php bloginfo('name'); ?>.
                Tous droits réservés.
            </p>


        </section>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>