<?php
/*
Template Name: Messagerie Jamverse
*/
get_header();

jamverse_require_login();
?>
    <!-- message -->

<main class="messagerie-content">
    <h1 class="messagerie-title">Messagerie</h1>
    
    <?php
    // URL de base vers la page "Discussion privée"
    $discussion_base_url = site_url('/discussion-privee');
    ?>

    <!-- Liste des messages -->
    <div class="messages-list">
        <!-- Message 1 -->
        <a href="<?php echo esc_url( $discussion_base_url . '?user=user1' ); ?>" class="message-item">
            <div class="message-avatar-container">
                <div class="avatar-circle-background"></div>
                <img src="<?php echo get_template_directory_uri(); ?>/Images/Image 34.jpeg" alt="Avatar" class="message-avatar">
            </div>
            <div class="message-button">
                <span class="message-text">Ton riff à la guitare est incroyable, tu pourrais en faire un tuto ?</span>
                <span class="message-timestamp">il y a 10 min</span>
            </div>
        </a>

        <!-- Message 2 -->
        <a href="<?php echo esc_url( $discussion_base_url . '?user=user2' ); ?>" class="message-item">
            <div class="message-avatar-container">
                <div class="avatar-circle-background"></div>
                <img src="<?php echo get_template_directory_uri(); ?>/Images/Image 37.jpeg" alt="Avatar" class="message-avatar">
            </div>
            <div class="message-button">
                <span class="message-text">Je galère à écrire une mélodie... t'aurais des conseils ?</span>
                <span class="message-timestamp">il y a 20 min</span>
            </div>
        </a>

        <!-- Message 3 -->
        <a href="<?php echo esc_url( $discussion_base_url . '?user=user3' ); ?>" class="message-item">
            <div class="message-avatar-container">
                <div class="avatar-circle-background"></div>
                <img src="<?php echo get_template_directory_uri(); ?>/Images/Image 36.jpeg" alt="Avatar" class="message-avatar">
            </div>
            <div class="message-button">
                <span class="message-text">Trop stylé ton remix, tu pourrais partager la prod ?</span>
                <span class="message-timestamp">il y a 10h</span>
            </div>
        </a>

        <!-- Message 4 -->
        <a href="<?php echo esc_url( $discussion_base_url . '?user=user4' ); ?>" class="message-item">
            <div class="message-avatar-container">
                <div class="avatar-circle-background"></div>
                <img src="<?php echo get_template_directory_uri(); ?>/Images/28cd4a8ace5a926b17e45686b0ca7701.jpeg" alt="Avatar" class="message-avatar">
            </div>
            <div class="message-button">
                <span class="message-text">Le clip que t'as posté est trop bien monté, tu l'as fait avec quelle app ?</span>
                <span class="message-timestamp">il y a 1j</span>
            </div>
        </a>

        <!-- Message 5 -->
        <a href="<?php echo esc_url( $discussion_base_url . '?user=jovannah007' ); ?>" class="message-item">
            <div class="message-avatar-container">
                <div class="avatar-circle-background"></div>
                <img src="<?php echo get_template_directory_uri(); ?>/Images/Image 36.jpeg" alt="Avatar" class="message-avatar">
            </div>
            <div class="message-button">
                <span class="message-text">J'adore ton dernier cover, ta voix est super douce ! Tu l'as enregistré avec quel micro ?</span>
                <span class="message-timestamp">il y a 1 sem</span>
            </div>
        </a>
    </div>
</main>

<?php get_footer(); ?>