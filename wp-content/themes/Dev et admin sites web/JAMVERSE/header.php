<!DOCTYPE html>
<html <?php language_attributes(); ?>>
        <!-- footer -->


<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title><?php bloginfo('name'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header">
    <div class="header-container">

        <!-- LOGO -->
        <img src="<?php echo get_template_directory_uri(); ?>/Images/LOGO JAMVERSE.png" 
             alt="Jamverse Logo" 
             class="logo-img">

        <!-- MENU -->
        <nav class="nav-menu">
            <a href="<?php echo site_url('/'); ?>" class="nav-link">Accueil</a>
            <a href="<?php echo site_url('/discover'); ?>" class="nav-link">Discover</a>
            <a href="<?php echo site_url('/concours'); ?>" class="nav-link">Concours</a>
            <a href="<?php echo site_url('/evenements'); ?>" class="nav-link">Évènements</a>
            <a href="<?php echo site_url('/messagerie'); ?>" class="nav-link">Messagerie</a>
        </nav>

        <!-- ICÔNE DE PROFIL AVEC LOGIN / PROFILE -->
        <?php if ( is_user_logged_in() ) : ?>
            <?php
            // Chercher la page "Mon Profil" par son slug
            $mon_profil_page = get_page_by_path('mon-profil');
            
            // Si pas trouvé par slug, on cherche par template
            if (!$mon_profil_page) {
                $pages = get_pages(array(
                    'meta_key' => '_wp_page_template',
                    'meta_value' => 'template-mon-profil.php'
                ));
                if (!empty($pages)) {
                    $mon_profil_page = $pages[0];
                }
            }
            
            // Si toujours pas trouvé, on cherche par titre
            if (!$mon_profil_page) {
                $pages = get_pages(array(
                    'post_status' => 'publish'
                ));
                foreach ($pages as $page) {
                    if (stripos($page->post_title, 'mon profil') !== false || 
                        stripos($page->post_title, 'profil') !== false) {
                        $mon_profil_page = $page;
                        break;
                    }
                }
            }
            
            $mon_profil_url = $mon_profil_page ? get_permalink($mon_profil_page->ID) : site_url('/mon-profil/');
            ?>
            <!-- UTILISATEUR CONNECTÉ → page mon-profil -->
            <a href="<?php echo esc_url($mon_profil_url); ?>" class="profile-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2"/>
                    <path d="M6 21c0-3.314 2.686-6 6-6s6 2.686 6 6"
                          stroke="currentColor" stroke-width="2"/>
                </svg>
            </a>

        <?php else : ?>
            <?php
            // Chercher la page "Login" par son slug
            $login_page = get_page_by_path('login');
            
            // Si pas trouvé par slug, on cherche par template
            if (!$login_page) {
                $pages = get_pages(array(
                    'meta_key' => '_wp_page_template',
                    'meta_value' => 'template-login.php'
                ));
                if (!empty($pages)) {
                    $login_page = $pages[0];
                }
            }
            
            // Si toujours pas trouvé, on cherche par titre
            if (!$login_page) {
                $pages = get_pages(array(
                    'post_status' => 'publish'
                ));
                foreach ($pages as $page) {
                    if (stripos($page->post_title, 'login') !== false || 
                        stripos($page->post_title, 'connexion') !== false) {
                        $login_page = $page;
                        break;
                    }
                }
            }
            
            $login_url = $login_page ? get_permalink($login_page->ID) : wp_login_url();
            ?>
            <!-- UTILISATEUR NON CONNECTÉ → page login -->
            <a href="<?php echo esc_url($login_url); ?>" class="profile-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2"/>
                    <path d="M6 21c0-3.314 2.686-6 6-6s6 2.686 6 6"
                          stroke="currentColor" stroke-width="2"/>
                </svg>
            </a>

        <?php endif; ?>

    </div>
</header>

<main id="main-content">

