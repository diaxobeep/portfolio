<?php
/**
 * Template principal
 *
 * @package Portfolio_Axel
 */

get_header();
?>

<main>
  <?php
  if (have_posts()) :
      while (have_posts()) :
          the_post();
          ?>
          <article id="post-<?php the_ID(); ?>" <?php post_class('section'); ?>>
            <div class="section__header">
              <h1><?php the_title(); ?></h1>
              <?php if (get_post_type() === 'post') : ?>
                <p class="lead">
                  <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
                </p>
              <?php endif; ?>
            </div>
            <div class="glass" style="padding: 24px; border-radius: var(--radius);">
              <?php the_content(); ?>
            </div>
          </article>
          <?php
      endwhile;
  else :
      ?>
      <section class="section">
        <div class="section__header">
          <h1><?php esc_html_e('Aucun contenu trouvé', 'portfolio-axel'); ?></h1>
          <p class="lead"><?php esc_html_e('Désolé, aucun contenu ne correspond à votre recherche.', 'portfolio-axel'); ?></p>
        </div>
      </section>
      <?php
  endif;
  ?>
</main>

<?php
get_footer();


