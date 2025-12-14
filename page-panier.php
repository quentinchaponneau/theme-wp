<?php
/*
Template Name: Accueil - Hero Praxi
*/
get_header(); ?>

<main class="checkout">
    <h1>Mon Panier</h1>
    <h2>Articles</h2>

    <section class="cart-items">
      <article class="cart-item">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/formationGraphiste.png" alt="Logo Windows">
      <div class="cart-item-content">
          <div>
            <div class="cart-item-title">
              De Zéro À Graphiste – Formation Graphiste
            </div>
            <div class="cart-item-price">69€</div>
          </div>
          <div class="cart-item-qty">
            <button type="button">−</button>
            <span>1</span>
            <button type="button">+</button>
          </div>
        </div>
      </article>

      <article class="cart-item">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/reseaux.png" alt="Logo Windows">
      <div class="cart-item-content">
          <div>
            <div class="cart-item-title">
              Tendances Des Médias Sociaux 2024…
            </div>
            <div class="cart-item-price">49€</div>
          </div>
          <div class="cart-item-qty">
            <button type="button">−</button>
            <span>1</span>
            <button type="button">+</button>
          </div>
        </div>
      </article>
    </section>

    <section class="summary">
      <div class="summary-row">
        <div class="summary-label">Taxes</div>
        <div class="summary-value">3,54€</div>
      </div>

      <div class="summary-row">
        <div class="summary-label total">Total</div>
        <div class="summary-value total">121,54€</div>
      </div>

      <div class="checkout-button-wrapper">
        <button class="checkout-button" type="button">
          PROCÉDER AU PAIEMENT
        </button>
      </div>
    </section>
</main>

<?php get_footer(); ?>
