<?php
/*
Template Name: Mon Profil Jamverse
*/
get_header();

// Vérifier que l'utilisateur est connecté
if (!is_user_logged_in()) {
    jamverse_require_login();
    exit;
}

$current_user = wp_get_current_user();
$user_id = $current_user->ID;
$username = $current_user->user_login;

// Déterminer la photo de profil
$photo_profil = get_template_directory_uri() . "/Images/photodeprofiljona.jpeg";
if ($username === 'lea_dupont') {
    $photo_profil = get_template_directory_uri() . "/Images/photodeprofillea.jpeg";
} elseif ($username === 'benjavdck') {
    $photo_profil = get_template_directory_uri() . "/Images/photodeprofilbenja.jpeg";
}

// Récupérer les publications de l'utilisateur
$user_posts = get_posts(array(
    'post_type' => 'jamverse_post',
    'author' => $user_id,
    'posts_per_page' => 6,
    'post_status' => 'publish',
    'orderby' => 'date',
    'order' => 'DESC'
));

// Récupérer les statistiques (pour l'instant statiques, à remplacer par des vraies stats)
$abonnes = 189;
$abonnements = 177;
?>

<main class="mon-profil-content">
    <div class="profil-header-section">
        <h1 class="profil-main-title">
            Mon profil
            <a href="#" class="settings-icon" title="Paramètres">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" stroke="currentColor" stroke-width="2"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z" stroke="currentColor" stroke-width="2"/>
                </svg>
            </a>
        </h1>

        <div class="profil-info-container">
            <div class="profil-picture-wrapper">
                <img src="<?php echo esc_url($photo_profil); ?>" alt="<?php echo esc_attr($username); ?>" class="profil-picture">
            </div>

            <div class="profil-stats-container">
                <div class="stat-item">
                    <span class="stat-label">Abonnés</span>
                    <span class="stat-number"><?php echo $abonnes; ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Abonnements</span>
                    <span class="stat-number"><?php echo $abonnements; ?></span>
                </div>
            </div>
        </div>

        <div class="profil-actions-container">
            <button class="profil-action-btn" onclick="editBiography()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" stroke="currentColor" stroke-width="2"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" stroke="currentColor" stroke-width="2"/>
                </svg>
                Modifier ma biographie
            </button>

            <button class="profil-action-btn" onclick="newPublication()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor" stroke-width="2"/>
                    <path d="M12 8v8M8 12h8" stroke="currentColor" stroke-width="2"/>
                </svg>
                Nouvelle publication
            </button>
        </div>
    </div>

    <!-- Grille de publications -->
    <div class="profil-posts-grid">
        <?php if (!empty($user_posts)) : ?>
            <?php foreach ($user_posts as $post) : 
                $image_principale = get_post_meta($post->ID, '_jamverse_image_principale', true);
                if (!$image_principale) {
                    $image_principale = get_the_post_thumbnail_url($post->ID, 'medium');
                }
                if (!$image_principale) {
                    $image_principale = get_template_directory_uri() . "/Images/jonafeed1.jpeg";
                } else {
                    if (strpos($image_principale, 'http') !== 0 && strpos($image_principale, '//') !== 0) {
                        if (strpos($image_principale, '/') === 0) {
                            $image_principale = get_template_directory_uri() . $image_principale;
                        } else {
                            $image_principale = get_template_directory_uri() . "/" . $image_principale;
                        }
                    }
                }
            ?>
                <div class="profil-post-item">
                    <a href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                        <img src="<?php echo esc_url($image_principale); ?>" alt="<?php echo esc_attr($post->post_title); ?>" class="profil-post-image">
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <!-- Images par défaut si aucune publication -->
            <div class="profil-post-item">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/jonafeed1.jpeg" alt="Publication" class="profil-post-image">
            </div>
            <div class="profil-post-item">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/jonafeed2.jpeg" alt="Publication" class="profil-post-image">
            </div>
            <div class="profil-post-item">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/jonafeed3.jpeg" alt="Publication" class="profil-post-image">
            </div>
            <div class="profil-post-item">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/jonathanilunga.jpeg" alt="Publication" class="profil-post-image">
            </div>
            <div class="profil-post-item">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/leadupont.jpeg" alt="Publication" class="profil-post-image">
            </div>
            <div class="profil-post-item">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/benjavdck.jpeg" alt="Publication" class="profil-post-image">
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
function editBiography() {
    // Fonction pour modifier la biographie
    alert('Fonctionnalité de modification de biographie à venir');
}

function newPublication() {
    // Rediriger vers la page de création de publication
    window.location.href = '<?php echo admin_url('post-new.php?post_type=jamverse_post'); ?>';
}
</script>

<?php get_footer(); ?>

