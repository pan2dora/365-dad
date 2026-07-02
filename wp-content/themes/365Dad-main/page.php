<?php get_header(); ?>

<main>
  <section class="standard-page">
    <?php while ( have_posts() ) : the_post(); ?>

      

      <div class="standard-page-content">
        <?php the_content(); ?>
      </div>

    <?php endwhile; ?>
  </section>
</main>

<?php get_footer(); ?>