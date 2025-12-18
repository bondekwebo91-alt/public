<?php
/**
 * Template Name: Login Template Jamverse
 */

// Charger la CSS spécifique à la page de login
wp_enqueue_style(
    'login-page-style',
    get_template_directory_uri() . 'style.css', // adapte le chemin si besoin
    array(),
    '1.0.0'
);

get_header();
?>

<main class="login-page-content">
    <div class="login-container">
        <div class="login-form-wrapper">
            <!-- Logo Jamverse centré -->
            <div class="login-logo-container">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/LOGO JAMVERSE.png" alt="Jamverse Logo" class="login-main-logo">
            </div>

            <!-- Messages d'erreur/succès -->
            <?php
            if (isset($_GET['login']) && $_GET['login'] == 'failed') {
                echo '<div class="login-error-message">Identifiant ou mot de passe incorrect.</div>';
            }
            if (isset($_GET['login']) && $_GET['login'] == 'empty') {
                echo '<div class="login-error-message">Veuillez remplir tous les champs.</div>';
            }
            if (is_user_logged_in()) {
                echo '<div class="login-success-message">Vous êtes déjà connecté. <a href="' . wp_logout_url(home_url()) . '">Déconnexion</a></div>';
            } else {
            ?>

                <form method="post" action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>" class="login-form">
                    <?php wp_nonce_field('login_action', 'login_nonce'); ?>
                    
                    <?php if (isset($_GET['redirect_to'])) : ?>
                        <input type="hidden" name="redirect_to" value="<?php echo esc_attr($_GET['redirect_to']); ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <input type="text" name="log" id="user_login" placeholder="Identifiant" required>
                    </div>

                    <div class="form-group">
                        <input type="password" name="pwd" id="user_pass" placeholder="Mots de passe" required>
                    </div>

                    <div class="form-group">
                        <label class="remember-me-label">
                            <input type="checkbox" name="rememberme" value="forever"> Se souvenir de moi
                        </label>
                    </div>

                    <button type="submit" name="login_submit" class="login-submit-btn">Connexion</button>
                </form>

                <p class="register-link">
                    Je n'ai pas de compte ? <a href="<?php echo esc_url(home_url('/register')); ?>" class="register-link-text">Je m'inscris</a>
                </p>

            <?php } ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>