<?php
/**
 * Template pour la page 404
 *
 * @package Portfolio_Axel
 */

get_header();
?>

<main>
  <section class="section">
    <div class="section__header" style="text-align: center;">
      <h1 style="font-size: clamp(48px, 8vw, 72px); margin-bottom: 16px;">404</h1>
      <p class="lead"><?php esc_html_e('Page non trouvée', 'portfolio-axel'); ?></p>
      <p><?php esc_html_e('Désolé, la page que vous recherchez n\'existe pas.', 'portfolio-axel'); ?></p>
    </div>
    <div style="text-align: center; margin-top: 32px;">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="btn primary">Retour à l'accueil</a>
    </div>
  </section>
</main>

<?php
get_footer();


