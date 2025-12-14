<?php
/*
Template Name: Accueil - Hero Praxi
*/
get_header(); ?>

<main>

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

<section id="boutique-explore">
    <h2>Explorer la Boutique</h2>
    <div class="products-grid">
        <!-- Carte Promo Graphiste -->
        <article class="product-card promo">
            <div class="promo-label">PROMO</div>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/formationGraphiste.png" alt="Formation De Zéro à Graphiste">
            <div class="price">69€</div>
            <h3>Formation Graphiste</h3>
        </article>

        <!-- Carte Réseaux Sociaux -->
        <article class="product-card">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/reseaux.png" alt="Formation Réseaux Sociaux">
            <div class="price">49€</div>
            <h3>Formation Réseaux Sociaux</h3>
        </article>

        <!-- Carte E-Commerce -->
        <article class="product-card">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/ecommerce.png" alt="Formation E-Commerce">
            <div class="price">98€</div>
            <h3>Formation E-Commerce</h3>
        </article>

        <!-- Carte Ebook centrée en bas -->
        <article class="product-card ebook full-width">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/ebook.png" alt="Les Secrets de l'Achat-Revente">
            <div class="price">29€</div>
            <h3>Ebook Achat-Revente</h3>
        </article>
    </div>
</section>

<section id="contact">
    <h2>Contact</h2>
    <p class="subtitle">
    un problème avec votre commande ? <br> Une question avant d’acheter ?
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
