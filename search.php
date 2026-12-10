<?php
get_header();
?>
<div class="content-grid">
  <main id="content" class="content-area">
    <header class="content-header">
      <h1 class="entry-title">
        <?php
        printf(
            /* translators: %s: search query. */
            esc_html__('Search results for: %s', 'herbert-bayer'),
            '<span>' . esc_html(get_search_query()) . '</span>'
        );
        ?>
      </h1>
    </header>
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            get_template_part('template-parts/content');
        endwhile;
        herbert_bayer_posts_pagination();
    else :
        get_template_part('template-parts/content', 'none');
    endif;
    ?>
  </main>
  <?php get_sidebar(); ?>
</div>
<?php
get_footer();
