<?php
/*
Template Name: Accueil - Hero Praxi
*/
get_header(); ?>

<main>
<section id="apropos-page">
    <div class="apropos-content">
        <h1>Praxii Design</h1>
        <div class="apropos-text">
            <p>Je suis graphiste et j’aime créer des identités visuelles claires et cohérentes.</p>
            <p>Mon travail consiste à traduire une idée, une personnalité ou un message en formes, couleurs et typographies.</p>
            <p>J’interviens sur la création de logos, d’affiches et d’autres supports visuels destinés à renforcer la présence d’une marque ou d’un projet.</p>
            <p>Chaque collaboration commence par une discussion pour comprendre le besoin et construire une direction graphique juste.</p>
        </div>

        <a href="page-contact.php" class="btn-gradient">Me contacter</a>
    </div>

    <!-- ==================== PARCOURS ==================== -->
    <div class="parcours">
        <h2>Mon Parcours</h2>
        <div class="parcours-grid">
            <!-- Freelance -->
            <div class="parcours-item">
                <h3>Freelance</h3>
                <p class="date">(Mai 2025 – Aujourd’hui)</p>
                <p class="desc">Communication Digital & Design</p>
            </div>

            <!-- Études -->
            <div class="parcours-item partie_">
                <h3>Études</h3>
                <p class="date">(2024 – Aujourd’hui)</p>
                <p class="desc">Bachelor digital</p>
                <p class="desc detail">Développement Web, Design &<br>Marketing Digital</p>
            </div>
        </div>
    </div>
</section>

<section id="projets">
    <h2>Mes Projets</h2>
    
    <div class="projets-grid">
        <article class="projet-card">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/moonlight.png" alt="Projet Moonlight X">
            <div class="card-content">
                <h3>MOONLIGHT X</h3>
                <p>Projet Marketing</p>
                <a href="page_projet.php">Voir le projet</a>
            </div>
        </article>

        <article class="projet-card">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hexapop.png" alt="Projet Hexapop">
            <div class="card-content">
                <h3>HEXAPOP</h3>
                <p>Projet Marketing</p>
                <a href="page_projet.php">Voir le projet</a>
            </div>
        </article>

        <article class="projet-card last">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/malimalou.png" alt="Projet Malimalou">
            <div class="card-content">
                <h3>MALIMALOU</h3>
                <p>Projet Marketing</p>
                <a href="page_projet.php">Voir le projet</a>
            </div>
        </article>
    </div>
</section>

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
