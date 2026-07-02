<?php get_header(); ?>

<main>
  <section class="blog-index-wrap">

    <header class="blog-index-header">
      <h1 class="blog-index-title">Blog</h1>
    </header>

    <?php if ( have_posts() ) : ?>

      <div class="blog-list">

        <?php while ( have_posts() ) : the_post(); ?>
          <article class="blog-card">

            <div class="blog-thumb">
              <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
                <?php if ( has_post_thumbnail() ) : ?>
                  <?php the_post_thumbnail('medium', ['class' => 'blog-thumb-img', 'loading' => 'lazy']); ?>
                <?php else : ?>
                  <div class="blog-thumb-placeholder" aria-hidden="true"></div>
                <?php endif; ?>
              </a>
            </div>

            <div class="blog-content">
              <h3 class="blog-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h3>

              <p class="blog-meta">
                <?php echo esc_html( get_the_date() ); ?>
              </p>

              <p class="blog-excerpt">
                <?php echo esc_html( wp_trim_words(get_the_excerpt() ?: wp_strip_all_tags(get_the_content()), 28) ); ?>
              </p>

              <a class="btn-reuse blog-btn" href="<?php the_permalink(); ?>">View More</a>
            </div>

          </article>
        <?php endwhile; ?>

      </div>

      <div class="blog-pagination">
        <?php the_posts_pagination(); ?>
      </div>

    <?php else : ?>
      <p style="text-align:center;">No posts found.</p>
    <?php endif; ?>

  </section>

  <style>
    /* --- Blog page scoped styles --- */

    .blog-index-wrap{
      width: min(80vw, 1100px);
      margin: 0 auto;
      padding: 2.5rem 0;
    }

    .blog-index-header{
      text-align: center;
      margin-bottom: 2rem;
    }

    .blog-index-title{
      margin: 0;
      line-height: 1.1;
    }

    .blog-list{
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
    }

    /* Visual card */
    .blog-card{
      display: flex;
      gap: 1.25rem;
      align-items: stretch;
      padding: 1.25rem;
      border-radius: 14px;
      background: rgba(255,255,255,0.05);
      box-shadow: 0 10px 30px rgba(0,0,0,0.18);
      border: 1px solid rgba(255,255,255,0.08);
      transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }

    .blog-card:hover{
      transform: translateY(-3px);
      box-shadow: 0 18px 40px rgba(0,0,0,0.28);
      border-color: rgba(255,255,255,0.16);
    }

    /* Left thumbnail */
    .blog-thumb{
      flex: 0 0 220px;
      max-width: 220px;
    }

    .blog-thumb-img{
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 12px;
      display: block;
    }

    .blog-thumb-placeholder{
      width: 220px;
      height: 150px;
      border-radius: 12px;
      background: rgba(255,255,255,0.08);
    }

    /* Right content */
    .blog-content{
      flex: 1;
      min-width: 0;
    }

    .blog-title{
      margin: 0 0 .35rem 0;
      line-height: 1.2;
    }

    /* Title link: white, no underline */
    .blog-title a{
      color: #000;
      text-decoration: none;
    }

    .blog-title a:hover{
      color: #c32630;
      text-decoration: underline;
    }

    .blog-meta{
      margin: 0 0 .85rem 0;
      opacity: .85;
      font-size: .95rem;
    }

    .blog-excerpt{
      margin: 0 0 1rem 0;
      line-height: 1.7;
      opacity: .95;
    }

    /* If .btn-reuse isn't styled for some reason, give it a decent fallback */
    .blog-btn{
      display: inline-block;
      text-decoration: none;
    }

    /* Pagination */
    .blog-pagination{
      margin-top: 2rem;
      display: flex;
      justify-content: center;
    }

    /* Mobile */
    @media (max-width: 780px){
      .blog-index-wrap{
        width: min(92vw, 1100px);
      }

      .blog-card{
        flex-direction: column;
      }

      .blog-thumb{
        flex: 0 0 auto;
        max-width: 100%;
      }

      .blog-thumb-img,
      .blog-thumb-placeholder{
        width: 100%;
        height: 200px;
      }
    }
  </style>

</main>

<?php get_footer(); ?>