<?php

if (!defined('HERBERT_BAYER_VERSION')) {
    define('HERBERT_BAYER_VERSION', '0.4.7');
}

// Polices hébergées avec le thème : aucun service extérieur n'est contacté.
define('HERBERT_BAYER_FONTS_CSS', 'fonts/fonts.css');

if (!isset($content_width)) {
    $content_width = 720;
}

function herbert_bayer_setup(): void
{
    load_theme_textdomain('herbert-bayer', get_template_directory() . '/languages');

    add_theme_support('title-tag');
    add_theme_support('automatic-feed-links');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('custom-logo', [
        'height' => 96,
        'width' => 96,
        'flex-height' => true,
        'flex-width' => true,
    ]);
    add_theme_support('editor-styles');
    add_editor_style([HERBERT_BAYER_FONTS_CSS, 'style.css']);
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
        'navigation-widgets',
    ]);

    register_nav_menus([
        'primary' => __('Primary Menu', 'herbert-bayer'),
    ]);
}
add_action('after_setup_theme', 'herbert_bayer_setup');

function herbert_bayer_enqueue_assets(): void
{
    wp_enqueue_style(
        'herbert-bayer-fonts',
        get_template_directory_uri() . '/' . HERBERT_BAYER_FONTS_CSS,
        [],
        HERBERT_BAYER_VERSION
    );

    wp_enqueue_style(
        'herbert-bayer-style',
        get_stylesheet_uri(),
        ['herbert-bayer-fonts'],
        HERBERT_BAYER_VERSION
    );

    // Script de WordPress (pas du thème) : place le formulaire sous le commentaire
    // auquel on répond. Sans JavaScript, le lien Répondre recharge la page.
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'herbert_bayer_enqueue_assets');

/*
 * Précharge les deux fichiers de police affichés en premier (texte courant et
 * titres) : le texte s'affiche plus tôt, sans changement de police visible.
 */
function herbert_bayer_preload_fonts(): void
{
    $fonts = [
        'work-sans-latin-400-normal.woff2',
        'source-serif-4-latin-600-normal.woff2',
    ];
    foreach ($fonts as $font) {
        printf(
            '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
            esc_url(get_template_directory_uri() . '/fonts/' . $font)
        );
    }
}
add_action('wp_head', 'herbert_bayer_preload_fonts', 1);

function herbert_bayer_nav_fallback(): void
{
    echo '<ul class="menu">';
    wp_list_pages([
        'title_li' => '',
    ]);
    echo '</ul>';
}

function herbert_bayer_widgets_init(): void
{
    register_sidebar([
        'name' => __('Sidebar', 'herbert-bayer'),
        'id' => 'sidebar-1',
        'description' => __('Add widgets here.', 'herbert-bayer'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ]);
}
add_action('widgets_init', 'herbert_bayer_widgets_init');

// Permet au CSS de passer en une colonne quand la barre latérale est vide.
function herbert_bayer_body_classes(array $classes): array
{
    if (is_active_sidebar('sidebar-1') && !is_404()) {
        $classes[] = 'has-sidebar';
    }

    return $classes;
}
add_filter('body_class', 'herbert_bayer_body_classes');

// Mention écrite des articles épinglés : la couleur du filet ne suffit pas.
function herbert_bayer_sticky_label(): void
{
    if (!is_sticky() || !is_home() || is_paged()) {
        return;
    }

    printf(
        '<span class="sticky-label">%1$s</span><span aria-hidden="true"> · </span>',
        esc_html__('Featured', 'herbert-bayer')
    );
}

function herbert_bayer_posted_on(): void
{
    printf(
        '<time datetime="%1$s">%2$s</time>',
        esc_attr(get_the_date(DATE_W3C)),
        esc_html(get_the_date())
    );
}

// Signature des articles : « · par Auteur », avec lien vers la page de l'auteur.
// Le point médian est décoratif : masqué aux lecteurs d'écran.
function herbert_bayer_posted_by(): void
{
    if (get_post_type() !== 'post') {
        return;
    }

    printf(
        '<span class="byline"><span aria-hidden="true"> · </span>%1$s <a href="%2$s" rel="author">%3$s</a></span>',
        esc_html__('by', 'herbert-bayer'),
        esc_url(get_author_posts_url((int) get_the_author_meta('ID'))),
        esc_html(get_the_author())
    );
}

/**
 * Titre de remplacement pour les articles sans titre : « Billet du 11 septembre 2009 ».
 * Sert de titre principal (h1) et de lien dans les listes. Seulement sur le site
 * public : ni dans l'administration, ni dans l'API REST, ni dans les flux.
 * Le titre enregistré dans la base n'est pas modifié.
 * On teste le titre enregistré (et non $title) : pour les liens précédent/suivant,
 * WordPress remplace déjà un titre vide par « Article précédent » avant ce filtre.
 */
function herbert_bayer_untitled_post_title(string $title, $post_id = 0): string
{
    if (
        !$post_id
        || trim((string) get_post_field('post_title', $post_id)) !== ''
        || is_admin()
        || is_feed()
        || wp_is_serving_rest_request()
        || get_post_type($post_id) !== 'post'
    ) {
        return $title;
    }

    return sprintf(
        /* translators: %s: post publication date. */
        __('Post from %s', 'herbert-bayer'),
        get_the_date('', $post_id)
    );
}
add_filter('the_title', 'herbert_bayer_untitled_post_title', 10, 2);

function herbert_bayer_entry_footer(): void
{
    $categories = get_the_category_list(', ');
    $tags = get_the_tag_list('', ', ');

    if (!$categories && !$tags) {
        return;
    }

    echo '<footer class="entry-footer">';
    if ($categories) {
        printf(
            '<p class="cat-links"><span class="entry-footer-label">%1$s</span> %2$s</p>',
            esc_html__('Categories:', 'herbert-bayer'),
            wp_kses_post($categories)
        );
    }
    if ($tags) {
        printf(
            '<p class="tags-links"><span class="entry-footer-label">%1$s</span> %2$s</p>',
            esc_html__('Tags:', 'herbert-bayer'),
            wp_kses_post($tags)
        );
    }
    echo '</footer>';
}

function herbert_bayer_post_navigation(): void
{
    the_post_navigation([
        'prev_text' => '<span class="nav-subtitle">' . esc_html__('Previous post', 'herbert-bayer') . '</span> <span class="nav-title">%title</span>',
        'next_text' => '<span class="nav-subtitle">' . esc_html__('Next post', 'herbert-bayer') . '</span> <span class="nav-title">%title</span>',
        'aria_label' => __('Adjacent posts', 'herbert-bayer'),
        'screen_reader_text' => __('Post navigation', 'herbert-bayer'),
    ]);
}

/*
 * Pagination numérotée des listes d'articles : chaque page mène directement aux
 * pages voisines, à la première et à la dernière. Les lecteurs comme les robots
 * atteignent les anciens articles en quelques clics au lieu de centaines.
 */
function herbert_bayer_posts_pagination(): void
{
    the_posts_pagination([
        'mid_size' => 2,
        'prev_text' => esc_html__('Newer posts', 'herbert-bayer'),
        'next_text' => esc_html__('Older posts', 'herbert-bayer'),
        'aria_label' => __('Posts', 'herbert-bayer'),
        'screen_reader_text' => __('Posts navigation', 'herbert-bayer'),
    ]);
}

/*
 * Nom accessible par défaut des formulaires de recherche de la barre latérale
 * qui n'en reçoivent pas (widget Recherche) : chaque landmark de recherche
 * d'une page garde ainsi un nom distinct de celui du pied de page. Les
 * formulaires affichés ailleurs (par une extension, dans le contenu) ne sont
 * pas touchés.
 */
function herbert_bayer_search_form_args(array $args): array
{
    if (herbert_bayer_in_sidebar() && empty($args['aria_label'])) {
        $args['aria_label'] = __('Sidebar', 'herbert-bayer');
    }

    return $args;
}
add_filter('search_form_args', 'herbert_bayer_search_form_args');

/*
 * Même nom pour le bloc Recherche placé en widget dans la barre latérale : le
 * bloc ne passe pas par get_search_form(). Le nom n'est ajouté que pendant
 * l'affichage de la barre latérale, et seulement si le formulaire n'en a pas.
 */
function herbert_bayer_in_sidebar(?bool $set = null): bool
{
    static $in_sidebar = false;

    if (null !== $set) {
        $in_sidebar = $set;
    }

    return $in_sidebar;
}
add_action('dynamic_sidebar_before', function ($index): void {
    if ('sidebar-1' === $index) {
        herbert_bayer_in_sidebar(true);
    }
});
add_action('dynamic_sidebar_after', function ($index): void {
    if ('sidebar-1' === $index) {
        herbert_bayer_in_sidebar(false);
    }
});

function herbert_bayer_name_search_block(string $content): string
{
    if (!herbert_bayer_in_sidebar()) {
        return $content;
    }

    $form = new WP_HTML_Tag_Processor($content);
    if ($form->next_tag(['tag_name' => 'form'])
        && 'search' === $form->get_attribute('role')
        && null === $form->get_attribute('aria-label')
        && null === $form->get_attribute('aria-labelledby')) {
        $form->set_attribute('aria-label', __('Sidebar', 'herbert-bayer'));
        return $form->get_updated_html();
    }

    return $content;
}
add_filter('render_block_core/search', 'herbert_bayer_name_search_block');
