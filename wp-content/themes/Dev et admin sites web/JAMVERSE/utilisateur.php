<?php
/*
Template Name: Utilisateur Jamverse
*/
get_header();

// Vérifier que l'utilisateur est connecté
jamverse_require_login();

$username = isset($_GET['user']) ? sanitize_text_field($_GET['user']) : '';

if (!$username) {
    echo "<main class='profil-content'><h2>Aucun utilisateur sélectionné.</h2></main>";
    get_footer();
    exit;
}

$user = get_user_by('login', $username);

if (!$user) {
    echo "<main class='profil-content'><h2>Utilisateur introuvable.</h2></main>";
    get_footer();
    exit;
}

// Déterminer la photo de profil selon l'utilisateur
$photo_profil = get_template_directory_uri() . "/Images/photodeprofiljona.jpeg";
if ($username === 'lea_dupont') {
    $photo_profil = get_template_directory_uri() . "/Images/photodeprofillea.jpeg";
} elseif ($username === 'benjavdck') {
    $photo_profil = get_template_directory_uri() . "/Images/photodeprofilbenja.jpeg";
}

// Déterminer les images de la galerie selon l'utilisateur
$gallery_images = array();
if ($username === 'jonathanilunga01') {
    $gallery_images = array(
        get_template_directory_uri() . "/Images/jonafeed1.jpeg",
        get_template_directory_uri() . "/Images/jonafeed2.jpeg",
        get_template_directory_uri() . "/Images/jonafeed3.jpeg"
    );
} elseif ($username === 'lea_dupont') {
    // Ajoutez ici les images pour lea_dupont si vous en avez
    $gallery_images = array(
        get_template_directory_uri() . "/Images/leadupont.jpeg"
    );
} elseif ($username === 'benjavdck') {
    // Ajoutez ici les images pour benjavdck si vous en avez
    $gallery_images = array(
        get_template_directory_uri() . "/Images/benjavdck.jpeg"
    );
}
?>

<main class="profil-content">
    <div class="profil-card">
        <div class="profil-header">
            <div class="profile-circle-background"></div>

            <img src="<?php echo esc_url($photo_profil); ?>"
                 alt="<?php echo esc_attr($username); ?>"
                 class="profile-picture">
        </div>
        
        <h1 class="profile-username"><?php echo esc_html($username); ?></h1>

        <p class="profile-bio">
            Ceci est la bio de <?php echo esc_html($username); ?>.
        </p>
        
        <div class="profile-stats">
            <div class="stat-item">
                <span class="stat-label">Abonnés</span>
                <span class="stat-number">150</span>
            </div>
            <div class="stat-item">
                <span class="stat-label">Abonnements</span>
                <span class="stat-number">300</span>
            </div>
        </div>
    </div>

    <!-- Galerie -->
    <?php if (!empty($gallery_images)) : ?>
    <div class="gallery-card">
        <div class="gallery-images">
            <?php foreach ($gallery_images as $image_url) : ?>
            <div class="gallery-image-wrapper">
                <img src="<?php echo esc_url($image_url); ?>" 
                     alt="<?php echo esc_attr($username); ?>" 
                     class="gallery-image">
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</main>

<?php get_footer(); ?>

