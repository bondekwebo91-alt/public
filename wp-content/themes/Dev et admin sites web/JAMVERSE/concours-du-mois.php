<?php
/*
Template Name: Concours du mois Jamverse
*/
get_header();

// Vérifier que l'utilisateur est connecté
jamverse_require_login();

$current_user_id = get_current_user_id();
$user_vote = get_user_meta($current_user_id, '_cover_challenge_vote', true);
$user_has_voted = $user_vote ? true : false;

// Récupérer les participants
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

// Trier par votes
$participants_with_votes = array();
foreach ($participants as $participant) {
    $votes = get_post_meta($participant->ID, '_cover_challenge_votes', true);
    $votes = $votes ? intval($votes) : 0;
    $participants_with_votes[] = array(
        'post' => $participant,
        'votes' => $votes
    );
}

usort($participants_with_votes, function($a, $b) {
    return $b['votes'] - $a['votes'];
});

// Déterminer les catégories d'entonnoir
$top_10 = array_slice($participants_with_votes, 0, 10);
$top_5 = array_slice($participants_with_votes, 0, 5);
$top_3 = array_slice($participants_with_votes, 0, 3);
$winner = !empty($participants_with_votes) ? $participants_with_votes[0] : null;

// Vérifier si l'utilisateur actuel participe
$user_participates = false;
$user_participation = null;
$user_participation_position = null;
foreach ($participants_with_votes as $index => $item) {
    if ($item['post']->post_author == $current_user_id) {
        $user_participates = true;
        $user_participation = $item;
        $user_participation_position = $index + 1;
        break;
    }
}

$vote_nonce = wp_create_nonce('vote_participant_nonce');
?>

<main class="concours-mois-content">
    <h1 class="concours-mois-title">Concours du mois</h1>
    
    <?php
    // On cherche la page "Cover Challenge" par son slug
    $cover_challenge_page = get_page_by_path('cover-challenge');
    
    if (!$cover_challenge_page) {
        $pages = get_pages(array(
            'meta_key' => '_wp_page_template',
            'meta_value' => 'template-cover-challenge.php'
        ));
        if (!empty($pages)) {
            $cover_challenge_page = $pages[0];
        }
    }
    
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
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"
                      stroke="currentColor" stroke-width="2"/>
            </svg>
            EN COURS
        </button>
    </a>

    <!-- Section Ma Participation (si l'utilisateur participe) -->
    <?php if ($user_participates && $user_participation) : 
        $author = get_userdata($user_participation['post']->post_author);
        $author_username = $author ? $author->user_login : '';
        
        $participant_photo = get_template_directory_uri() . "/Images/photodeprofiljona.jpeg";
        if ($author_username === 'lea_dupont') {
            $participant_photo = get_template_directory_uri() . "/Images/photodeprofillea.jpeg";
        } elseif ($author_username === 'benjavdck') {
            $participant_photo = get_template_directory_uri() . "/Images/photodeprofilbenja.jpeg";
        }
        
        $max_votes = !empty($participants_with_votes) ? $participants_with_votes[0]['votes'] : 0;
        $gap = $max_votes - $user_participation['votes'];
        
        $status = '';
        if ($user_participation_position <= 3) {
            $status = 'Top 3';
        } elseif ($user_participation_position <= 5) {
            $status = 'Top 5';
        } elseif ($user_participation_position <= 10) {
            $status = 'Top 10';
        } else {
            $status = 'En course';
        }
    ?>
        <div class="my-participation-card">
            <h2 class="my-participation-title">Ma Participation</h2>
            <div class="my-participation-stats">
                <div class="stat-item">
                    <span class="stat-label">Votes reçus</span>
                    <span class="stat-value" id="my-votes-count"><?php echo $user_participation['votes']; ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Position</span>
                    <span class="stat-value">#<?php echo $user_participation_position; ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Statut</span>
                    <span class="stat-value"><?php echo $status; ?></span>
                </div>
                <?php if ($gap > 0) : ?>
                <div class="stat-item">
                    <span class="stat-label">Écart avec le 1er</span>
                    <span class="stat-value">-<?php echo $gap; ?> vote<?php echo $gap > 1 ? 's' : ''; ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Message de confirmation si l'utilisateur a voté -->
    <?php if ($user_has_voted && $user_vote) : 
        $voted_participant = get_post($user_vote);
        if ($voted_participant) {
            $voted_author = get_userdata($voted_participant->post_author);
            $voted_username = $voted_author ? $voted_author->user_login : '';
        }
    ?>
        <div class="vote-confirmation-message">
            <p>✓ Vous avez voté pour <strong><?php echo esc_html($voted_username); ?></strong></p>
        </div>
    <?php endif; ?>

    <!-- Toggle Vue -->
    <div class="view-toggle">
        <button class="toggle-btn active" data-view="all">Tous les participants</button>
        <button class="toggle-btn" data-view="funnel">Classement Entonnoir</button>
    </div>

    <!-- Vue Tous les participants -->
    <div id="view-all" class="participants-view active">
        <h2 class="participants-section-title">Tous les participants (<?php echo count($participants_with_votes); ?>)</h2>
        <div class="participants-grid">
            <?php foreach ($participants_with_votes as $index => $item) : 
                $participant = $item['post'];
                $author = get_userdata($participant->post_author);
                $author_username = $author ? $author->user_login : '';
                
                $participant_photo = get_template_directory_uri() . "/Images/photodeprofiljona.jpeg";
                if ($author_username === 'lea_dupont') {
                    $participant_photo = get_template_directory_uri() . "/Images/photodeprofillea.jpeg";
                } elseif ($author_username === 'benjavdck') {
                    $participant_photo = get_template_directory_uri() . "/Images/photodeprofilbenja.jpeg";
                }
                
                // Récupérer le fichier uploadé
                $cover_file_id = get_post_meta($participant->ID, '_cover_challenge_file', true);
                $cover_file_url = '';
                if ($cover_file_id) {
                    $cover_file_url = wp_get_attachment_url($cover_file_id);
                }
                
                $is_current_user = ($participant->post_author == $current_user_id);
                $is_voted_for = ($user_has_voted && $user_vote == $participant->ID);
            ?>
                <div class="participant-card-new <?php echo $is_current_user ? 'my-participation' : ''; ?>" data-participant-id="<?php echo $participant->ID; ?>">
                    <div class="participant-avatar-wrapper-new">
                        <img src="<?php echo esc_url($participant_photo); ?>" alt="<?php echo esc_attr($author_username); ?>" class="participant-avatar-new">
                    </div>
                    <p class="participant-title-new"><?php echo esc_html($participant->post_title); ?></p>
                    <div class="participant-votes-new">
                        <span class="votes-label-new">vote</span>
                        <span class="votes-count-new" data-participant-id="<?php echo $participant->ID; ?>"><?php echo $item['votes']; ?></span>
                    </div>
                    <div class="participant-actions">
                        <?php if ($cover_file_url) : ?>
                            <a href="<?php echo esc_url($cover_file_url); ?>" target="_blank" class="listen-btn">ECOUTER</a>
                        <?php else : ?>
                            <button class="listen-btn" disabled>ECOUTER</button>
                        <?php endif; ?>
                        <button class="vote-btn-new <?php echo $user_has_voted ? ($is_voted_for ? 'voted' : 'disabled') : ''; ?>" 
                                data-participant-id="<?php echo $participant->ID; ?>"
                                <?php echo $user_has_voted && !$is_voted_for ? 'disabled' : ''; ?>>
                            <?php if ($is_voted_for) : ?>
                                ✓ VOTÉ
                            <?php elseif ($user_has_voted) : ?>
                                VOTE UTILISÉ
                            <?php else : ?>
                                VOTER
                            <?php endif; ?>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Vue Entonnoir / Classement -->
    <div id="view-funnel" class="participants-view funnel-view">
        <h2 class="funnel-main-title">Cover challenge - Classement</h2>
        <div class="ranking-container">
            <div class="ranking-background-shapes"></div>
            <div class="ranking-list">
                <?php foreach ($participants_with_votes as $index => $item) : 
                    $participant = $item['post'];
                    $author = get_userdata($participant->post_author);
                    $author_username = $author ? $author->user_login : '';
                    
                    $participant_photo = get_template_directory_uri() . "/Images/photodeprofiljona.jpeg";
                    if ($author_username === 'lea_dupont') {
                        $participant_photo = get_template_directory_uri() . "/Images/photodeprofillea.jpeg";
                    } elseif ($author_username === 'benjavdck') {
                        $participant_photo = get_template_directory_uri() . "/Images/photodeprofilbenja.jpeg";
                    }
                    
                    $position = $index + 1;
                ?>
                    <div class="ranking-item">
                        <span class="ranking-position"><?php echo $position; ?></span>
                        <img src="<?php echo esc_url($participant_photo); ?>" alt="<?php echo esc_attr($author_username); ?>" class="ranking-avatar">
                        <span class="ranking-username"><?php echo esc_html($author_username); ?></span>
                        <span class="ranking-votes"><?php echo $item['votes']; ?></span>
                    </div>
                <?php endforeach; ?>
                
                <?php if (empty($participants_with_votes)) : ?>
                    <div class="no-participants-ranking">
                        <p>Aucun participant pour le moment.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const voteNonce = '<?php echo esc_js($vote_nonce); ?>';
    const ajaxUrl = '<?php echo esc_js(admin_url('admin-ajax.php')); ?>';
    const userHasVoted = <?php echo $user_has_voted ? 'true' : 'false'; ?>;
    const userVotedFor = <?php echo $user_vote ? intval($user_vote) : 'null'; ?>;

    // Toggle entre les vues
    const toggleButtons = document.querySelectorAll('.toggle-btn');
    const views = document.querySelectorAll('.participants-view');
    
    toggleButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const viewType = this.dataset.view;
            
            toggleButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            views.forEach(v => {
                v.classList.remove('active');
                if (v.id === 'view-' + viewType) {
                    v.classList.add('active');
                }
            });
        });
    });

    // Gestion des votes (anciens et nouveaux boutons)
    const voteButtons = document.querySelectorAll('.vote-btn:not(.disabled), .vote-btn-new:not(.disabled)');
    
    voteButtons.forEach(btn => {
        if (btn.disabled) return;
        
        btn.addEventListener('click', function() {
            if (userHasVoted) {
                alert('Vous avez déjà voté pour un participant.');
                return;
            }
            
            const participantId = parseInt(this.dataset.participantId);
            if (!participantId) return;
            
            if (!confirm('Êtes-vous sûr de vouloir voter pour ce participant ?')) {
                return;
            }
            
            // Désactiver tous les boutons pendant la requête
            document.querySelectorAll('.vote-btn, .vote-btn-new').forEach(b => b.disabled = true);
            
            const xhr = new XMLHttpRequest();
            xhr.open('POST', ajaxUrl, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.success) {
                                // Mettre à jour l'interface - anciens et nouveaux compteurs
                                const votesCounts = document.querySelectorAll(`.votes-count[data-participant-id="${participantId}"], .votes-count-new[data-participant-id="${participantId}"]`);
                                votesCounts.forEach(vc => {
                                    vc.textContent = response.data.votes;
                                });
                                
                                // Mettre à jour les boutons (anciens et nouveaux)
                                const clickedBtns = document.querySelectorAll(`.vote-btn[data-participant-id="${participantId}"], .vote-btn-new[data-participant-id="${participantId}"]`);
                                clickedBtns.forEach(clickedBtn => {
                                    clickedBtn.textContent = '✓ VOTÉ';
                                    clickedBtn.classList.add('voted');
                                    clickedBtn.classList.remove('disabled');
                                });
                                
                                // Désactiver tous les autres boutons
                                document.querySelectorAll('.vote-btn, .vote-btn-new').forEach(b => {
                                    if (b.dataset.participantId != participantId) {
                                        b.disabled = true;
                                        b.classList.add('disabled');
                                        if (b.classList.contains('vote-btn-new')) {
                                            b.textContent = 'VOTE UTILISÉ';
                                        } else {
                                            b.textContent = 'Vote utilisé';
                                        }
                                    }
                                });
                                
                                // Afficher message de confirmation
                                location.reload(); // Recharger pour mettre à jour toutes les vues
                            } else {
                                alert(response.data.message || 'Erreur lors du vote');
                                document.querySelectorAll('.vote-btn, .vote-btn-new').forEach(b => {
                                    if (!b.classList.contains('voted') && !b.classList.contains('disabled')) {
                                        b.disabled = false;
                                    }
                                });
                            }
                        } catch (e) {
                            console.error('Erreur parsing JSON', e);
                            alert('Erreur lors du vote');
                            document.querySelectorAll('.vote-btn, .vote-btn-new').forEach(b => {
                                if (!b.classList.contains('voted') && !b.classList.contains('disabled')) {
                                    b.disabled = false;
                                }
                            });
                        }
                    } else {
                        alert('Erreur réseau lors du vote');
                        document.querySelectorAll('.vote-btn, .vote-btn-new').forEach(b => {
                            if (!b.classList.contains('voted') && !b.classList.contains('disabled')) {
                                b.disabled = false;
                            }
                        });
                    }
                }
            };
            
            xhr.send(
                'action=vote_participant' +
                '&nonce=' + encodeURIComponent(voteNonce) +
                '&participant_id=' + participantId
            );
        });
    });
});
</script>

<?php get_footer(); ?>
