<?php
/*
Template Name: Évènements Jamverse
*/
get_header();

jamverse_require_login();
?>

    <!-- event -->


<main class="evenements-content">
    <h1 class="evenements-title">Évènements</h1>
    
    <!-- Cadre principal -->
    <div class="main-event-card">
        <div class="event-content-left">
            <h2 class="event-title">The Muse XXL</h2>
            <p class="event-description">
                On se retrouve le 20 novembre pour la prochaine THE MUSE XXL (aussi la dernière de l'année...)
                On retrouvera Emilia, Célia, G.A The Plug et DJ Man (qui nous vient tout droit de Thaïlande)
                pour une soirée exceptionnelle !
            </p>
            <?php
            // On cherche la page "En savoir plus" par son slug
            $en_savoir_plus_page = get_page_by_path('en-savoir-plus');
            
            // Si pas trouvé par slug, on cherche par titre
            if (!$en_savoir_plus_page) {
                $pages = get_pages(array(
                    'post_status' => 'publish'
                ));
                foreach ($pages as $page) {
                    if (stripos($page->post_title, 'en savoir plus') !== false || 
                        stripos($page->post_title, 'savoir plus') !== false) {
                        $en_savoir_plus_page = $page;
                        break;
                    }
                }
            }
            
            $en_savoir_plus_url = $en_savoir_plus_page ? get_permalink($en_savoir_plus_page->ID) : '#';
            ?>
            <a href="<?php echo esc_url($en_savoir_plus_url); ?>" class="event-button">En savoir plus</a>
        </div>

        <div class="event-content-right">
            <div class="event-image-wrapper">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/Themusexxl.jpeg"
                     alt="The Muse XXL" class="event-image">
            </div>
        </div>
    </div>

    <!-- Section autres évènements -->
    <h2 class="other-events-title">AUTRES ÉVÈNEMENTS</h2>

    <div class="other-events-list">
        <?php
        // On cherche la page "Invasion Latina" par son slug
        $latina_invasion_page = get_page_by_path('latina-invasion');
        
        // Si pas trouvé par slug, on cherche par titre
        if (!$latina_invasion_page) {
            $pages = get_pages(array(
                'post_status' => 'publish'
            ));
            foreach ($pages as $page) {
                if (stripos($page->post_title, 'invasion latina') !== false || 
                    stripos($page->post_title, 'latina invasion') !== false) {
                    $latina_invasion_page = $page;
                    break;
                }
            }
        }
        
        $latina_invasion_url = $latina_invasion_page ? get_permalink($latina_invasion_page->ID) : '#';
        ?>
        <a href="<?php echo esc_url($latina_invasion_url); ?>" class="event-item">
            <div class="event-item-image-wrapper">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/invasionlatina.jpeg"
                     alt="Invasion Latina" class="event-item-image">
            </div>
            <span class="event-item-text">INVASION LATINA</span>
        </a>

        <div class="event-item">
            <div class="event-item-image-wrapper">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/showcasernboi.jpeg"
                     alt="Showcase RNBOI" class="event-item-image">
            </div>
            <span class="event-item-text">SHOWCASE RNBOI</span>
        </div>

        <div class="event-item">
            <div class="event-item-image-wrapper">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/boatparty.jpeg"
                     alt="Boat Party" class="event-item-image">
            </div>
            <span class="event-item-text">BOAT PARTY</span>
        </div>

    </div>
</main>

<?php get_footer(); ?>