<?php
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content"><?php esc_html_e('Skip to content', 'herbert-bayer'); ?></a>
<header class="site-header">
  <?php
  // Le nom du site n'est le titre principal que sur l'accueil.
  $herbert_bayer_title_tag = (is_front_page() && is_home()) ? 'h1' : 'p';
  ?>
  <<?php echo tag_escape($herbert_bayer_title_tag); ?> class="site-title">
    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php
      // Logo dans le même lien que le nom du site : un seul lien vers l'accueil,
      // nommé par le texte. Le logo est donc décoratif (alt vide).
      if (has_custom_logo()) {
          echo wp_get_attachment_image((int) get_theme_mod('custom_logo'), 'full', false, [
              'class' => 'custom-logo',
              'alt' => '',
          ]);
      }
      ?><span class="site-title-text"><?php bloginfo('name'); ?></span></a>
  </<?php echo tag_escape($herbert_bayer_title_tag); ?>>
  <nav class="site-nav" aria-label="<?php esc_attr_e('Primary Menu', 'herbert-bayer'); ?>">
    <?php
    wp_nav_menu([
        'theme_location' => 'primary',
        'container' => false,
        'fallback_cb' => 'herbert_bayer_nav_fallback',
    ]);
    ?>
  </nav>
</header>
<main id="content" class="layout">
