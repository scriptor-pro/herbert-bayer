<?php
get_header();
?>
<section class="notice">
  <h1 class="entry-title"><?php esc_html_e('Page not found', 'herbert-bayer'); ?></h1>
  <p><?php esc_html_e('Try a search or go back to the home page.', 'herbert-bayer'); ?></p>
  <?php get_search_form(); ?>
</section>
<?php
get_footer();
