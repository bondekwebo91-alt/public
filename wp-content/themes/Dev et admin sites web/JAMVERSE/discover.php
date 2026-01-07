<?php
/*
Template Name: Discover Jamverse
*/
get_header();

// Vérifier que l'utilisateur est connecté
jamverse_require_login();
?>

<main class="discover-content">
    <h1 class="discover-title">Discover</h1>
    
    <!-- Barre de recherche -->
    <div class="search-container">
        <div class="search-bar">
            <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/>
                <path d="m21 21-4.35-4.35" stroke="currentColor" stroke-width="2"/>
            </svg>

            <input type="text" placeholder="Rechercher..." class="search-input">
        </div>
    </div>

    <!-- Boutons utilisateurs -->
    <div class="users-buttons-container">
        <?php
        // On cherche la page "Utilisateur" par son slug
        $utilisateur_page = get_page_by_path('utilisateur');
        
        // Si pas trouvé par slug, on cherche par template
        if (!$utilisateur_page) {
            $pages = get_pages(array(
                'meta_key' => '_wp_page_template',
                'meta_value' => 'template-utilisateur.php'
            ));
            if (!empty($pages)) {
                $utilisateur_page = $pages[0];
            }
        }
        
        // Si toujours pas trouvé, on cherche par titre
        if (!$utilisateur_page) {
            $pages = get_pages(array(
                'post_status' => 'publish'
            ));
            foreach ($pages as $page) {
                if (stripos($page->post_title, 'utilisateur') !== false || 
                    stripos($page->post_title, 'profil') !== false) {
                    $utilisateur_page = $page;
                    break;
                }
            }
        }
        
        // Générer l'URL de base de la page utilisateur
        $utilisateur_base_url = $utilisateur_page ? get_permalink($utilisateur_page->ID) : site_url('/utilisateur/');
        // S'assurer que l'URL se termine par / ou ?
        $utilisateur_base_url = rtrim($utilisateur_base_url, '/') . '/';
        ?>
        <a href="<?php echo esc_url($utilisateur_base_url . '?user=jonathanilunga01'); ?>" class="user-button">
            <img src="<?php echo get_template_directory_uri(); ?>/Images/photodeprofiljona.jpeg"
                 alt="jonathanilunga01" class="user-profile-img">
            <span class="user-name">jonathanilunga01</span>
        </a>

        <a href="<?php echo esc_url($utilisateur_base_url . '?user=lea_dupont'); ?>" class="user-button">
            <img src="<?php echo get_template_directory_uri(); ?>/Images/photodeprofillea.jpeg"
                 alt="lea_dupont" class="user-profile-img">
            <span class="user-name">lea_dupont</span>
        </a>

        <a href="<?php echo esc_url($utilisateur_base_url . '?user=benjavdck'); ?>" class="user-button">
            <img src="<?php echo get_template_directory_uri(); ?>/Images/photodeprofilbenja.jpeg"
                 alt="benjavdck" class="user-profile-img">
            <span class="user-name">benjavdck</span>
        </a>
    </div>

    <?php
    // Chercher la page "Discover Detail" par son slug ou template
    $discover_detail_page = get_page_by_path('discover-detail');
    
    if (!$discover_detail_page) {
        $pages = get_pages(array(
            'meta_key' => '_wp_page_template',
            'meta_value' => 'template-discover-detail.php'
        ));
        if (!empty($pages)) {
            $discover_detail_page = $pages[0];
        }
    }
    
    if (!$discover_detail_page) {
        $pages = get_pages(array(
            'post_status' => 'publish'
        ));
        foreach ($pages as $page) {
            if (stripos($page->post_title, 'discover') !== false && 
                (stripos($page->post_title, 'detail') !== false || stripos($page->post_title, 'détail') !== false)) {
                $discover_detail_page = $page;
                break;
            }
        }
    }
    
    $discover_detail_base_url = $discover_detail_page ? get_permalink($discover_detail_page->ID) : site_url('/discover-detail/');
    $discover_detail_base_url = rtrim($discover_detail_base_url, '/') . '/';
    
    // Récupérer les publications pour les lier
    $publications = get_posts(array(
        'post_type' => 'jamverse_post',
        'posts_per_page' => 3,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC'
    ));
    
    // Si pas de publications, créer des liens par défaut avec des IDs fictifs
    // (vous devrez créer ces publications dans WordPress Admin)
    if (empty($publications)) {
        // Utiliser des IDs par défaut (1, 2, 3) - à remplacer par de vrais IDs après création
        $default_post_ids = array(1, 2, 3);
    } else {
        $default_post_ids = array();
        foreach ($publications as $pub) {
            $default_post_ids[] = $pub->ID;
        }
        // Compléter avec des IDs par défaut si moins de 3 publications
        while (count($default_post_ids) < 3) {
            $default_post_ids[] = 1;
        }
    }
    ?>
    
    <!-- Images principales (liens vers les pages de détail) -->
    <div class="users-images-container">
        <div class="image-case">
            <a href="<?php echo esc_url($discover_detail_base_url . '?post_id=' . $default_post_ids[0]); ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/jonathanilunga.jpeg"
                     alt="jonathanilunga01" class="user-main-image">
            </a>
        </div>

        <div class="image-case">
            <a href="<?php echo esc_url($discover_detail_base_url . '?post_id=' . $default_post_ids[1]); ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/leadupont.jpeg"
                     alt="lea_dupont" class="user-main-image">
            </a>
        </div>

        <div class="image-case">
            <a href="<?php echo esc_url($discover_detail_base_url . '?post_id=' . $default_post_ids[2]); ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/benjavdck.jpeg"
                     alt="benjavdck" class="user-main-image">
            </a>
        </div>
    </div>
</main>

<?php get_footer(); ?>

