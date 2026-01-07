<?php
/*
Template Name: Cover Challenge Jamverse
*/
get_header();

// Traitement du formulaire de soumission - a vérifier 
$submission_success = false;
$submission_error = '';

if (isset($_POST['submit_cover_challenge']) && wp_verify_nonce($_POST['cover_challenge_nonce'], 'cover_challenge_submit')) {
    // Vérifier que l'utilisateur est connecté
    if (!is_user_logged_in()) {
        $submission_error = 'Vous devez être connecté pour participer au concours.';
    } else {
        $title = isset($_POST['publication_title']) ? sanitize_text_field($_POST['publication_title']) : '';
        $description = isset($_POST['publication_description']) ? sanitize_textarea_field($_POST['publication_description']) : '';
        
        if (empty($title)) {
            $submission_error = 'Le titre de la publication est requis.';
        } elseif (!isset($_FILES['cover_file']) || $_FILES['cover_file']['error'] !== UPLOAD_ERR_OK) {
            $submission_error = 'Veuillez télécharger un fichier.';
        } else {
            // Traitement du fichier uploadé
            require_once(ABSPATH . 'wp-admin/includes/file.php');
            require_once(ABSPATH . 'wp-admin/includes/media.php');
            require_once(ABSPATH . 'wp-admin/includes/image.php');
            
            $upload_overrides = array('test_form' => false);
            $uploaded_file = wp_handle_upload($_FILES['cover_file'], $upload_overrides);
            
            if ($uploaded_file && !isset($uploaded_file['error'])) {
                // Créer une publication dans le Custom Post Type
                $post_data = array(
                    'post_title'    => $title,
                    'post_content'  => $description,
                    'post_status'   => 'pending', // En attente de modération
                    'post_type'     => 'jamverse_post',
                    'post_author'   => get_current_user_id(),
                );
                
                $post_id = wp_insert_post($post_data);
                
                if ($post_id && !is_wp_error($post_id)) {
                    // Attacher le fichier à la publication
                    $attachment = array(
                        'post_mime_type' => $uploaded_file['type'],
                        'post_title'     => sanitize_file_name(basename($uploaded_file['file'])),
                        'post_content'   => '',
                        'post_status'    => 'inherit'
                    );
                    
                    $attach_id = wp_insert_attachment($attachment, $uploaded_file['file'], $post_id);
                    
                    if (!is_wp_error($attach_id)) {
                        $attach_data = wp_generate_attachment_metadata($attach_id, $uploaded_file['file']);
                        wp_update_attachment_metadata($attach_id, $attach_data);
                        
                        // Ajouter meta pour indiquer que c'est une participation au Cover Challenge
                        update_post_meta($post_id, '_cover_challenge', true);
                        update_post_meta($post_id, '_cover_challenge_file', $attach_id);
                        
                        $submission_success = true;
                    } else {
                        $submission_error = 'Erreur lors de l\'attachement du fichier.';
                    }
                } else {
                    $submission_error = 'Erreur lors de la création de la publication.';
                }
            } else {
                $submission_error = isset($uploaded_file['error']) ? $uploaded_file['error'] : 'Erreur lors du téléchargement du fichier.';
            }
        }
    }
}

// Récupérer les participants (publications du Cover Challenge)
$participants = get_posts(array(
    'post_type' => 'jamverse_post',
    'meta_key' => '_cover_challenge',
    'meta_value' => true,
    'posts_per_page' => 10,
    'post_status' => 'publish',
    'orderby' => 'date',
    'order' => 'DESC'
));

$participants_count = count($participants);
?>

<main class="cover-challenge-content">
    <!-- Titre -->
    <h1 class="cover-challenge-title">Cover challenge</h1>

    <?php if ($submission_success) : ?>
        <div class="submission-success" style="background: #4CAF50; color: white; padding: 15px; margin: 20px 0; border-radius: 5px; text-align: center;">
            <p>Votre participation a été soumise avec succès ! Elle sera examinée avant publication.</p>
        </div>
    <?php endif; ?>

    <?php if ($submission_error) : ?>
        <div class="submission-error" style="background: #f44336; color: white; padding: 15px; margin: 20px 0; border-radius: 5px; text-align: center;">
            <p><?php echo esc_html($submission_error); ?></p>
        </div>
    <?php endif; ?>

    <!-- Contenu principal en deux colonnes -->
    <div class="cover-challenge-main">
        <!-- Colonne gauche -->
        <div class="cover-challenge-left">
            <!-- Carte Description -->
            <div class="cover-card">
                <h2 class="cover-card-subtitle">Description:</h2>
                <p class="cover-card-text">
                    Le Cover Challenge consiste à reprendre une chanson connue en y apportant sa touche personnelle. Chaque participant réinterprète le titre dans son propre style — pop, rap, acoustique, piano, version lente, ou toute autre vibe créative. C'est un défi artistique qui met en valeur l'originalité, le talent et la diversité des styles.
                    <span class="sparkle-icons">✨✨</span>
                </p>
            </div>

            <!-- Carte Explications -->
            <div class="cover-card">
                <h2 class="cover-card-title">Explications</h2>
                
                <h3 class="cover-card-subtitle">Objectif</h3>
                <p class="cover-card-text">
                    Montrez votre flow et vos compétences en rap. Ce concours met en avant votre créativité et votre capacité à captiver un public.
                </p>

                <h3 class="cover-card-subtitle">Règles</h3>
                <ul class="cover-card-list">
                    <li>Durée maximale: 3 minutes</li>
                    <li>Contenu original uniquement</li>
                    <li>Format audio: MP3 ou WAV</li>
                    <li>Une seule soumission par artiste</li>
                </ul>

                <h3 class="cover-card-subtitle">Critères de jugement</h3>
                <ul class="cover-card-list">
                    <li>Technique et flow (40%)</li>
                    <li>Originalité (30%)</li>
                    <li>Impact et émotion (30%)</li>
                </ul>
            </div>
        </div>

        <!-- Colonne droite - Formulaire -->
        <div class="cover-challenge-right">
            <div class="cover-submission-card">
                <form method="post" enctype="multipart/form-data" action="">
                    <?php wp_nonce_field('cover_challenge_submit', 'cover_challenge_nonce'); ?>
                    
                    <!-- Zone de téléchargement -->
                    <div class="upload-section">
                        <div class="upload-icon-wrapper">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" stroke="currentColor" stroke-width="2"/>
                                <polyline points="17 8 12 3 7 8" stroke="currentColor" stroke-width="2"/>
                                <line x1="12" y1="3" x2="12" y2="15" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </div>
                        <label for="file-upload" class="upload-label">
                            <span class="upload-text">Télécharger votre morceau</span>
                            <input type="file" id="file-upload" name="cover_file" accept="video/*,image/*,.mp3,.wav,.mp4" class="file-input" required>
                        </label>
                        <p class="upload-hint">MP3/WAV/MP4, max 200 Mo</p>
                        <p class="upload-hint" id="file-name" style="margin-top: 10px; font-weight: bold; display: none;"></p>
                    </div>

                    <!-- Champ titre -->
                    <div class="form-field">
                        <label for="publication-title" class="form-label">Titre de la publication</label>
                        <input type="text" id="publication-title" name="publication_title" class="form-input" placeholder="Entrez le titre de votre publication" required>
                    </div>

                    <!-- Champ description -->
                    <div class="form-field">
                        <label for="publication-description" class="form-label">Description (optionnel)</label>
                        <textarea id="publication-description" name="publication_description" class="form-textarea" rows="6" placeholder="Décrivez votre participation..."></textarea>
                    </div>

                    <!-- Bouton soumettre -->
                    <button type="submit" name="submit_cover_challenge" class="submit-button">SOUMETTRE MA PARTICIPATION</button>

                    <!-- Disclaimer -->
                    <p class="disclaimer-text">EN PARTICIPANT, VOUS ACCEPTEZ LES RÈGLES DU CONCOURS</p>
                </form>
            </div>
        </div>
    </div>

    <!-- Section Participants -->
    <div class="participants-section">
        <h2 class="participants-title">PARTICIPANTS (<?php echo $participants_count; ?>)</h2>
        <div class="participants-avatars">
            <?php if (!empty($participants)) : ?>
                <?php foreach ($participants as $participant) : 
                    $author = get_userdata($participant->post_author);
                    $author_username = $author ? $author->user_login : '';
                    
                    // Déterminer la photo de profil
                    $participant_photo = get_template_directory_uri() . "/Images/photodeprofiljona.jpeg";
                    if ($author_username === 'lea_dupont') {
                        $participant_photo = get_template_directory_uri() . "/Images/photodeprofillea.jpeg";
                    } elseif ($author_username === 'benjavdck') {
                        $participant_photo = get_template_directory_uri() . "/Images/photodeprofilbenja.jpeg";
                    }
                ?>
                <div class="participant-avatar-wrapper">
                    <img src="<?php echo esc_url($participant_photo); ?>" alt="<?php echo esc_attr($author_username); ?>" class="participant-avatar">
                </div>
                <?php endforeach; ?>
            <?php else : ?>
                <!-- Participants par défaut si aucun participant -->
                <div class="participant-avatar-wrapper">
                    <img src="<?php echo get_template_directory_uri(); ?>/Images/photodeprofilbenja.jpeg" alt="Participant 1" class="participant-avatar">
                </div>
                <div class="participant-avatar-wrapper">
                    <img src="<?php echo get_template_directory_uri(); ?>/Images/photodeprofiljona.jpeg" alt="Participant 2" class="participant-avatar">
                </div>
                <div class="participant-avatar-wrapper">
                    <img src="<?php echo get_template_directory_uri(); ?>/Images/photodeprofillea.jpeg" alt="Participant 3" class="participant-avatar">
                </div>
            <?php endif; ?>
        </div>
        <button class="voir-plus-button">VOIR PLUS</button>
    </div>
</main>

<script>
// Afficher le nom du fichier sélectionné
document.addEventListener('DOMContentLoaded', function() {
    var fileInput = document.getElementById('file-upload');
    var fileNameDisplay = document.getElementById('file-name');
    
    if (fileInput && fileNameDisplay) {
        fileInput.addEventListener('change', function(e) {
            if (this.files && this.files.length > 0) {
                fileNameDisplay.textContent = 'Fichier sélectionné: ' + this.files[0].name;
                fileNameDisplay.style.display = 'block';
                
                // Vérifier la taille du fichier (200 Mo max)
                var fileSize = this.files[0].size / 1024 / 1024; // Taille en Mo
                if (fileSize > 200) {
                    alert('Le fichier est trop volumineux. Taille maximale: 200 Mo');
                    this.value = '';
                    fileNameDisplay.style.display = 'none';
                }
            } else {
                fileNameDisplay.style.display = 'none';
            }
        });
    }
});
</script>

<?php get_footer(); ?>