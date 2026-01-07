<?php
/*
Template Name: Discover Detail Jamverse
*/
get_header();

// Vérifier que l'utilisateur est connecté
jamverse_require_login();

// Récupérer l'ID de la publication depuis l'URL
$post_id = isset($_GET['post_id']) ? intval($_GET['post_id']) : 0;

if (!$post_id) {
    // Si pas d'ID, chercher la première publication disponible
    $posts = get_posts(array(
        'post_type' => 'jamverse_post',
        'posts_per_page' => 1,
        'post_status' => 'publish'
    ));
    if (!empty($posts)) {
        $post_id = $posts[0]->ID;
    }
}

if (!$post_id) {
    echo "<main class='discover2-content'><h2>Publication introuvable.</h2></main>";
    get_footer();
    exit;
}

$post = get_post($post_id);
if (!$post || $post->post_status !== 'publish') {
    echo "<main class='discover2-content'><h2>Publication introuvable.</h2></main>";
    get_footer();
    exit;
}

// Récupérer les métadonnées
$genre = get_post_meta($post_id, '_jamverse_genre', true);
$duree = get_post_meta($post_id, '_jamverse_duree', true);
$image_principale = get_post_meta($post_id, '_jamverse_image_principale', true);
if (!$image_principale) {
    // Si pas d'image définie, utiliser l'image à la une ou une image par défaut
    $image_principale = get_the_post_thumbnail_url($post_id, 'large');
    if (!$image_principale) {
        $image_principale = get_template_directory_uri() . "/Images/jonafeed1.jpeg";
    }
} else {
    // Si c'est un chemin relatif, le convertir en URL complète
    if (strpos($image_principale, 'http') !== 0 && strpos($image_principale, '//') !== 0) {
        if (strpos($image_principale, '/') === 0) {
            $image_principale = get_template_directory_uri() . $image_principale;
        } else {
            $image_principale = get_template_directory_uri() . "/" . $image_principale;
        }
    }
}

// Récupérer l'auteur
$author = get_userdata($post->post_author);
$author_username = $author ? $author->user_login : '';

// Déterminer la photo de profil de l'auteur
$author_photo = get_template_directory_uri() . "/Images/photodeprofiljona.jpeg";
if ($author_username === 'lea_dupont') {
    $author_photo = get_template_directory_uri() . "/Images/photodeprofillea.jpeg";
} elseif ($author_username === 'benjavdck') {
    $author_photo = get_template_directory_uri() . "/Images/photodeprofilbenja.jpeg";
}

// Chercher la page Utilisateur
$utilisateur_page = get_page_by_path('utilisateur');
if (!$utilisateur_page) {
    $pages = get_pages(array(
        'meta_key' => '_wp_page_template',
        'meta_value' => 'template-utilisateur.php'
    ));
    if (!empty($pages)) {
        $utilisateur_page = $pages[0];
    }
}
$utilisateur_base_url = $utilisateur_page ? get_permalink($utilisateur_page->ID) : site_url('/utilisateur/');
$utilisateur_base_url = rtrim($utilisateur_base_url, '/') . '/';
?>

<main class="discover2-content">
    <h1 class="discover2-title">Discover</h1>
    <p class="discover2-breadcrumb">Discover > <?php echo esc_html($post->post_title); ?></p>
    
    <div class="discover2-layout">
        <!-- Section gauche -->
        <div class="discover2-left">
            <!-- Bouton utilisateur -->
            <?php if ($author_username) : ?>
            <a href="<?php echo esc_url($utilisateur_base_url . '?user=' . urlencode($author_username)); ?>" class="user-button-discover2">
                <img src="<?php echo esc_url($author_photo); ?>" alt="<?php echo esc_attr($author_username); ?>" class="user-button-avatar">
                <span class="user-button-name"><?php echo esc_html($author_username); ?></span>
            </a>
            <?php endif; ?>

            <!-- Cadre avec image/vidéo -->
            <div class="video-container">
                <img src="<?php echo esc_url($image_principale); ?>" alt="<?php echo esc_attr($post->post_title); ?>" class="video-image">
                <div class="video-info">
                    <?php if ($genre) : ?>
                    <span class="video-info-item"><?php echo esc_html($genre); ?></span>
                    <?php endif; ?>
                    <?php if ($duree) : ?>
                    <span class="video-info-item"><?php echo esc_html($duree); ?></span>
                    <?php endif; ?>
                    <span class="video-info-item">Publié <?php echo human_time_diff(strtotime($post->post_date), current_time('timestamp')); ?> ago</span>
                </div>
            </div>
        </div>

        <!-- Section droite -->
        <div class="discover2-right">
            <!-- Description -->
            <h2 class="section-subtitle">Description</h2>
            <div class="description-box">
                <p class="description-text"><?php echo nl2br(esc_html($post->post_content)); ?></p>
            </div>

            <!-- Commentaires -->
            <div class="comments-header">
                <h2 class="section-subtitle">Commentaire</h2>
                <svg class="comment-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke="currentColor" stroke-width="2"/>
                </svg>
            </div>

            <div class="comments-box">
                <!-- Zone d'ajout de commentaire -->
                <div class="add-comment-section">
                    <?php
                    // Photo de profil de l'utilisateur connecté (ou par défaut)
                    $current_user_photo = get_template_directory_uri() . "/Images/photodeprofiljona.jpeg";
                    if (is_user_logged_in()) {
                        $current_user = wp_get_current_user();
                        $current_username = $current_user->user_login;
                        if ($current_username === 'lea_dupont') {
                            $current_user_photo = get_template_directory_uri() . "/Images/photodeprofillea.jpeg";
                        } elseif ($current_username === 'benjavdck') {
                            $current_user_photo = get_template_directory_uri() . "/Images/photodeprofilbenja.jpeg";
                        }
                    }
                    ?>
                    <img src="<?php echo esc_url($current_user_photo); ?>" alt="Avatar" class="comment-avatar-inline">
                    <div class="add-comment-input-wrapper">
                        <input type="text" id="new-comment-text" placeholder="Ajouter un commentaire..." class="add-comment-input">
                        <button class="publish-button" onclick="submitComment(<?php echo $post_id; ?>)">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M23 7l-7 5 7 5V7z" fill="currentColor"/>
                                <rect x="1" y="5" width="15" height="14" rx="2" stroke="currentColor" stroke-width="2"/>
                            </svg>
                            Publier
                        </button>
                    </div>
                </div>

                <!-- Commentaires existants -->
                <?php
                $comments = get_comments(array(
                    'post_id' => $post_id,
                    'status' => 'approve',
                    'order' => 'DESC'
                ));

                if (!empty($comments)) :
                    foreach ($comments as $comment) :
                        $comment_author = get_userdata($comment->user_id);
                        $comment_username = $comment_author ? $comment_author->user_login : $comment->comment_author;
                        
                        // Photo de profil du commentateur
                        $comment_photo = get_template_directory_uri() . "/Images/photodeprofiljona.jpeg";
                        if ($comment_username === 'lea_dupont') {
                            $comment_photo = get_template_directory_uri() . "/Images/photodeprofillea.jpeg";
                        } elseif ($comment_username === 'benjavdck') {
                            $comment_photo = get_template_directory_uri() . "/Images/photodeprofilbenja.jpeg";
                        } elseif ($comment_username === 'jovannah007') {
                            $comment_photo = get_template_directory_uri() . "/Images/photodeprofiljova.jpeg";
                        }
                        
                        // Récupérer les likes
                        $likes = get_comment_meta($comment->comment_ID, '_comment_likes', true);
                        $likes = $likes ? intval($likes) : 0;
                        $liked_by = get_comment_meta($comment->comment_ID, '_comment_liked_by', true);
                        $liked_by = is_array($liked_by) ? $liked_by : array();
                        $is_liked = is_user_logged_in() && in_array(get_current_user_id(), $liked_by);

                        // Récupérer les réponses (liste et compteur)
                        $child_comments = get_comments(array(
                            'parent' => $comment->comment_ID,
                            'status' => 'approve',
                            'order'  => 'ASC',
                        ));
                        $replies_count = is_array($child_comments) ? count($child_comments) : 0;

                        // Droits de suppression : admin/moderateur ou auteur de la publication
                        $can_delete_comment = is_user_logged_in() && ( current_user_can('moderate_comments') || get_current_user_id() === intval($post->post_author) );
                ?>
                <div class="comment-item-row" id="comment-<?php echo $comment->comment_ID; ?>">
                    <img src="<?php echo esc_url($comment_photo); ?>" alt="<?php echo esc_attr($comment_username); ?>" class="comment-avatar-inline">
                    <div class="comment-wrapper">
                        <a href="<?php echo esc_url($utilisateur_base_url . '?user=' . urlencode($comment_username)); ?>" class="comment-author-name"><?php echo esc_html($comment_username); ?></a>
                        <div class="comment-card">
                            <span class="comment-time"><?php echo human_time_diff(strtotime($comment->comment_date), current_time('timestamp')); ?> ago</span>
                            <p class="comment-text"><?php echo nl2br(esc_html($comment->comment_content)); ?></p>
                            <div class="comment-actions">
                                <div class="comment-stats">
                                    <button class="like-comment-btn <?php echo $is_liked ? 'liked' : ''; ?>" 
                                            onclick="likeComment(<?php echo $comment->comment_ID; ?>, this)"
                                            data-comment-id="<?php echo $comment->comment_ID; ?>">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="<?php echo $is_liked ? 'currentColor' : 'none'; ?>" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" stroke="currentColor" stroke-width="2"/>
                                        </svg>
                                        <span class="like-count"><?php echo $likes; ?></span>
                                    </button>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                    <span><?php echo $replies_count; ?> réponses</span>
                                </div>
                                <div class="comment-actions-buttons">
                                    <button class="comment-reply-btn" onclick="toggleReplyForm(<?php echo $comment->comment_ID; ?>)">Répondre</button>
                                    <button class="comment-report-btn" onclick="reportComment(<?php echo $comment->comment_ID; ?>, this)">Signaler</button>
                                    <?php if ($can_delete_comment) : ?>
                                        <button class="comment-delete-btn" onclick="deleteComment(<?php echo $comment->comment_ID; ?>, this)">Supprimer</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <!-- Formulaire de réponse -->
                            <div class="reply-form" id="reply-form-<?php echo $comment->comment_ID; ?>" style="display: none;">
                                <input type="text" class="reply-input" placeholder="Répondre..." />
                                <button type="button" class="reply-submit-button" onclick="submitReply(<?php echo $post_id; ?>, <?php echo $comment->comment_ID; ?>, this)">Publier</button>
                            </div>
                            <!-- Affichage des réponses -->
                            <?php if (!empty($child_comments)) : ?>
                                <div class="comment-replies">
                                    <?php foreach ($child_comments as $child_comment) :
                                        $child_author = get_userdata($child_comment->user_id);
                                        $child_username = $child_author ? $child_author->user_login : $child_comment->comment_author;
                                    ?>
                                    <div class="comment-reply-row" id="comment-<?php echo $child_comment->comment_ID; ?>">
                                        <span class="comment-reply-author"><?php echo esc_html($child_username); ?></span>
                                        <span class="comment-reply-time"><?php echo human_time_diff(strtotime($child_comment->comment_date), current_time('timestamp')); ?> ago</span>
                                        <p class="comment-reply-text"><?php echo nl2br(esc_html($child_comment->comment_content)); ?></p>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php
                    endforeach;
                else :
                ?>
                <p class="no-comments">Aucun commentaire pour le moment. Soyez le premier à commenter !</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<script>
function likeComment(commentId, button) {
    if (!<?php echo is_user_logged_in() ? 'true' : 'false'; ?>) {
        alert('Vous devez être connecté pour liker un commentaire.');
        return;
    }
    
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '<?php echo admin_url('admin-ajax.php'); ?>', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            var response = JSON.parse(xhr.responseText);
            if (response.success) {
                var svg = button.querySelector('svg');
                var countSpan = button.querySelector('.like-count');
                if (response.data.liked) {
                    svg.setAttribute('fill', 'currentColor');
                    button.classList.add('liked');
                } else {
                    svg.setAttribute('fill', 'none');
                    button.classList.remove('liked');
                }
                countSpan.textContent = response.data.likes;
            } else {
                alert(response.data.message || 'Erreur lors du like.');
            }
        }
    };
    xhr.send('action=like_comment&comment_id=' + commentId + '&nonce=<?php echo wp_create_nonce('like_comment_nonce'); ?>');
}

function reportComment(commentId, button) {
    if (!<?php echo is_user_logged_in() ? 'true' : 'false'; ?>) {
        alert('Vous devez être connecté pour signaler un commentaire.');
        return;
    }
    
    if (!confirm('Êtes-vous sûr de vouloir signaler ce commentaire comme inapproprié ?')) {
        return;
    }
    
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '<?php echo admin_url('admin-ajax.php'); ?>', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            var response = JSON.parse(xhr.responseText);
            if (response.success) {
                button.textContent = 'Signalé';
                button.disabled = true;
                button.style.opacity = '0.5';
                alert('Commentaire signalé. Merci pour votre vigilance.');
            } else {
                alert(response.data.message || 'Erreur lors du signalement.');
            }
        }
    };
    xhr.send('action=report_comment&comment_id=' + commentId + '&nonce=<?php echo wp_create_nonce('report_comment_nonce'); ?>');
}

function submitComment(postId) {
    var commentText = document.getElementById('new-comment-text').value.trim();
    if (!commentText) {
        alert('Veuillez entrer un commentaire.');
        return;
    }
    
    if (!<?php echo is_user_logged_in() ? 'true' : 'false'; ?>) {
        alert('Vous devez être connecté pour commenter.');
        return;
    }
    
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '<?php echo admin_url('admin-ajax.php'); ?>', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            var response = JSON.parse(xhr.responseText);
            if (response.success) {
                location.reload();
            } else {
                alert(response.data.message || 'Erreur lors de l\'ajout du commentaire.');
            }
        }
    };
    xhr.send('action=add_comment&post_id=' + postId + '&comment=' + encodeURIComponent(commentText) + '&nonce=<?php echo wp_create_nonce('add_comment_nonce'); ?>');
}

function toggleReplyForm(commentId) {
    var form = document.getElementById('reply-form-' + commentId);
    if (!form) return;
    form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}

function submitReply(postId, parentId, button) {
    var form = document.getElementById('reply-form-' + parentId);
    if (!form) return;
    var input = form.querySelector('.reply-input');
    if (!input) return;
    var text = input.value.trim();

    if (!text) {
        alert('Veuillez entrer une réponse.');
        return;
    }

    if (!<?php echo is_user_logged_in() ? 'true' : 'false'; ?>) {
        alert('Vous devez être connecté pour répondre.');
        return;
    }

    var xhr = new XMLHttpRequest();
    xhr.open('POST', '<?php echo admin_url('admin-ajax.php'); ?>', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            var response = JSON.parse(xhr.responseText);
            if (response.success) {
                location.reload();
            } else {
                alert(response.data.message || 'Erreur lors de l\'ajout de la réponse.');
            }
        }
    };
    xhr.send('action=add_comment&post_id=' + postId + '&parent_id=' + parentId + '&comment=' + encodeURIComponent(text) + '&nonce=<?php echo wp_create_nonce('add_comment_nonce'); ?>');
}

function deleteComment(commentId, button) {
    if (!<?php echo is_user_logged_in() ? 'true' : 'false'; ?>) {
        alert('Vous devez être connecté pour supprimer un commentaire.');
        return;
    }

    if (!confirm('Êtes-vous sûr de vouloir supprimer ce commentaire ?')) {
        return;
    }

    var xhr = new XMLHttpRequest();
    xhr.open('POST', '<?php echo admin_url('admin-ajax.php'); ?>', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            var response = JSON.parse(xhr.responseText);
            if (response.success) {
                var row = document.getElementById('comment-' + commentId);
                if (row && row.parentNode) {
                    row.parentNode.removeChild(row);
                }
            } else {
                alert(response.data.message || 'Erreur lors de la suppression du commentaire.');
            }
        }
    };
    xhr.send('action=delete_comment&comment_id=' + commentId + '&nonce=<?php echo wp_create_nonce('delete_comment_nonce'); ?>');
}

// Permettre l'envoi avec Enter
document.addEventListener('DOMContentLoaded', function() {
    var commentInput = document.getElementById('new-comment-text');
    if (commentInput) {
        commentInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                submitComment(<?php echo $post_id; ?>);
            }
        });
    }
});
</script>

<?php get_footer(); ?>

