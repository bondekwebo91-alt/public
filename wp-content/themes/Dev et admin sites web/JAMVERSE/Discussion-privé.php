<?php
/*
Template Name: Discussion privée Jamverse
*/
get_header();
?>

<main class="messagerie-content">
    <h1 class="messagerie-title">Messagerie</h1>
    
    <?php
    // On cherche la page "Discussion privée" par son slug
    $discussion_page = get_page_by_path('discussion-privee');
    
    // Si pas trouvé par slug, on cherche par template
    if (!$discussion_page) {
        $pages = get_pages(array(
            'meta_key' => '_wp_page_template',
            'meta_value' => 'template-messagerie-conversation.php'
        ));
        if (!empty($pages)) {
            $discussion_page = $pages[0];
        }
    }
    
    // Si toujours pas trouvé, on cherche par titre
    if (!$discussion_page) {
        $pages = get_pages(array(
            'post_status' => 'publish'
        ));
        foreach ($pages as $page) {
            if (stripos($page->post_title, 'discussion') !== false || 
                stripos($page->post_title, 'privée') !== false ||
                stripos($page->post_title, 'privee') !== false) {
                $discussion_page = $page;
                break;
            }
        }
    }
    
    // Générer l'URL de base de la page discussion
    $discussion_base_url = $discussion_page ? get_permalink($discussion_page->ID) : site_url('/discussion-privee/');
    $discussion_base_url = rtrim($discussion_base_url, '/') . '/';
    ?>
    
    <!-- Liste des messages -->
    <div class="messages-list">
        <!-- Message 1 -->
        <a href="<?php echo esc_url($discussion_base_url . '?user=user1'); ?>" class="message-item">
            <div class="message-avatar-container">
                <div class="avatar-circle-background"></div>
                <img src="<?php echo get_template_directory_uri(); ?>/Images/Image 34.jpeg" alt="Avatar" class="message-avatar">
            </div>
            <div class="message-button">
                <span class="message-text">Ton riff à la guitare est incroyable, tu pourrais en faire un tuto ?</span>
                <span class="message-timestamp">il y'a 10 min</span>
            </div>
        </a>

        <!-- Message 2 -->
        <a href="<?php echo esc_url($discussion_base_url . '?user=user2'); ?>" class="message-item">
            <div class="message-avatar-container">
                <div class="avatar-circle-background"></div>
                <img src="<?php echo get_template_directory_uri(); ?>/Images/Image 37.jpeg" alt="Avatar" class="message-avatar">
            </div>
            <div class="message-button">
                <span class="message-text">Je galère à écrire une mélodie... t'aurais des conseils ?</span>
                <span class="message-timestamp">il y'a 20 min</span>
            </div>
        </a>

        <!-- Message 3 -->
        <a href="<?php echo esc_url($discussion_base_url . '?user=user3'); ?>" class="message-item">
            <div class="message-avatar-container">
                <div class="avatar-circle-background"></div>
                <img src="<?php echo get_template_directory_uri(); ?>/Images/Image 36.jpeg" alt="Avatar" class="message-avatar">
            </div>
            <div class="message-button">
                <span class="message-text">Trop stylé ton remix, tu pourrais partager la prod?</span>
                <span class="message-timestamp">il y'a 10h</span>
            </div>
        </a>

        <!-- Message 4 -->
        <a href="<?php echo esc_url($discussion_base_url . '?user=user4'); ?>" class="message-item">
            <div class="message-avatar-container">
                <div class="avatar-circle-background"></div>
                <img src="<?php echo get_template_directory_uri(); ?>/Images/28cd4a8ace5a926b17e45686b0ca7701.jpeg" alt="Avatar" class="message-avatar">
            </div>
            <div class="message-button">
                <span class="message-text">Le clip que t'as posté est trop bien monté, tu l'as fait avec quelle app?</span>
                <span class="message-timestamp">il y'a 1j</span>
            </div>
        </a>

        <!-- Message 5 -->
        <a href="<?php echo esc_url($discussion_base_url . '?user=jovannah007'); ?>" class="message-item">
            <div class="message-avatar-container">
                <div class="avatar-circle-background"></div>
                <img src="<?php echo get_template_directory_uri(); ?>/Images/Image 36.jpeg" alt="Avatar" class="message-avatar">
            </div>
            <div class="message-button">
                <span class="message-text">J'adore ton dernier cover, ta voix est super douce ! Tu l'as enregistré avec quel micro?</span>
                <span class="message-timestamp">il y'a 1 sem</span>
            </div>
        </a>
    </div>
</main>

<?php get_footer(); ?>