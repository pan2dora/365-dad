<?php get_header(); ?>

<main>
  <section class="single-post-wrap">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

      <header class="single-post-header">
        <h1 class="single-post-title" style="color:#fff !important; background:#000 !important; padding:10px;">
  <?php the_title(); ?>
</h1>
        <p class="single-post-meta">
          <?php echo esc_html(get_the_date()); ?> • <?php echo esc_html(get_the_author()); ?>
        </p>
      </header>

      <article class="single-post-body">
        <?php if (has_post_thumbnail()) : ?>
          <div class="single-post-thumb">
            <?php the_post_thumbnail('large', ['class' => 'single-post-img', 'loading' => 'lazy']); ?>
          </div>
        <?php endif; ?>

        <div class="single-post-content">
          <?php the_content(); ?>
        </div>

        <div class="single-post-footer">
         

          <nav class="single-post-nav">
            <div><?php previous_post_link('%link', '← Previous'); ?></div>
            <div><?php next_post_link('%link', 'Next →'); ?></div>
          </nav>

          <p class="single-post-back">
            <a class="btn-reuse" href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>">
              Back to Blog
            </a>
          </p>
        </div>
      </article>

    <?php endwhile; else: ?>

      <div class="card">
        <p>Post not found.</p>
      </div>

    <?php endif; ?>
  </section>

  <style>
    /* Scoped styling: only affects single post page */
    .single-post-wrap{
      max-width: 960px;
      margin: 0 auto;
      padding: 10rem 1rem;
    }

    .single-post-header{
      margin-bottom: 1.25rem;
      text-align: center;
    }

    .single-post-title{
      margin: 0 0 .5rem 0;
      line-height: 1.1;
    }

    .single-post-meta{
      margin: 0;
      opacity: 0.85;
    }

    .single-post-body{
      background: rgba(255,255,255,0.04);
      border-radius: 12px;
      padding: 1.25rem;
    }

    /* Float image left (desktop) */
    .single-post-thumb{
      float: left;
      width: 38%;
      max-width: 360px;
      margin: 0 1.25rem 1rem 0;
    }

    .single-post-img{
      width: 100%;
      height: auto;
      display: block;
      border-radius: 12px;
    }

    /* Content uses the same container width, not edge-to-edge */
    .single-post-content{
      line-height: 1.75;
    }

    /* Clear float so footer/nav doesn't wrap weird */
    .single-post-footer{
      clear: both;
      margin-top: 1.5rem;
    }

    .single-post-nav{
      display:flex;
      justify-content:space-between;
      gap: 1rem;
      margin-top: 1rem;
      flex-wrap: wrap;
    }

    .single-post-back{
      margin-top: 1.25rem;
    }

    /* Mobile: stack image above text */
    @media (max-width: 780px){
      .single-post-thumb{
        float: none;
        width: 100%;
        max-width: none;
        margin: 0 0 1rem 0;
      }
      .single-post-header{
        text-align: left;
      }
    }
  </style>
</main>

<?php get_footer(); ?>