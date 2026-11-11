<?php
if (post_password_required()) {
    return;
}
?>
<section class="comments">
  <?php if (have_comments()) : ?>
    <h2 class="comments-title">
      <?php
      $herbert_bayer_comment_count = get_comments_number();
      printf(
          /* translators: %1$s: number of comments. */
          esc_html(_nx('%1$s comment', '%1$s comments', $herbert_bayer_comment_count, 'comments title', 'herbert-bayer')),
          esc_html(number_format_i18n($herbert_bayer_comment_count))
      );
      ?>
    </h2>

    <ol class="comment-list">
      <?php
      wp_list_comments([
          'style' => 'ol',
          'short_ping' => true,
          'avatar_size' => 48,
      ]);
      ?>
    </ol>

    <?php the_comments_navigation(); ?>
  <?php endif; ?>

  <?php
  if (!comments_open() && get_comments_number()) :
      ?>
    <p class="comments-closed"><?php esc_html_e('Comments are closed.', 'herbert-bayer'); ?></p>
  <?php endif; ?>

  <?php
  comment_form([
      'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title">',
      'title_reply_after' => '</h2>',
  ]);
  ?>
</section>
