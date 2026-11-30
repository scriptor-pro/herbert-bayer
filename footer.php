<?php
?>
</main>
<footer class="site-footer" aria-label="<?php esc_attr_e('Footer', 'herbert-bayer'); ?>">
  <div class="footer-inner">
    <p><?php bloginfo('name'); ?> &mdash; <?php echo esc_html(wp_date('Y')); ?><?php
      // Lien vers la page désignée dans Réglages > Confidentialité (rien si aucune page publiée).
      $herbert_bayer_vie_privee = get_the_privacy_policy_link();
      if ($herbert_bayer_vie_privee) {
          echo ' &middot; ' . wp_kses_post($herbert_bayer_vie_privee);
      }
    ?></p>
    <?php get_search_form(['aria_label' => __('Footer', 'herbert-bayer')]); ?>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
