<?php
/*
Template Name: Concours du mois Jamverse
*/
get_header();
?>
    <!-- ok -->

<main class="concours-mois-content">
    <h1 class="concours-mois-title">Concours du mois</h1>
    
    <?php
    // On cherche la page "Cover Challenge" par son slug
    $cover_challenge_page = get_page_by_path('cover-challenge');
    
    // Si pas trouvé par slug, on cherche par template
    if (!$cover_challenge_page) {
        $pages = get_pages(array(
            'meta_key' => '_wp_page_template',
            'meta_value' => 'template-cover-challenge.php'
        ));
        if (!empty($pages)) {
            $cover_challenge_page = $pages[0];
        }
    }
    
    // Si toujours pas trouvé, on cherche par titre
    if (!$cover_challenge_page) {
        $pages = get_pages(array(
            'post_status' => 'publish'
        ));
        foreach ($pages as $page) {
            if (stripos($page->post_title, 'cover challenge') !== false || 
                stripos($page->post_title, 'cover') !== false) {
                $cover_challenge_page = $page;
                break;
            }
        }
    }
    
    $cover_challenge_url = $cover_challenge_page ? get_permalink($cover_challenge_page->ID) : '#';
    ?>
    
    <!-- Carte du concours -->
    <a href="<?php echo esc_url($cover_challenge_url); ?>" class="concours-mois-card">
        <div class="concours-mois-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/images/c-d-x-PDX_a_82obo-unsplash.jpg"
                 alt="Cover Challenge" class="concours-mois-image">
        </div>
        <span class="concours-mois-name">Cover challenge</span>
        <button class="concours-status-btn-en-cours" type="button">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"
                      stroke="currentColor" stroke-width="2"/>
            </svg>
            EN COURS
        </button>
    </a>
</main>

<?php get_footer(); ?>

