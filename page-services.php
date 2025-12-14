<?php
/*
Template Name: Accueil - Hero Praxi
*/
get_header(); ?>

<main>

<section id="services">
  <h2>Services</h2>

  <div class="services-wrapper">

    <div class="service service-left">
      <h3>Identité visuelle</h3>
      <p>
        Je crée des identités visuelles uniques et cohérentes, alliant logo,
        typographie et charte graphique, pour offrir à chaque marque une
        image forte, reconnaissable et professionnelle.
      </p>
    </div>

    <div class="service service-right">
      <h3>Communication</h3>
      <p>
        Je mets en place des stratégies et crée des supports de communication
        visuelle adaptés à chaque projet, afin de valoriser votre image de
        marque et transmettre vos messages avec impact, clarté et cohérence
        sur tous les canaux.
      </p>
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
