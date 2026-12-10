<?php
get_header();
?>
<div class="content-grid">
  <main id="content" class="content-area">
    <?php
    // Page des articles distincte de l'accueil : son titre devient le h1.
    if (is_home() && !is_front_page()) :
        ?>
      <header class="content-header">
        <h1 class="entry-title"><?php single_post_title(); ?></h1>
      </header>
        <?php
    endif;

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
