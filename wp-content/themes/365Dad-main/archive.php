<?php get_header(); ?>

<main>
  <section class="blog-index-wrap">

    <header class="blog-index-header">
      <h1>Blog</h1>
    </header>

    <?php if ( have_posts() ) : ?>

      <div class="blog-list">

        <?php while ( have_posts() ) : the_post(); ?>
          <article class="blog-row">

            <div class="blog-thumb">
              <a href="<?php the_permalink(); ?>">
                <?php if ( has_post_thumbnail() ) : ?>
                  <?php the_post_thumbnail('medium', ['class' => 'blog-thumb-img']); ?>
                <?php endif; ?>
              </a>
            </div>

            <div class="blog-info">
              <h2 class="blog-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h2>

              <p class="blog-excerpt">
                <?php echo wp_trim_words(get_the_excerpt(), 30); ?>
              </p>

              <a class="btn-reuse" href="<?php the_permalink(); ?>">
                View More
              </a>
            </div>

          </article>
        <?php endwhile; ?>

      </div>

      <?php the_posts_pagination(); ?>

    <?php else : ?>
      <p>No posts found.</p>
    <?php endif; ?>

  </section>
</main>

<?php get_footer(); ?>