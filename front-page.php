<?php
/*
Template Name: Accueil - Hero Praxi
*/
get_header(); ?>

<main>
<section id="hero">
  <div class="infos">
    <h1>Graphiste</h1>
    <h2>Freelance</h2>
    <a href="page-projet.html">Commencer un projet</a>
  </div>
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/praxii_hero.png" alt="Hero du site de Parxii">
</section>

<section id="offreLimitee">
    <h2>Offre Limitée</h2>
    <h3>Devenez graphiste pour seulement 69€</h3>
   <ul>
    <li class="formation">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/formationGraphiste.png" alt="De 0 À Graphiste">
    </li>
    <li class="infosOffre">
        <p class="prix"><span class="barre">89€</span> → <span class="green">69€</span></p>
        <ul class="accessibilite">
            <li><p>Accessible Sur</p></li>
            <li>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/windows.png" alt="Logo Windows">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/apple.png" alt="Logo Apple">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/android.png" alt="Logo Android">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/linux.png" alt="Logo Linux">
            </li>
        </ul>
        <a href="produit.html">Voir la formation</a>
    </li>
   </ul>
</section>

<div class="logo-central">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logoFond.png" alt="Logo Praxii Design">
</div>


<section id="aPropos">
  <h2>Qui je suis ?</h2>
  <ul>
    <li>
    <p>
        Je suis graphiste et démo-créateur d’identités visuelles claires et cohérentes.<br>
        Mon travail consiste à traduire votre idée, une personnalité ou un message en formes, couleurs et typographies.<br>
        Spécialisée sur les univers de marque décalés et créatifs, je vous accompagne de la réflexion à la présence d’une marque ou d’un projet.<br>
        Chaque collaboration commence par une discussion pour comprendre la vision et construire une direction graphique juste.
      </p>
    </li>
    <li>
      <h3>Ce que je propose</h3>
      <ul class="services">
        <li>
          <h4>Identité visuelle</h4>
          <p>logo</p>
          <p>charte graphique</p>
          <p>typographie</p>
          <p>élément visuel</p>
        </li>
        <li>
          <h4>Communication</h4>
          <p>optimisation de compte</p>
          <p>DA Réseaux Sociaux</p>
          <a href="page_contact.php">Me contacter</a>
        </li>
      </ul>
    </li>
    </ul>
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

<section id="boutique">
    <h2>Boutique</h2>
    <p class="subtitle">
        Des formations à la demande <br>
        Graphisme, Marketing Digital, Réseaux Sociaux
    </p>
    <a href="page_boutique.php" class="btn-gradient">Voir la boutique</a>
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
