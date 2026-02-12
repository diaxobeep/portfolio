<?php
/**
 * Template pour les pages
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
          <h1><?php the_title(); ?></h1>
        </div>
        <div class="glass" style="padding: 24px; border-radius: var(--radius);">
          <?php the_content(); ?>
        </div>
      </article>
      <?php
  endwhile;
  ?>
</main>

<?php
get_footer();


