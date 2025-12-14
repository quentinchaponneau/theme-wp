<?php
/*
Template Name: Connexion
*/
get_header();
?>

<main>

<div class="login-page">
    <div class="top">
    <a href="<?php echo esc_url( home_url('/') ); ?>" class="back-arrow">&larr;</a>
    <h1>Connexion</h1>
    </div>
    

    <form class="login-form">
      <input type="email" placeholder="ADRESSE EMAIL" required>
      <input type="password" placeholder="MOT DE PASSE" required>

      <div class="forgot-wrapper">
        <a href="page-mdp_oublie.php" class="forgot">Mot de passe oublié ?</a>
      </div>

      <button type="submit" class="submit">SE CONNECTER</button>
    </form>

    <p class="signup">
      Pas encore de compte ?
      <a href="<?php echo esc_url( get_permalink( get_page_by_path('inscription') ) ); ?>">S’inscrire</a>
      </p>

    <p class="legal">
      En continuant, tu acceptes les
      <a href="page-conditions.php">Conditions Générales d’Utilisation</a> de ce site
      ainsi que la <a href="page-confidentalite.php">Politique Relative aux Données Personnelles</a>
    </p>
  </div>
</main>

<?php get_footer(); ?>