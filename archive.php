<?php
/**
 * Template pour les archives
 *
 * @package Portfolio_Axel
 */

get_header();
?>

<main>
  <section class="section">
    <div class="section__header">
      <h1>
        <?php
        if (is_category()) {
            single_cat_title();
        } elseif (is_tag()) {
            single_tag_title();
        } elseif (is_author()) {
            the_author();
        } elseif (is_date()) {
            echo get_the_date('F Y');
        } else {
            esc_html_e('Archives', 'portfolio-axel');
        }
        ?>
      </h1>
    </div>

    <div class="cards">
      <?php
      if (have_posts()) :
          while (have_posts()) :
              the_post();
              $icon = get_post_meta(get_the_ID(), 'project_icon', true) ?: '📦';
              ?>
              <article class="card glass">
                <div class="card__icon"><?php echo esc_html($icon); ?></div>
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <p><?php the_excerpt(); ?></p>
                <p style="margin-top: 12px; font-size: 14px; color: var(--muted);">
                  <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
                </p>
                <?php if (has_tag()) : ?>
                  <div style="margin-top: 12px;">
                    <?php the_tags('<span class="pill">', '</span><span class="pill">', '</span>'); ?>
                  </div>
                <?php endif; ?>
              </article>
              <?php
          endwhile;

          // Pagination
          the_posts_pagination(array(
            'mid_size' => 2,
            'prev_text' => '← Précédent',
            'next_text' => 'Suivant →',
          ));
      else :
          ?>
          <div class="glass" style="padding: 24px; border-radius: var(--radius);">
            <p><?php esc_html_e('Aucun contenu trouvé.', 'portfolio-axel'); ?></p>
          </div>
          <?php
      endif;
      ?>
    </div>
  </section>
</main>

<?php
get_footer();


