<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
  <div class="glow glow--one"></div>
  <div class="glow glow--two"></div>

  <header class="nav floating-nav">
    <div class="nav__brand">
      <span class="dot"></span>
      <a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
    </div>
    <nav>
      <?php
      wp_nav_menu(array(
        'theme_location' => 'primary',
        'container' => false,
        'menu_class' => '',
        'fallback_cb' => 'portfolio_axel_default_menu',
        'items_wrap' => '%3$s',
      ));
      ?>
    </nav>
    <button class="nav__toggle" aria-label="Ouvrir le menu">
      <span></span><span></span><span></span>
    </button>
  </header>

<?php
/**
 * Menu par défaut si aucun menu n'est configuré
 */
function portfolio_axel_default_menu() {
    $menu_items = array(
        array('url' => home_url('/'), 'label' => 'Accueil', 'page_id' => 0),
        array('url' => home_url('/#about'), 'label' => 'À propos'),
        array('url' => home_url('/#skills'), 'label' => 'Compétences'),
        array('url' => home_url('/#projects'), 'label' => 'Projets'),
        array('url' => home_url('/#contact'), 'label' => 'Contact'),
    );

    $portfolio_pages = array(
        'cv' => 'CV',
        'projets-personnels' => 'Projets personnels',
        'projets-professionnels' => 'Projets professionnels',
    );

    foreach ($portfolio_pages as $slug => $default_label) {
        $page = get_page_by_path($slug);
        if ($page instanceof WP_Post) {
            $menu_items[] = array(
                'url'     => get_permalink($page->ID),
                'label'   => get_the_title($page->ID) ?: $default_label,
                'page_id' => (int) $page->ID,
            );
        }
    }

    foreach ($menu_items as $item) {
        $current_class = '';
        if (!empty($item['page_id']) && is_page((int) $item['page_id'])) {
            $current_class = 'active';
        } elseif (is_front_page() && $item['url'] === home_url('/')) {
            $current_class = 'active';
        }

        echo '<a href="' . esc_url($item['url']) . '" class="' . esc_attr($current_class) . '">' . esc_html($item['label']) . '</a>';
    }
}
?>


