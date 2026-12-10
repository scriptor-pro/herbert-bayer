<?php
get_header();
?>
<main id="content" class="content-area">
  <section class="notice">
    <h1 class="entry-title"><?php esc_html_e('Page not found', 'herbert-bayer'); ?></h1>
    <p><?php esc_html_e('Try a search or go back to the home page.', 'herbert-bayer'); ?></p>
    <?php get_search_form(['aria_label' => __('Page not found', 'herbert-bayer')]); ?>
  </section>
</main>
<?php
get_footer();
