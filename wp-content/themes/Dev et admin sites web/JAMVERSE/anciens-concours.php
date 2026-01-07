<?php
/*
Template Name: Anciens Concours Jamverse
*/
get_header();
?>
    <!-- Concours -->

<main class="anciens-concours-content">
    <h1 class="anciens-concours-title">Anciens concours</h1>
    <p class="anciens-concours-subtitle">Listes de tous les concours</p> 
      
    <!-- Liste des concours -->
    <div class="concours-list">
        <!-- Concours 1 -->
        <div class="concours-card">
            <div class="concours-image-wrapper">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/israel-palacio-Y20JJ_ddy9M-unsplash.jpg"
                     alt="Accapella" class="concours-image">
            </div>
            <span class="concours-name">Accapella</span>
            <button class="concours-status-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 6L9 17l-5-5"
                          stroke="currentColor" stroke-width="2"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                TERMINÉ
            </button>
        </div>

        <!-- Concours 2 -->
        <div class="concours-card">
            <div class="concours-image-wrapper">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/wes-hicks-MEL-jJnm7RQ-unsplash.jpg"
                     alt="Mashup Battle" class="concours-image">
            </div>
            <span class="concours-name">Mashup Battle</span>
            <button class="concours-status-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 6L9 17l-5-5"
                          stroke="currentColor" stroke-width="2"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                TERMINÉ
            </button>
        </div>

        <!-- Concours 3 -->
        <div class="concours-card">
            <div class="concours-image-wrapper">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/jason-rosewell-ASKeuOZqhYU-unsplash.jpg"
                     alt="Concours de voix" class="concours-image">
            </div>
            <span class="concours-name">Concours de voix</span>
            <button class="concours-status-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 6L9 17l-5-5"
                          stroke="currentColor" stroke-width="2"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                TERMINÉ
            </button>
        </div>

        <!-- Concours 4 -->
        <div class="concours-card">
            <div class="concours-image-wrapper">
                <img src="<?php echo get_template_directory_uri(); ?>/Images/aaron-burden-y02jEX_B0O0-unsplash.jpg"
                     alt="Concours d'écriture" class="concours-image">
            </div>
            <span class="concours-name">Concours d'écriture</span>
            <button class="concours-status-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 6L9 17l-5-5"
                          stroke="currentColor" stroke-width="2"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                TERMINÉ
            </button>
        </div>
    </div>
</main>

<?php get_footer(); ?>
