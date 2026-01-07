<?php
/*
Template Name: Concours Jamverse
*/
get_header();

jamverse_require_login();

?>
    <!-- ok -->

<main class="concours-content">
    <h1 class="concours-title">Concours (mensuel)</h1>
    
    <!-- Boutons de navigation -->
    <div class="concours-buttons-container">
        <?php
        
        /* ───────────────────────────────────────────
           1) TROUVER LA PAGE "ANCIENS CONCOURS"
        ─────────────────────────────────────────── */
        
        // Essai par slug
        $anciens_page = get_page_by_path('ancien-concours');

        // Essai par template
        if (!$anciens_page) {
            $pages = get_pages(array(
                'meta_key' => '_wp_page_template',
                'meta_value' => 'page-anciens-concours.php'
            ));
            if (!empty($pages)) {
                $anciens_page = $pages[0];
            }
        }

        // Essai par titre
        if (!$anciens_page) {
            $pages = get_pages(array('post_status' => 'publish'));
            foreach ($pages as $page) {
                if (stripos($page->post_title, 'anciens concours') !== false ||
                    stripos($page->post_title, 'ancien concours') !== false) {
                    $anciens_page = $page;
                    break;
                }
            }
        }

        $anciens_url = $anciens_page ? get_permalink($anciens_page->ID) : '#';


        /* ───────────────────────────────────────────
           2) TROUVER LA PAGE "CONCOURS DU MOIS"
        ─────────────────────────────────────────── */

        // Essai par slug
        $mois_page = get_page_by_path('concours-du-mois');

        // Essai par template
        if (!$mois_page) {
            $pages2 = get_pages(array(
                'meta_key' => '_wp_page_template',
                'meta_value' => 'page-concours-mois.php'
            ));
            if (!empty($pages2)) {
                $mois_page = $pages2[0];
            }
        }

        // Essai par titre
        if (!$mois_page) {
            $pages2 = get_pages(array('post_status' => 'publish'));
            foreach ($pages2 as $page) {
                if (stripos($page->post_title, 'concours du mois') !== false ||
                    stripos($page->post_title, 'concours du moi') !== false ||
                    stripos($page->post_title, 'concours mensuel') !== false) {
                    $mois_page = $page;
                    break;
                }
            }
        }

        // URL finale
        $mois_url = $mois_page ? get_permalink($mois_page->ID) : '#';

        ?>
        
        <!-- Bouton Anciens concours -->
        <a href="<?php echo esc_url($anciens_url); ?>" class="concours-button">
            <span class="concours-button-text">Anciens concours</span>
        </a>

        <!-- Bouton Concours du mois -->
        <a href="<?php echo esc_url($mois_url); ?>" class="concours-button">
            <span class="concours-button-text">Concours du mois</span>
        </a>

    </div>
</main>

<?php get_footer(); ?>
