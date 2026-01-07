<?php
/*
Template Name: En savoir plus sJamverse
*/
get_header();
?>
    <!-- event -->

<main class="evenement2-content">
    <!-- Image de l'évènement -->
    <div class="event-image-container">
        <img src="<?php echo get_template_directory_uri(); ?>/Images/Themusexxl.jpeg" alt="THE MUSE XXL" class="event-main-image">
    </div>

    <!-- Titre de l'évènement -->
    <h1 class="event2-title">THE MUSE XXL</h1>

    <!-- Sous-titre Informations -->
    <h2 class="event2-subtitle">Informations</h2>

    <!-- Cadre d'informations -->
    <div class="event-info-card">
        <!-- Horaire -->
        <div class="info-row">
            <span class="info-label">Horaire</span>
            <span class="info-value">22h à 4h du matin</span>
        </div>

        <!-- Où -->
        <div class="info-row">
            <span class="info-label">Où</span>
            <span class="info-value">Rue Duquesnoy 18, 1000 Bruxelles</span>
        </div>

        <!-- Texte d'invitation -->
        <p class="event-invitation-text">Prends ton ticket, on a trop hâte de partager ça avec toi !!! <3</p>

        <!-- Trois infos alignées horizontalement -->
        <div class="event-details-grid">
            <div class="event-detail-item">
                <span class="detail-label">DRESSCODE</span>
                <span class="detail-value">pas de dress code</span>
            </div>
            <div class="event-detail-item">
                <span class="detail-label">OUVERTURE</span>
                <span class="detail-value">22H</span>
            </div>
            <div class="event-detail-item">
                <span class="detail-label">ÂGE</span>
                <span class="detail-value">18+</span>
            </div>
        </div>

        <!-- Bouton PARTICIPER -->
        <a href="https://xceed.me/en/brussels/tickets/the-muse-xxl/209131/channel/the-muse-1" target="_blank" rel="noopener noreferrer" class="participate-button">PARTICIPER</a>
    </div>
</main>

<?php get_footer(); ?>
