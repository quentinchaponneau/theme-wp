<?php
/*
Template Name: Inscription
*/
get_header();
?>

<main>

  <div class="login-page register-page">
    <div class="top">
      <a href="<?php echo esc_url( home_url('/') ); ?>" class="back-arrow">&larr;</a>
      <h1>Inscription</h1>
    </div>

    <form class="login-form register-form" method="post">
      <div class="name-wrapper">
        <input type="text" name="first_name" placeholder="PRÉNOM" required>
        <input type="text" name="last_name" placeholder="NOM" required>
      </div>

      <input type="email" name="user_email" placeholder="ADRESSE EMAIL" required>
      <input type="password" name="user_pass" placeholder="MOT DE PASSE" required>
      <input type="password" name="user_pass_confirm" placeholder="CONFIRMER LE MOT DE PASSE" required>

      <button type="submit" class="submit">S’INSCRIRE</button>
    </form>

    <p class="signup">
      Déjà un compte ?
      <a href="<?php echo esc_url( get_permalink( get_page_by_path('connexion') ) ); ?>">Se connecter</a>
    </p>

    <p class="legal">
      En continuant, tu acceptes les
      <a href="<?php echo esc_url( get_permalink( get_page_by_path('conditions-generales-dutilisation') ) ); ?>">Conditions Générales d’Utilisation</a> de ce site
      ainsi que la
      <a href="<?php echo esc_url( get_permalink( get_page_by_path('politique-relatives-aux-donnees-personnelles') ) ); ?>">Politique Relative aux Données Personnelles</a>
    </p>
  </div>

</main>

<?php get_footer(); ?>
