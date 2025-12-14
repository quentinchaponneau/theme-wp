<?php
/*
Template Name: Accueil - Hero Praxi
*/
get_header(); ?>

<main>

<section id="contact">
    <h2>Contact</h2>
    <p class="subtitle">
        Vous souhaitez collaborer ? Vous avez une <br>
        question ? Contactez-moi !
    </p>

    <form action="" method="POST" class="contact-form">
        <div class="form-row">
            <input type="text" placeholder="NOM PRÉNOM" required>
            <input type="email" placeholder="E-MAIL" required>
        </div>
        <input type="text" placeholder="SUJET DE LA DEMANDE" required>
        <textarea rows="8" placeholder="VOTRE MESSAGE..." required></textarea>
        <button type="submit" class="btn-gradient">Envoyer mon message</button>
    </form>
</section>
</main>

<?php get_footer(); ?>
