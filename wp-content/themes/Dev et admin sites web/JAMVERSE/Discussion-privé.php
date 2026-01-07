<?php
/*
Template Name: Discussion privée Jamverse
*/
get_header();

// discussion privée
$username = isset($_GET['user']) ? sanitize_text_field($_GET['user']) : 'jovannah007';

if (!$username) {
    echo "<main class='messagerie2-content'><h2>Aucun utilisateur sélectionné.</h2></main>";
    get_footer();
    exit;
}

// Déterminer la photo de profil selon l'utilisateur
$photo_profil = get_template_directory_uri() . "/Images/photodeprofiljova.jpeg";
if ($username === 'jonathanilunga01') {
    $photo_profil = get_template_directory_uri() . "/Images/photodeprofiljona.jpeg";
} elseif ($username === 'lea_dupont') {
    $photo_profil = get_template_directory_uri() . "/Images/photodeprofillea.jpeg";
} elseif ($username === 'benjavdck') {
    $photo_profil = get_template_directory_uri() . "/Images/photodeprofilbenja.jpeg";
}

// Messages de conversation (vous pouvez les rendre dynamiques plus tard)
$messages = array();
if ($username === 'jovannah007') {
    $messages = array(
        array('sender' => 'jovannah007', 'text' => "J'adore ton dernier cover, ta voix est super douce ! Tu l'as enregistré avec quel micro?"),
        array('sender' => 'me', 'text' => "Merci beaucoup ! J'utilise le shure MV7+"),
        array('sender' => 'jovannah007', 'text' => "Super ! Mais j'ai vu qu'il était en rupture de stock partout 😔 Tu l'as acheté où ?"),
        array('sender' => 'me', 'text' => "Sur Amazon, normalement il y est encore"),
        array('sender' => 'jovannah007', 'text' => "Okayy, merci beaucoup."),
        array('sender' => 'me', 'text' => "Avec plaisir !")
    );
}

// Nonce pour l'envoi de messages privés via AJAX
$pm_nonce = wp_create_nonce('send_private_message_nonce');
?>

<main class="messagerie2-content">
    <h1 class="messagerie2-title">Messagerie</h1>
    
    <!-- Informations du contact -->
    <div class="contact-header">
        <div class="contact-info">
            <img src="<?php echo esc_url($photo_profil); ?>" alt="<?php echo esc_attr($username); ?>" class="contact-avatar">
            <span class="contact-name"><?php echo esc_html($username); ?></span>
            <a href="#" class="contact-arrow">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- Zone de conversation -->
    <div class="chat-container">
        <?php if (!empty($messages)) : ?>
            <?php foreach ($messages as $message) : ?>
                <?php if ($message['sender'] === $username) : ?>
                    <!-- Message de l'utilisateur contact (gauche) -->
                    <div class="message-row message-left">
                        <div class="message-avatars">
                            <img src="<?php echo esc_url($photo_profil); ?>" alt="Avatar" class="message-avatar-small">
                        </div>
                        <div class="message-bubble message-received">
                            <p class="message-text"><?php echo esc_html($message['text']); ?></p>
                        </div>
                    </div>
                <?php else : ?>
                    <!-- Message de l'utilisateur connecté (droite) -->
                    <div class="message-row message-right">
                        <div class="message-bubble message-sent">
                            <p class="message-text"><?php echo esc_html($message['text']); ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else : ?>
            <!-- Messages par défaut si aucune conversation -->
            <div class="message-row message-left">
                <div class="message-avatars">
                    <img src="<?php echo esc_url($photo_profil); ?>" alt="Avatar" class="message-avatar-small">
                </div>
                <div class="message-bubble message-received">
                    <p class="message-text">Bonjour ! Comment ça va ?</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Zone de saisie de message -->
    <div class="message-input-container">
        <input type="text" placeholder="Écrire un message..." class="message-input" id="private-message-input">
        <button class="send-button" id="private-message-send">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('private-message-input');
    const sendBtn = document.getElementById('private-message-send');
    const chatContainer = document.querySelector('.chat-container');

    const pmConfig = {
        ajaxUrl: '<?php echo esc_js( admin_url('admin-ajax.php') ); ?>',
        nonce: '<?php echo esc_js( $pm_nonce ); ?>',
        recipient: '<?php echo esc_js( $username ); ?>'
    };

    function appendMessage(text, side) {
        const row = document.createElement('div');
        row.className = 'message-row ' + (side === 'right' ? 'message-right' : 'message-left');

        if (side === 'left') {
            const avatarWrapper = document.createElement('div');
            avatarWrapper.className = 'message-avatars';
            const img = document.createElement('img');
            img.className = 'message-avatar-small';
            img.src = '<?php echo esc_js( $photo_profil ); ?>';
            img.alt = '<?php echo esc_js( $username ); ?>';
            avatarWrapper.appendChild(img);
            row.appendChild(avatarWrapper);
        }

        const bubble = document.createElement('div');
        bubble.className = 'message-bubble ' + (side === 'right' ? 'message-sent' : 'message-received');
        const p = document.createElement('p');
        p.className = 'message-text';
        p.textContent = text;
        bubble.appendChild(p);
        row.appendChild(bubble);

        chatContainer.appendChild(row);
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    function sendMessage() {
        if (!input) return;
        const text = input.value.trim();
        if (!text) return;

        // Ajout du message dans l'interface (côté utilisateur connecté)
        appendMessage(text, 'right');

        // Réinitialiser le champ de saisie
        input.value = '';

        // Envoi du message au serveur via AJAX
        var xhr = new XMLHttpRequest();
        xhr.open('POST', pmConfig.ajaxUrl, true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    try {
                        var response = JSON.parse(xhr.responseText);
                        if (!response.success) {
                            alert(response.data && response.data.message ? response.data.message : 'Erreur lors de l\'envoi du message.');
                        }
                    } catch (e) {
                        console.error('Réponse AJAX invalide', e);
                    }
                } else {
                    alert('Erreur réseau lors de l\'envoi du message.');
                }
            }
        };
        xhr.send(
            'action=send_private_message'
            + '&nonce=' + encodeURIComponent(pmConfig.nonce)
            + '&recipient=' + encodeURIComponent(pmConfig.recipient)
            + '&message=' + encodeURIComponent(text)
        );
    }

    if (sendBtn) {
        sendBtn.addEventListener('click', function (e) {
            e.preventDefault();
            sendMessage();
        });
    }

    if (input) {
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
    }
});
</script>

<?php get_footer(); ?>
