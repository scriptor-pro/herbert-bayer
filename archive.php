<?php
// Couvre aussi les catégories, étiquettes, auteurs et dates.
get_header();
?>
<div class="content-grid">
  <main id="content" class="content-area">
    <header class="content-header">
      <h1 class="entry-title"><?php the_archive_title(); ?></h1>
      <?php the_archive_description('<div class="entry-meta">', '</div>'); ?>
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
