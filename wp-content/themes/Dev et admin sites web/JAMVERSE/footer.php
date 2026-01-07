    </main>
    <!-- footer -->

    <footer class="footer">
    <div class="footer-container">

        <div class="footer-column">
            <p>©️ 2025 - Jamverse - Tout droits réservé</p>
            <a href="<?php echo site_url('/politique-de-confidentialite'); ?>" class="footer-link">Politique de confidentialité</a>
            <a href="<?php echo site_url('/conditions'); ?>" class="footer-link">Conditions générales d'utilisation</a>
        </div>

        <div class="footer-column">
            <a href="<?php echo site_url('/a-propos'); ?>" class="footer-link">À propos</a>
            <a href="<?php echo site_url('/faq'); ?>" class="footer-link">FAQ</a>
            <a href="<?php echo site_url('/aide'); ?>" class="footer-link">Demander de l'aide</a>
        </div>

        <div class="footer-column">
            <a href="<?php echo site_url('/cookies'); ?>" class="footer-link">Paramètres des cookies</a>
            <a href="<?php echo site_url('/mentions-legales'); ?>" class="footer-link">Mentions légales</a>
            <p>Langue : français</p>
        </div>

        <div class="footer-column footer-right">
            <p class="tagline">jamverse where hidden talents shine</p>
            <img src="<?php echo get_template_directory_uri(); ?>/Images/LOGO JAMVERSE.PNG" 
                 alt="Jamverse Logo" class="footer-logo">
        </div>

    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>



