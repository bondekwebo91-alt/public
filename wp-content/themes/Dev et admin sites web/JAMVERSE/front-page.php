<?php
get_header();
?>
<?php
/* 
Template Name: Accueil Jamverse 
*/
get_header();
?>

<main class="main-content">
    <div class="card-shadow"></div>
    <div class="card">
        <div class="card-content">
            <h1 class="card-title">
                Bienvenue sur <span class="highlight">JAMVERSE</span>!
            </h1>

            <p class="card-text">
                Que tu sois amateur, passionné ou expérimenté, tu auras l'occasion de plonger dans un univers musical, 
                faire de nouvelles rencontres, et même peut-être gagner en notoriété grâce à notre concours mensuel.
            </p>

            <div class="buttons-container">
                <a href="<?php echo site_url('/discover'); ?>" class="btn">DISCOVER</a>
                <a href="<?php echo site_url('/concours'); ?>" class="btn">CONCOURS</a>
                <a href="<?php echo site_url('/evenements'); ?>" class="btn">ÉVÈNEMENTS</a>
            </div>
        </div> 
    </div>
</main>

<?php get_footer(); ?>

<?php
get_footer();
?>