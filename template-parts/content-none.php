<?php
?>
<section class="notice">
  <h2 class="entry-title"><?php esc_html_e('Nothing found', 'herbert-bayer'); ?></h2>
  <p><?php esc_html_e('Try another search or come back later.', 'herbert-bayer'); ?></p>
  <?php get_search_form(['aria_label' => __('Nothing found', 'herbert-bayer')]); ?>
</section>
