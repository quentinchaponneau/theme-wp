<?php
$is_auth_page = is_page(array('connexion', 'inscription'));
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php if ( ! $is_auth_page ) : ?>
<header id="site-header">
    <div class="site-branding">
        <a href="<?php echo esc_url( home_url('/') ); ?>">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/logo.png" alt="Logo" class="logo">
        </a>
    </div>

    <nav id="main-navigation" class="main-navigation">
        <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_id'        => 'primary-menu',
                'container'      => false
            ));
        ?>
    </nav>
</header>
<?php endif; ?>
