<?php
/**
 * Template Name: Register Template Jamverse
 */

// Charger la CSS spécifique à la page d'inscription
wp_enqueue_style(
    'register-page-style',
    get_template_directory_uri() . '/style.css',
    array(),
    '1.0.0'
);

get_header();
?>

<main class="register-page-content">
    <div class="register-container">
        <div class="register-form-wrapper">
            <!-- Logo Jamverse centré -->
            <div class="register-logo-container">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/LOGO JAMVERSE.png"
                     alt="Jamverse Logo"
                     class="register-main-logo">
            </div>

            <?php
            if (isset($_GET['registration']) && $_GET['registration'] == 'success') {
                wp_redirect( home_url(). '/discover');
                echo '<div class="register-success-message">Inscription réussie ! Vous pouvez maintenant vous connecter.</div>';
            }
            if (isset($_GET['registration']) && $_GET['registration'] == 'error') {
                echo '<div class="register-error-message">Inscription échouée. Veuillez réessayer.</div>';
            }
            if (is_user_logged_in()) {
                echo '<div class="register-success-message">Vous êtes déjà connecté. <a href="' . wp_logout_url(home_url()) . '">Déconnexion</a></div>';
            } else {
            ?>

                <form method="post"
                      action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>"
                      class="register-form">

                    <?php wp_nonce_field('register_action', 'register_nonce'); ?>

                    <!-- Nom d'utilisateur -->
                    <div class="form-group">
                        <input type="text"
                               name="user_login"
                               id="user_login"
                               placeholder="Nom d'utilisateur"
                               required>
                    </div>

                    <!-- Pseudo (facultatif / à stocker en meta si tu veux) -->
                    <div class="form-group">
                        <input type="text"
                               name="user_pseudo"
                               id="user_pseudo"
                               placeholder="@Pseudo">
                    </div>

                    <!-- Adresse mail -->
                    <div class="form-group">
                        <input type="email"
                               name="user_email"
                               id="user_email"
                               placeholder="Adresse mail"
                               required>
                    </div>

                    <!-- Mot de passe -->
                    <div class="form-group">
                        <input type="password"
                               name="user_pass"
                               id="user_pass"
                               placeholder="Mot de passe"
                               required>
                    </div>

                    <!-- Confirmation mot de passe -->
                    <div class="form-group">
                        <input type="password"
                               name="user_pass_confirm"
                               id="user_pass_confirm"
                               placeholder="Confirmer le mot de passe"
                               required>
                    </div>

                    <button type="submit"
                            name="register_submit"
                            class="register-submit-btn">
                        JE M'INSCRIS
                    </button>
                </form>

            <?php } ?>
        </div>
    </div>
</main>

<?php
get_footer();