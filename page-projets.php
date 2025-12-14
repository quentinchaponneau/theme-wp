<?php
/*
Template Name: Accueil - Hero Praxi
*/
get_header(); ?>

<main>

<section id="projets">
    <h1>Mes Projets</h1>
    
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

<section id="process">
    <h2>Le Process</h2>
    <p class="sousTitre">Découvrez comment je parviens à mener vos idées et vos projets au résultat final.</p>
    <section id="processus">
  <!-- Étape 1 -->
  <div class="process-row process-row-left">
    <div class="process-number">1</div>
    <div class="process-content">
      <h3><span>ÉCHANGE INITIAL</span></h3>
      <p>
        On discute de vos besoins, objectifs, inspirations.
        Je vous propose plusieurs directions créatives et on
        valide ensemble une piste graphique.
      </p>
    </div>
  </div>

  <!-- Étape 2 -->
  <div class="process-row process-row-right">
    <div class="process-content">
      <h3><span>BRIEF &amp; DEVIS</span></h3>
      <p>
        Je formalise un brief clair, avec un devis adapté à
        votre projet, vos délais et votre budget.
      </p>
    </div>
    <div class="process-number">2</div>
  </div>

  <!-- Étape 3 -->
  <div class="process-row process-row-left">
    <div class="process-number">3</div>
    <div class="process-content">
      <h3><span>DESIGN &amp; RETOURS</span></h3>
      <p>
        Je conçois les premières propositions, puis j’intègre
        vos retours (jusqu’à 3 séries de modifications incluses).
      </p>
    </div>
  </div>

  <!-- Étape 4 -->
  <div class="process-row process-row-right">
    <div class="process-content">
      <h3><span>LIVRAISON RAPIDE</span></h3>
      <p>
        Les livrables finaux sont fournis sous 48h (hors dimanche),
        prêts à être utilisés sur tous vos supports.
      </p>
    </div>
    <div class="process-number">4</div>
  </div>
</section>

<section id="testimonials">
    <div class="testimonials-container">
        <h2>Ce que pensent mes clients</h2>
        <div class="testimonials-grid">
            <!-- Première ligne -->
            <div class="testimonial-card">
                <h3>Julien Dupont</h3>
                <p>Déçu tranquille, assiette avec produit de la région. Le service était impeccable et bon humeur.</p>
                <div class="date">01/01/2023</div>
            </div>
            <div class="testimonial-card">
                <h3>Amélie Laurent</h3>
                <p>Super dîner repas copieux. Bien servi par l'équipe. Bien génial pour l'équipe bien.</p>
                <div class="date">01/02/2023</div>
            </div>
            <div class="testimonial-card">
                <h3>Marc Petit</h3>
                <p>Service efficace à midi. Soirée brouyons mes convives. Produits locaux présents.</p>
                <div class="date">01/03/2023</div>
            </div>

            <!-- Deuxième ligne -->
            <div class="testimonial-card">
                <h3>Julien Dupont</h3>
                <p>Déçu tranquille, assiette avec produit de la région. Le service était impeccable et bon humeur.</p>
                <div class="date">01/04/2023</div>
            </div>
            <div class="testimonial-card">
                <h3>Amélie Laurent</h3>
                <p>Super dîner repas copieux. Bien servi par l'équipe. Bien génial pour l'équipe bien.</p>
                <div class="date">01/05/2023</div>
            </div>
            <div class="testimonial-card">
                <h3>Marc Petit</h3>
                <p>Service efficace à midi. Soirée brouyons mes convives. Produits locaux présents.</p>
                <div class="date">01/06/2023</div>
            </div>
        </div>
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
