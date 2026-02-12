<?php
/**
 * Template Name: Projets professionnels (Portfolio Axel)
 * Template Post Type: page
 *
 * @package Portfolio_Axel
 */

if (!defined('ABSPATH')) {
    exit;
}

$default_items = "🖥️ | Serveur Proxmox | Virtualisation d’infrastructure |  | Mise en place d’un serveur Proxmox pour héberger plusieurs machines virtuelles de test (Linux/Windows) avec segmentation réseau. | Proxmox, Virtualisation, Réseau\n🔐 | Pare-feu et segmentation réseau | Sécurisation d’un environnement de lab |  | Déploiement et configuration d’un pare-feu (règles NAT, filtrage, journalisation) pour sécuriser les flux entre plusieurs sous-réseaux. | Sécurité, Firewall, VLAN\n🧰 | Services d’infrastructure | DNS, DHCP et supervision |  | Déploiement de services réseau essentiels (DNS/DHCP), documentation et tests de bon fonctionnement dans un environnement pédagogique. | DNS, DHCP, Administration";

$page_title = get_theme_mod('professional_projects_title', 'Projets professionnels');
$page_intro = get_theme_mod(
    'professional_projects_intro',
    'Projets réalisés en cours pour développer mes compétences en systèmes, réseaux et administration d’infrastructures.'
);
$items = portfolio_axel_parse_delimited_rows(get_theme_mod('professional_projects_items', $default_items), 6);

get_header();

$extra_content = '';
if (have_posts()) {
    while (have_posts()) {
        the_post();
        $extra_content = trim(get_the_content());
    }
}
?>

<main class="portfolio-page section">
  <div class="portfolio-page__inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn ghost portfolio-page__back">← Retour au portfolio</a>

    <header class="portfolio-page__header">
      <p class="eyebrow">Projets réalisés en cours</p>
      <h1><?php echo esc_html($page_title); ?></h1>
      <p class="lead"><?php echo esc_html($page_intro); ?></p>
    </header>

    <section class="portfolio-projects-grid">
      <?php if (!empty($items)) : ?>
        <?php foreach ($items as $item) : ?>
          <?php $tags = array_filter(array_map('trim', explode(',', $item[5]))); ?>
          <article class="card glass portfolio-project-card">
            <div class="card__icon"><?php echo esc_html($item[0] !== '' ? $item[0] : '📦'); ?></div>
            <h2><?php echo esc_html($item[1]); ?></h2>
            <?php if ($item[2] !== '') : ?>
              <p class="portfolio-project-card__subtitle"><?php echo esc_html($item[2]); ?></p>
            <?php endif; ?>
            <p><?php echo esc_html($item[4]); ?></p>

            <?php if (!empty($tags)) : ?>
              <div class="portfolio-project-card__tags">
                <?php foreach ($tags as $tag) : ?>
                  <span class="pill"><?php echo esc_html($tag); ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <?php if (!empty($item[3])) : ?>
              <a class="btn primary portfolio-project-card__link" href="<?php echo esc_url($item[3]); ?>" target="_blank" rel="noopener noreferrer">
                Voir le projet
              </a>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      <?php else : ?>
        <article class="glass portfolio-card">
          <p>Aucun projet professionnel configuré pour le moment.</p>
        </article>
      <?php endif; ?>
    </section>

    <?php if ($extra_content !== '') : ?>
      <section class="glass portfolio-card portfolio-page__extra-content">
        <h2>Contenu complémentaire</h2>
        <?php echo apply_filters('the_content', $extra_content); ?>
      </section>
    <?php endif; ?>
  </div>
</main>

<?php
get_footer();
