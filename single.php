<?php
get_header();
?>
<div class="content-grid">
  <main id="content" class="content-area">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            get_template_part('template-parts/content', 'single');
            herbert_bayer_post_navigation();
            if (comments_open() || get_comments_number()) {
                comments_template();
            }
        endwhile;
    endif;
    ?>
  </main>
  <?php get_sidebar(); ?>
</div>
<?php
get_footer();
