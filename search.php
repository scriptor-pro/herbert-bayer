<?php
get_header();
?>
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
<div class="content-grid">
  <div class="content-area">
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
  </div>
  <?php get_sidebar(); ?>
</div>
<?php
get_footer();
