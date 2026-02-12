<?php
/**
 * Template Name: CV (Portfolio Axel)
 * Template Post Type: page
 *
 * @package Portfolio_Axel
 */

if (!defined('ABSPATH')) {
    exit;
}

$default_personal_info = "Date de naissance | Né le 22/12/2007\nPermis | Permis B\nMobilité | Disponible";
$default_skills = "Langages et outils | Python, Intelligence artificielle (bases)\nInformatique | Résolution de problèmes, apprentissage rapide, logique et adaptation\nSoft skills | Esprit d’équipe, rigueur, autonomie, curiosité\nAutres | Bonne condition physique et esprit sportif";
$default_contact = "Adresse | 3 résidence des Capucines; 62161 Marœuil\nTéléphone | 06 51 71 33 75\nEmail | lobryaxel22@gmail.com";
$default_experiences = "Épicerie Sociale – Arras | Employé bénévole | 2024 | Participation à la gestion et à la distribution des produits alimentaires.\nCommissariat de Police – Arras | Stagiaire d’observation | 2021 | Découverte du fonctionnement des services administratifs et de sécurité.";
$default_education = "Lycée Guy Mollet – Arras | BTS SIO (Services Informatiques aux Organisations) — 1re année en cours | 2024 – Aujourd’hui | Formation axée sur l’informatique, la programmation et la gestion de projets numériques.\nLycée Robespierre – Arras | Baccalauréat général – Spécialités Mathématiques et NSI | 2021 – 2024 | Acquisition de bases solides en programmation et raisonnement logique. Développement de la rigueur et de l’autonomie à travers des projets variés.";
$default_interests = "Sport et activité physique\nInformatique et nouvelles technologies\nGestion et économie (intérêt pour l’argent et la finance)";

$personal_info = portfolio_axel_parse_key_value_lines(get_theme_mod('cv_personal_info', $default_personal_info));
$skills = portfolio_axel_parse_key_value_lines(get_theme_mod('cv_skills', $default_skills));
$contacts = portfolio_axel_parse_key_value_lines(get_theme_mod('cv_contact_info', $default_contact));
$experiences = portfolio_axel_parse_delimited_rows(get_theme_mod('cv_experiences', $default_experiences), 4);
$education = portfolio_axel_parse_delimited_rows(get_theme_mod('cv_education', $default_education), 4);
$interests = portfolio_axel_get_theme_mod_lines('cv_interests', $default_interests);

$cv_name = get_theme_mod('cv_header_name', 'LOBRY AXEL');
$cv_role = get_theme_mod('cv_header_role', 'Étudiant');
$cv_summary = get_theme_mod(
    'cv_profile_summary',
    'Grâce à mes expériences variées, j’ai appris à observer, comprendre et m’adapter rapidement à différents contextes, des services publics à l’aide sociale, tout en développant des compétences utiles pour le domaine informatique.'
);
$cv_back_label = get_theme_mod('cv_back_label', 'Retour au portfolio');

get_header();

$extra_content = '';
if (have_posts()) {
    while (have_posts()) {
        the_post();
        $extra_content = trim(get_the_content());
    }
}
?>

<main class="portfolio-page portfolio-page--cv section">
  <div class="portfolio-page__inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn ghost portfolio-page__back">
      ← <?php echo esc_html($cv_back_label); ?>
    </a>

    <header class="portfolio-page__header">
      <p class="eyebrow">Curriculum Vitae</p>
      <h1><?php echo esc_html($cv_name); ?></h1>
      <p class="lead"><?php echo esc_html($cv_role); ?></p>
    </header>

    <div class="cv-layout">
      <aside class="cv-layout__sidebar">
        <section class="glass portfolio-card">
          <h2>Informations personnelles</h2>
          <ul class="portfolio-list">
            <?php foreach ($personal_info as $row) : ?>
              <li>
                <strong><?php echo esc_html($row['label']); ?></strong>
                <span><?php echo nl2br(esc_html(str_replace(';', "\n", $row['value']))); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>

        <section class="glass portfolio-card">
          <h2>Mon expérience</h2>
          <p><?php echo esc_html($cv_summary); ?></p>
        </section>

        <section class="glass portfolio-card">
          <h2>Compétences professionnelles</h2>
          <ul class="portfolio-list">
            <?php foreach ($skills as $row) : ?>
              <li>
                <strong><?php echo esc_html($row['label']); ?></strong>
                <span><?php echo esc_html($row['value']); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>

        <section class="glass portfolio-card">
          <h2>Coordonnées</h2>
          <ul class="portfolio-list">
            <?php foreach ($contacts as $row) : ?>
              <li>
                <strong><?php echo esc_html($row['label']); ?></strong>
                <span><?php echo nl2br(esc_html(str_replace(';', "\n", $row['value']))); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
      </aside>

      <div class="cv-layout__main">
        <section class="glass portfolio-card">
          <h2>Expérience professionnelle</h2>
          <div class="timeline">
            <?php foreach ($experiences as $entry) : ?>
              <article class="timeline__item">
                <div class="timeline__head">
                  <h3><?php echo esc_html($entry[0]); ?></h3>
                  <span><?php echo esc_html($entry[2]); ?></span>
                </div>
                <p class="timeline__role"><?php echo esc_html($entry[1]); ?></p>
                <p><?php echo esc_html($entry[3]); ?></p>
              </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section class="glass portfolio-card">
          <h2>Parcours scolaire</h2>
          <div class="timeline">
            <?php foreach ($education as $entry) : ?>
              <article class="timeline__item">
                <div class="timeline__head">
                  <h3><?php echo esc_html($entry[0]); ?></h3>
                  <span><?php echo esc_html($entry[2]); ?></span>
                </div>
                <p class="timeline__role"><?php echo esc_html($entry[1]); ?></p>
                <p><?php echo esc_html($entry[3]); ?></p>
              </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section class="glass portfolio-card">
          <h2>Intérêts principaux</h2>
          <div class="chip-list">
            <?php foreach ($interests as $interest) : ?>
              <span class="chip"><?php echo esc_html($interest); ?></span>
            <?php endforeach; ?>
          </div>
        </section>
      </div>
    </div>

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


