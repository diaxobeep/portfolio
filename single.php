<?php
/**
 * Template pour les articles individuels
 *
 * @package Portfolio_Axel
 */

get_header();
?>

<main>
  <?php
  while (have_posts()) :
      the_post();
      ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class('section'); ?>>
        <div class="section__header">
          <p class="eyebrow"><?php echo get_the_date(); ?></p>
          <h1><?php the_title(); ?></h1>
          <?php if (has_excerpt()) : ?>
            <p class="lead"><?php the_excerpt(); ?></p>
          <?php endif; ?>
        </div>
        <div class="glass" style="padding: 24px; border-radius: var(--radius);">
          <?php
          if (has_post_thumbnail()) {
              the_post_thumbnail('large', array('style' => 'width: 100%; border-radius: var(--radius); margin-bottom: 24px;'));
          }
          the_content();
          ?>
        </div>
        <?php if (has_tag()) : ?>
          <div style="margin-top: 24px; display: flex; flex-wrap: wrap; gap: 8px;">
            <?php the_tags('<span class="pill">', '</span><span class="pill">', '</span>'); ?>
          </div>
        <?php endif; ?>
      </article>
      <?php
  endwhile;
  ?>
</main>

<?php
get_footer();


