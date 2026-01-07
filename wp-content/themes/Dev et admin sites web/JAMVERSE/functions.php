<?php
/**
 * Theme Functions - Jamverse
 */

/**
 * Theme setup
 */
function theme_setup() {
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'theme_setup');

/**
 * Enqueue styles and scripts
 */
function theme_scripts() {
    wp_enqueue_style('theme-style', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0.0');
    wp_enqueue_script('theme-script', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true);
    
    // Enqueue login CSS if on login page
    if (is_page_template('template-login.php')) {
        wp_enqueue_style('login-style', get_template_directory_uri() . '/assets/css/login.css', array(), '1.0.0');
    }
    
    // Enqueue mon profil CSS if on mon profil page
    if (is_page_template('template-mon-profil.php')) {
        wp_enqueue_style('mon-profil-style', get_template_directory_uri() . '/assets/css/mon-profil.css', array(), '1.0.0');
    }
    
    // Enqueue politique CSS if on politique page
    if (is_page_template('template-politique-confidentialite.php')) {
        wp_enqueue_style('politique-style', get_template_directory_uri() . '/assets/css/politique.css', array(), '1.0.0');
    }
    
    // Enqueue concours mois CSS if on concours mois page
    if (is_page_template('template-concours-mois.php')) {
        wp_enqueue_style('concours-mois-style', get_template_directory_uri() . '/assets/css/concours-mois.css', array(), '1.0.0');
    }
}
add_action('wp_enqueue_scripts', 'theme_scripts');

/**
 * Handle user registration
 */
function handle_user_registration() {
    if (isset($_POST['register_submit']) && isset($_POST['register_nonce']) && wp_verify_nonce($_POST['register_nonce'], 'register_action')) {
        $username = sanitize_user($_POST['user_login']);
        $email = sanitize_email($_POST['user_email']);
        $password = $_POST['user_pass'];
        $password_confirm = $_POST['user_pass_confirm'];

        if ($password !== $password_confirm) {
            wp_redirect(home_url('/register?registration=error'));
            exit;
        }

        $user_id = wp_create_user($username, $password, $email);

        if (!is_wp_error($user_id)) {
            // Connexion automatique du nouvel utilisateur
            wp_set_current_user($user_id);
            wp_set_auth_cookie($user_id);
            
            // Redirection vers la page d'accueil
            wp_redirect(home_url('/'));
            exit;
        } else {
            wp_redirect(home_url('/register?registration=error'));
            exit;
        }
    }
}
add_action('template_redirect', 'handle_user_registration');

/**
 * Handle user login
 */
function handle_user_login() {
    if (isset($_POST['login_submit']) && isset($_POST['login_nonce']) && wp_verify_nonce($_POST['login_nonce'], 'login_action')) {
        $username = sanitize_user($_POST['log']);
        $password = $_POST['pwd'];
        $remember = isset($_POST['rememberme']) ? true : false;

        if (empty($username) || empty($password)) {
            wp_redirect(home_url('/login?login=empty'));
            exit;
        }

        $creds = array(
            'user_login'    => $username,
            'user_password' => $password,
            'remember'      => $remember
        );

        $user = wp_signon($creds, false);

        if (!is_wp_error($user)) {
            // Rediriger vers la page d'origine si spécifiée, sinon vers la page d'accueil
            $redirect_to = isset($_GET['redirect_to']) ? urldecode($_GET['redirect_to']) : (isset($_POST['redirect_to']) ? urldecode($_POST['redirect_to']) : home_url());
            wp_redirect($redirect_to);
            exit;
        } else {
            $redirect_to = isset($_GET['redirect_to']) ? '&redirect_to=' . urlencode($_GET['redirect_to']) : '';
            wp_redirect(home_url('/login?login=failed' . $redirect_to));
            exit;
        }
    }
}
add_action('template_redirect', 'handle_user_login');

/**
 * Redirect after login
 */
function redirect_after_login($redirect_to, $request, $user) {
    if (!is_wp_error($user)) {
        // Si un redirect_to est spécifié dans la requête, l'utiliser
        if (isset($_REQUEST['redirect_to']) && !empty($_REQUEST['redirect_to'])) {
            return urldecode($_REQUEST['redirect_to']);
        }
        return $redirect_to ? $redirect_to : home_url();
    }
    return $redirect_to;
}
add_filter('login_redirect', 'redirect_after_login', 10, 3);

/**
 * Register Custom Post Type for Jamverse Posts
 */
function jamverse_register_post_type() {
    $labels = array(
        'name'                  => 'Publications',
        'singular_name'         => 'Publication',
        'menu_name'             => 'Publications Jamverse',
        'name_admin_bar'        => 'Publication',
        'archives'              => 'Archives des Publications',
        'attributes'            => 'Attributs de la Publication',
        'parent_item_colon'     => 'Publication parente :',
        'all_items'             => 'Toutes les Publications',
        'add_new_item'          => 'Ajouter une nouvelle Publication',
        'add_new'               => 'Ajouter une nouvelle',
        'new_item'              => 'Nouvelle Publication',
        'edit_item'             => 'Modifier la Publication',
        'update_item'           => 'Mettre à jour la Publication',
        'view_item'             => 'Voir la Publication',
        'view_items'            => 'Voir les Publications',
        'search_items'          => 'Rechercher une Publication',
        'not_found'             => 'Aucune publication trouvée',
        'not_found_in_trash'    => 'Aucune publication trouvée dans la corbeille',
        'featured_image'        => 'Image de la publication',
        'set_featured_image'    => 'Définir l\'image de la publication',
        'remove_featured_image' => 'Supprimer l\'image de la publication',
        'use_featured_image'    => 'Utiliser comme image de la publication',
        'insert_into_item'      => 'Insérer dans la publication',
        'uploaded_to_this_item' => 'Téléversé sur cette publication',
        'items_list'            => 'Liste des publications',
        'items_list_navigation' => 'Navigation de la liste des publications',
        'filter_items_list'     => 'Filtrer la liste des publications',
    );
    
    $args = array(
        'label'                 => 'Publication',
        'description'           => 'Publications pour Jamverse',
        'labels'                => $labels,
        'supports'              => array('title', 'editor', 'author', 'comments', 'thumbnail'),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-format-video',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
    );
    
    register_post_type('jamverse_post', $args);
}
add_action('init', 'jamverse_register_post_type', 0);

/**
 * Add meta boxes for Jamverse Posts
 */
function jamverse_add_meta_boxes() {
    add_meta_box(
        'jamverse_post_meta',
        'Informations de la Publication',
        'jamverse_post_meta_callback',
        'jamverse_post',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'jamverse_add_meta_boxes');

/**
 * Meta box callback
 */
function jamverse_post_meta_callback($post) {
    wp_nonce_field('jamverse_post_meta_nonce', 'jamverse_post_meta_nonce');
    
    $genre = get_post_meta($post->ID, '_jamverse_genre', true);
    $duree = get_post_meta($post->ID, '_jamverse_duree', true);
    $image_principale = get_post_meta($post->ID, '_jamverse_image_principale', true);
    
    ?>
    <table class="form-table">
        <tr>
            <th><label for="jamverse_genre">Genre</label></th>
            <td><input type="text" id="jamverse_genre" name="jamverse_genre" value="<?php echo esc_attr($genre); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="jamverse_duree">Durée</label></th>
            <td><input type="text" id="jamverse_duree" name="jamverse_duree" value="<?php echo esc_attr($duree); ?>" class="regular-text" placeholder="Ex: 3:45" /></td>
        </tr>
        <tr>
            <th><label for="jamverse_image_principale">URL de l'image principale</label></th>
            <td>
                <input type="text" id="jamverse_image_principale" name="jamverse_image_principale" value="<?php echo esc_attr($image_principale); ?>" class="regular-text" />
                <p class="description">URL complète de l'image ou chemin relatif depuis le thème (ex: /Images/jonafeed1.jpeg)</p>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Save meta box data
 */
function jamverse_save_post_meta($post_id) {
    // Check nonce
    if (!isset($_POST['jamverse_post_meta_nonce']) || !wp_verify_nonce($_POST['jamverse_post_meta_nonce'], 'jamverse_post_meta_nonce')) {
        return;
    }
    
    // Check autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Check permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Save meta fields
    if (isset($_POST['jamverse_genre'])) {
        update_post_meta($post_id, '_jamverse_genre', sanitize_text_field($_POST['jamverse_genre']));
    }
    
    if (isset($_POST['jamverse_duree'])) {
        update_post_meta($post_id, '_jamverse_duree', sanitize_text_field($_POST['jamverse_duree']));
    }
    
    if (isset($_POST['jamverse_image_principale'])) {
        $image_url = esc_url_raw($_POST['jamverse_image_principale']);
        // Si c'est un chemin relatif, le convertir en URL complète
        if (strpos($image_url, 'http') !== 0) {
            $image_url = get_template_directory_uri() . $image_url;
        }
        update_post_meta($post_id, '_jamverse_image_principale', $image_url);
    }
}
add_action('save_post', 'jamverse_save_post_meta');

/**
 * AJAX: Like a comment
 */
function jamverse_like_comment() {
    // Verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'like_comment_nonce')) {
        wp_send_json_error(array('message' => 'Nonce invalide'));
        return;
    }
    
    // Check if user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Vous devez être connecté'));
        return;
    }
    
    $comment_id = isset($_POST['comment_id']) ? intval($_POST['comment_id']) : 0;
    if (!$comment_id) {
        wp_send_json_error(array('message' => 'ID de commentaire invalide'));
        return;
    }
    
    $user_id = get_current_user_id();
    $liked_by = get_comment_meta($comment_id, '_comment_liked_by', true);
    $liked_by = is_array($liked_by) ? $liked_by : array();
    
    $liked = in_array($user_id, $liked_by);
    
    if ($liked) {
        // Unlike
        $liked_by = array_diff($liked_by, array($user_id));
        $likes = max(0, intval(get_comment_meta($comment_id, '_comment_likes', true)) - 1);
    } else {
        // Like
        $liked_by[] = $user_id;
        $likes = intval(get_comment_meta($comment_id, '_comment_likes', true)) + 1;
    }
    
    update_comment_meta($comment_id, '_comment_liked_by', $liked_by);
    update_comment_meta($comment_id, '_comment_likes', $likes);
    
    wp_send_json_success(array(
        'liked' => !$liked,
        'likes' => $likes
    ));
}
add_action('wp_ajax_like_comment', 'jamverse_like_comment');

/**
 * AJAX: Report a comment
 */
function jamverse_report_comment() {
    // Verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'report_comment_nonce')) {
        wp_send_json_error(array('message' => 'Nonce invalide'));
        return;
    }
    
    // Check if user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Vous devez être connecté'));
        return;
    }
    
    $comment_id = isset($_POST['comment_id']) ? intval($_POST['comment_id']) : 0;
    if (!$comment_id) {
        wp_send_json_error(array('message' => 'ID de commentaire invalide'));
        return;
    }
    
    $user_id = get_current_user_id();
    $reported_by = get_comment_meta($comment_id, '_comment_reported_by', true);
    $reported_by = is_array($reported_by) ? $reported_by : array();
    
    // Check if already reported by this user
    if (in_array($user_id, $reported_by)) {
        wp_send_json_error(array('message' => 'Vous avez déjà signalé ce commentaire'));
        return;
    }
    
    // Add report
    $reported_by[] = $user_id;
    update_comment_meta($comment_id, '_comment_reported_by', $reported_by);
    update_comment_meta($comment_id, '_comment_reported', true);
    
    // Optionally, notify admin
    $comment = get_comment($comment_id);
    if ($comment) {
        $admin_email = get_option('admin_email');
        $subject = 'Commentaire signalé sur Jamverse';
        $message = "Un commentaire a été signalé comme inapproprié.\n\n";
        $message .= "Commentaire ID: {$comment_id}\n";
        $message .= "Auteur: {$comment->comment_author}\n";
        $message .= "Contenu: {$comment->comment_content}\n";
        $message .= "Signalé par: " . wp_get_current_user()->user_login . "\n";
        wp_mail($admin_email, $subject, $message);
    }
    
    wp_send_json_success(array('message' => 'Commentaire signalé avec succès'));
}
add_action('wp_ajax_report_comment', 'jamverse_report_comment');

/**
 * AJAX: Add a comment (supports replies via parent_id)
 */
function jamverse_add_comment() {
    // Verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'add_comment_nonce')) {
        wp_send_json_error(array('message' => 'Nonce invalide'));
        return;
    }
    
    // Check if user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Vous devez être connecté'));
        return;
    }
    
    $post_id      = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    $comment_text = isset($_POST['comment']) ? trim($_POST['comment']) : '';
    $parent_id    = isset($_POST['parent_id']) ? intval($_POST['parent_id']) : 0;
    
    if (!$post_id) {
        wp_send_json_error(array('message' => 'ID de publication invalide'));
        return;
    }
    
    if (empty($comment_text)) {
        wp_send_json_error(array('message' => 'Le commentaire ne peut pas être vide'));
        return;
    }
    
    $user = wp_get_current_user();

    // If replying to a comment, ensure the parent comment exists and belongs to the same post
    if ($parent_id) {
        $parent_comment = get_comment($parent_id);
        if (
            !$parent_comment ||
            intval($parent_comment->comment_post_ID) !== $post_id
        ) {
            wp_send_json_error(array('message' => 'Commentaire parent invalide'));
            return;
        }
    }
    
    $comment_data = array(
        'comment_post_ID'      => $post_id,
        'comment_author'       => $user->display_name,
        'comment_author_email' => $user->user_email,
        'comment_author_url'   => '',
        'comment_content'      => sanitize_textarea_field($comment_text),
        'comment_type'         => 'comment',
        'comment_parent'       => $parent_id,
        'user_id'              => $user->ID,
        'comment_approved'     => 1, // Auto-approve for logged in users
    );
    
    $comment_id = wp_insert_comment($comment_data);
    
    if ($comment_id) {
        // Initialize likes
        update_comment_meta($comment_id, '_comment_likes', 0);
        update_comment_meta($comment_id, '_comment_liked_by', array());
        
        wp_send_json_success(array('message' => 'Commentaire ajouté avec succès', 'comment_id' => $comment_id));
    } else {
        wp_send_json_error(array('message' => 'Erreur lors de l\'ajout du commentaire'));
    }
}
add_action('wp_ajax_add_comment', 'jamverse_add_comment');

/**
 * AJAX: Delete a comment (admin or post author only)
 */
function jamverse_delete_comment() {
    // Verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'delete_comment_nonce')) {
        wp_send_json_error(array('message' => 'Nonce invalide'));
        return;
    }

    // Check if user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Vous devez être connecté'));
        return;
    }

    $comment_id = isset($_POST['comment_id']) ? intval($_POST['comment_id']) : 0;
    if (!$comment_id) {
        wp_send_json_error(array('message' => 'ID de commentaire invalide'));
        return;
    }

    $comment = get_comment($comment_id);
    if (!$comment) {
        wp_send_json_error(array('message' => 'Commentaire introuvable'));
        return;
    }

    $post = get_post($comment->comment_post_ID);
    if (!$post) {
        wp_send_json_error(array('message' => 'Publication associée introuvable'));
        return;
    }

    $current_user_id = get_current_user_id();

    // Autoriser uniquement les admins/modérateurs ou l'auteur du post
    $can_delete = current_user_can('moderate_comments') || ($current_user_id === intval($post->post_author));

    if (!$can_delete) {
        wp_send_json_error(array('message' => 'Vous n\'avez pas la permission de supprimer ce commentaire'));
        return;
    }

    $deleted = wp_delete_comment($comment_id, true);

    if ($deleted) {
        wp_send_json_success(array('message' => 'Commentaire supprimé avec succès'));
    } else {
        wp_send_json_error(array('message' => 'Erreur lors de la suppression du commentaire'));
    }
}
add_action('wp_ajax_delete_comment', 'jamverse_delete_comment');

/**
 * Enable comments for jamverse_post
 */
function jamverse_enable_comments($post_types) {
    $post_types[] = 'jamverse_post';
    return $post_types;
}
add_filter('pre_option_default_comments_page', '__return_empty_string');
add_filter('option_default_comments_page', '__return_empty_string');

/**
 * Increase upload file size limit for Cover Challenge
 */
function jamverse_upload_size_limit($bytes) {
    return 209715200; // 200 MB
}
add_filter('upload_size_limit', 'jamverse_upload_size_limit');

/**
 * Add allowed file types for Cover Challenge
 */
function jamverse_upload_mimes($mimes) {
    $mimes['mp3'] = 'audio/mpeg';
    $mimes['wav'] = 'audio/wav';
    $mimes['mp4'] = 'video/mp4';
    $mimes['m4a'] = 'audio/mp4';
    return $mimes;
}
add_filter('upload_mimes', 'jamverse_upload_mimes');

/**
 * Validate Cover Challenge file upload
 */
function jamverse_validate_cover_file($file) {
    // Vérifier la taille (200 Mo max)
    if ($file['size'] > 209715200) {
        $file['error'] = 'Le fichier est trop volumineux. Taille maximale: 200 Mo';
        return $file;
    }
    
    // Vérifier le type de fichier
    $allowed_types = array('audio/mpeg', 'audio/wav', 'video/mp4', 'audio/mp4', 'image/jpeg', 'image/png', 'image/gif');
    $file_type = wp_check_filetype($file['name']);
    
    if (!in_array($file['type'], $allowed_types) && !in_array($file_type['type'], $allowed_types)) {
        $file['error'] = 'Type de fichier non autorisé. Formats acceptés: MP3, WAV, MP4, images';
        return $file;
    }
    
    return $file;
}
add_filter('wp_handle_upload_prefilter', 'jamverse_validate_cover_file');

/**
 * AJAX: Send private message between users
 */
function jamverse_send_private_message() {
    // Verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'send_private_message_nonce')) {
        wp_send_json_error(array('message' => 'Nonce invalide'));
        return;
    }

    // Check if user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Vous devez être connecté pour envoyer un message.'));
        return;
    }

    $recipient_username = isset($_POST['recipient']) ? sanitize_user(wp_unslash($_POST['recipient'])) : '';
    $message_text       = isset($_POST['message']) ? trim(wp_unslash($_POST['message'])) : '';

    if (empty($recipient_username) || empty($message_text)) {
        wp_send_json_error(array('message' => 'Destinataire ou message manquant.'));
        return;
    }

    $recipient = get_user_by('login', $recipient_username);
    if (!$recipient) {
        wp_send_json_error(array('message' => 'Destinataire introuvable.'));
        return;
    }

    $sender = wp_get_current_user();

    $comment_data = array(
        'comment_post_ID'      => 0,
        'comment_author'       => $sender->display_name,
        'comment_author_email' => $sender->user_email,
        'comment_author_url'   => '',
        'comment_content'      => sanitize_textarea_field($message_text),
        'comment_type'         => 'private_message',
        'comment_parent'       => 0,
        'user_id'              => $sender->ID,
        'comment_approved'     => 1,
    );

    $comment_id = wp_insert_comment($comment_data);

    if ($comment_id) {
        // Stocker les métadonnées sur le message privé
        update_comment_meta($comment_id, '_pm_sender_id', $sender->ID);
        update_comment_meta($comment_id, '_pm_sender_username', $sender->user_login);
        update_comment_meta($comment_id, '_pm_recipient_id', $recipient->ID);
        update_comment_meta($comment_id, '_pm_recipient_username', $recipient->user_login);

        wp_send_json_success(array(
            'message'     => 'Message envoyé avec succès.',
            'comment_id'  => $comment_id,
            'sender'      => $sender->user_login,
            'recipient'   => $recipient->user_login,
        ));
    } else {
        wp_send_json_error(array('message' => 'Erreur lors de l\'envoi du message.'));
    }
}
add_action('wp_ajax_send_private_message', 'jamverse_send_private_message');

/**
 * AJAX: Vote for a contest participant
 */
function jamverse_vote_participant() {
    // Verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'vote_participant_nonce')) {
        wp_send_json_error(array('message' => 'Nonce invalide'));
        return;
    }

    // Check if user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Vous devez être connecté pour voter'));
        return;
    }

    $participant_id = isset($_POST['participant_id']) ? intval($_POST['participant_id']) : 0;
    if (!$participant_id) {
        wp_send_json_error(array('message' => 'ID de participant invalide'));
        return;
    }

    $user_id = get_current_user_id();
    
    // Vérifier si l'utilisateur a déjà voté
    $user_vote = get_user_meta($user_id, '_cover_challenge_vote', true);
    if ($user_vote) {
        wp_send_json_error(array('message' => 'Vous avez déjà voté pour un participant'));
        return;
    }

    // Vérifier que le participant existe et fait partie du Cover Challenge
    $participant = get_post($participant_id);
    if (!$participant || $participant->post_type !== 'jamverse_post') {
        wp_send_json_error(array('message' => 'Participant introuvable'));
        return;
    }

    $is_cover_challenge = get_post_meta($participant_id, '_cover_challenge', true);
    if (!$is_cover_challenge) {
        wp_send_json_error(array('message' => 'Ce participant ne fait pas partie du concours'));
        return;
    }

    // Enregistrer le vote
    $current_votes = get_post_meta($participant_id, '_cover_challenge_votes', true);
    $current_votes = $current_votes ? intval($current_votes) : 0;
    $new_votes = $current_votes + 1;
    
    update_post_meta($participant_id, '_cover_challenge_votes', $new_votes);
    update_user_meta($user_id, '_cover_challenge_vote', $participant_id);

    wp_send_json_success(array(
        'message' => 'Vote enregistré avec succès',
        'votes' => $new_votes,
        'participant_id' => $participant_id
    ));
}
add_action('wp_ajax_vote_participant', 'jamverse_vote_participant');

/**
 * AJAX: Get contest participants with votes
 */
function jamverse_get_contest_participants() {
    $participants = get_posts(array(
        'post_type' => 'jamverse_post',
        'meta_query' => array(
            array(
                'key' => '_cover_challenge',
                'value' => true,
                'compare' => '='
            )
        ),
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'meta_value_num',
        'meta_key' => '_cover_challenge_votes',
        'order' => 'DESC'
    ));

    $participants_data = array();
    $current_user_id = is_user_logged_in() ? get_current_user_id() : 0;
    $user_vote = $current_user_id ? get_user_meta($current_user_id, '_cover_challenge_vote', true) : false;

    foreach ($participants as $participant) {
        $author = get_userdata($participant->post_author);
        $author_username = $author ? $author->user_login : '';
        
        // Déterminer la photo de profil
        $participant_photo = get_template_directory_uri() . "/Images/photodeprofiljona.jpeg";
        if ($author_username === 'lea_dupont') {
            $participant_photo = get_template_directory_uri() . "/Images/photodeprofillea.jpeg";
        } elseif ($author_username === 'benjavdck') {
            $participant_photo = get_template_directory_uri() . "/Images/photodeprofilbenja.jpeg";
        }

        $votes = get_post_meta($participant->ID, '_cover_challenge_votes', true);
        $votes = $votes ? intval($votes) : 0;

        $participants_data[] = array(
            'id' => $participant->ID,
            'title' => $participant->post_title,
            'author' => $author_username,
            'author_id' => $participant->post_author,
            'photo' => $participant_photo,
            'votes' => $votes,
            'is_current_user' => ($current_user_id && $participant->post_author == $current_user_id)
        );
    }

    // Trier par votes décroissants
    usort($participants_data, function($a, $b) {
        return $b['votes'] - $a['votes'];
    });

    wp_send_json_success(array(
        'participants' => $participants_data,
        'user_has_voted' => $user_vote ? true : false,
        'user_voted_for' => $user_vote ? intval($user_vote) : null
    ));
}
add_action('wp_ajax_get_contest_participants', 'jamverse_get_contest_participants');
add_action('wp_ajax_nopriv_get_contest_participants', 'jamverse_get_contest_participants');

/**
 * Require user login for protected pages
 * Redirects to login page if user is not logged in
 */
function jamverse_require_login() {
    if (!is_user_logged_in()) {
        // Chercher la page de login
        $login_page = get_page_by_path('login');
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
        $current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        
        // Rediriger vers la page de login avec le paramètre redirect
        wp_redirect(add_query_arg('redirect_to', urlencode($current_url), $login_url));
        exit;
    }
}
